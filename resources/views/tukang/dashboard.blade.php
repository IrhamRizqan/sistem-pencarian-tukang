@extends('layouts.app')

@section('judul', 'Dashboard Tukang - Sistem Pencarian Tukang')

@section('konten')
    @php
        $gayaStatus = [
            'menunggu' => 'bg-amber-100 text-amber-800',
            'diterima' => 'bg-indigo-100 text-indigo-800',
            'ditolak' => 'bg-rose-100 text-rose-800',
            'selesai' => 'bg-emerald-100 text-emerald-800',
        ];
    @endphp

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                        Dashboard Tukang
                    </span>
                    <h1 class="mt-2 text-2xl font-bold text-slate-900">Halo, {{ $tukang->nama }}</h1>
                    <p class="mt-1 text-sm text-slate-600">
                        <span class="font-medium text-slate-800">{{ $tukang->spesialisasi }}</span> &bull;
                        {{ $tukang->kota_kecamatan }} &bull;
                        Tarif Rp {{ number_format($tukang->harga_min, 0, ',', '.') }} – Rp {{ number_format($tukang->harga_max, 0, ',', '.') }}
                    </p>
                </div>

                <a href="{{ route('tukang.profil.edit') }}" class="min-h-11 inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition self-start shrink-0">
                    Edit Profil
                </a>
            </div>
        </section>

        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-slate-900">Pesanan Masuk ({{ $daftarPesanan->count() }})</h2>
            </div>

            @if ($daftarPesanan->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 sm:p-12 text-center">
                    <h3 class="text-base font-bold text-slate-900">Belum ada pesanan masuk</h3>
                    <p class="mt-1 text-sm text-slate-600">Pesanan baru dari konsumen akan muncul di sini.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($daftarPesanan as $pesanan)
                        <article class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $gayaStatus[$pesanan->status] ?? 'bg-slate-100 text-slate-700' }}">
                                            {{ ucfirst($pesanan->status) }}
                                        </span>
                                        <time class="text-xs text-slate-500" datetime="{{ $pesanan->created_at?->toIso8601String() }}">
                                            {{ $pesanan->created_at?->translatedFormat('d M Y, H:i') }}
                                        </time>
                                    </div>
                                    <h3 class="mt-2 text-base font-bold text-slate-900">
                                        {{ $pesanan->konsumen?->nama ?? 'Konsumen' }}
                                    </h3>
                                    @if ($pesanan->konsumen?->no_telepon)
                                        <p class="text-xs text-slate-500">No. Telepon: {{ $pesanan->konsumen->no_telepon }}</p>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2.5">
                                    @if ($pesanan->status === \App\Models\Pesanan::STATUS_MENUNGGU)
                                        <form method="POST" action="{{ route('pesanan.status.update', $pesanan) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ \App\Models\Pesanan::STATUS_DITERIMA }}">
                                            <button type="submit" class="min-h-11 rounded-lg bg-orange-600 px-4 py-2 text-xs font-semibold text-white hover:bg-orange-700 transition">
                                                Terima
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('pesanan.status.update', $pesanan) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ \App\Models\Pesanan::STATUS_DITOLAK }}">
                                            <button type="submit" class="min-h-11 rounded-lg border border-rose-300 bg-white px-4 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50 transition">
                                                Tolak
                                            </button>
                                        </form>
                                    @elseif ($pesanan->status === \App\Models\Pesanan::STATUS_DITERIMA)
                                        <form method="POST" action="{{ route('pesanan.status.update', $pesanan) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ \App\Models\Pesanan::STATUS_SELESAI }}">
                                            <button type="submit" class="min-h-11 rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                                                Tandai Selesai
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-4 rounded-xl bg-slate-50 p-3.5 text-sm text-slate-700">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Deskripsi Pekerjaan</p>
                                <p>{{ $pesanan->deskripsi }}</p>
                            </div>

                            @if ($pesanan->penilaian)
                                <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50/70 p-3.5 text-sm">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold uppercase tracking-wide text-amber-800">Ulasan Konsumen</span>
                                        <span class="text-xs font-bold text-amber-700">{{ $pesanan->penilaian->skor_bintang }} / 5 ★</span>
                                    </div>
                                    @if ($pesanan->penilaian->komentar)
                                        <p class="mt-1 text-slate-700">{{ $pesanan->penilaian->komentar }}</p>
                                    @endif
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
