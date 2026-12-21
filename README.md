# Sistem Publik Pencarian Tukang

Aplikasi web untuk mempertemukan konsumen dengan tukang berdasarkan keahlian, kisaran harga, lokasi kecamatan, dan rating ulasan. Proyek ini dibuat untuk memenuhi tugas mata kuliah **Rekayasa Perangkat Lunak 2**.

## Teknologi yang Digunakan

- PHP 8.3 & Laravel 13
- MySQL (Eloquent ORM, Migration, Seeder)
- Blade Template & Tailwind CSS v4 (Vite)
- Session Authentication dengan 2 guard (`tukang` dan `konsumen`)

## Fitur Utama

- **Pencarian & Filter Tukang (Publik):** cari berdasarkan nama atau spesialisasi, filter spesialisasi, kota/kecamatan, rentang tarif yang beririsan, dan rating minimum (12 data per halaman).
- **Detail Profil Tukang:** informasi keahlian, pengalaman kerja, kisaran tarif, alamat, kontak, rata-rata rating, serta daftar ulasan konsumen.
- **Autentikasi Terpisah:** registrasi dan login untuk peran `konsumen` maupun `tukang`.
- **Pesanan Jasa:** konsumen dapat mengirim deskripsi pekerjaan ke tukang dan memantau statusnya (`menunggu`, `diterima`, `ditolak`, `selesai`).
- **Dashboard & Profil Tukang:** tukang dapat menerima/menolak/menyelesaikan pesanan masuk serta mengubah profilnya.
- **Ulasan & Rating:** konsumen dapat memberi rating 1–5 bintang dan komentar opsional untuk pesanan yang sudah `selesai` (maksimal 1 ulasan per pesanan), dan rata-rata rating tukang otomatis diperbarui.

## Cara Menjalankan di Lokal

1. Clone atau masuk ke folder proyek, lalu install dependency PHP & Node:
   ```bash
   composer install
   npm install
   ```

2. Salin file `.env` dan buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Buat database MySQL (misalnya `sistem_pencarian_tukang`) lalu sesuaikan konfigurasi `DB_*` di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sistem_pencarian_tukang
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Jalankan migrasi dan seeder (20 data tukang + data contoh konsumen, pesanan, dan ulasan):
   ```bash
   php artisan migrate --seed
   ```

5. Build asset Tailwind CSS dan jalankan server lokal:
   ```bash
   npm run build
   php artisan serve
   ```

6. Buka `http://127.0.0.1:8000` di browser.

## Akun Contoh (Seeder)

Semua akun contoh menggunakan password: `password`

- **Tukang:** `budi_listrik`, `agus_ledeng`, `wahyu_ac`
- **Konsumen:** `rina_konsumen`, `dimas_konsumen`, `siti_konsumen`

## Menjalankan Pengujian

```bash
php artisan test
```
