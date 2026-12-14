<x-app-layout>
    <x-slot name="header">
        <h3>Edit Transaksi Peminjaman</h3>
    </x-slot>

    <form action="{{ route('peminjaman.update', $peminjaman) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label>Peralatan:</label><br>
            <input type="text" value="{{ $peminjaman->peralatan->kode_alat }} - {{ $peminjaman->peralatan->nama_alat }} (Stok: {{ $peminjaman->peralatan->stok }})" disabled size="45">
        </p>

        <p>
            <label>Jumlah:</label><br>
            <input type="number" name="jumlah" value="{{ old('jumlah', $peminjaman->jumlah) }}" min="1" required>
            @error('jumlah') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Tanggal Pinjam:</label><br>
            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam) }}" required>
            @error('tanggal_pinjam') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Tanggal Kembali (boleh kosong):</label><br>
            <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}">
            @error('tanggal_kembali') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Status:</label><br>
            <select name="status" required>
                <option value="dipinjam" {{ old('status', $peminjaman->status) === 'dipinjam' ? 'selected' : '' }}>dipinjam</option>
                <option value="dikembalikan" {{ old('status', $peminjaman->status) === 'dikembalikan' ? 'selected' : '' }}>dikembalikan</option>
            </select>
            @error('status') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('peminjaman.index') }}">Batal</a>
        </p>
    </form>
</x-app-layout>
