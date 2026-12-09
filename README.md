# CleanWash Laundry — Sistem Informasi Laundry

Aplikasi web berbasis **Laravel** untuk mengelola operasional laundry secara terstruktur, mulai dari pencatatan order cucian, pelacakan status proses cucian, manajemen data pelanggan dan layanan, cetak nota (HTML & PDF), hingga laporan pendapatan periodik.

Projek ini dibuat untuk memenuhi **Tugas Projek Akhir Pemrograman Web 2 (22TIF0433)** — Program Studi S1 Teknik Informatika, Universitas Pamulang (Pilihan Judul No. 15: **Sistem Laundry**).

---

## Fitur Utama

1. **Halaman Publik & Cek Status Cucian**
   - Menampilkan daftar layanan dan tarif laundry aktif.
   - Pelanggan dapat melacak progres cucian secara langsung menggunakan **Kode Nota** (misal: `LND-20261208-001`) tanpa harus login.
2. **Autentikasi & Hak Akses Multi-Role (`Admin`, `Kasir`, `Pelanggan`)**
   - Login, registrasi akun pelanggan, manajemen profil, dan proteksi rute berbasis middleware `role`.
3. **Order Cucian Multi-Item**
   - Mendukung pemilihan pelanggan terdaftar maupun input pelanggan baru (walk-in).
   - Mendukung banyak item layanan dalam satu nota, perhitungan subtotal, diskon, total otomatis, serta estimasi tanggal selesai.
4. **Status Proses Cucian & Riwayat Log**
   - Status proses: `Antrian` → `Dicuci` → `Disetrika` → `Siap Diambil` → `Selesai` (atau `Dibatalkan`).
   - Setiap perubahan status tercatat otomatis di `order_status_logs` beserta waktu dan petugas yang memperbarui.
5. **Cetak Nota & Download PDF**
   - Tampilan nota siap cetak (ukuran struk) dan unduh nota dalam format **PDF** menggunakan `barryvdh/laravel-dompdf`.
6. **Data Pelanggan & Paket Layanan**
   - CRUD data pelanggan beserta riwayat order masing-masing pelanggan.
   - CRUD paket/layanan laundry (Admin) dengan satuan (`kg`, `pcs`, `meter`), harga, dan estimasi hari.
7. **Laporan Pendapatan & Export PDF**
   - Filter laporan berdasarkan rentang tanggal, status pembayaran (`Lunas` / `Belum Bayar`), dan metode pembayaran (`Tunai`, `Transfer Bank`, `QRIS`).
   - Ringkasan total transaksi, pendapatan masuk, piutang, dan total diskon, serta fitur export ke **PDF**.

---

## Teknologi yang Digunakan

- **PHP** 8.x
- **Laravel** 13.x
- **Database**: MySQL / MariaDB (tersedia migrasi & seeder)
- **Tampilan**: Blade Template + Bootstrap 5.3 + Bootstrap Icons
- **PDF Generator**: `barryvdh/laravel-dompdf`

---

## Langkah Instalasi

1. **Clone atau ekstrak repositori** lalu masuk ke folder projek:
   ```bash
   cd sistem-laundry
   ```
2. **Install dependensi PHP** melalui Composer:
   ```bash
   composer install
   ```
3. **Salin file konfigurasi `.env`** dari `.env.example`:
   ```bash
   cp .env.example .env
   ```
   *(Di Windows PowerShell: `Copy-Item .env.example .env`)*
4. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```
5. **Konfigurasi Database MySQL/MariaDB** pada file `.env`:
   - Buat database baru di MySQL/phpMyAdmin bernama `sistem_laundry`.
   - Sesuaikan pengaturan di `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=sistem_laundry
     DB_USERNAME=root
     DB_PASSWORD=
     ```
6. **Jalankan Migrasi & Seeder Database**:
   ```bash
   php artisan migrate --seed
   ```
7. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

---

## Akun Login Contoh (Hasil Seeder)

| Role | Email | Kata Sandi | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@laundry.test` | `password123` | Akses penuh (Dashboard, Order, Pelanggan, Layanan, Pengguna, Laporan) |
| **Kasir** | `kasir@laundry.test` | `password123` | Operasional harian (Dashboard, Order, Update Status & Bayar, Pelanggan, Laporan) |
| **Pelanggan** | `pelanggan@laundry.test` | `password123` | Dashboard pelanggan, lacak status cucian, riwayat order, cetak/unduh nota PDF |
