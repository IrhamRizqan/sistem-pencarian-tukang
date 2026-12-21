<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DITERIMA = 'diterima';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_SELESAI = 'selesai';

    protected $table = 'pesanan';

    protected $fillable = [
        'tukang_id',
        'konsumen_id',
        'deskripsi',
        'status',
    ];

    public function tukang(): BelongsTo
    {
        return $this->belongsTo(Tukang::class, 'tukang_id');
    }

    public function konsumen(): BelongsTo
    {
        return $this->belongsTo(Konsumen::class, 'konsumen_id');
    }

    public function penilaian(): HasOne
    {
        return $this->hasOne(Penilaian::class, 'pesanan_id');
    }
}
