# AGENTS.md

Panduan ini ditujukan untuk AI coding agent (mis. Claude Code) yang bekerja di repository ini. Bacalah file ini sebelum melakukan perubahan kode. Dokumen acuan lain: `PRD.md` (kebutuhan produk) dan `SDD.md` (desain teknis).

## 1. Ringkasan Proyek

Aplikasi web pencatatan keuangan pribadi (pemasukan/pengeluaran) berbasis **Laravel**, dengan dashboard ringkasan, grafik tren bulanan, breakdown kategori, dan laporan bulanan. Harus responsive dan bisa diakses dari browser HP.

## 2. Tech Stack

- PHP 8.2+, Laravel 11.x
- MySQL/MariaDB
- Blade + Tailwind CSS
- Chart.js untuk grafik
- Laravel Breeze untuk autentikasi
- Vite untuk build asset frontend

## 3. Setup & Perintah Umum

```bash
# instalasi dependency
composer install
npm install

# setup environment
cp .env.example .env
php artisan key:generate

# migrasi database (+ seeder jika ada)
php artisan migrate --seed

# jalankan server dev
php artisan serve
npm run dev

# build asset untuk production
npm run build

# jalankan test
php artisan test
```

## 4. Struktur Folder Penting

```
app/Http/Controllers/   -> logic request (Dashboard, Transaction, Category, Report)
app/Http/Requests/      -> validasi form (StoreTransactionRequest, dll.)
app/Models/             -> Eloquent model (User, Category, Transaction)
resources/views/        -> Blade template
routes/web.php          -> definisi route
database/migrations/    -> skema database
tests/Feature/          -> test fitur (CRUD, auth, otorisasi)
tests/Unit/             -> test unit (perhitungan saldo, agregasi laporan)
```

## 5. Konvensi Kode

- Ikuti **PSR-12** untuk gaya kode PHP.
- Gunakan **Form Request** untuk validasi, jangan validasi langsung di controller.
- Gunakan **Eloquent relationship** (`hasMany`, `belongsTo`) daripada raw query manual.
- Semua query transaksi/kategori **wajib** di-scope ke `user_id` milik pengguna yang login — jangan pernah expose data lintas pengguna.
- Penamaan route mengikuti resource convention Laravel (`transactions.index`, `transactions.store`, dst).
- Gunakan `Str::` dan helper Laravel bawaan, hindari reinvent utility yang sudah tersedia di framework.
- Komponen Blade yang berulang (kartu ringkasan, badge kategori, dsb.) dipisah jadi Blade component (`resources/views/components/`), bukan copy-paste markup.

## 6. Konvensi Database

- Nama tabel plural, snake_case (`transactions`, `categories`).
- Selalu gunakan migration untuk perubahan skema, jangan edit database langsung.
- Kolom uang menggunakan tipe `decimal(15,2)`, bukan `float`.
- Tanggal transaksi disimpan sebagai `date`, bukan `datetime`, kecuali dibutuhkan jam spesifik.

## 7. Alur Kerja Menambah Fitur Baru

1. Cek `PRD.md` — pastikan fitur sesuai scope yang disepakati.
2. Cek `SDD.md` — ikuti struktur database/route yang sudah didefinisikan; update `SDD.md` jika ada perubahan desain.
3. Buat migration jika perlu perubahan skema.
4. Buat/update Model, Form Request, Controller.
5. Buat/update view Blade — pastikan responsive (gunakan breakpoint Tailwind `sm:`, `md:`, `lg:`).
6. Tambahkan test (Feature dan/atau Unit) untuk fitur baru.
7. Jalankan `php artisan test` sebelum menganggap task selesai.

## 8. Testing & Validasi Sebelum Selesai

Sebelum menyatakan task selesai, agent harus:
- Menjalankan `php artisan test` dan memastikan tidak ada test yang gagal.
- Memastikan tidak ada query yang bocor lintas user (cek scoping `user_id`).
- Memastikan perubahan tampilan tetap responsive (cek grid/flex tidak overflow di lebar layar kecil).
- Menjalankan `php artisan migrate` (di environment lokal/test) jika ada migration baru, pastikan tidak error.

## 9. Batasan (Jangan Dilakukan)

- Jangan menambahkan fitur di luar scope `PRD.md` (mis. multi-currency, integrasi bank) tanpa konfirmasi eksplisit.
- Jangan menyimpan password atau data sensitif dalam bentuk plain text.
- Jangan hardcode kredensial (API key, DB password) di kode — selalu lewat `.env`.
- Jangan menghapus atau mengubah migration yang sudah pernah dijalankan di production; buat migration baru untuk perubahan skema.

## 10. Referensi

- Kebutuhan produk lengkap: `PRD.md`
- Desain teknis & skema database lengkap: `SDD.md`
- Dokumentasi Laravel: https://laravel.com/docs
