<x-app-layout>
    <x-slot name="header">
        <h3>Tambah Peralatan Laboratorium</h3>
    </x-slot>

    <form action="{{ route('peralatan.store') }}" method="POST">
        @csrf

        <p>
            <label>Kode Alat:</label><br>
            <input type="text" name="kode_alat" value="{{ old('kode_alat') }}" required>
            @error('kode_alat') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Nama Alat:</label><br>
            <input type="text" name="nama_alat" value="{{ old('nama_alat') }}" required>
            @error('nama_alat') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Kategori:</label><br>
            <input type="text" name="kategori" value="{{ old('kategori') }}" required>
            @error('kategori') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Stok:</label><br>
            <input type="number" name="stok" value="{{ old('stok', 1) }}" min="0" required>
            @error('stok') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Kondisi:</label><br>
            <select name="kondisi" required>
                <option value="baik" {{ old('kondisi') === 'baik' ? 'selected' : '' }}>baik</option>
                <option value="rusak_ringan" {{ old('kondisi') === 'rusak_ringan' ? 'selected' : '' }}>rusak_ringan</option>
            </select>
            @error('kondisi') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <button type="submit">Simpan</button>
            <a href="{{ route('peralatan.index') }}">Batal</a>
        </p>
    </form>
</x-app-layout>
