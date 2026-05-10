# SIMDA — Sistem Informasi Manajemen Data Pegawai

Proyek uji kompetensi LSP Junior Web Programmer  
**Stack**: PHP Native · MySQL · Bootstrap 5 · Chart.js · SweetAlert2

---

## Struktur Folder

```
simda/
├── index.php               # Daftar pegawai (halaman utama)
├── create.php              # Form tambah pegawai
├── edit.php                # Form edit pegawai (?id=N)
├── delete.php              # Endpoint hapus (POST only)
├── dashboard.php           # Dashboard grafik statistik
│
├── app/
│   ├── controllers/
│   │   ├── PegawaiController.php   # Logika CRUD pegawai
│   │   └── DashboardController.php # Logika dashboard
│   │
│   ├── models/
│   │   └── PegawaiModel.php        # Akses database (PDO)
│   │
│   └── views/
│       ├── layouts/
│       │   ├── header.php          # Template header + navbar
│       │   └── footer.php          # Template footer + JS imports
│       ├── pegawai/
│       │   ├── index.php           # Tabel daftar pegawai
│       │   ├── create.php          # Form tambah
│       │   └── edit.php            # Form edit
│       └── dashboard/
│           └── index.php           # Halaman dashboard grafik
│
├── config/
│   └── database.php        # Konfigurasi koneksi PDO MySQL
│
├── assets/
│   ├── css/
│   │   └── style.css       # Stylesheet kustom
│   └── js/
│       └── app.js          # JavaScript (SweetAlert, Chart.js, Filter)
│
└── sql/
    └── simda.sql           # Script database + seed data
```

---

## Cara Instalasi

### 1. Prasyarat
- XAMPP / WAMP / Laragon (PHP 8.1+, MySQL 5.7+)
- Browser modern (Chrome/Firefox/Edge)

### 2. Clone/Copy Project
Salin folder `simda/` ke direktori web server:
- XAMPP: `C:/xampp/htdocs/simda/`
- WAMP: `C:/wamp64/www/simda/`

### 3. Setup Database
1. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`)
2. Klik **New** → buat database `simda`
3. Klik tab **Import**
4. Pilih file `sql/simda.sql`
5. Klik **Go / Impor**

### 4. Konfigurasi Database
Edit file `config/database.php` sesuai pengaturan server Anda:
```php
define('DB_HOST', 'localhost');  // Host database
define('DB_NAME', 'simda');      // Nama database
define('DB_USER', 'root');       // Username (default XAMPP: root)
define('DB_PASS', '');           // Password (default XAMPP: kosong)
```

### 5. Akses Aplikasi
Buka browser → `http://localhost/simda/`

---

## Fitur Aplikasi

| Fitur | Keterangan |
|-------|-----------|
| Tambah Pegawai | Form dengan validasi server + client-side |
| Daftar Pegawai | Tabel dengan filter nama, gender, pendidikan |
| Edit Pegawai | Form pre-fill data lama |
| Hapus Pegawai | Konfirmasi via SweetAlert2 |
| Dashboard | 3 grafik: Gender (Donut), Pendidikan (Bar), Usia (Bar Horizontal) |

---

## Teknologi & Library

| Teknologi | Versi | Fungsi |
|-----------|-------|--------|
| PHP | 8.1+ | Backend / server-side |
| MySQL | 5.7+ | Database |
| Bootstrap | 5.3.2 | UI framework responsif |
| Bootstrap Icons | 1.11.3 | Ikon vektor |
| Chart.js | 4.4.2 | Visualisasi grafik |
| SweetAlert2 | 11 | Popup konfirmasi hapus |
| PDO | Native | Koneksi database aman |

---

## Best Practices yang Diterapkan

1. **MVC Pattern** — Pemisahan Controller, Model, dan View
2. **Prepared Statements (PDO)** — Mencegah SQL Injection
3. **htmlspecialchars()** — Mencegah XSS di semua output
4. **Server-side Validation** — Validasi data di PHP (tidak hanya JS)
5. **Flash Messages** — Notifikasi setelah operasi CRUD
6. **POST-only Delete** — Hapus data hanya via POST method
7. **Responsive Design** — Tampil baik di mobile dan desktop
8. **Clean Code** — Penamaan variabel deskriptif, komentar jelas
9. **Static Singleton** — Koneksi DB tidak dibuat berulang
10. **Strict Mode JS** — `'use strict'` di JavaScript

---

## Kontak & Informasi Proyek

- **Jenis Proyek**: Uji Kompetensi LSP Junior Web Programmer
- **Skema Sertifikasi**: Junior Web Programmer
- **Tanggal**: 2025
