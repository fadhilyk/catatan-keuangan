# Product Requirements Document (PRD)
## Aplikasi Catatan Keuangan Pribadi

| | |
|---|---|
| **Versi** | 1.0 |
| **Tanggal** | 7 Juli 2026 |
| **Status** | Draft |
| **Platform** | Web (Laravel), responsive untuk akses mobile browser |

---

## 1. Latar Belakang

Banyak orang kesulitan melacak arus keuangan pribadi karena mencatat manual di buku/spreadsheet tidak praktis dan mudah terlewat. Aplikasi ini dibuat untuk memberi cara sederhana mencatat pemasukan dan pengeluaran harian, serta melihat ringkasan bulanan tanpa kerumitan fitur akuntansi yang berlebihan.

## 2. Tujuan

- Memudahkan pengguna mencatat transaksi pemasukan dan pengeluaran sehari-hari.
- Memberi gambaran kondisi keuangan bulanan secara cepat (saldo, total masuk, total keluar).
- Membantu pengguna mengenali pos pengeluaran terbesar per kategori.
- Dapat diakses dari perangkat apa pun, termasuk handphone, melalui browser.

## 3. Target Pengguna

- Individu yang ingin mencatat keuangan pribadi/rumah tangga secara sederhana.
- Pengguna non-teknis yang butuh antarmuka mudah dipahami, bukan software akuntansi profesional.

## 4. Ruang Lingkup

### 4.1 Termasuk (In Scope)
- Registrasi dan login pengguna.
- Pencatatan transaksi pemasukan dan pengeluaran (CRUD).
- Pengelolaan kategori transaksi (custom kategori).
- Dashboard ringkasan (saldo, total pemasukan, total pengeluaran per bulan).
- Grafik tren beberapa bulan terakhir.
- Breakdown pengeluaran per kategori.
- Laporan bulanan yang bisa difilter per periode.
- Tampilan responsive (desktop & mobile browser).

### 4.2 Tidak Termasuk (Out of Scope) — untuk versi 1.0
- Multi-akun/keuangan bersama (family sharing).
- Integrasi rekening bank / e-wallet otomatis.
- Aplikasi native iOS/Android (hanya web, opsional PWA di fase berikutnya).
- Fitur budgeting/target tabungan otomatis.
- Ekspor laporan ke PDF/Excel (dipertimbangkan untuk versi berikutnya).

## 5. User Stories

| ID | Sebagai | Saya ingin | Agar |
|----|---------|-----------|------|
| US-01 | Pengguna baru | mendaftar akun | bisa mulai mencatat keuangan saya |
| US-02 | Pengguna | login ke akun saya | data keuangan saya tetap privat |
| US-03 | Pengguna | menambah transaksi pemasukan/pengeluaran | mencatat arus kas harian |
| US-04 | Pengguna | mengedit atau menghapus transaksi | memperbaiki kesalahan input |
| US-05 | Pengguna | membuat kategori sendiri | mengelompokkan transaksi sesuai kebutuhan |
| US-06 | Pengguna | melihat ringkasan saldo bulan ini | tahu kondisi keuangan saat ini |
| US-07 | Pengguna | melihat grafik tren 6 bulan terakhir | memahami pola pemasukan/pengeluaran |
| US-08 | Pengguna | melihat breakdown pengeluaran per kategori | tahu pos pengeluaran terbesar |
| US-09 | Pengguna | memfilter laporan per bulan/tahun | melihat riwayat keuangan periode tertentu |
| US-10 | Pengguna | mengakses aplikasi dari HP | mencatat transaksi kapan saja tanpa buka laptop |

## 6. Kebutuhan Fungsional

1. Sistem harus memvalidasi input transaksi (jumlah harus angka positif, tanggal wajib diisi).
2. Sistem harus menghitung saldo = total pemasukan − total pengeluaran secara otomatis.
3. Sistem harus mengelompokkan transaksi berdasarkan bulan untuk laporan.
4. Sistem harus menampilkan data secara real-time setelah transaksi ditambah/diedit/dihapus.
5. Setiap pengguna hanya bisa melihat dan mengelola data miliknya sendiri.

## 7. Kebutuhan Non-Fungsional

| Aspek | Kebutuhan |
|---|---|
| **Responsive** | Tampilan menyesuaikan baik di layar desktop maupun mobile (min. lebar 320px) |
| **Performa** | Halaman dashboard dan laporan dimuat dalam < 2 detik pada koneksi normal |
| **Keamanan** | Password ter-hash, proteksi CSRF, validasi otorisasi per user |
| **Ketersediaan** | Uptime hosting minimal 99% |
| **Kompatibilitas browser** | Chrome, Safari, Firefox versi terbaru (desktop & mobile) |

## 8. Metrik Keberhasilan

- Pengguna dapat menambah transaksi dalam < 30 detik dari halaman dashboard.
- Tidak ada selisih perhitungan saldo (akurasi 100%) dibanding data transaksi.
- Dashboard tetap terbaca dan fungsional di lebar layar 375px (ukuran HP umum).

## 9. Asumsi & Batasan

- Aplikasi digunakan single-user per akun (tidak ada kolaborasi/shared budget di v1).
- Mata uang default Rupiah (IDR), belum mendukung multi-currency.
- Data disimpan di database aplikasi, tidak sinkron otomatis dengan rekening bank.

## 10. Roadmap Singkat

| Fase | Fitur |
|---|---|
| **V1.0** | Auth, CRUD transaksi, kategori, dashboard, laporan bulanan |
| **V1.1** | PWA (add to home screen), ekspor laporan ke PDF/Excel |
| **V1.2** | Target tabungan / budget per kategori, notifikasi pengingat catat harian |
| **V2.0** | Multi-user/family sharing, integrasi API bank/e-wallet |
