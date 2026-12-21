<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaian extends Model
{
    use HasFactory;

    protected $table = 'penilaian';

    protected $fillable = [
        'pesanan_id',
        'tukang_id',
        'konsumen_id',
        'skor_bintang',
        'komentar',
    ];

    protected function casts(): array
    {
        return [
            'skor_bintang' => 'integer',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function tukang(): BelongsTo
    {
        return $this->belongsTo(Tukang::class, 'tukang_id');
    }

    public function konsumen(): BelongsTo
    {
        return $this->belongsTo(Konsumen::class, 'konsumen_id');
    }
}
