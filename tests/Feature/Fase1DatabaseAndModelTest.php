<?php

namespace Tests\Feature;

use App\Models\Konsumen;
use App\Models\Penilaian;
use App\Models\Pesanan;
use App\Models\Tukang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Fase1DatabaseAndModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_mengisi_20_tukang_dan_data_dummy_lainnya(): void
    {
        $this->seed();

        $this->assertSame(20, Tukang::count());
        $this->assertSame(5, Konsumen::count());
        $this->assertSame(8, Pesanan::count());
        $this->assertSame(4, Penilaian::count());
    }

    public function test_relasi_eloquent_dan_rating_bekerja_dengan_benar(): void
    {
        $this->seed();

        $budi = Tukang::where('username', 'budi_listrik')->firstOrFail();
        $this->assertSame('4.50', $budi->rata_rata_rating);
        $this->assertCount(3, $budi->pesanan);
        $this->assertCount(2, $budi->penilaian);

        $tukangTanpaUlasan = Tukang::where('username', 'wahyu_ac')->firstOrFail();
        $this->assertNull($tukangTanpaUlasan->rata_rata_rating);

        $rina = Konsumen::where('username', 'rina_konsumen')->firstOrFail();
        $this->assertCount(3, $rina->pesanan);
        $this->assertCount(2, $rina->penilaian);

        $penilaian = Penilaian::firstOrFail();
        $this->assertInstanceOf(Pesanan::class, $penilaian->pesanan);
        $this->assertInstanceOf(Tukang::class, $penilaian->tukang);
        $this->assertInstanceOf(Konsumen::class, $penilaian->konsumen);
        $this->assertSame($penilaian->id, $penilaian->pesanan->penilaian->id);
    }

    public function test_password_ter_hash_dan_guard_tukang_serta_konsumen_terkonfigurasi(): void
    {
        $this->seed();

        $tukang = Tukang::where('username', 'budi_listrik')->firstOrFail();
        $konsumen = Konsumen::where('username', 'rina_konsumen')->firstOrFail();

        $this->assertTrue(Hash::check('password', $tukang->password));
        $this->assertTrue(Hash::check('password', $konsumen->password));

        $this->assertTrue(Auth::guard('tukang')->attempt([
            'username' => 'budi_listrik',
            'password' => 'password',
        ]));
        $this->assertAuthenticated('tukang');

        $this->assertTrue(Auth::guard('konsumen')->attempt([
            'username' => 'rina_konsumen',
            'password' => 'password',
        ]));
        $this->assertAuthenticated('konsumen');
    }
}
