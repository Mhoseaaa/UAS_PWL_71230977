<?php

use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiPeminjamanController;
use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    $user = Auth::user();
    $totalPeralatan = Peralatan::count();
    $totalStok = Peralatan::sum('stok');

    $transaksiQuery = TransaksiPeminjaman::query();
    if (!$user->isAdmin()) {
        $transaksiQuery->where('user_id', $user->id);
    }

    $totalTransaksi = (clone $transaksiQuery)->count();
    $sedangDipinjam = (clone $transaksiQuery)->where('status', 'dipinjam')->count();

    return view('dashboard', compact('totalPeralatan', 'totalStok', 'totalTransaksi', 'sedangDipinjam'));
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Peralatan: semua user login bisa melihat daftar peralatan
    Route::get('/peralatan', [PeralatanController::class, 'index'])->name('peralatan.index');

    // Peralatan CRUD: khusus admin
    Route::middleware('peran:admin')->group(function () {
        Route::get('/peralatan/create', [PeralatanController::class, 'create'])->name('peralatan.create');
        Route::post('/peralatan', [PeralatanController::class, 'store'])->name('peralatan.store');
        Route::get('/peralatan/{peralatan}/edit', [PeralatanController::class, 'edit'])->name('peralatan.edit');
        Route::put('/peralatan/{peralatan}', [PeralatanController::class, 'update'])->name('peralatan.update');
        Route::delete('/peralatan/{peralatan}', [PeralatanController::class, 'destroy'])->name('peralatan.destroy');
    });

    // Transaksi Peminjaman: admin kelola semua, anggota hanya miliknya sendiri
    Route::get('/peminjaman/pdf', [TransaksiPeminjamanController::class, 'cetakPdf'])->name('peminjaman.pdf');
    Route::get('/peminjaman', [TransaksiPeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [TransaksiPeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [TransaksiPeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{peminjaman}/edit', [TransaksiPeminjamanController::class, 'edit'])->name('peminjaman.edit');
    Route::put('/peminjaman/{peminjaman}', [TransaksiPeminjamanController::class, 'update'])->name('peminjaman.update');
    Route::patch('/peminjaman/{peminjaman}/kembalikan', [TransaksiPeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
    Route::delete('/peminjaman/{peminjaman}', [TransaksiPeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
});

require __DIR__.'/auth.php';
