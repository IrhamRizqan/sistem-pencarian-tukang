<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePesananRequest;
use App\Models\Pesanan;
use App\Models\Tukang;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PesananKonsumenController extends Controller
{
    public function index(): View
    {
        $daftarPesanan = Pesanan::query()
            ->where('konsumen_id', auth('konsumen')->id())
            ->with(['tukang:id,nama,spesialisasi,kota_kecamatan,kontak', 'penilaian:id,pesanan_id,skor_bintang,komentar'])
            ->latest()
            ->get();

        return view('konsumen.pesanan', [
            'daftarPesanan' => $daftarPesanan,
        ]);
    }

    public function store(StorePesananRequest $request, Tukang $tukang): RedirectResponse
    {
        Pesanan::create([
            'tukang_id' => $tukang->id,
            'konsumen_id' => auth('konsumen')->id(),
            'deskripsi' => $request->string('deskripsi')->toString(),
            'status' => Pesanan::STATUS_MENUNGGU,
        ]);

        return redirect()
            ->route('pesanan.index')
            ->with('sukses', 'Pesanan berhasil dikirim ke ' . $tukang->nama . '.');
    }
}
