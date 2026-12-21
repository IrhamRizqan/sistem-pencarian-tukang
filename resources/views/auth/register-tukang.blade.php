@extends('layouts.app')

@section('judul', 'Daftar Tukang - Sistem Pencarian Tukang')

@section('konten')
    @php
        $spesialisasiLama = old('spesialisasi');
        $spesialisasiLainnyaTerpilih = $spesialisasiLama !== null && ! in_array($spesialisasiLama, $daftarSpesialisasi, true);
        $kotaLama = old('kota_kecamatan');
        $kotaLainnyaTerpilih = $kotaLama !== null && ! in_array($kotaLama, $daftarKotaKecamatan, true);
    @endphp

    <div class="mx-auto max-w-2xl px-4 py-10 sm:py-12">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
            <div>
                <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                    Akun Tukang
                </span>
                <h1 class="mt-2 text-2xl font-bold text-slate-900">Daftar sebagai Tukang</h1>
                <p class="mt-1 text-sm text-slate-600">Lengkapi profil keahlian Anda agar konsumen mudah menemukan jasa Anda.</p>
            </div>

            <form method="POST" action="{{ route('register.tukang.store') }}" class="mt-6 space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama" class="block text-sm font-medium text-slate-700">Nama Lengkap <span class="text-rose-600">*</span></label>
                        <input
                            id="nama"
                            name="nama"
                            type="text"
                            value="{{ old('nama') }}"
                            required
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                            placeholder="Contoh: Budi Santoso"
                        >
                        @error('nama')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-medium text-slate-700">Username <span class="text-rose-600">*</span></label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            value="{{ old('username') }}"
                            required
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                            placeholder="Contoh: budi_listrik"
                        >
                        @error('username')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="spesialisasi" class="block text-sm font-medium text-slate-700">Spesialisasi <span class="text-rose-600">*</span></label>
                        <select
                            id="spesialisasi"
                            name="spesialisasi"
                            required
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                        >
                            <option value="">-- Pilih Spesialisasi --</option>
                            @foreach ($daftarSpesialisasi as $item)
                                <option value="{{ $item }}" {{ $spesialisasiLama === $item ? 'selected' : '' }}>{{ $item }}</option>
                            @endforeach
                            <option value="Lainnya" {{ $spesialisasiLainnyaTerpilih ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        <div id="wadah_spesialisasi_lainnya" class="mt-2 {{ $spesialisasiLainnyaTerpilih ? '' : 'hidden' }}">
                            <input
                                id="spesialisasi_lainnya"
                                name="spesialisasi_lainnya"
                                type="text"
                                value="{{ old('spesialisasi_lainnya', $spesialisasiLainnyaTerpilih ? $spesialisasiLama : '') }}"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                                placeholder="Tulis spesialisasi (otomatis huruf kapital awal)"
                            >
                        </div>
                        @error('spesialisasi')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="pengalaman_tahun" class="block text-sm font-medium text-slate-700">Pengalaman (Tahun) <span class="text-rose-600">*</span></label>
                        <input
                            id="pengalaman_tahun"
                            name="pengalaman_tahun"
                            type="number"
                            min="0"
                            max="70"
                            value="{{ old('pengalaman_tahun') }}"
                            required
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                            placeholder="Contoh: 5"
                        >
                        @error('pengalaman_tahun')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="harga_min" class="block text-sm font-medium text-slate-700">Tarif Minimal (Rp) <span class="text-rose-600">*</span></label>
                        <input
                            id="harga_min"
                            name="harga_min"
                            type="text"
                            inputmode="numeric"
                            value="{{ old('harga_min') }}"
                            required
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                            placeholder="Contoh: 100.000"
                        >
                        @error('harga_min')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="harga_max" class="block text-sm font-medium text-slate-700">Tarif Maksimal (Rp) <span class="text-rose-600">*</span></label>
                        <input
                            id="harga_max"
                            name="harga_max"
                            type="text"
                            inputmode="numeric"
                            value="{{ old('harga_max') }}"
                            required
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                            placeholder="Contoh: 350.000"
                        >
                        @error('harga_max')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="kota_kecamatan" class="block text-sm font-medium text-slate-700">Kota / Kecamatan <span class="text-rose-600">*</span></label>
                        <select
                            id="kota_kecamatan"
                            name="kota_kecamatan"
                            required
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                        >
                            <option value="">-- Pilih Kota / Kecamatan --</option>
                            @foreach ($daftarKotaKecamatan as $lokasi)
                                <option value="{{ $lokasi }}" {{ $kotaLama === $lokasi ? 'selected' : '' }}>{{ $lokasi }}</option>
                            @endforeach
                            <option value="Lainnya" {{ $kotaLainnyaTerpilih ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        <div id="wadah_kota_lainnya" class="mt-2 {{ $kotaLainnyaTerpilih ? '' : 'hidden' }}">
                            <input
                                id="kota_kecamatan_lainnya"
                                name="kota_kecamatan_lainnya"
                                type="text"
                                value="{{ old('kota_kecamatan_lainnya', $kotaLainnyaTerpilih ? $kotaLama : '') }}"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                                placeholder="Contoh: Kec. Sukun, Kota Malang"
                            >
                        </div>
                        @error('kota_kecamatan')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kontak" class="block text-sm font-medium text-slate-700">Nomor HP / WhatsApp <span class="text-rose-600">*</span></label>
                        <input
                            id="kontak"
                            name="kontak"
                            type="text"
                            value="{{ old('kontak') }}"
                            required
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                            placeholder="0812xxxxxxxx"
                        >
                        @error('kontak')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-medium text-slate-700">Alamat Lengkap <span class="text-rose-600">*</span></label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="2"
                        required
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                        placeholder="Contoh: Jl. Soekarno Hatta No. 14"
                    >{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">Password <span class="text-rose-600">*</span></label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                            placeholder="Minimal 6 karakter"
                        >
                        @error('password')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Konfirmasi Password <span class="text-rose-600">*</span></label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                            placeholder="Ulangi password"
                        >
                    </div>
                </div>

                <div class="pt-3 flex flex-col sm:flex-row gap-2.5">
                    <button type="submit" class="w-full sm:flex-1 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700 transition cursor-pointer">
                        Daftar Tukang
                    </button>
                    <a href="{{ route('beranda') }}" class="w-full sm:w-auto text-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function aturInputLainnya(selectId, wadahId, inputId) {
        const selectEl = document.getElementById(selectId);
        const wadahEl = document.getElementById(wadahId);
        const inputEl = document.getElementById(inputId);
        if (!selectEl || !wadahEl || !inputEl) return;

        const sinkronkan = () => {
            const aktif = selectEl.value === 'Lainnya';
            wadahEl.classList.toggle('hidden', !aktif);
            inputEl.required = aktif;
        };

        selectEl.addEventListener('change', sinkronkan);
        sinkronkan();
    }

    aturInputLainnya('spesialisasi', 'wadah_spesialisasi_lainnya', 'spesialisasi_lainnya');
    aturInputLainnya('kota_kecamatan', 'wadah_kota_lainnya', 'kota_kecamatan_lainnya');

    function formatRibuan(nilai) {
        const angka = nilai.replace(/\D/g, '');
        if (!angka) return '';
        return angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    ['harga_min', 'harga_max'].forEach((id) => {
        const input = document.getElementById(id);
        if (!input) return;

        input.value = formatRibuan(input.value);

        input.addEventListener('input', () => {
            const posisiKursor = input.selectionStart ?? input.value.length;
            const panjangSebelum = input.value.length;
            input.value = formatRibuan(input.value);
            const selisih = input.value.length - panjangSebelum;
            const posisiBaru = Math.max(0, posisiKursor + selisih);
            input.setSelectionRange(posisiBaru, posisiBaru);
        });
    });
</script>
@endpush
