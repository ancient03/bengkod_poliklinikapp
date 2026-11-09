# Poliklinik App

Web aplikasi sistem poliklinik untuk tugas Bengkod, dibangun menggunakan Laravel 12 dan Tailwind CSS (DaisyUI).

## Role & Fitur

- **Admin**
  - Kelola data Poli (CRUD)
  - Kelola data Dokter & spesialisasi poli (CRUD)
  - Kelola data Pasien (CRUD)
  - Kelola data Obat & harga (CRUD)

- **Dokter**
  - Mengatur jadwal praktik periksa
  - Memeriksa pasien & memberikan catatan medis
  - Input resep obat (biaya periksa dihitung otomatis)
  - Melihat riwayat periksa pasien

- **Pasien**
  - Registrasi akun (nomor RM di-generate otomatis)
  - Mendaftar ke poli sesuai jadwal dokter yang tersedia
  - Melihat nomor antrean

## Cara Menjalankan

1. Install dependency:
   ```bash
   composer install
   npm install
   ```

2. Setup file `.env`:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Atur database di `.env` (MySQL atau SQLite).

3. Migrasi dan jalankan seeder:
   ```bash
   php artisan migrate --seed
   ```

4. Jalankan server:
   ```bash
   npm run dev
   php artisan serve
   ```
   Buka di browser: `http://localhost:8000`

## Akun Default (Seeder)

Password untuk semua akun default adalah sesuai rolenya:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@gmail.com` | `admin` |
| Dokter | `dokter@gmail.com` | `dokter` |
| Pasien | `pasien@gmail.com` | `pasien` |
