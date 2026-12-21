<?php

namespace App\Support;

use Illuminate\Support\Str;

class PilihanTukang
{
    public const OPSI_LAINNYA = 'Lainnya';

    /**
     * @return list<string>
     */
    public static function spesialisasi(): array
    {
        return [
            'Listrik',
            'Ledeng & Pipa',
            'Bangunan & Renovasi',
            'Cat Rumah',
            'Servis AC',
            'Kayu & Mebel',
            'Las & Besi',
            'Atap & Plafon',
        ];
    }

    /**
     * @return list<string>
     */
    public static function kotaKecamatan(): array
    {
        return [
            'Kec. Lowokwaru, Kota Malang',
            'Kec. Klojen, Kota Malang',
            'Kec. Blimbing, Kota Malang',
            'Kec. Gubeng, Kota Surabaya',
            'Kec. Wonokromo, Kota Surabaya',
            'Kec. Coblong, Kota Bandung',
            'Kec. Tebet, Jakarta Selatan',
            'Kec. Mampang Prapatan, Jakarta Selatan',
            'Kec. Depok, Kab. Sleman',
            'Kec. Semarang Tengah, Kota Semarang',
        ];
    }

    public static function normalisasiTeks(string $nilai): string
    {
        $dibersihkan = preg_replace('/\s+/', ' ', trim($nilai)) ?? trim($nilai);

        return Str::title(Str::lower($dibersihkan));
    }
}
