<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Konsumen extends Authenticatable
{
    use HasFactory;

    protected $table = 'konsumen';

    protected $fillable = [
        'username',
        'password',
        'nama',
        'email',
        'no_telepon',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'konsumen_id');
    }

    public function penilaian(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'konsumen_id');
    }
}
