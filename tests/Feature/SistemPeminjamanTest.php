<?php

namespace Tests\Feature;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SistemPeminjamanTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_peralatan_and_anggota_is_forbidden(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);
        $anggota = User::factory()->create(['peran' => 'anggota']);

        // Anggota dilarang membuka form tambah peralatan
        $this->actingAs($anggota)->get(route('peralatan.create'))->assertForbidden();

        // Admin bisa menambah peralatan
        $this->actingAs($admin)->post(route('peralatan.store'), [
            'kode_alat' => 'LAB-010',
            'nama_alat' => 'Spektrofotometer',
            'kategori' => 'Kimia',
            'stok' => 5,
            'kondisi' => 'baik',
        ])->assertRedirect(route('peralatan.index'));

        $alat = Peralatan::where('kode_alat', 'LAB-010')->firstOrFail();

        // Anggota dilarang edit dan hapus peralatan
        $this->actingAs($anggota)->get(route('peralatan.edit', $alat))->assertForbidden();
        $this->actingAs($anggota)->delete(route('peralatan.destroy', $alat))->assertForbidden();

        // Admin bisa update dan hapus peralatan
        $this->actingAs($admin)->put(route('peralatan.update', $alat), [
            'kode_alat' => 'LAB-010',
            'nama_alat' => 'Spektrofotometer UV',
            'kategori' => 'Kimia',
            'stok' => 7,
            'kondisi' => 'rusak_ringan',
        ])->assertRedirect(route('peralatan.index'));

        $this->assertDatabaseHas('peralatan', [
            'id' => $alat->id,
            'nama_alat' => 'Spektrofotometer UV',
            'stok' => 7,
            'kondisi' => 'rusak_ringan',
        ]);
    }

    public function test_peminjaman_dan_pengembalian_menjaga_integritas_stok(): void
    {
        $anggota = User::factory()->create(['peran' => 'anggota']);
        $alat = Peralatan::create([
            'kode_alat' => 'LAB-020',
            'nama_alat' => 'Centrifuge',
            'kategori' => 'Biologi',
            'stok' => 5,
            'kondisi' => 'baik',
        ]);

        // Gagal jika meminjam melebihi stok
        $this->actingAs($anggota)->post(route('peminjaman.store'), [
            'peralatan_id' => $alat->id,
            'jumlah' => 6,
            'tanggal_pinjam' => '2026-12-14',
        ])->assertSessionHasErrors('jumlah');

        $this->assertEquals(5, $alat->fresh()->stok);

        // Berhasil meminjam 3 unit -> stok jadi 2
        $this->actingAs($anggota)->post(route('peminjaman.store'), [
            'peralatan_id' => $alat->id,
            'jumlah' => 3,
            'tanggal_pinjam' => '2026-12-14',
        ])->assertRedirect(route('peminjaman.index'));

        $this->assertEquals(2, $alat->fresh()->stok);
        $transaksi = TransaksiPeminjaman::firstOrFail();

        // Kembalikan -> stok kembali ke 5
        $this->actingAs($anggota)->patch(route('peminjaman.kembalikan', $transaksi))
            ->assertRedirect(route('peminjaman.index'));

        $this->assertEquals(5, $alat->fresh()->stok);
        $this->assertEquals('dikembalikan', $transaksi->fresh()->status);
        $this->assertNotNull($transaksi->fresh()->tanggal_kembali);
    }

    public function test_otorisasi_kepemilikan_data_dan_hapus_mengembalikan_stok(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);
        $anggota1 = User::factory()->create(['peran' => 'anggota']);
        $anggota2 = User::factory()->create(['peran' => 'anggota']);

        $alat = Peralatan::create([
            'kode_alat' => 'LAB-030',
            'nama_alat' => 'Power Supply',
            'kategori' => 'Elektronika',
            'stok' => 4,
            'kondisi' => 'baik',
        ]);

        // Anggota 1 pinjam 2 unit -> stok jadi 2
        $this->actingAs($anggota1)->post(route('peminjaman.store'), [
            'peralatan_id' => $alat->id,
            'jumlah' => 2,
            'tanggal_pinjam' => '2026-12-14',
        ]);

        $transaksi = TransaksiPeminjaman::firstOrFail();

        // Anggota 2 tidak bisa edit, kembalikan, atau hapus transaksi milik Anggota 1
        $this->actingAs($anggota2)->get(route('peminjaman.edit', $transaksi))->assertForbidden();
        $this->actingAs($anggota2)->patch(route('peminjaman.kembalikan', $transaksi))->assertForbidden();
        $this->actingAs($anggota2)->delete(route('peminjaman.destroy', $transaksi))->assertForbidden();

        // Admin bisa menghapus transaksi aktif -> stok kembali ke 4
        $this->actingAs($admin)->delete(route('peminjaman.destroy', $transaksi))
            ->assertRedirect(route('peminjaman.index'));

        $this->assertEquals(4, $alat->fresh()->stok);
    }

    public function test_laporan_pdf_dapat_diakses(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);
        $anggota = User::factory()->create(['peran' => 'anggota']);

        $this->actingAs($admin)
            ->get(route('peminjaman.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($anggota)
            ->get(route('peminjaman.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
