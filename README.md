# Sistem Informasi Musholla

Aplikasi admin untuk pengelolaan musholla: struktur organisasi, jadwal imam, jadwal adzan, jadwal pengajian, dan data infaq mingguan.

## Stack
- PHP 8+ (OOP sederhana, MVC ringan)
- MySQL
- Bootstrap 5, DataTables, Font Awesome

## Struktur Folder
```
sistem-informasi-musholla/
├── database/        # SQL schema + seed
├── backend/         # config, auth, controllers, models, helpers
├── frontend/        # views (login, dashboard, CRUD)
├── index.php        # entry → redirect ke frontend
└── README.md
```

## Cara Instalasi

### 1. Salin Project
Letakkan folder `sistem-informasi-musholla` ke:
- **XAMPP**: `C:\xampp\htdocs\`
- **Laragon**: `C:\laragon\www\`

### 2. Buat Database
1. Buka phpMyAdmin → http://localhost/phpmyadmin
2. Buat database baru atau langsung import file:
   `database/db_musholla.sql`
3. File SQL akan otomatis membuat database `db_musholla` lengkap dengan tabel + data dummy.

### 3. Konfigurasi Database
File: `backend/config/koneksi.php`
```php
private $host = 'localhost';
private $user = 'root';
private $pass = '';
private $db   = 'db_musholla';
```
Sesuaikan jika perlu.

### 4. Jalankan
Akses di browser:
```
http://localhost/sistem-informasi-musholla/
```

### 5. Login
- **Username**: `admin`
- **Password**: `admin123`

## Fitur
1. **Login Admin** – session, hashing password (bcrypt), prepared statement.
2. **Dashboard** – total pengurus, jadwal imam hari ini, pengajian terdekat, total infaq mingguan & bulanan.
3. **CRUD Pengurus** – relasi ke tabel jabatan.
4. **CRUD Jadwal Imam** – pilih waktu sholat (Subuh–Isya).
5. **CRUD Jadwal Adzan** – termasuk jam adzan & muadzin.
6. **CRUD Pengajian** – tema, pemateri, tanggal, lokasi, deskripsi.
7. **CRUD Infaq** – format Rupiah otomatis, total minggu/bulan otomatis.
8. **Laporan Infaq** – rekap mingguan + cetak.

## Keamanan
- Password disimpan dengan `password_hash()` (bcrypt).
- Semua query memakai **prepared statement** (mysqli) → aman SQL injection.
- Input disanitasi via `htmlspecialchars()`.
- Cek session di setiap halaman admin.

## Catatan
- Tested pada PHP 8.0+ dan MySQL 5.7+ / MariaDB 10+.
- Apabila base URL terdeteksi salah, sesuaikan fungsi `base_url()` di
  `backend/helpers/functions.php`.
