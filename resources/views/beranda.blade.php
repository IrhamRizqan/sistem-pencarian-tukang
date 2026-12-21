@extends('layouts.app')

@section('judul', 'Beranda - Sistem Pencarian Tukang')

@section('konten')
    @php
        $adaFilterAktif = collect(['q', 'spesialisasi', 'kota_kecamatan', 'harga_min', 'harga_max', 'rating_min'])
            ->contains(fn ($kunci) => filled($filter[$kunci] ?? null));
    @endphp

    <section class="bg-white border-b border-slate-200">
        <div class="mx-auto max-w-6xl px-4 py-7 sm:px-6 lg:px-8 sm:py-10">
            <div class="max-w-3xl">
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                    Temukan Tukang Terpercaya Sesuai Keahlian & Anggaran Anda
                </h1>
                <p class="mt-2 text-sm sm:text-base text-slate-600">
                    Cari berdasarkan nama, keahlian, lokasi kecamatan, kisaran tarif, serta rating ulasan konsumen.
                </p>
            </div>

            <form method="GET" action="{{ route('beranda') }}" class="mt-6 rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:p-5 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-5">
                        <label for="q" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Kata Kunci</label>
                        <input
                            id="q"
                            name="q"
                            type="text"
                            value="{{ $filter['q'] ?? '' }}"
                            placeholder="Nama tukang atau spesialisasi..."
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                        >
                    </div>

                    <div class="md:col-span-4">
                        <label for="spesialisasi" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Spesialisasi</label>
                        <select
                            id="spesialisasi"
                            name="spesialisasi"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                        >
                            <option value="">Semua Spesialisasi</option>
                            @foreach ($opsiSpesialisasi as $item)
                                <option value="{{ $item }}" {{ ($filter['spesialisasi'] ?? '') === $item ? 'selected' : '' }}>
                                    {{ $item }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label for="kota_kecamatan" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Kota / Kecamatan</label>
                        <select
                            id="kota_kecamatan"
                            name="kota_kecamatan"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                        >
                            <option value="">Semua Lokasi</option>
                            @foreach ($opsiKotaKecamatan as $lokasi)
                                <option value="{{ $lokasi }}" {{ ($filter['kota_kecamatan'] ?? '') === $lokasi ? 'selected' : '' }}>
                                    {{ $lokasi }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-3 items-end">
                    <div class="md:col-span-3">
                        <label for="filter_harga_min" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Tarif Minimal (Rp)</label>
                        <input
                            id="filter_harga_min"
                            name="harga_min"
                            type="text"
                            inputmode="numeric"
                            value="{{ $filter['harga_min'] ?? '' }}"
                            placeholder="Contoh: 100.000"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                        >
                    </div>

                    <div class="md:col-span-3">
                        <label for="filter_harga_max" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Tarif Maksimal (Rp)</label>
                        <input
                            id="filter_harga_max"
                            name="harga_max"
                            type="text"
                            inputmode="numeric"
                            value="{{ $filter['harga_max'] ?? '' }}"
                            placeholder="Contoh: 500.000"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                        >
                    </div>

                    <div class="md:col-span-3">
                        <label for="rating_min" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Rating Minimum</label>
                        <select
                            id="rating_min"
                            name="rating_min"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                        >
                            <option value="">Semua Rating</option>
                            @foreach (['4.5' => '4.5+ Bintang', '4' => '4.0+ Bintang', '3' => '3.0+ Bintang', '2' => '2.0+ Bintang', '1' => '1.0+ Bintang'] as $nilai => $label)
                                <option value="{{ $nilai }}" {{ (string) ($filter['rating_min'] ?? '') === (string) $nilai ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3 flex gap-2">
                        <button type="submit" class="flex-1 min-h-11 inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                            Cari Tukang
                        </button>
                        @if ($adaFilterAktif)
                            <a href="{{ route('beranda') }}" class="min-h-11 inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-7 sm:py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
            <h2 class="text-lg font-bold text-slate-900">
                Daftar Tukang
            </h2>
            <p class="text-sm text-slate-600">
                Menampilkan <span class="font-semibold text-slate-900">{{ $daftarTukang->count() }}</span>
                dari <span class="font-semibold text-slate-900">{{ $daftarTukang->total() }}</span> tukang
            </p>
        </div>

        @if ($daftarTukang->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 sm:p-12 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-base font-bold text-slate-900">Tukang sesuai kriteria tidak ditemukan</h3>
                <p class="mt-1.5 text-sm text-slate-600 max-w-md mx-auto">
                    Coba ubah kata kunci, perluas rentang tarif, pilih lokasi lain, atau reset semua filter pencarian.
                </p>
                <div class="mt-5">
                    <a href="{{ route('beranda') }}" class="min-h-11 inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                        Reset Filter Pencarian
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($daftarTukang as $tukang)
                    <article class="min-w-0 flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 hover:border-indigo-300 transition">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">
                                        {{ $tukang->spesialisasi }}
                                    </span>
                                    <h3 class="mt-2 text-lg font-bold text-slate-900 break-words">
                                        <a href="{{ route('tukang.show', $tukang) }}" class="hover:text-indigo-600 transition">
                                            {{ $tukang->nama }}
                                        </a>
                                    </h3>
                                </div>

                                @if ($tukang->rata_rata_rating !== null)
                                    <div class="inline-flex items-center gap-1 rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 shrink-0">
                                        <svg class="h-3.5 w-3.5 text-amber-500 fill-amber-400" viewBox="0 0 20 20" aria-hidden="true">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <span>{{ number_format((float) $tukang->rata_rata_rating, 1) }}</span>
                                        <span class="text-amber-800/80 font-normal">({{ $tukang->penilaian_count }})</span>
                                    </div>
                                @else
                                    <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 shrink-0">
                                        Belum ada rating
                                    </span>
                                @endif
                            </div>

                            <dl class="mt-4 space-y-2 text-sm text-slate-600">
                                <div class="flex items-center gap-2 min-w-0">
                                    <svg class="h-4 w-4 text-slate-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    <span class="truncate">{{ $tukang->kota_kecamatan }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="h-4 w-4 text-slate-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                    <span>Pengalaman {{ $tukang->pengalaman_tahun }} tahun</span>
                                </div>
                            </dl>
                        </div>

                        <div class="mt-5 border-t border-slate-100 pt-4 flex flex-wrap items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs text-slate-500">Kisaran Tarif</p>
                                <p class="text-sm font-bold text-slate-900">
                                    Rp {{ number_format($tukang->harga_min, 0, ',', '.') }} – Rp {{ number_format($tukang->harga_max, 0, ',', '.') }}
                                </p>
                            </div>
                            <a href="{{ route('tukang.show', $tukang) }}" class="min-h-11 inline-flex items-center justify-center rounded-lg border border-indigo-600 px-3.5 py-2 text-xs font-semibold text-indigo-600 hover:bg-indigo-600 hover:text-white transition shrink-0">
                                Lihat Profil
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($daftarTukang->hasPages())
                <div class="mt-8">
                    {{ $daftarTukang->links('pagination.tailwind-id') }}
                </div>
            @endif
        @endif
    </section>
@endsection

@push('scripts')
<script>
    function formatRibuanFilter(nilai) {
        const angka = nilai.replace(/\D/g, '');
        if (!angka) return '';
        return angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    ['filter_harga_min', 'filter_harga_max'].forEach((id) => {
        const input = document.getElementById(id);
        if (!input) return;

        input.value = formatRibuanFilter(input.value);

        input.addEventListener('input', () => {
            const posisiKursor = input.selectionStart ?? input.value.length;
            const panjangSebelum = input.value.length;
            input.value = formatRibuanFilter(input.value);
            const selisih = input.value.length - panjangSebelum;
            const posisiBaru = Math.max(0, posisiKursor + selisih);
            input.setSelectionRange(posisiBaru, posisiBaru);
        });
    });
</script>
@endpush
