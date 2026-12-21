# Progress Pengerjaan — Sistem Publik Pencarian Tukang

## Fase 1 — Setup, Migration, Model, Relasi, Seeder (Selesai)
- Laravel v13 (PHP 8.3.30), MySQL `sistem_pencarian_tukang` (`APP_LOCALE=id`), dua guard (`tukang`, `konsumen`).
- Tabel & model `tukang` (20 seed), `konsumen` (5 seed), `pesanan` (8 seed), `penilaian` (4 seed).

## Fase 2 — Registrasi, Login, Logout, Dua Guard (Selesai)
- `PilihanTukang` (opsi "Lainnya" kapital awal), `LoginRequest`, `RegisterKonsumenRequest`, `RegisterTukangRequest` (pembersihan pemisah ribuan titik pada tarif).
- `LoginController` (rate limit 5/menit, `"Username/Password salah"`), `RegisterKonsumenController`, `RegisterTukangController`.

## Fase 3 — Pencarian, Filter, Detail Tukang (Selesai)
- `PencarianTukangRequest`, `TukangPublikController` (`GET /`, `GET /tukang/{tukang}`, `GET /tukang/{tukang}/ulasan`).
- Pencarian kata kunci, filter spesialisasi, kota/kecamatan, rentang harga beririsan, rating minimum, pagination 12/halaman (`withQueryString()`), empty state `"Tukang sesuai kriteria tidak ditemukan"`, detail tukang & ulasan.

## Fase 4 — Pesanan, Dashboard, Edit Profil (Selesai)
- `PesananKonsumenController` (`POST /tukang/{tukang}/pesanan`, `GET /pesanan`), `DashboardTukangController` (`GET /dashboard/tukang`, `PATCH /pesanan/{pesanan}/status`), `ProfilTukangController` (`GET/PUT /dashboard/tukang/profil`).
- Validasi kepemilikan & transisi status (`menunggu -> diterima/ditolak`, `diterima -> selesai`).

## Fase 5 — Ulasan dan Rating (Selesai)
- `StorePenilaianRequest` & `PenilaianController` (`POST /pesanan/{pesanan}/penilaian`).
- Hanya untuk pesanan `selesai` milik konsumen tersebut, maksimal 1 ulasan per pesanan, dan `rata_rata_rating` dihitung ulang otomatis.

## Fase 6 — Perapian UI dan README (Selesai)
- Pagination Bahasa Indonesia responsif di `resources/views/pagination/tailwind-id.blade.php` yang terpasang di `resources/views/beranda.blade.php`.
- `README.md` ringkas dan jelas untuk panduan setup, akun seeder, dan pengujian.
- **Verifikasi:** `npm run build` dan `php artisan test` lulus seluruhnya.
