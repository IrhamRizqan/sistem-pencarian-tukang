<?php

namespace App\Http\Controllers;

use App\Http\Requests\PencarianTukangRequest;
use App\Models\Pesanan;
use App\Models\Tukang;
use App\Support\PilihanTukang;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TukangPublikController extends Controller
{
    public function index(PencarianTukangRequest $request): View
    {
        $filter = $request->validated();

        $query = Tukang::query()->withCount('penilaian');

        if (! empty($filter['q'])) {
            $kataKunci = '%' . mb_strtolower(trim($filter['q'])) . '%';
            $query->where(function ($subQuery) use ($kataKunci) {
                $subQuery->whereRaw('LOWER(nama) LIKE ?', [$kataKunci])
                    ->orWhereRaw('LOWER(spesialisasi) LIKE ?', [$kataKunci]);
            });
        }

        if (! empty($filter['spesialisasi'])) {
            $query->where('spesialisasi', $filter['spesialisasi']);
        }

        if (! empty($filter['kota_kecamatan'])) {
            $query->where('kota_kecamatan', $filter['kota_kecamatan']);
        }

        if (isset($filter['harga_min']) && $filter['harga_min'] !== '') {
            $query->where('harga_max', '>=', (int) $filter['harga_min']);
        }

        if (isset($filter['harga_max']) && $filter['harga_max'] !== '') {
            $query->where('harga_min', '<=', (int) $filter['harga_max']);
        }

        if (isset($filter['rating_min']) && $filter['rating_min'] !== '') {
            $query->whereNotNull('rata_rata_rating')
                ->where('rata_rata_rating', '>=', (float) $filter['rating_min']);
        }

        $daftarTukang = $query
            ->orderByDesc('rata_rata_rating')
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        $opsiSpesialisasi = collect(PilihanTukang::spesialisasi())
            ->merge(Tukang::query()->distinct()->pluck('spesialisasi'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $opsiKotaKecamatan = collect(PilihanTukang::kotaKecamatan())
            ->merge(Tukang::query()->distinct()->pluck('kota_kecamatan'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('beranda', [
            'daftarTukang' => $daftarTukang,
            'opsiSpesialisasi' => $opsiSpesialisasi,
            'opsiKotaKecamatan' => $opsiKotaKecamatan,
            'filter' => $filter,
        ]);
    }

    public function show(Tukang $tukang): View
    {
        $tukang->load([
            'penilaian' => fn ($query) => $query->with('konsumen:id,nama')->latest(),
        ]);

        $pesananBelumDiulas = null;
        if (auth('konsumen')->check()) {
            $pesananBelumDiulas = Pesanan::query()
                ->where('tukang_id', $tukang->id)
                ->where('konsumen_id', auth('konsumen')->id())
                ->where('status', Pesanan::STATUS_SELESAI)
                ->doesntHave('penilaian')
                ->latest()
                ->first();
        }

        return view('tukang.show', [
            'tukang' => $tukang,
            'pesananBelumDiulas' => $pesananBelumDiulas,
        ]);
    }

    public function arahkanPenilaian(Tukang $tukang): RedirectResponse
    {
        return redirect()->to(route('tukang.show', $tukang).'#ulasan');
    }
}
