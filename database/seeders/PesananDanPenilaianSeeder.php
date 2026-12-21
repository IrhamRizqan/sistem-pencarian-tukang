<?php

namespace Database\Seeders;

use App\Models\Konsumen;
use App\Models\Penilaian;
use App\Models\Pesanan;
use App\Models\Tukang;
use Illuminate\Database\Seeder;

class PesananDanPenilaianSeeder extends Seeder
{
    public function run(): void
    {
        if (Pesanan::exists()) {
            return;
        }

        $budi = Tukang::where('username', 'budi_listrik')->first();
        $agus = Tukang::where('username', 'agus_ledeng')->first();
        $slamet = Tukang::where('username', 'slamet_bangunan')->first();
        $wahyu = Tukang::where('username', 'wahyu_ac')->first();
        $heri = Tukang::where('username', 'heri_cat')->first();

        $rina = Konsumen::where('username', 'rina_konsumen')->first();
        $dimas = Konsumen::where('username', 'dimas_konsumen')->first();
        $siti = Konsumen::where('username', 'siti_konsumen')->first();

        $daftarPesanan = [
            [
                'tukang' => $budi,
                'konsumen' => $rina,
                'deskripsi' => 'Perbaikan MCB listrik rumah yang sering turun saat AC dinyalakan.',
                'status' => Pesanan::STATUS_SELESAI,
                'ulasan' => [
                    'skor_bintang' => 5,
                    'komentar' => 'Kerjanya cepat, rapi, dan dijelaskan penyebab korsletingnya.',
                ],
            ],
            [
                'tukang' => $budi,
                'konsumen' => $dimas,
                'deskripsi' => 'Tambah 3 titik stop kontak di ruang kerja lantai 2.',
                'status' => Pesanan::STATUS_SELESAI,
                'ulasan' => [
                    'skor_bintang' => 4,
                    'komentar' => 'Hasil bagus dan sesuai estimasi harga.',
                ],
            ],
            [
                'tukang' => $agus,
                'konsumen' => $rina,
                'deskripsi' => 'Pipa wastafel dapur bocor dan perlu ganti kran.',
                'status' => Pesanan::STATUS_SELESAI,
                'ulasan' => [
                    'skor_bintang' => 5,
                    'komentar' => 'Datang tepat waktu, kebocoran langsung beres.',
                ],
            ],
            [
                'tukang' => $slamet,
                'konsumen' => $siti,
                'deskripsi' => 'Perbaikan keramik teras yang retak sekitar 4 meter persegi.',
                'status' => Pesanan::STATUS_SELESAI,
                'ulasan' => [
                    'skor_bintang' => 4,
                    'komentar' => null,
                ],
            ],
            [
                'tukang' => $wahyu,
                'konsumen' => $dimas,
                'deskripsi' => 'Cuci 2 unit AC kamar dan cek tekanan freon.',
                'status' => Pesanan::STATUS_SELESAI,
                'ulasan' => null,
            ],
            [
                'tukang' => $heri,
                'konsumen' => $siti,
                'deskripsi' => 'Pengecatan ulang ruang tamu ukuran 4x5 meter.',
                'status' => Pesanan::STATUS_DITERIMA,
                'ulasan' => null,
            ],
            [
                'tukang' => $budi,
                'konsumen' => $siti,
                'deskripsi' => 'Pemasangan lampu taman depan rumah.',
                'status' => Pesanan::STATUS_MENUNGGU,
                'ulasan' => null,
            ],
            [
                'tukang' => $wahyu,
                'konsumen' => $rina,
                'deskripsi' => 'Pindah posisi unit outdoor AC ruang keluarga.',
                'status' => Pesanan::STATUS_DITOLAK,
                'ulasan' => null,
            ],
        ];

        $tukangTerulasIds = [];

        foreach ($daftarPesanan as $item) {
            if (! $item['tukang'] || ! $item['konsumen']) {
                continue;
            }

            $pesanan = Pesanan::create([
                'tukang_id' => $item['tukang']->id,
                'konsumen_id' => $item['konsumen']->id,
                'deskripsi' => $item['deskripsi'],
                'status' => $item['status'],
            ]);

            if ($item['ulasan'] !== null) {
                Penilaian::create([
                    'pesanan_id' => $pesanan->id,
                    'tukang_id' => $item['tukang']->id,
                    'konsumen_id' => $item['konsumen']->id,
                    'skor_bintang' => $item['ulasan']['skor_bintang'],
                    'komentar' => $item['ulasan']['komentar'],
                ]);

                $tukangTerulasIds[$item['tukang']->id] = true;
            }
        }

        foreach (array_keys($tukangTerulasIds) as $tukangId) {
            $rataRata = Penilaian::where('tukang_id', $tukangId)->avg('skor_bintang');
            Tukang::where('id', $tukangId)->update([
                'rata_rata_rating' => $rataRata !== null ? round((float) $rataRata, 2) : null,
            ]);
        }
    }
}
