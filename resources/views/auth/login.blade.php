@extends('layouts.app')

@section('judul', 'Masuk - Sistem Pencarian Tukang')

@section('konten')
    <div class="mx-auto max-w-md px-4 py-10 sm:py-14">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
            <div class="text-center">
                <h1 class="text-2xl font-bold text-slate-900">Masuk ke Akun</h1>
                <p class="mt-1.5 text-sm text-slate-600">Pilih peran Anda lalu masukkan username dan password.</p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <span class="block text-sm font-medium text-slate-700 mb-2">Masuk sebagai</span>
                    @php
                        $peranLama = old('peran', 'konsumen');
                    @endphp
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="peran" value="konsumen" class="peer sr-only" {{ $peranLama === 'konsumen' ? 'checked' : '' }}>
                            <div class="rounded-xl border border-slate-200 p-3 text-center transition peer-checked:border-indigo-600 peer-checked:bg-indigo-50/70 peer-checked:ring-1 peer-checked:ring-indigo-600">
                                <span class="block text-sm font-semibold text-slate-900">Konsumen</span>
                                <span class="block text-xs text-slate-500 mt-0.5">Cari & pesan tukang</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="peran" value="tukang" class="peer sr-only" {{ $peranLama === 'tukang' ? 'checked' : '' }}>
                            <div class="rounded-xl border border-slate-200 p-3 text-center transition peer-checked:border-indigo-600 peer-checked:bg-indigo-50/70 peer-checked:ring-1 peer-checked:ring-indigo-600">
                                <span class="block text-sm font-semibold text-slate-900">Tukang</span>
                                <span class="block text-xs text-slate-500 mt-0.5">Kelola profil & jasa</span>
                            </div>
                        </label>
                    </div>
                    @error('peran')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700">Username</label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username') }}"
                        required
                        autocomplete="username"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                        placeholder="Masukkan username"
                    >
                    @error('username')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                        placeholder="Masukkan password"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-1 flex flex-col sm:flex-row gap-2.5">
                    <button type="submit" class="w-full sm:flex-1 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700 transition cursor-pointer">
                        Masuk
                    </button>
                    <a href="{{ route('beranda') }}" class="w-full sm:w-auto text-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                        Batal
                    </a>
                </div>
            </form>

            <div class="mt-6 border-t border-slate-200 pt-5 text-center text-xs text-slate-600 space-y-1.5">
                <p>Belum punya akun?</p>
                <div class="flex items-center justify-center gap-4 font-medium">
                    <a href="{{ route('register.konsumen') }}" class="text-indigo-600 hover:underline">Daftar Konsumen</a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('register.tukang') }}" class="text-indigo-600 hover:underline">Daftar Tukang</a>
                </div>
            </div>
        </div>
    </div>
@endsection
