<x-app-layout>
    <x-slot name="header">
        <h3>Transaksi Peminjaman Peralatan</h3>
    </x-slot>

    @if (session('success'))
        <p><strong>Info:</strong> {{ session('success') }}</p>
    @endif

    <p>
        <a href="{{ route('peminjaman.create') }}">[+ Pinjam Peralatan]</a> |
        <a href="{{ route('peminjaman.pdf') }}" target="_blank">[Cetak Laporan PDF]</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                @if (Auth::user()->isAdmin())
                    <th>Peminjam</th>
                @endif
                <th>Peralatan</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    @if (Auth::user()->isAdmin())
                        <td>{{ $item->user->name }}</td>
                    @endif
                    <td>{{ $item->peralatan->kode_alat }} - {{ $item->peralatan->nama_alat }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ $item->tanggal_pinjam }}</td>
                    <td>{{ $item->tanggal_kembali ?? '-' }}</td>
                    <td>{{ $item->status }}</td>
                    <td>
                        @if ($item->status === 'dipinjam')
                            <form action="{{ route('peminjaman.kembalikan', $item) }}" method="POST" style="display:inline;"
                                  onsubmit="return confirm('Tandai peralatan sudah dikembalikan?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Kembalikan</button>
                            </form> |
                        @endif
                        <a href="{{ route('peminjaman.edit', $item) }}">Edit</a> |
                        <form action="{{ route('peminjaman.destroy', $item) }}" method="POST" style="display:inline;"
                              onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ Auth::user()->isAdmin() ? 8 : 7 }}">Belum ada transaksi peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-app-layout>
