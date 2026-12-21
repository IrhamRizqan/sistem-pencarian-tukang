@extends('layouts.app')

@section('judul', 'Pesanan Saya - Sistem Pencarian Tukang')

@section('konten')
    @php
        $gayaStatus = [
            'menunggu' => 'bg-amber-100 text-amber-800',
            'diterima' => 'bg-indigo-100 text-indigo-800',
            'ditolak' => 'bg-rose-100 text-rose-800',
            'selesai' => 'bg-emerald-100 text-emerald-800',
        ];
    @endphp

    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Pesanan Saya</h1>
                <p class="mt-1 text-sm text-slate-600">Pantau status pesanan jasa tukang yang telah Anda kirim.</p>
            </div>
            <a href="{{ route('beranda') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition self-start">
                Cari Tukang Lain
            </a>
        </div>

        @if ($daftarPesanan->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 sm:p-12 text-center">
                <h2 class="text-base font-bold text-slate-900">Belum ada pesanan</h2>
                <p class="mt-1.5 text-sm text-slate-600">Cari tukang yang sesuai kebutuhan Anda lalu kirim pesanan pertama Anda.</p>
                <div class="mt-5">
                    <a href="{{ route('beranda') }}" class="min-h-11 inline-flex items-center justify-center rounded-lg bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700 transition">
                        Cari Tukang Sekarang
                    </a>
                </div>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($daftarPesanan as $pesanan)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $gayaStatus[$pesanan->status] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ ucfirst($pesanan->status) }}
                                    </span>
                                    <time class="text-xs text-slate-500" datetime="{{ $pesanan->created_at?->toIso8601String() }}">
                                        {{ $pesanan->created_at?->translatedFormat('d M Y, H:i') }}
                                    </time>
                                </div>
                                <h2 class="mt-2 text-lg font-bold text-slate-900">
                                    <a href="{{ route('tukang.show', $pesanan->tukang_id) }}" class="hover:text-orange-600 transition">
                                        {{ $pesanan->tukang?->nama ?? 'Tukang' }}
                                    </a>
                                </h2>
                                <p class="text-xs text-slate-500">
                                    {{ $pesanan->tukang?->spesialisasi }} &bull; {{ $pesanan->tukang?->kota_kecamatan }} &bull; HP: {{ $pesanan->tukang?->kontak }}
                                </p>
                            </div>

                            <a href="{{ route('tukang.show', $pesanan->tukang_id) }}" class="min-h-11 inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition self-start shrink-0">
                                Lihat Profil Tukang
                            </a>
                        </div>

                        <div class="mt-4 rounded-xl bg-slate-50 p-3.5 text-sm text-slate-700">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Deskripsi Pekerjaan</p>
                            <p>{{ $pesanan->deskripsi }}</p>
                        </div>

                        @if ($pesanan->status === \App\Models\Pesanan::STATUS_SELESAI)
                            <div class="mt-4 border-t border-slate-100 pt-4">
                                @if ($pesanan->penilaian)
                                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-semibold uppercase tracking-wide text-emerald-800">Ulasan Anda</span>
                                            <span class="text-sm font-bold text-amber-600">{{ $pesanan->penilaian->skor_bintang }} / 5 Bintang</span>
                                        </div>
                                        @if ($pesanan->penilaian->komentar)
                                            <p class="mt-1.5 text-sm text-slate-700">{{ $pesanan->penilaian->komentar }}</p>
                                        @endif
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('penilaian.store', $pesanan) }}" class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 space-y-3">
                                        @csrf
                                        <p class="text-sm font-bold text-slate-900">Beri Penilaian untuk {{ $pesanan->tukang?->nama }}</p>

                                        <div>
                                            <span class="block text-xs font-medium text-slate-700 mb-1.5">Rating Bintang <span class="text-rose-600">*</span></span>
                                            <div class="flex flex-wrap gap-2">
                                                @for ($bintang = 1; $bintang <= 5; $bintang++)
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="skor_bintang" value="{{ $bintang }}" class="peer sr-only" required {{ old('skor_bintang') == $bintang ? 'checked' : '' }}>
                                                        <span class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition peer-checked:border-amber-500 peer-checked:bg-amber-50 peer-checked:text-amber-800">
                                                            {{ $bintang }} ★
                                                        </span>
                                                    </label>
                                                @endfor
                                            </div>
                                            @error('skor_bintang')
                                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="komentar_{{ $pesanan->id }}" class="block text-xs font-medium text-slate-700">Komentar <span class="text-slate-400">(opsional)</span></label>
                                            <textarea
                                                id="komentar_{{ $pesanan->id }}"
                                                name="komentar"
                                                rows="2"
                                                class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-600/20"
                                                placeholder="Bagikan pengalaman Anda menggunakan jasa tukang ini..."
                                            >{{ old('komentar') }}</textarea>
                                            @error('komentar')
                                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="flex justify-end">
                                            <button type="submit" class="min-h-11 rounded-lg bg-orange-600 px-4 py-2 text-xs font-semibold text-white hover:bg-orange-700 transition">
                                                Kirim Ulasan
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
