<?php

namespace Database\Seeders;

use App\Models\Konsumen;
use Illuminate\Database\Seeder;

class KonsumenSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKonsumen = [
            [
                'username' => 'rina_konsumen',
                'nama' => 'Rina Kartika',
                'email' => 'rina.kartika@example.com',
                'no_telepon' => '085611110001',
            ],
            [
                'username' => 'dimas_konsumen',
                'nama' => 'Dimas Saputra',
                'email' => 'dimas.saputra@example.com',
                'no_telepon' => '085611110002',
            ],
            [
                'username' => 'siti_konsumen',
                'nama' => 'Siti Aminah',
                'email' => 'siti.aminah@example.com',
                'no_telepon' => null,
            ],
            [
                'username' => 'bagus_konsumen',
                'nama' => 'Bagus Pratama',
                'email' => 'bagus.pratama@example.com',
                'no_telepon' => '085611110004',
            ],
            [
                'username' => 'dewi_konsumen',
                'nama' => 'Dewi Lestari',
                'email' => 'dewi.lestari@example.com',
                'no_telepon' => '085611110005',
            ],
        ];

        foreach ($daftarKonsumen as $data) {
            Konsumen::firstOrCreate(
                ['username' => $data['username']],
                array_merge($data, [
                    'password' => 'password',
                ])
            );
        }
    }
}
