# 🐾 Pawseja — Sistem Manajemen Hewan Peliharaan

Aplikasi web berbasis PHP untuk mengelola data hewan peliharaan, booking layanan, pengingat jadwal, dan riwayat perawatan.

---

## 🚀 Cara Instalasi

### 1. Persyaratan
- PHP 7.4 atau lebih baru
- MySQL / MariaDB
- Web server: Apache / XAMPP / WAMP / Laragon

### 2. Setup Database
1. Buka **phpMyAdmin** atau MySQL CLI
2. Jalankan file `pawseja_db.sql`:
   ```sql
   SOURCE /path/to/pawseja/pawseja_db.sql;
   ```
   Atau import via phpMyAdmin → Import → pilih `pawseja_db.sql`

### 3. Konfigurasi Koneksi
Edit file `koneksi.php`:
```php
define('DB_HOST', 'localhost');   // host database
define('DB_USER', 'root');        // username MySQL
define('DB_PASS', '');            // password MySQL
define('DB_NAME', 'pawseja_db'); // nama database
```

### 4. Jalankan Aplikasi
Letakkan folder `pawseja/` di dalam:
- XAMPP: `C:/xampp/htdocs/pawseja/`
- WAMP: `C:/wamp64/www/pawseja/`
- Laragon: `C:/laragon/www/pawseja/`

Akses via browser: `http://localhost/pawseja/`

---

## 📁 Struktur File

```
pawseja/
├── index.php           → Landing page
├── login.php           → Halaman login
├── register.php        → Halaman daftar akun
├── logout.php          → Proses logout
├── dashboard.php       → Dashboard utama
├── koneksi.php         → Koneksi database & helper
├── hewan.php           → Daftar hewan
├── hewan_tambah.php    → Form tambah hewan
├── hewan_edit.php      → Form edit hewan
├── hewan_hapus.php     → Proses hapus hewan
├── booking.php         → Daftar booking
├── booking_tambah.php  → Form buat booking
├── booking_edit.php    → Form edit booking
├── booking_hapus.php   → Proses hapus booking
├── reminder.php        → Kelola reminder
├── riwayat.php         → Riwayat layanan
├── pawseja_db.sql      → Skema database
├── assets/
│   ├── css/style.css   → Stylesheet utama
│   └── js/script.js    → JavaScript
└── layout/
    ├── header.php      → HTML head & opening body
    ├── navbar.php      → Navigasi atas
    ├── sidebar.php     → Menu samping
    └── footer.php      → Footer & closing tags
```

---

## ✨ Fitur

| Fitur | Keterangan |
|-------|-----------|
| 🔐 Auth | Register & Login dengan password terenkripsi |
| 🐾 Hewan | CRUD data hewan (nama, jenis, ras, usia, berat) |
| 📅 Booking | Buat & kelola jadwal layanan dengan status |
| 🔔 Reminder | Pengingat vaksin, obat, check-up |
| 📋 Riwayat | Rekam jejak perawatan dengan filter |
| 📊 Dashboard | Statistik ringkas & aktivitas terbaru |

---

## 🔑 Akun Default (Sample)
- **Email:** admin@pawseja.com  
- **Password:** Buat akun baru via halaman Register

---

## 🎨 Desain
- Font: Playfair Display + Nunito
- Palet warna: Warm cream, amber, teal
- Responsif untuk mobile & desktop
