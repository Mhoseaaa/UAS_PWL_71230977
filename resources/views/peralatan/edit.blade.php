<x-app-layout>
    <x-slot name="header">
        <h3>Edit Peralatan Laboratorium</h3>
    </x-slot>

    <form action="{{ route('peralatan.update', $peralatan) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label>Kode Alat:</label><br>
            <input type="text" name="kode_alat" value="{{ old('kode_alat', $peralatan->kode_alat) }}" required>
            @error('kode_alat') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Nama Alat:</label><br>
            <input type="text" name="nama_alat" value="{{ old('nama_alat', $peralatan->nama_alat) }}" required>
            @error('nama_alat') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Kategori:</label><br>
            <input type="text" name="kategori" value="{{ old('kategori', $peralatan->kategori) }}" required>
            @error('kategori') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Stok:</label><br>
            <input type="number" name="stok" value="{{ old('stok', $peralatan->stok) }}" min="0" required>
            @error('stok') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Kondisi:</label><br>
            <select name="kondisi" required>
                <option value="baik" {{ old('kondisi', $peralatan->kondisi) === 'baik' ? 'selected' : '' }}>baik</option>
                <option value="rusak_ringan" {{ old('kondisi', $peralatan->kondisi) === 'rusak_ringan' ? 'selected' : '' }}>rusak_ringan</option>
            </select>
            @error('kondisi') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <button type="submit">Update</button>
            <a href="{{ route('peralatan.index') }}">Batal</a>
        </p>
    </form>
</x-app-layout>
