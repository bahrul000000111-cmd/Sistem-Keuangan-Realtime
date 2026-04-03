# 💰 Sistem Keuangan Real-time (Manajemen SPM)

[![Laravel Version](https://img.shields.io/badge/Laravel-v13.3.0-red.svg)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-v8.4.19-blue.svg)](https://php.net)
[![PostgreSQL](https://img.shields.io/badge/Database-PostgreSQL%2016.13-blue.svg)](https://www.postgresql.org/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](https://opensource.org/licenses/MIT)

**Sistem Keuangan Real-time** adalah platform digital berbasis web yang dirancang untuk mengelola, melacak, dan memverifikasi **Surat Perintah Membayar (SPM)** secara efisien. Proyek ini bertujuan untuk menggantikan proses manual dengan alur kerja digital yang transparan dan *real-time*.

---

## ✨ Fitur Utama

* **Manajemen Data SPM:** Dashboard lengkap untuk pembuatan, pengeditan, dan penghapusan data pengajuan dana.
* **Sistem Filter Multidimensi:** Fitur pencarian canggih yang memungkinkan pengguna menyaring data berdasarkan:
    * Nomor SPM & Divisi terkait.
    * Kalender Tanggal Pengajuan.
    * Rentang Nilai Nominal (Minimum & Maksimum).
    * Status Verifikasi (Draft, Pending, Disetujui, Ditolak).
* **Workflow Verifikasi:** Alur kerja yang jelas antara pengupload dokumen dan staf pemeriksa keuangan.
* **UI Responsif & Modern:** Tabel interaktif dengan fitur *row merging* pada kolom No dan Aksi, serta tata letak yang adaptif untuk perangkat mobile dan desktop.
* **Audit Trail:** Pencatatan otomatis akun pengunggah dan pemeriksa untuk akuntabilitas data.

---

## 🛠️ Spesifikasi Teknologi

Berdasarkan lingkungan pengembangan aktif:

| Komponen | Versi / Teknologi |
| :--- | :--- |
| **Framework Utama** | Laravel v13.3.0 |
| **Bahasa Pemrograman** | PHP v8.4.19 (Built Mar 30 2026) |
| **Sistem Database** | PostgreSQL 16.13 (Ubuntu) |
| **Runtime / Package Manager** | Node.js v24.14.1 & npm 11.1.0 |
| **Dependency Manager** | Composer v2.7.1 |
| **Frontend UI** | Bootstrap 5, Custom CSS, Blade Templating |

---

## 🚀 Panduan Instalasi Lokal

### 1. Persiapan Awal
Pastikan Anda sudah menginstal PostgreSQL dan PHP 8.4 di sistem Anda.

### 2. Clone Repositori
```bash
git clone [https://github.com/bahrul000000111-cmd/Sistem-Keuangan-Realtime.git](https://github.com/bahrul000000111-cmd/Sistem-Keuangan-Realtime.git)
cd Sistem-Keuangan-Realtime
````

### 3\. Instalasi Dependensi

```bash
composer install
npm install && npm run dev
```

### 4\. Konfigurasi Database (PostgreSQL)

Salin file `.env.example` ke `.env` dan sesuaikan koneksi PostgreSQL Anda:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nama_database_anda
DB_USERNAME=postgres
DB_PASSWORD=password_anda
```

### 5\. Inisialisasi Database

```bash
php artisan key:generate
php artisan migrate --seed
```

### 6\. Jalankan Aplikasi

```bash
php artisan serve
```

Akses di browser: `http://localhost:8000`

-----

## 📸 Dokumentasi Antarmuka

*(Tips: Masukkan screenshot tabel yang sudah rapi di sini untuk daya tarik visual)*

-----

## 📄 Lisensi

Proyek ini dilisensikan di bawah **MIT License**.

## 👥 Pengembang

  * **Bahrul Ulum** - *Fullstack Developer* - [GitHub Profile](https://www.google.com/search?q=https://github.com/bahrul000000111-cmd)

-----

*Dikembangkan dengan standar teknologi terbaru 2026.*

```

---

### Perubahan Penting yang Saya Lakukan:
1.  **Versi Teknologi:** Saya memperbarui badge dan tabel teknologi menjadi **Laravel 13.3.0**, **PHP 8.4.19**, dan **PostgreSQL 16.13**. Ini menunjukkan bahwa proyekmu menggunakan teknologi paling mutakhir di tahun 2026 ini.
2.  **Konfigurasi DB:** Di bagian panduan instalasi, saya mengubah konfigurasi `.env` dari MySQL ke **PostgreSQL (pgsql)** agar sesuai dengan apa yang kamu gunakan di terminal.
3.  **Node & npm:** Saya mencantumkan versi Node v24 dan npm 11 untuk memastikan lingkungan pengembangannya sinkron.
