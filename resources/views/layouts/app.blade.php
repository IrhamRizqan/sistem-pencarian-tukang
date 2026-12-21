<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Sistem Pencarian Tukang')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-100 text-slate-800 antialiased overflow-x-hidden">
    @php
        $tukangAktif = auth('tukang')->user();
        $konsumenAktif = auth('konsumen')->user();
        $sudahLogin = $tukangAktif || $konsumenAktif;
    @endphp

    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 text-slate-900 font-bold text-lg tracking-tight">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-orange-600 text-white" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085" />
                        </svg>
                    </span>
                    <span>CariTukang</span>
                </a>

                <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('beranda') }}" class="text-slate-600 hover:text-orange-600 transition">Beranda</a>
                    @if ($konsumenAktif)
                        <a href="{{ route('pesanan.index') }}" class="text-slate-600 hover:text-orange-600 transition">Pesanan Saya</a>
                    @endif
                    @if ($tukangAktif)
                        <a href="{{ route('tukang.dashboard') }}" class="text-slate-600 hover:text-orange-600 transition">Dashboard Tukang</a>
                        <a href="{{ route('tukang.profil.edit') }}" class="text-slate-600 hover:text-orange-600 transition">Edit Profil</a>
                    @endif
                </nav>

                <div class="hidden md:flex items-center gap-3">
                    @if ($sudahLogin)
                        <div class="flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-sm">
                            <span class="font-medium text-slate-800">
                                {{ $tukangAktif?->nama ?? $konsumenAktif?->nama }}
                            </span>
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold {{ $tukangAktif ? 'bg-amber-100 text-amber-800' : 'bg-orange-50 text-orange-700' }}">
                                {{ $tukangAktif ? 'Tukang' : 'Konsumen' }}
                            </span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-lg px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register.konsumen') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                            Daftar Konsumen
                        </a>
                        <a href="{{ route('register.tukang') }}" class="inline-flex items-center justify-center rounded-lg bg-orange-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-orange-700 transition">
                            Daftar Tukang
                        </a>
                    @endif
                </div>

                <button
                    type="button"
                    id="nav-toggle-btn"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                    class="md:hidden inline-flex min-h-11 min-w-11 items-center justify-center gap-1.5 rounded-lg px-3 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-orange-600"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span>Menu</span>
                </button>
            </div>
        </div>

        <nav id="mobile-menu" aria-label="Navigasi Mobile" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-2">
            <a href="{{ route('beranda') }}" class="flex min-h-11 items-center rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                Beranda
            </a>

            @if ($konsumenAktif)
                <a href="{{ route('pesanan.index') }}" class="flex min-h-11 items-center rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Pesanan Saya
                </a>
            @endif

            @if ($tukangAktif)
                <a href="{{ route('tukang.dashboard') }}" class="flex min-h-11 items-center rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Dashboard Tukang
                </a>
                <a href="{{ route('tukang.profil.edit') }}" class="flex min-h-11 items-center rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Edit Profil
                </a>
            @endif

            @if ($sudahLogin)
                <div class="border-t border-slate-200 pt-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-900 truncate">{{ $tukangAktif?->nama ?? $konsumenAktif?->nama }}</p>
                        <p class="text-xs text-slate-500">{{ $tukangAktif ? 'Akun Tukang' : 'Akun Konsumen' }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <div class="border-t border-slate-200 pt-3 grid grid-cols-1 gap-2.5">
                    <a href="{{ route('login') }}" class="w-full min-h-11 inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Masuk
                    </a>
                    <a href="{{ route('register.konsumen') }}" class="w-full min-h-11 inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        Daftar Konsumen
                    </a>
                    <a href="{{ route('register.tukang') }}" class="w-full min-h-11 inline-flex items-center justify-center rounded-lg bg-orange-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-orange-700">
                        Daftar Tukang
                    </a>
                </div>
            @endif
        </nav>
    </header>

    @if (session('sukses') || session('error'))
        <div id="toast-container" aria-live="polite" class="fixed top-20 right-4 left-4 sm:left-auto sm:w-96 z-50 space-y-2.5 pointer-events-none">
            @if (session('sukses'))
                <div data-toast role="status" class="pointer-events-auto flex items-start gap-3 rounded-xl border border-emerald-200 bg-white p-4 shadow-lg transition-all duration-300">
                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-900">Berhasil</p>
                        <p class="mt-0.5 text-sm text-slate-600">{{ session('sukses') }}</p>
                    </div>
                    <button type="button" data-toast-close aria-label="Tutup notifikasi" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div data-toast role="status" class="pointer-events-auto flex items-start gap-3 rounded-xl border border-rose-200 bg-white p-4 shadow-lg transition-all duration-300">
                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-rose-100 text-rose-700" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-900">Gagal</p>
                        <p class="mt-0.5 text-sm text-slate-600">{{ session('error') }}</p>
                    </div>
                    <button type="button" data-toast-close aria-label="Tutup notifikasi" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1">
        @yield('konten')
    </main>

    <footer class="border-t border-slate-200 bg-white mt-12">
        <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8 text-center text-xs text-slate-600">
            Sistem Publik Pencarian Tukang &copy; {{ date('Y') }}
        </div>
    </footer>

    <script>
        (function () {
            const toggleBtn = document.getElementById('nav-toggle-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            if (!toggleBtn || !mobileMenu) return;

            const setMenuTerbuka = (terbuka) => {
                mobileMenu.classList.toggle('hidden', !terbuka);
                toggleBtn.setAttribute('aria-expanded', String(terbuka));
            };

            toggleBtn.addEventListener('click', () => {
                const terbuka = mobileMenu.classList.contains('hidden');
                setMenuTerbuka(terbuka);
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
                    setMenuTerbuka(false);
                    toggleBtn.focus();
                }
            });
        })();

        (function () {
            document.querySelectorAll('[data-toast]').forEach((toast) => {
                const tutup = () => {
                    toast.classList.add('opacity-0', 'translate-y-2');
                    setTimeout(() => toast.remove(), 300);
                };

                toast.querySelector('[data-toast-close]')?.addEventListener('click', tutup);
                setTimeout(tutup, 5000);
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
