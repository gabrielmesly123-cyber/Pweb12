# BIMBINGKU

Aplikasi web manajemen kursus dan bimbingan belajar berbasis PHP Native, MySQL/MariaDB, dan Bootstrap 5.

## Fitur

- Login berbasis role: Admin Pusat, Admin Cabang, Pengajar, Siswa, dan Keuangan
- Dashboard statistik
- Pendaftaran siswa publik dengan upload foto dan bukti pembayaran
- Persetujuan pendaftaran oleh admin
- Manajemen cabang dan kelas
- Presensi, nilai tugas/kuis/ujian, dan materi pembelajaran
- Verifikasi pembayaran
- Pengumuman
- Kartu member digital dengan QR Code dan cetak browser

## Persyaratan

- XAMPP Apache + PHP 8+ + MySQL/MariaDB
- Ekstensi PHP `mysqli`
- Browser modern

## Instalasi XAMPP

1. Letakkan folder proyek di `C:\xampp2\htdocs\Pweb12`.
2. Jalankan Apache dan MySQL pada XAMPP.
3. Buka phpMyAdmin: `http://localhost/phpmyadmin`.
4. Buka tab **SQL**, lalu copy seluruh isi `database/bimbingku.sql` dan jalankan.
5. Pastikan koneksi database di `includes/config.php` sesuai XAMPP:

```php
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'course_management';
```

6. Buka aplikasi: `http://localhost/Pweb12/`.

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin Pusat | `admin@bimbingku.id` | `admin123` |
| Admin Cabang | `cabang@bimbingku.id` | `cabang123` |
| Pengajar | `guru@bimbingku.id` | `guru123` |
| Siswa | `siswa@bimbingku.id` | `siswa123` |
| Keuangan | `keuangan@bimbingku.id` | `keuangan123` |

## Struktur

```text
Pweb12/
├── auth/                 Login dan logout
├── assets/css/           Tampilan aplikasi
├── database/bimbingku.sql Database siap copy-paste
├── includes/             Konfigurasi, session, CSRF, layout
├── modules/              Kelas, presensi, nilai, materi, pembayaran, dan lainnya
├── uploads/              File foto, bukti, dan materi
├── dashboard.php         Dashboard role
├── register.php          Pendaftaran publik
└── member_card.php       Kartu member digital
```

## Keamanan

- Password menggunakan `password_hash()` bcrypt
- Login menggunakan PHP session
- Operasi POST dilindungi CSRF
- Query database menggunakan prepared statements
- Upload dibatasi tipe dan ukuran file
- Proteksi halaman berdasarkan role

## Catatan

- Pendaftaran siswa publik tidak otomatis membuat akun login. Admin harus menerima pendaftaran terlebih dahulu.
- QR member menggunakan nomor kartu lokal dan dapat dicetak dari browser.
- Untuk membentuk akun siswa baru setelah pendaftaran diterima, tambahkan user melalui admin secara terpisah pada pengembangan lanjutan.
