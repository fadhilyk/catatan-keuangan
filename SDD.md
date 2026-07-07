# Software Design Document (SDD)
## Aplikasi Catatan Keuangan Pribadi

| | |
|---|---|
| **Versi** | 1.0 |
| **Tanggal** | 7 Juli 2026 |
| **Terkait** | PRD.md v1.0 |

---

## 1. Tujuan Dokumen

Menjelaskan arsitektur teknis, struktur database, dan desain sistem untuk implementasi aplikasi Catatan Keuangan Pribadi berbasis Laravel, sebagai acuan pengembangan.

## 2. Arsitektur Sistem

Aplikasi menggunakan pola **MVC (Model-View-Controller)** bawaan Laravel, dengan rendering server-side (Blade) dan interaktivitas ringan menggunakan Alpine.js/JS biasa untuk grafik.

```
Browser (Desktop/Mobile)
        |
        v
   Laravel App (MVC)
   ├── Routes (web.php)
   ├── Controllers
   ├── Models (Eloquent)
   ├── Views (Blade + Tailwind CSS)
   └── Middleware (Auth, dsb.)
        |
        v
   Database (MySQL/MariaDB)
```

## 3. Tech Stack

| Layer | Teknologi |
|---|---|
| Backend framework | Laravel 11.x |
| Bahasa | PHP 8.2+ |
| Database | MySQL / MariaDB |
| Frontend styling | Tailwind CSS |
| Interaktivitas | Alpine.js (opsional) + JS untuk chart |
| Grafik | Chart.js |
| Autentikasi | Laravel Breeze / Fortify |
| Hosting (contoh) | VPS / shared hosting / platform seperti Railway, Niagahoster |

## 4. Struktur Database (ERD)

```
users
├── id (PK)
├── name
├── email (unique)
├── password
└── timestamps

categories
├── id (PK)
├── user_id (FK -> users.id)
├── name
├── type (enum: income / expense)
└── timestamps

transactions
├── id (PK)
├── user_id (FK -> users.id)
├── category_id (FK -> categories.id)
├── type (enum: income / expense)
├── amount (decimal)
├── description (nullable)
├── transaction_date (date)
└── timestamps
```

**Relasi:**
- `User` hasMany `Category`
- `User` hasMany `Transaction`
- `Category` hasMany `Transaction`
- `Transaction` belongsTo `Category`, belongsTo `User`

## 5. Skema Migration (Ringkasan)

```php
// categories
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('name');
    $table->enum('type', ['income', 'expense']);
    $table->timestamps();
});

// transactions
Schema::create('transactions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('category_id')->constrained()->onDelete('cascade');
    $table->enum('type', ['income', 'expense']);
    $table->decimal('amount', 15, 2);
    $table->string('description')->nullable();
    $table->date('transaction_date');
    $table->timestamps();
});
```

## 6. Struktur Folder Utama

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── TransactionController.php
│   │   ├── CategoryController.php
│   │   └── ReportController.php
│   └── Requests/
│       ├── StoreTransactionRequest.php
│       └── UpdateTransactionRequest.php
├── Models/
│   ├── User.php
│   ├── Category.php
│   └── Transaction.php
resources/
├── views/
│   ├── layouts/app.blade.php
│   ├── dashboard.blade.php
│   ├── transactions/
│   │   ├── index.blade.php
│   │   └── partials/_form.blade.php
│   └── reports/monthly.blade.php
routes/
└── web.php
```

## 7. Routing

| Method | Route | Controller@Action | Keterangan |
|---|---|---|---|
| GET | `/dashboard` | DashboardController@index | Ringkasan bulan berjalan |
| GET | `/transactions` | TransactionController@index | Daftar transaksi + filter |
| POST | `/transactions` | TransactionController@store | Tambah transaksi |
| PUT | `/transactions/{id}` | TransactionController@update | Edit transaksi |
| DELETE | `/transactions/{id}` | TransactionController@destroy | Hapus transaksi |
| GET | `/categories` | CategoryController@index | Kelola kategori |
| POST | `/categories` | CategoryController@store | Tambah kategori |
| GET | `/reports/monthly` | ReportController@monthly | Laporan bulanan |

Semua route di atas dibungkus middleware `auth` agar hanya bisa diakses pengguna yang login, dan setiap query di-scope ke `user_id` milik pengguna yang sedang login.

## 8. Alur Utama (Flow)

### 8.1 Tambah Transaksi
1. Pengguna klik "Tambah transaksi" di dashboard/halaman transaksi.
2. Form modal muncul (tipe, kategori, jumlah, tanggal, catatan).
3. Submit → `TransactionController@store` memvalidasi via `StoreTransactionRequest`.
4. Data disimpan, saldo & grafik di dashboard otomatis ter-refresh.

### 8.2 Lihat Laporan Bulanan
1. Pengguna pilih bulan/periode di halaman laporan.
2. `ReportController@monthly` mengambil transaksi ter-scope periode & user.
3. Data diagregasi (total per tipe, per kategori) lalu dikirim ke view.
4. View menampilkan ringkasan angka + grafik (Chart.js).

## 9. Desain Responsive (Mobile)

- Menggunakan grid Tailwind (`grid-cols-1 md:grid-cols-3`) sehingga kartu ringkasan otomatis bertumpuk 1 kolom di layar kecil.
- Navigasi utama menjadi hamburger menu di breakpoint mobile (`< md`).
- Tabel transaksi menggunakan scroll horizontal (`overflow-x-auto`) di layar sempit, atau ditampilkan sebagai list card di mobile.
- Target minimum lebar layar yang didukung: 320px.

## 10. Keamanan

- Password di-hash menggunakan bcrypt (bawaan Laravel).
- CSRF protection aktif di semua form (`@csrf`).
- Semua query transaksi/kategori di-scope berdasarkan `user_id` (tidak ada akses lintas pengguna).
- Validasi input di level Form Request, bukan hanya di frontend.

## 11. Rencana Pengujian (Testing)

| Jenis | Cakupan |
|---|---|
| Unit test | Perhitungan saldo, agregasi laporan bulanan |
| Feature test | CRUD transaksi, autentikasi, otorisasi akses data |
| Manual/QA | Tampilan responsive di beberapa ukuran layar (desktop, tablet, mobile) |

## 12. Deployment

- Environment `.env` terpisah untuk local, staging, dan production.
- Build asset frontend dengan Vite (`npm run build`) sebelum deploy.
- Migrasi database dijalankan otomatis saat deploy (`php artisan migrate --force`).
- Disarankan menggunakan HTTPS di production agar data transaksi terenkripsi saat transmisi.
