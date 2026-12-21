<?php

namespace Tests\Feature;

use App\Models\Konsumen;
use App\Models\Tukang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Fase3PencarianDanDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_menampilkan_12_tukang_per_halaman_tanpa_login(): void
    {
        $this->seed();

        $halaman1 = $this->get('/');
        $halaman1->assertOk();
        $halaman1->assertSeeInOrder(['Menampilkan', '12', 'dari', '20', 'tukang']);

        $halaman2 = $this->get('/?page=2');
        $halaman2->assertOk();
        $halaman2->assertSeeInOrder(['Menampilkan', '8', 'dari', '20', 'tukang']);
    }

    public function test_pencarian_kata_kunci_spesialisasi_dan_lokasi_bekerja(): void
    {
        $this->seed();

        $this->get('/?q=Budi')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Agus Salim');

        $this->get('/?q=Listrik')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Andi Prasetyo')
            ->assertDontSee('Agus Salim');

        $this->get('/?spesialisasi=' . urlencode('Servis AC') . '&kota_kecamatan=' . urlencode('Kec. Klojen, Kota Malang'))
            ->assertOk()
            ->assertSee('Bayu Pratama')
            ->assertDontSee('Wahyu Hidayat');
    }

    public function test_filter_rentang_harga_beririsan_termasuk_format_bertitik(): void
    {
        $this->seed();

        // Bayu Pratama: 65.000 - 200.000 (beririsan dengan 180.000 - 220.000)
        // Eko Nugroho: 250.000 - 850.000 (tidak beririsan dengan 180.000 - 220.000)
        $response = $this->get('/?harga_min=180.000&harga_max=220.000');
        $response->assertOk()
            ->assertSee('Bayu Pratama')
            ->assertDontSee('Eko Nugroho');
    }

    public function test_filter_rating_minimum_bekerja_dan_menyembunyikan_tanpa_rating(): void
    {
        $this->seed();

        // Budi Santoso memiliki rating 4.50, Slamet Riyadi 4.00, Wahyu Hidayat null
        $response = $this->get('/?rating_min=4.5');
        $response->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Slamet Riyadi')
            ->assertDontSee('Wahyu Hidayat');
    }

    public function test_filter_tetap_terbawa_saat_pindah_halaman(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            Tukang::create([
                'username' => "tukang_paginasi_{$i}",
                'password' => 'password',
                'nama' => "Tukang Listrik {$i}",
                'spesialisasi' => 'Listrik',
                'pengalaman_tahun' => 3,
                'harga_min' => 100000,
                'harga_max' => 200000,
                'alamat' => 'Jl. Contoh',
                'kota_kecamatan' => 'Kec. Klojen, Kota Malang',
                'kontak' => '08990000' . str_pad((string) $i, 4, '0', STR_PAD_LEFT),
            ]);
        }

        $response = $this->get('/?spesialisasi=Listrik');
        $response->assertOk();
        $response->assertSee('spesialisasi=Listrik');
        $response->assertSee('page=2');
    }

    public function test_hasil_kosong_menampilkan_pesan_dan_saran_ubah_filter(): void
    {
        $this->seed();

        $response = $this->get('/?q=TukangYangTidakAdaSamaSekali');
        $response->assertOk()
            ->assertSee('Tukang sesuai kriteria tidak ditemukan')
            ->assertSee('Reset Filter Pencarian');
    }

    public function test_detail_tukang_menampilkan_profil_rating_dan_ulasan(): void
    {
        $this->seed();

        $budi = Tukang::where('username', 'budi_listrik')->firstOrFail();
        $this->get(route('tukang.show', $budi))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Listrik')
            ->assertSee('8 Tahun')
            ->assertSee('Rp 100.000')
            ->assertSee('081234560001')
            ->assertSee('4.5')
            ->assertSee('Kerjanya cepat, rapi, dan dijelaskan penyebab korsletingnya.');

        $wahyu = Tukang::where('username', 'wahyu_ac')->firstOrFail();
        $this->get(route('tukang.show', $wahyu))
            ->assertOk()
            ->assertSee('Belum ada rating')
            ->assertSee('Belum ada ulasan untuk tukang ini.');
    }

    public function test_pengunjung_menekan_beri_penilaian_diarahkan_login_lalu_kembali_ke_halaman_tukang(): void
    {
        $this->seed();

        $budi = Tukang::where('username', 'budi_listrik')->firstOrFail();
        $konsumen = Konsumen::where('username', 'rina_konsumen')->firstOrFail();

        $this->get(route('tukang.ulasan.redirect', $budi))
            ->assertRedirect(route('login'));

        $this->post('/login', [
            'peran' => 'konsumen',
            'username' => $konsumen->username,
            'password' => 'password',
        ])->assertRedirect(route('tukang.ulasan.redirect', $budi));

        $this->get(route('tukang.ulasan.redirect', $budi))
            ->assertRedirect(route('tukang.show', $budi) . '#ulasan');
    }
}
