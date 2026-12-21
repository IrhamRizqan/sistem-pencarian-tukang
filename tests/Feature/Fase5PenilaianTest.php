<?php

namespace Tests\Feature;

use App\Models\Konsumen;
use App\Models\Penilaian;
use App\Models\Pesanan;
use App\Models\Tukang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Fase5PenilaianTest extends TestCase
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
            'rata_rata_rating' => null,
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

    public function test_konsumen_dapat_memberi_ulasan_pesanan_selesai_dan_rating_dihitung_ulang(): void
    {
        $tukang = $this->buatTukang('tukang_rating', '081211110001');
        $konsumen1 = $this->buatKonsumen('konsumen_1');
        $konsumen2 = $this->buatKonsumen('konsumen_2');

        $pesanan1 = Pesanan::create([
            'tukang_id' => $tukang->id,
            'konsumen_id' => $konsumen1->id,
            'deskripsi' => 'Pemasangan lampu taman.',
            'status' => Pesanan::STATUS_SELESAI,
        ]);

        $pesanan2 = Pesanan::create([
            'tukang_id' => $tukang->id,
            'konsumen_id' => $konsumen2->id,
            'deskripsi' => 'Perbaikan stop kontak.',
            'status' => Pesanan::STATUS_SELESAI,
        ]);

        $this->actingAs($konsumen1, 'konsumen');
        $this->post(route('penilaian.store', $pesanan1), [
            'skor_bintang' => 5,
            'komentar' => 'Sangat rapi dan tepat waktu.',
        ])->assertSessionHasNoErrors();

        $this->assertSame('5.00', $tukang->fresh()->rata_rata_rating);

        $this->actingAs($konsumen2, 'konsumen');
        $this->post(route('penilaian.store', $pesanan2), [
            'skor_bintang' => 4,
            'komentar' => '',
        ])->assertSessionHasNoErrors();

        $this->assertSame('4.50', $tukang->fresh()->rata_rata_rating);
        $this->assertSame(2, Penilaian::where('tukang_id', $tukang->id)->count());
    }

    public function test_ulasan_ditolak_jika_pesanan_belum_selesai(): void
    {
        $tukang = $this->buatTukang('tukang_belum', '081211110002');
        $konsumen = $this->buatKonsumen('konsumen_belum');

        foreach ([Pesanan::STATUS_MENUNGGU, Pesanan::STATUS_DITERIMA, Pesanan::STATUS_DITOLAK] as $status) {
            $pesanan = Pesanan::create([
                'tukang_id' => $tukang->id,
                'konsumen_id' => $konsumen->id,
                'deskripsi' => 'Pekerjaan status ' . $status,
                'status' => $status,
            ]);

            $this->actingAs($konsumen, 'konsumen');
            $this->from(route('pesanan.index'))
                ->post(route('penilaian.store', $pesanan), [
                    'skor_bintang' => 5,
                    'komentar' => 'Coba ulas',
                ])
                ->assertSessionHasErrors('penilaian');
        }

        $this->assertSame(0, Penilaian::count());
        $this->assertNull($tukang->fresh()->rata_rata_rating);
    }

    public function test_maksimal_satu_ulasan_per_pesanan(): void
    {
        $tukang = $this->buatTukang('tukang_ganda', '081211110003');
        $konsumen = $this->buatKonsumen('konsumen_ganda');

        $pesanan = Pesanan::create([
            'tukang_id' => $tukang->id,
            'konsumen_id' => $konsumen->id,
            'deskripsi' => 'Pekerjaan selesai satu kali.',
            'status' => Pesanan::STATUS_SELESAI,
        ]);

        $this->actingAs($konsumen, 'konsumen');

        $this->post(route('penilaian.store', $pesanan), [
            'skor_bintang' => 5,
            'komentar' => 'Ulasan pertama.',
        ])->assertSessionHasNoErrors();

        $this->from(route('pesanan.index'))
            ->post(route('penilaian.store', $pesanan), [
                'skor_bintang' => 1,
                'komentar' => 'Ulasan kedua yang harus ditolak.',
            ])
            ->assertSessionHasErrors('penilaian');

        $this->assertSame(1, Penilaian::where('pesanan_id', $pesanan->id)->count());
        $this->assertSame('5.00', $tukang->fresh()->rata_rata_rating);
    }

    public function test_konsumen_lain_tidak_dapat_mengulas_pesanan_orang_lain(): void
    {
        $tukang = $this->buatTukang('tukang_privasi', '081211110004');
        $pemilik = $this->buatKonsumen('pemilik_pesanan');
        $orangLain = $this->buatKonsumen('orang_lain');

        $pesanan = Pesanan::create([
            'tukang_id' => $tukang->id,
            'konsumen_id' => $pemilik->id,
            'deskripsi' => 'Pekerjaan milik konsumen A.',
            'status' => Pesanan::STATUS_SELESAI,
        ]);

        $this->actingAs($orangLain, 'konsumen');
        $this->post(route('penilaian.store', $pesanan), [
            'skor_bintang' => 1,
        ])->assertForbidden();

        $this->assertSame(0, Penilaian::count());
    }

    public function test_skor_bintang_harus_antara_1_sampai_5(): void
    {
        $tukang = $this->buatTukang('tukang_bintang', '081211110005');
        $konsumen = $this->buatKonsumen('konsumen_bintang');

        $pesanan = Pesanan::create([
            'tukang_id' => $tukang->id,
            'konsumen_id' => $konsumen->id,
            'deskripsi' => 'Pekerjaan uji validasi bintang.',
            'status' => Pesanan::STATUS_SELESAI,
        ]);

        $this->actingAs($konsumen, 'konsumen');

        $this->from(route('pesanan.index'))
            ->post(route('penilaian.store', $pesanan), ['skor_bintang' => 0])
            ->assertSessionHasErrors('skor_bintang');

        $this->from(route('pesanan.index'))
            ->post(route('penilaian.store', $pesanan), ['skor_bintang' => 6])
            ->assertSessionHasErrors('skor_bintang');
    }
}
