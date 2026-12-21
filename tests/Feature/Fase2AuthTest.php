<?php

namespace Tests\Feature;

use App\Models\Konsumen;
use App\Models\Tukang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Fase2AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dan_registrasi_dapat_diakses_tamu(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke Akun');
        $this->get('/daftar/konsumen')->assertOk()->assertSee('Batal');
        $this->get('/daftar/tukang')->assertOk()->assertSee('Batal');
    }

    public function test_registrasi_konsumen_berhasil_dan_langsung_login(): void
    {
        $response = $this->post('/daftar/konsumen', [
            'nama' => 'Andini Putri',
            'username' => 'andini_putri',
            'email' => 'andini@example.com',
            'no_telepon' => '081299998888',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated('konsumen');
        $this->assertGuest('tukang');

        $konsumen = Konsumen::where('username', 'andini_putri')->firstOrFail();
        $this->assertSame('Andini Putri', $konsumen->nama);
        $this->assertTrue(Hash::check('rahasia123', $konsumen->password));
    }

    public function test_registrasi_konsumen_ditolak_jika_kolom_wajib_kosong_atau_username_ganda(): void
    {
        Konsumen::create([
            'username' => 'sudah_ada',
            'password' => 'password',
            'nama' => 'User Lama',
            'email' => 'lama@example.com',
        ]);

        $response = $this->from('/daftar/konsumen')->post('/daftar/konsumen', [
            'username' => 'sudah_ada',
            'nama' => '',
            'email' => '',
            'password' => '123',
            'password_confirmation' => '456',
        ]);

        $response->assertRedirect('/daftar/konsumen');
        $response->assertSessionHasErrors(['username', 'nama', 'email', 'password']);
        $this->assertGuest('konsumen');
    }

    public function test_registrasi_tukang_dengan_opsi_lainnya_menormalisasi_huruf_kapital_awal(): void
    {
        $response = $this->post('/daftar/tukang', [
            'nama' => 'Dedi Kurniawan',
            'username' => 'dedi_kanopi',
            'spesialisasi' => 'Lainnya',
            'spesialisasi_lainnya' => '  pasang   kanopi baja ringan ',
            'pengalaman_tahun' => 7,
            'harga_min' => '150.000',
            'harga_max' => '450.000',
            'alamat' => 'Jl. Merdeka No. 10',
            'kota_kecamatan' => 'Lainnya',
            'kota_kecamatan_lainnya' => 'kec. sukun, kota malang',
            'kontak' => '081344445555',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/dashboard/tukang');
        $this->assertAuthenticated('tukang');
        $this->assertGuest('konsumen');

        $tukang = Tukang::where('username', 'dedi_kanopi')->firstOrFail();
        $this->assertSame('Pasang Kanopi Baja Ringan', $tukang->spesialisasi);
        $this->assertSame('Kec. Sukun, Kota Malang', $tukang->kota_kecamatan);
        $this->assertSame(150000, $tukang->harga_min);
        $this->assertSame(450000, $tukang->harga_max);
    }

    public function test_registrasi_tukang_ditolak_jika_harga_max_kurang_dari_harga_min_atau_duplikat(): void
    {
        Tukang::create([
            'username' => 'tukang_lama',
            'password' => 'password',
            'nama' => 'Tukang Lama',
            'spesialisasi' => 'Listrik',
            'pengalaman_tahun' => 5,
            'harga_min' => 100000,
            'harga_max' => 200000,
            'alamat' => 'Jl. Melati No. 1',
            'kota_kecamatan' => 'Kec. Klojen, Kota Malang',
            'kontak' => '081200001111',
        ]);

        $response = $this->from('/daftar/tukang')->post('/daftar/tukang', [
            'nama' => 'Baru',
            'username' => 'tukang_lama',
            'spesialisasi' => 'Listrik',
            'pengalaman_tahun' => 2,
            'harga_min' => 300000,
            'harga_max' => 100000,
            'alamat' => 'Jl. Mawar',
            'kota_kecamatan' => 'Kec. Klojen, Kota Malang',
            'kontak' => '081200001111',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/daftar/tukang');
        $response->assertSessionHasErrors(['username', 'kontak', 'harga_max']);
        $this->assertGuest('tukang');
    }

    public function test_login_dan_logout_dua_guard_berfungsi_dengan_benar(): void
    {
        $konsumen = Konsumen::create([
            'username' => 'rina_test',
            'password' => 'rahasia123',
            'nama' => 'Rina Test',
            'email' => 'rina@example.com',
        ]);

        $tukang = Tukang::create([
            'username' => 'budi_test',
            'password' => 'rahasia123',
            'nama' => 'Budi Test',
            'spesialisasi' => 'Listrik',
            'pengalaman_tahun' => 5,
            'harga_min' => 100000,
            'harga_max' => 200000,
            'alamat' => 'Jl. Ijen',
            'kota_kecamatan' => 'Kec. Klojen, Kota Malang',
            'kontak' => '081233334444',
        ]);

        // Login konsumen
        $this->post('/login', [
            'peran' => 'konsumen',
            'username' => $konsumen->username,
            'password' => 'rahasia123',
        ])->assertRedirect('/');
        $this->assertAuthenticatedAs($konsumen, 'konsumen');
        $this->assertGuest('tukang');

        // Konsumen tidak boleh akses dashboard tukang
        $this->get('/dashboard/tukang')->assertRedirect('/login');

        // Logout
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest('konsumen');

        // Login tukang
        $this->post('/login', [
            'peran' => 'tukang',
            'username' => $tukang->username,
            'password' => 'rahasia123',
        ])->assertRedirect('/dashboard/tukang');
        $this->assertAuthenticatedAs($tukang, 'tukang');
        $this->assertGuest('konsumen');

        $this->get('/dashboard/tukang')->assertOk()->assertSee('Budi Test');
    }

    public function test_login_gagal_menampilkan_pesan_standar_dan_rate_limit_aktif(): void
    {
        Konsumen::create([
            'username' => 'user_limit',
            'password' => 'rahasia123',
            'nama' => 'User Limit',
            'email' => 'limit@example.com',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $response = $this->from('/login')->post('/login', [
                'peran' => 'konsumen',
                'username' => 'user_limit',
                'password' => 'salah_terus',
            ]);
            $response->assertSessionHasErrors([
                'username' => 'Username/Password salah',
            ]);
        }

        $terbatas = $this->from('/login')->post('/login', [
            'peran' => 'konsumen',
            'username' => 'user_limit',
            'password' => 'salah_terus',
        ]);
        $terbatas->assertSessionHasErrors('username');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            session('errors')->first('username')
        );
    }
}
