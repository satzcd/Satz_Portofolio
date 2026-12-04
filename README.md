# Portofolio Satria Armanda Lubis

Repositori ini berisi dua aplikasi yang dapat dijalankan secara terpisah:

- **Frontend React** di folder utama, dibuat dengan React, TypeScript, dan Vite.
- **Aplikasi portofolio dan CMS** di [`laravel-app/`](./laravel-app/), dibuat dengan Laravel 12, Blade, Tailwind CSS, Alpine.js, dan MySQL.

Kedua tampilan menggunakan GSAP/ScrollTrigger untuk animasi judul saat discroll, Motion untuk animasi kartu dan tombol, serta Lenis untuk smooth scrolling.

## Persyaratan

- Git
- Node.js 22 LTS atau lebih baru dan npm
- PHP 8.3 atau lebih baru dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, dan `fileinfo`
- Composer 2 atau lebih baru
- MySQL 8 atau lebih baru dalam keadaan berjalan

## Clone repositori

Jalankan di PowerShell:

```powershell
git clone https://github.com/satzcd/Satz_Portofolio.git
Set-Location .\Satz_Portofolio
```

## Menjalankan aplikasi Laravel di localhost

### Instalasi

```powershell
Set-Location .\laravel-app
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Buat database MySQL bernama `satria_portfolio`. Jika MySQL command-line client tersedia:

```powershell
mysql -u root -p -e "CREATE DATABASE satria_portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Atur `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `laravel-app/.env` sesuai konfigurasi MySQL lokal. Sebelum seeding, ubah `ADMIN_INITIAL_PASSWORD` menjadi kata sandi lokal yang kuat.

### Migrasi dan build aset

Pastikan PowerShell masih berada di folder `laravel-app`, lalu jalankan:

```powershell
php artisan migrate --seed
php artisan storage:link
npm run build
```

Migrasi membuat tabel aplikasi, sesi, dan cache database.

Thumbnail proyek di admin dapat berupa gambar JPG/PNG/WebP hingga 4MB atau video MP4/WebM hingga 20MB. Video diputar otomatis tanpa suara dan berulang.

### Jalankan server lokal

Buka dua terminal PowerShell baru dari folder utama repositori. Jalankan perintah berikut di masing-masing terminal:

**Terminal 1 — Laravel:**
```powershell
Set-Location .\laravel-app
php artisan serve
```

**Terminal 2 — Vite:**
```powershell
Set-Location .\laravel-app
npm run dev
```

Buka situs portofolio di <http://127.0.0.1:8000> dan halaman admin di <http://127.0.0.1:8000/admin/login>. Gunakan `ADMIN_EMAIL` dan `ADMIN_INITIAL_PASSWORD` dari `.env` untuk login.

Untuk menjalankan pengujian Laravel, gunakan terminal baru dari folder utama repositori:

```powershell
Set-Location .\laravel-app
php artisan test
```

## Frontend React (opsional)

Frontend React terpisah dari aplikasi Laravel. Jalankan perintah berikut dari folder utama repositori:

```powershell
npm install
npm run dev
```

Vite akan menampilkan alamat localhost di terminal. Pemeriksaan tipe dan build produksi:

```powershell
npm run lint
npm run build
```

Untuk mengganti mockup React dengan video preview, letakkan video di `public/`, salin `.env.example` menjadi `.env`, lalu isi `VITE_ECOMMERCE_PREVIEW_VIDEO` atau `VITE_MOVIE_PREVIEW_VIDEO` dengan path lokal seperti `/videos/demo.mp4`. Restart Vite setelah mengubah `.env`.

## Catatan

- Jangan commit file `.env` atau menyimpan kredensial produksi di repositori.
- README khusus Laravel sebelumnya tetap tersedia di [`laravel-app/README.md`](./laravel-app/README.md).
