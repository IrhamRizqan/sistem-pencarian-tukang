@extends('layouts.app')

@section('judul', $tukang->nama . ' - Profil Tukang')

@section('konten')
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
        <div>
            <a href="{{ route('beranda') }}" class="inline-flex min-h-11 items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-orange-600 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Pencarian Tukang
            </a>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-8 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center rounded-md bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                        {{ $tukang->spesialisasi }}
                    </span>
                    <h1 class="mt-2.5 text-2xl sm:text-3xl font-bold text-slate-900">{{ $tukang->nama }}</h1>
                    <p class="mt-1 text-sm text-slate-600">{{ $tukang->kota_kecamatan }}</p>
                </div>

                <div class="flex items-center gap-2 self-start">
                    @if ($tukang->rata_rata_rating !== null)
                        <div class="inline-flex items-center gap-1.5 rounded-xl bg-amber-50 border border-amber-200 px-3.5 py-2">
                            <svg class="h-5 w-5 text-amber-500 fill-amber-400" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            <span class="text-base font-bold text-amber-900">{{ number_format((float) $tukang->rata_rata_rating, 1) }}</span>
                            <span class="text-xs text-amber-700">/ 5 ({{ $tukang->penilaian->count() }} ulasan)</span>
                        </div>
                    @else
                        <span class="inline-flex items-center rounded-xl bg-slate-100 px-3.5 py-2 text-sm font-medium text-slate-600">
                            Belum ada rating
                        </span>
                    @endif
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-slate-100 pt-6">
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kisaran Tarif</p>
                    <p class="mt-1 text-base font-bold text-slate-900">
                        Rp {{ number_format($tukang->harga_min, 0, ',', '.') }} – Rp {{ number_format($tukang->harga_max, 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pengalaman Kerja</p>
                    <p class="mt-1 text-base font-bold text-slate-900">{{ $tukang->pengalaman_tahun }} Tahun</p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nomor HP / WhatsApp</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $tukang->kontak }}</p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Alamat Lengkap</p>
                    <p class="mt-1 text-sm text-slate-800">{{ $tukang->alamat }}, {{ $tukang->kota_kecamatan }}</p>
                </div>
            </div>

            <div class="mt-6 flex flex-col sm:flex-row gap-3">
                @if (auth('konsumen')->check())
                    <a href="#form-pesanan" class="min-h-11 inline-flex items-center justify-center rounded-lg bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-700 transition">
                        Buat Pesanan
                    </a>
                    <a href="#ulasan" class="min-h-11 inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                        Beri Penilaian
                    </a>
                @elseif (! auth('tukang')->check())
                    <a href="{{ route('login') }}" class="min-h-11 inline-flex items-center justify-center rounded-lg bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-700 transition">
                        Masuk untuk Memesan
                    </a>
                    <a href="{{ route('tukang.ulasan.redirect', $tukang) }}" class="min-h-11 inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                        Beri Penilaian
                    </a>
                @endif
            </div>
        </section>

        @if (auth('konsumen')->check())
            <section id="form-pesanan" class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-8 shadow-xs">
                <h2 class="text-lg font-bold text-slate-900">Buat Pesanan Jasa</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Jelaskan kebutuhan pekerjaan Anda agar {{ $tukang->nama }} dapat meninjau pesanan.
                </p>

                <form method="POST" action="{{ route('pesanan.store', $tukang) }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi Pekerjaan <span class="text-rose-600">*</span></label>
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="3"
                            required
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-600/20"
                            placeholder="Contoh: Perlu perbaikan instalasi stop kontak ruang tamu dan cek MCB..."
                        >{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="w-full sm:w-auto min-h-11 rounded-lg bg-orange-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-orange-700 transition cursor-pointer">
                            Kirim Pesanan
                        </button>
                    </div>
                </form>
            </section>
        @endif

        <section id="ulasan" class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-8 shadow-xs">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-slate-900">
                    Ulasan Konsumen ({{ $tukang->penilaian->count() }})
                </h2>
            </div>

            @if ($pesananBelumDiulas)
                <form method="POST" action="{{ route('penilaian.store', $pesananBelumDiulas) }}" class="mt-5 rounded-xl border border-orange-200 bg-orange-50/50 p-4 sm:p-5 space-y-3">
                    @csrf
                    <p class="text-sm font-bold text-slate-900">Beri Penilaian untuk Pesanan Selesai Anda</p>
                    <p class="text-xs text-slate-600">Pesanan: "{{ \Illuminate\Support\Str::limit($pesananBelumDiulas->deskripsi, 80) }}"</p>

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
                        <label for="komentar_profil" class="block text-xs font-medium text-slate-700">Komentar <span class="text-slate-400">(opsional)</span></label>
                        <textarea
                            id="komentar_profil"
                            name="komentar"
                            rows="2"
                            class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-600/20"
                            placeholder="Tulis ulasan Anda (opsional)..."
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
            @elseif (auth('konsumen')->check())
                <p class="mt-3 text-xs text-slate-500">
                    Ulasan dapat diberikan setelah Anda memiliki pesanan berstatus selesai pada halaman <a href="{{ route('pesanan.index') }}" class="text-orange-600 hover:underline">Pesanan Saya</a>.
                </p>
            @endif

            @if ($tukang->penilaian->isEmpty())
                <p class="mt-4 text-sm text-slate-600">
                    Belum ada ulasan untuk tukang ini.
                </p>
            @else
                <div class="mt-5 divide-y divide-slate-100">
                    @foreach ($tukang->penilaian as $ulasan)
                        <article class="py-4 first:pt-0 last:pb-0">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                <div class="flex items-center gap-2.5">
                                    <span class="font-semibold text-sm text-slate-900">
                                        {{ $ulasan->konsumen?->nama ?? 'Konsumen' }}
                                    </span>
                                    <span class="inline-flex items-center gap-0.5 text-amber-500" aria-label="{{ $ulasan->skor_bintang }} dari 5 bintang">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="h-4 w-4 {{ $i <= $ulasan->skor_bintang ? 'fill-amber-400 text-amber-400' : 'fill-slate-200 text-slate-200' }}" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        @endfor
                                    </span>
                                </div>
                                <time class="text-xs text-slate-500" datetime="{{ $ulasan->created_at?->toIso8601String() }}">
                                    {{ $ulasan->created_at?->translatedFormat('d M Y') }}
                                </time>
                            </div>

                            @if ($ulasan->komentar)
                                <p class="mt-2 text-sm text-slate-700 leading-relaxed">{{ $ulasan->komentar }}</p>
                            @else
                                <p class="mt-2 text-xs italic text-slate-400">Tidak ada komentar tertulis.</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
