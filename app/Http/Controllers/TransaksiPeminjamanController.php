<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiPeminjamanController extends Controller
{
    private function authorizeOwnerOrAdmin(TransaksiPeminjaman $peminjaman): void
    {
        if (!Auth::user()->isAdmin() && $peminjaman->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengakses transaksi peminjaman milik pengguna lain.');
        }
    }

    public function index()
    {
        $query = TransaksiPeminjaman::with(['user', 'peralatan'])->latest();

        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        $transaksi = $query->get();

        return view('peminjaman.index', compact('transaksi'));
    }

    public function create()
    {
        $peralatan = Peralatan::where('stok', '>', 0)->orderBy('nama_alat')->get();

        return view('peminjaman.create', compact('peralatan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peralatan_id' => 'required|exists:peralatan,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            $peralatan = Peralatan::lockForUpdate()->findOrFail($validated['peralatan_id']);

            if ($peralatan->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok peralatan tidak mencukupi. Stok tersedia: ' . $peralatan->stok,
                ]);
            }

            $peralatan->decrement('stok', $validated['jumlah']);

            TransaksiPeminjaman::create([
                'user_id' => Auth::id(),
                'peralatan_id' => $peralatan->id,
                'jumlah' => $validated['jumlah'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil dicatat dan stok peralatan otomatis berkurang.');
    }

    public function edit(TransaksiPeminjaman $peminjaman)
    {
        $this->authorizeOwnerOrAdmin($peminjaman);
        $peminjaman->load(['user', 'peralatan']);

        return view('peminjaman.edit', compact('peminjaman'));
    }

    public function update(Request $request, TransaksiPeminjaman $peminjaman)
    {
        $this->authorizeOwnerOrAdmin($peminjaman);

        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:dipinjam,dikembalikan',
        ]);

        DB::transaction(function () use ($validated, $peminjaman) {
            $peralatan = Peralatan::lockForUpdate()->findOrFail($peminjaman->peralatan_id);
            $statusLama = $peminjaman->status;
            $statusBaru = $validated['status'];
            $jumlahLama = $peminjaman->jumlah;
            $jumlahBaru = (int) $validated['jumlah'];

            if ($statusLama === 'dipinjam' && $statusBaru === 'dikembalikan') {
                // Kembalikan stok sesuai jumlah yang sebelumnya dipinjam
                $peralatan->increment('stok', $jumlahLama);
                $validated['jumlah'] = $jumlahLama;
                $validated['tanggal_kembali'] = $validated['tanggal_kembali'] ?? now()->toDateString();
            } elseif ($statusLama === 'dipinjam' && $statusBaru === 'dipinjam') {
                $selisih = $jumlahBaru - $jumlahLama;
                if ($selisih > 0) {
                    if ($peralatan->stok < $selisih) {
                        throw ValidationException::withMessages([
                            'jumlah' => 'Stok tambahan tidak mencukupi. Stok tersedia: ' . $peralatan->stok,
                        ]);
                    }
                    $peralatan->decrement('stok', $selisih);
                } elseif ($selisih < 0) {
                    $peralatan->increment('stok', abs($selisih));
                }
                $validated['tanggal_kembali'] = null;
            } elseif ($statusLama === 'dikembalikan' && $statusBaru === 'dipinjam') {
                if ($peralatan->stok < $jumlahBaru) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Stok tidak mencukupi untuk meminjam ulang. Stok tersedia: ' . $peralatan->stok,
                    ]);
                }
                $peralatan->decrement('stok', $jumlahBaru);
                $validated['tanggal_kembali'] = null;
            }

            $peminjaman->update($validated);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil diperbarui.');
    }

    public function kembalikan(TransaksiPeminjaman $peminjaman)
    {
        $this->authorizeOwnerOrAdmin($peminjaman);

        DB::transaction(function () use ($peminjaman) {
            if ($peminjaman->status === 'dipinjam') {
                $peralatan = Peralatan::lockForUpdate()->findOrFail($peminjaman->peralatan_id);
                $peralatan->increment('stok', $peminjaman->jumlah);

                $peminjaman->update([
                    'status' => 'dikembalikan',
                    'tanggal_kembali' => now()->toDateString(),
                ]);
            }
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peralatan berhasil dikembalikan dan stok otomatis bertambah.');
    }

    public function destroy(TransaksiPeminjaman $peminjaman)
    {
        $this->authorizeOwnerOrAdmin($peminjaman);

        DB::transaction(function () use ($peminjaman) {
            if ($peminjaman->status === 'dipinjam') {
                $peralatan = Peralatan::lockForUpdate()->findOrFail($peminjaman->peralatan_id);
                $peralatan->increment('stok', $peminjaman->jumlah);
            }

            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil dihapus.');
    }

    public function cetakPdf()
    {
        $user = Auth::user();
        $query = TransaksiPeminjaman::with(['user', 'peralatan'])->latest();

        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $transaksi = $query->get();

        $pdf = Pdf::loadView('peminjaman.pdf', compact('transaksi', 'user'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-peminjaman-lab.pdf');
    }
}
