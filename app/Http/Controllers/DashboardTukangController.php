<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateStatusPesananRequest;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardTukangController extends Controller
{
    private const TRANSISI_DIIZINKAN = [
        Pesanan::STATUS_MENUNGGU => [
            Pesanan::STATUS_DITERIMA,
            Pesanan::STATUS_DITOLAK,
        ],
        Pesanan::STATUS_DITERIMA => [
            Pesanan::STATUS_SELESAI,
        ],
    ];

    public function index(): View
    {
        $tukang = auth('tukang')->user();

        $daftarPesanan = Pesanan::query()
            ->where('tukang_id', $tukang->id)
            ->with(['konsumen:id,nama,no_telepon', 'penilaian:id,pesanan_id,skor_bintang,komentar'])
            ->latest()
            ->get();

        return view('tukang.dashboard', [
            'tukang' => $tukang,
            'daftarPesanan' => $daftarPesanan,
        ]);
    }

    public function updateStatus(UpdateStatusPesananRequest $request, Pesanan $pesanan): RedirectResponse
    {
        $statusBaru = $request->string('status')->toString();
        $transisiValid = self::TRANSISI_DIIZINKAN[$pesanan->status] ?? [];

        if (! in_array($statusBaru, $transisiValid, true)) {
            return back()
                ->withErrors(['status' => 'Transisi status pesanan tidak diizinkan.'])
                ->with('error', 'Transisi status pesanan tidak diizinkan.');
        }

        $pesanan->update(['status' => $statusBaru]);

        $pesanSukses = match ($statusBaru) {
            Pesanan::STATUS_DITERIMA => 'Pesanan berhasil diterima.',
            Pesanan::STATUS_DITOLAK => 'Pesanan telah ditolak.',
            Pesanan::STATUS_SELESAI => 'Pesanan ditandai selesai.',
            default => 'Status pesanan diperbarui.',
        };

        return redirect()
            ->route('tukang.dashboard')
            ->with('sukses', $pesanSukses);
    }
}
