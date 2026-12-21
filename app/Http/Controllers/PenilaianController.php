<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePenilaianRequest;
use App\Models\Penilaian;
use App\Models\Pesanan;
use App\Models\Tukang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    public function store(StorePenilaianRequest $request, Pesanan $pesanan): RedirectResponse
    {
        if ($pesanan->status !== Pesanan::STATUS_SELESAI) {
            return back()
                ->withErrors(['penilaian' => 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.'])
                ->with('error', 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.');
        }

        if ($pesanan->penilaian()->exists()) {
            return back()
                ->withErrors(['penilaian' => 'Pesanan ini sudah pernah diberi ulasan.'])
                ->with('error', 'Pesanan ini sudah pernah diberi ulasan.');
        }

        DB::transaction(function () use ($request, $pesanan) {
            Penilaian::create([
                'pesanan_id' => $pesanan->id,
                'tukang_id' => $pesanan->tukang_id,
                'konsumen_id' => $pesanan->konsumen_id,
                'skor_bintang' => (int) $request->input('skor_bintang'),
                'komentar' => $request->filled('komentar') ? trim((string) $request->input('komentar')) : null,
            ]);

            $rataRata = Penilaian::query()
                ->where('tukang_id', $pesanan->tukang_id)
                ->avg('skor_bintang');

            Tukang::query()
                ->where('id', $pesanan->tukang_id)
                ->update([
                    'rata_rata_rating' => $rataRata !== null ? round((float) $rataRata, 2) : null,
                ]);
        });

        return back()->with('sukses', 'Terima kasih! Ulasan dan rating berhasil disimpan.');
    }
}
