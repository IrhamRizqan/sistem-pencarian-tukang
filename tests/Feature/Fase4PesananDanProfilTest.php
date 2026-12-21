<?php

namespace Tests\Feature;

use App\Models\Konsumen;
use App\Models\Pesanan;
use App\Models\Tukang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Fase4PesananDanProfilTest extends TestCase
{
    use RefreshDatabase;

    private function buatTukang(string $username, string $kontak): Tukang
    {
        return Tukang::create([
            'username' => $username,
            'password' => 'password',
            'nama' => 'Tukang ' . $username,
            'spesialisasi' => 'Listrik',
            'pengalaman_tahun' => 5,
            'harga_min' => 100000,
            'harga_max' => 300000,
            'alamat' => 'Jl. Mawar No. 1',
            'kota_kecamatan' => 'Kec. Klojen, Kota Malang',
            'kontak' => $kontak,
        ]);
    }

    private function buatKonsumen(string $username): Konsumen
    {
        return Konsumen::create([
            'username' => $username,
            'password' => 'password',
            'nama' => 'Konsumen ' . $username,
            'email' => $username . '@example.com',
        ]);
    }

    public function test_konsumen_dapat_membuat_pesanan_dan_hanya_melihat_pesanan_miliknya(): void
    {
        $tukang = $this->buatTukang('tukang_a', '081200000001');
        $konsumenA = $this->buatKonsumen('konsumen_a');
        $konsumenB = $this->buatKonsumen('konsumen_b');

        Pesanan::create([
            'tukang_id' => $tukang->id,
            'konsumen_id' => $konsumenB->id,
            'deskripsi' => 'Pesanan milik konsumen B yang bersifat rahasia.',
            'status' => Pesanan::STATUS_MENUNGGU,
        ]);

        // Tamu diarahkan ke login
        $this->post(route('pesanan.store', $tukang), [
            'deskripsi' => 'Perbaikan saklar lampu kamar utama.',
        ])->assertRedirect(route('login'));

        $this->actingAs($konsumenA, 'konsumen');

        $this->post(route('pesanan.store', $tukang), [
            'deskripsi' => 'Perbaikan saklar lampu kamar utama.',
        ])->assertRedirect(route('pesanan.index'));

        $this->assertDatabaseHas('pesanan', [
            'tukang_id' => $tukang->id,
            'konsumen_id' => $konsumenA->id,
            'status' => Pesanan::STATUS_MENUNGGU,
        ]);

        $this->get(route('pesanan.index'))
            ->assertOk()
            ->assertSee('Perbaikan saklar lampu kamar utama.')
            ->assertDontSee('Pesanan milik konsumen B yang bersifat rahasia.');
    }

    public function test_transisi_status_pesanan_sesuai_aturan_bisnis(): void
    {
        $tukang = $this->buatTukang('tukang_status', '081200000002');
        $konsumen = $this->buatKonsumen('konsumen_status');

        $pesanan1 = Pesanan::create([
            'tukang_id' => $tukang->id,
            'konsumen_id' => $konsumen->id,
            'deskripsi' => 'Pekerjaan instalasi kabel baru.',
            'status' => Pesanan::STATUS_MENUNGGU,
        ]);

        $pesanan2 = Pesanan::create([
            'tukang_id' => $tukang->id,
            'konsumen_id' => $konsumen->id,
            'deskripsi' => 'Pekerjaan pasang lampu teras.',
            'status' => Pesanan::STATUS_MENUNGGU,
        ]);

        $this->actingAs($tukang, 'tukang');

        // Transisi tidak sah: menunggu -> selesai ditolak
        $this->from(route('tukang.dashboard'))
            ->patch(route('pesanan.status.update', $pesanan1), ['status' => Pesanan::STATUS_SELESAI])
            ->assertSessionHasErrors('status');
        $this->assertSame(Pesanan::STATUS_MENUNGGU, $pesanan1->fresh()->status);

        // menunggu -> diterima -> selesai (sah)
        $this->patch(route('pesanan.status.update', $pesanan1), ['status' => Pesanan::STATUS_DITERIMA])
            ->assertRedirect(route('tukang.dashboard'));
        $this->assertSame(Pesanan::STATUS_DITERIMA, $pesanan1->fresh()->status);

        $this->patch(route('pesanan.status.update', $pesanan1), ['status' => Pesanan::STATUS_SELESAI])
            ->assertRedirect(route('tukang.dashboard'));
        $this->assertSame(Pesanan::STATUS_SELESAI, $pesanan1->fresh()->status);

        // Transisi tidak sah: selesai -> diterima ditolak
        $this->from(route('tukang.dashboard'))
            ->patch(route('pesanan.status.update', $pesanan1), ['status' => Pesanan::STATUS_DITERIMA])
            ->assertSessionHasErrors('status');

        // menunggu -> ditolak (sah)
        $this->patch(route('pesanan.status.update', $pesanan2), ['status' => Pesanan::STATUS_DITOLAK])
            ->assertRedirect(route('tukang.dashboard'));
        $this->assertSame(Pesanan::STATUS_DITOLAK, $pesanan2->fresh()->status);

        // Transisi tidak sah: ditolak -> diterima ditolak
        $this->from(route('tukang.dashboard'))
            ->patch(route('pesanan.status.update', $pesanan2), ['status' => Pesanan::STATUS_DITERIMA])
            ->assertSessionHasErrors('status');
    }

    public function test_tukang_lain_tidak_dapat_mengubah_status_atau_melihat_pesanan_orang_lain(): void
    {
        $tukangPemilik = $this->buatTukang('tukang_pemilik', '081200000003');
        $tukangLain = $this->buatTukang('tukang_lain', '081200000004');
        $konsumen = $this->buatKonsumen('konsumen_privasi');

        $pesanan = Pesanan::create([
            'tukang_id' => $tukangPemilik->id,
            'konsumen_id' => $konsumen->id,
            'deskripsi' => 'Pesanan khusus tukang pemilik.',
            'status' => Pesanan::STATUS_MENUNGGU,
        ]);

        $this->actingAs($tukangLain, 'tukang');

        $this->get(route('tukang.dashboard'))
            ->assertOk()
            ->assertDontSee('Pesanan khusus tukang pemilik.');

        $this->patch(route('pesanan.status.update', $pesanan), [
            'status' => Pesanan::STATUS_DITERIMA,
        ])->assertForbidden();

        $this->assertSame(Pesanan::STATUS_MENUNGGU, $pesanan->fresh()->status);
    }

    public function test_tukang_dapat_mengedit_profil_termasuk_lainnya_dan_tarif_bertitik(): void
    {
        $tukang = $this->buatTukang('tukang_edit', '081200000005');
        $this->buatTukang('tukang_kompetitor', '081299990000');

        $this->actingAs($tukang, 'tukang');

        // Kontak milik tukang lain ditolak
        $this->from(route('tukang.profil.edit'))
            ->put(route('tukang.profil.update'), [
                'nama' => 'Nama Baru',
                'spesialisasi' => 'Listrik',
                'pengalaman_tahun' => 6,
                'harga_min' => '120.000',
                'harga_max' => '400.000',
                'alamat' => 'Jl. Baru No. 9',
                'kota_kecamatan' => 'Kec. Klojen, Kota Malang',
                'kontak' => '081299990000',
            ])
            ->assertSessionHasErrors('kontak');

        // Update valid dengan kontak sendiri, opsi Lainnya, dan password kosong
        $this->put(route('tukang.profil.update'), [
            'nama' => 'Tukang Edit Baru',
            'spesialisasi' => 'Lainnya',
            'spesialisasi_lainnya' => 'perbaikan atap rumah',
            'pengalaman_tahun' => 9,
            'harga_min' => '120.000',
            'harga_max' => '400.000',
            'alamat' => 'Jl. Baru No. 9',
            'kota_kecamatan' => 'Lainnya',
            'kota_kecamatan_lainnya' => 'kec. kedungkandang, kota malang',
            'kontak' => '081200000005',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('tukang.dashboard'));

        $tukangSegar = $tukang->fresh();
        $this->assertSame('Tukang Edit Baru', $tukangSegar->nama);
        $this->assertSame('Perbaikan Atap Rumah', $tukangSegar->spesialisasi);
        $this->assertSame('Kec. Kedungkandang, Kota Malang', $tukangSegar->kota_kecamatan);
        $this->assertSame(120000, $tukangSegar->harga_min);
        $this->assertSame(400000, $tukangSegar->harga_max);
        $this->assertTrue(Hash::check('password', $tukangSegar->password));
    }
}
