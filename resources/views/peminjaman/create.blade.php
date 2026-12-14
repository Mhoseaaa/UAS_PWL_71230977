<x-app-layout>
    <x-slot name="header">
        <h3>Form Peminjaman Peralatan</h3>
    </x-slot>

    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf

        <p>
            <label>Pilih Peralatan:</label><br>
            <select name="peralatan_id" required>
                <option value="">-- Pilih Peralatan --</option>
                @foreach ($peralatan as $alat)
                    <option value="{{ $alat->id }}" {{ old('peralatan_id') == $alat->id ? 'selected' : '' }}>
                        {{ $alat->kode_alat }} - {{ $alat->nama_alat }} (Stok: {{ $alat->stok }})
                    </option>
                @endforeach
            </select>
            @error('peralatan_id') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Jumlah Pinjam:</label><br>
            <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" required>
            @error('jumlah') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Tanggal Pinjam:</label><br>
            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
            @error('tanggal_pinjam') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <button type="submit">Pinjam</button>
            <a href="{{ route('peminjaman.index') }}">Batal</a>
        </p>
    </form>
</x-app-layout>
