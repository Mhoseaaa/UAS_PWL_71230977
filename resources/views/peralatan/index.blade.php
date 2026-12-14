<x-app-layout>
    <x-slot name="header">
        <h3>Daftar Peralatan Laboratorium</h3>
    </x-slot>

    @if (session('success'))
        <p><strong>Info:</strong> {{ session('success') }}</p>
    @endif

    @if (Auth::user()->isAdmin())
        <p><a href="{{ route('peralatan.create') }}">[+ Tambah Peralatan]</a></p>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Alat</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Kondisi</th>
                @if (Auth::user()->isAdmin())
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($peralatan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode_alat }}</td>
                    <td>{{ $item->nama_alat }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>{{ $item->kondisi }}</td>
                    @if (Auth::user()->isAdmin())
                        <td>
                            <a href="{{ route('peralatan.edit', $item) }}">Edit</a> |
                            <form action="{{ route('peralatan.destroy', $item) }}" method="POST" style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus peralatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ Auth::user()->isAdmin() ? 7 : 6 }}">Belum ada data peralatan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-app-layout>
