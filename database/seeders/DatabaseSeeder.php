<?php

namespace Database\Seeders;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Lab',
            'email' => 'admin@uas',
            'password' => Hash::make('password'),
            'peran' => 'admin',
        ]);

        $anggota1 = User::create([
            'name' => 'Michael Hosea',
            'email' => 'anggota@uas',
            'password' => Hash::make('password'),
            'peran' => 'anggota',
        ]);

        $anggota2 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@uas',
            'password' => Hash::make('password'),
            'peran' => 'anggota',
        ]);

        $alat1 = Peralatan::create([
            'kode_alat' => 'LAB-001',
            'nama_alat' => 'Mikroskop Digital',
            'kategori' => 'Optik',
            'stok' => 8,
            'kondisi' => 'baik',
        ]);

        $alat2 = Peralatan::create([
            'kode_alat' => 'LAB-002',
            'nama_alat' => 'Osiloskop Dual Channel',
            'kategori' => 'Elektronika',
            'stok' => 5,
            'kondisi' => 'baik',
        ]);

        $alat3 = Peralatan::create([
            'kode_alat' => 'LAB-003',
            'nama_alat' => 'Multimeter Digital',
            'kategori' => 'Elektronika',
            'stok' => 10,
            'kondisi' => 'rusak_ringan',
        ]);

        // Contoh transaksi peminjaman awal (stok alat sudah disesuaikan)
        TransaksiPeminjaman::create([
            'user_id' => $anggota1->id,
            'peralatan_id' => $alat1->id,
            'jumlah' => 2,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
        ]);

        TransaksiPeminjaman::create([
            'user_id' => $anggota2->id,
            'peralatan_id' => $alat2->id,
            'jumlah' => 1,
            'tanggal_pinjam' => now()->subDays(2)->toDateString(),
            'tanggal_kembali' => now()->subDay()->toDateString(),
            'status' => 'dikembalikan',
        ]);
    }
}
