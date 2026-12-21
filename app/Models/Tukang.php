<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Tukang extends Authenticatable
{
    use HasFactory;

    protected $table = 'tukang';

    protected $fillable = [
        'username',
        'password',
        'nama',
        'spesialisasi',
        'pengalaman_tahun',
        'harga_min',
        'harga_max',
        'alamat',
        'kota_kecamatan',
        'kontak',
        'rata_rata_rating',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'pengalaman_tahun' => 'integer',
            'harga_min' => 'integer',
            'harga_max' => 'integer',
            'rata_rata_rating' => 'decimal:2',
        ];
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'tukang_id');
    }

    public function penilaian(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'tukang_id');
    }
}
