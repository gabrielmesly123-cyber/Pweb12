# LAPORAN WEBSITE BIMBINGKU

## Sistem Manajemen Kursus dan Bimbingan Belajar

| Informasi | Keterangan |
|---|---|
| Nama Aplikasi | BIMBINGKU |
| Jenis Aplikasi | Sistem Manajemen Kursus & Bimbingan Belajar Berbasis Web |
| Database | MySQL / MariaDB |
| Framework | PHP Native |
| Front-end | HTML5, CSS3, Bootstrap 5, JavaScript |
| Lingkungan Pengembangan | XAMPP |
| Lokasi Database | `course_management` |

---

## 1. Pendahuluan

BIMBINGKU adalah aplikasi web untuk membantu pengelolaan kegiatan kursus dan bimbingan belajar secara terpadu. Sistem ini menghubungkan admin pusat, admin cabang, pengajar, siswa, dan petugas keuangan dalam satu platform.

Permasalahan utama yang diselesaikan aplikasi ini meliputi:

- Pendaftaran siswa masih dilakukan secara manual.
- Data siswa, cabang, kelas, dan pengajar belum terintegrasi.
- Presensi dan nilai sulit direkap secara terpusat.
- Bukti serta status pembayaran membutuhkan proses verifikasi.
- Materi pembelajaran sulit didistribusikan.
- Informasi pengumuman dan kartu member siswa belum terpusat.

---

## 2. Tujuan

Tujuan pengembangan BIMBINGKU adalah:

1. Menyediakan pendaftaran siswa secara online.
2. Mengelola cabang, pengajar, kelas, dan enrollment siswa.
3. Mempermudah pencatatan presensi dan nilai.
4. Menyediakan materi pembelajaran per kelas.
5. Mempermudah verifikasi pembayaran.
6. Menampilkan pengumuman sesuai hak akses role.
7. Membuat kartu member digital siswa yang dapat dicetak.
8. Menerapkan autentikasi dan pembatasan akses berbasis role.

---

## 3. Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Back-end | PHP 8 Native |
| Database | MySQL / MariaDB |
| Front-end | HTML5, CSS3, Bootstrap 5 |
| JavaScript | Bootstrap Bundle dan JavaScript dasar |
| Autentikasi | PHP Session |
| Password | Bcrypt melalui `password_hash()` |
| Server | Apache XAMPP |

---

## 4. Cara Instalasi

### Persyaratan

- XAMPP dengan Apache, MySQL, dan PHP 8 atau lebih baru.
- Ekstensi PHP `mysqli`.
- Browser seperti Google Chrome atau Microsoft Edge.

### Langkah Instalasi

1. Letakkan folder proyek pada:

   ```text
   C:\xampp2\htdocs\Pweb12
   ```

2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.

3. Buka phpMyAdmin:

   ```text
   http://localhost/phpmyadmin
   ```

4. Pilih tab **SQL**, buka file:

   ```text
   database/bimbingku.sql
   ```

5. Salin seluruh isi file SQL tersebut ke halaman SQL phpMyAdmin, kemudian jalankan.

6. Pastikan koneksi database pada `includes/config.php` sesuai dengan konfigurasi XAMPP:

   ```php
   $DB_HOST = '127.0.0.1';
   $DB_USER = 'root';
   $DB_PASS = '';
   $DB_NAME = 'course_management';
   ```

7. Buka aplikasi melalui browser:

   ```text
   http://localhost/Pweb12/
   ```

---

## 5. Akun Pengujian

| Role | Email | Password |
|---|---|---|
| Admin Pusat | `admin@bimbingku.id` | `admin123` |
| Admin Cabang | `cabang@bimbingku.id` | `cabang123` |
| Pengajar | `guru@bimbingku.id` | `guru123` |
| Siswa | `siswa@bimbingku.id` | `siswa123` |
| Keuangan | `keuangan@bimbingku.id` | `keuangan123` |

---

## 6. Struktur Folder

```text
Pweb12/
├── auth/
│   ├── login.php
│   └── logout.php
├── assets/
│   └── css/
│       └── style.css
├── database/
│   └── bimbingku.sql
├── includes/
│   ├── config.php
│   ├── footer.php
│   ├── header.php
│   └── helpers.php
├── modules/
│   ├── announcements.php
│   ├── attendance.php
│   ├── branches.php
│   ├── classes.php
│   ├── grades.php
│   ├── materials.php
│   ├── payments.php
│   └── registrations.php
├── uploads/
│   ├── materials/
│   ├── payments/
│   └── students/
├── dashboard.php
├── index.php
├── member_card.php
├── register.php
└── README.md
```

---

## 7. Modul dan Fitur

### 7.1 Autentikasi dan Hak Akses

Aplikasi menggunakan PHP session untuk autentikasi. Setiap pengguna diarahkan ke dashboard setelah login. Akses modul dibatasi berdasarkan role melalui fungsi `require_login()` dan `require_role()`.

Role yang tersedia:

- Admin Pusat
- Admin Cabang
- Pengajar
- Siswa
- Keuangan

### 7.2 Pendaftaran Siswa

Calon siswa dapat mengakses halaman pendaftaran publik dan mengisi:

- Nama lengkap
- Tanggal lahir
- Alamat
- Email
- Nomor telepon
- Cabang
- Kelas
- Foto siswa
- Bukti pembayaran
- Catatan

Foto dibatasi format JPG/PNG dengan ukuran maksimal 2 MB. Bukti pembayaran dibatasi format JPG/PNG/PDF dengan ukuran maksimal 4 MB.

Status pendaftaran:

- Menunggu
- Diterima
- Ditolak

Pendaftaran yang diterima dapat digunakan sebagai enrollment aktif pada kelas yang dipilih.

### 7.3 Dashboard

Dashboard menampilkan ringkasan data:

- Total siswa
- Jumlah kelas aktif
- Pendaftaran yang masih menunggu
- Pembayaran yang telah diterima
- Pengumuman terbaru
- Tautan akses cepat

<img width="2880" height="1238" alt="image" src="https://github.com/user-attachments/assets/8a588185-3698-47a1-b606-9d8d40bf352e" />


### 7.4 Manajemen Cabang

Admin Pusat dapat menambah dan mengelola data cabang, meliputi:

- Nama cabang
- Alamat
- Telepon
- Email
- Status aktif atau nonaktif

### 7.5 Manajemen Kelas

Modul kelas digunakan untuk mengelola:

- Nama kelas
- Cabang
- Pengajar
- Hari jadwal
- Jam jadwal
- Status kelas

Kelas dapat berstatus Aktif, Selesai, atau Nonaktif.

### 7.6 Presensi

Pengajar dan admin dapat memilih kelas dan tanggal untuk mencatat kehadiran siswa. Status presensi tersedia:

- Hadir
- Izin
- Alfa

Satu siswa hanya memiliki satu record presensi untuk kombinasi kelas dan tanggal yang sama.

### 7.7 Manajemen Nilai

Nilai yang tersedia meliputi:

- Nilai tugas
- Nilai kuis
- Nilai ujian
- Nilai akhir
- Catatan pengajar

Nilai akhir dihitung berdasarkan bobot:

```text
Nilai Akhir = (Tugas × 20%) + (Kuis × 30%) + (Ujian × 50%)
```

### 7.8 Materi Pembelajaran

Pengajar dan admin dapat mengunggah materi per kelas. Materi mendukung dokumen PDF, Word, PowerPoint, dan video MP4 dengan batas ukuran 20 MB.

Siswa dapat melihat daftar materi dan mengunduh file yang tersedia.

### 7.9 Verifikasi Pembayaran

Petugas keuangan dan admin dapat memeriksa daftar pembayaran beserta bukti file. Status pembayaran:

- Menunggu
- Diterima
- Ditolak

Sistem mencatat user yang melakukan verifikasi beserta waktu verifikasi.

### 7.10 Pengumuman

Admin dapat membuat pengumuman untuk:

- Semua role
- Siswa
- Pengajar
- Admin Cabang
- Keuangan

Pengumuman ditampilkan pada modul yang sesuai dengan role pengguna.

### 7.11 Kartu Member Siswa

Sistem menyediakan kartu member berisi:

- Nama siswa
- Nomor kartu
- Foto
- Kelas
- Cabang
- QR Code

Kartu dapat dilihat dan dicetak langsung melalui browser.

---

## 8. Struktur Database

Database utama bernama `course_management`.

### Tabel Utama

| Tabel | Fungsi |
|---|---|
| `roles` | Penyimpanan role pengguna |
| `users` | Akun dan autentikasi pengguna |
| `branches` | Data cabang |
| `students` | Data calon siswa dan siswa |
| `teachers` | Data pengajar |
| `classes` | Data kelas dan jadwal |
| `enrollments` | Relasi siswa dan kelas |
| `attendance` | Data kehadiran siswa |
| `grades` | Data nilai siswa |
| `payments` | Data pembayaran dan verifikasi |
| `materials` | Materi pembelajaran |
| `announcements` | Pengumuman |
| `member_cards` | Kartu member siswa |
| `notifications` | Notifikasi internal |
| `material_accesses` | Riwayat akses materi |

### Relasi Utama

- `roles` memiliki banyak `users`.
- `branches` memiliki banyak `users`, `students`, dan `classes`.
- `users` dapat memiliki satu relasi `students` atau `teachers`.
- `classes` memiliki banyak `enrollments`, `attendance`, `grades`, `payments`, dan `materials`.
- `students` dapat memiliki banyak enrollment, presensi, nilai, dan pembayaran.
- `students` memiliki satu relasi unik dengan `member_cards`.

---

## 9. Pembatasan Akses Role

| Modul | Admin Pusat | Admin Cabang | Pengajar | Siswa | Keuangan |
|---|---|---|---|---|---|
| Dashboard | Ya | Ya | Ya | Ya | Ya |
| Cabang | Ya | Lihat | Tidak | Tidak | Tidak |
| Kelas | Kelola | Kelola cabang | Lihat | Lihat | Tidak |
| Pendaftaran | Kelola | Kelola cabang | Tidak | Tidak | Tidak |
| Presensi | Kelola | Kelola | Kelola | Tidak | Tidak |
| Nilai | Kelola | Kelola | Kelola | Lihat | Tidak |
| Materi | Kelola | Kelola | Kelola | Download | Tidak |
| Pembayaran | Kelola | Kelola | Tidak | Tidak | Kelola |
| Pengumuman | Kelola | Kelola | Lihat | Lihat | Lihat |
| Kartu Member | Kelola/Lihat | Kelola/Lihat | Tidak | Lihat milik sendiri | Tidak |

---

## 10. Keamanan

Penerapan keamanan pada aplikasi meliputi:

- Password disimpan menggunakan bcrypt.
- Login menggunakan PHP session.
- Session ID diregenerasi setelah login berhasil.
- Query database menggunakan prepared statements.
- Token CSRF digunakan pada form POST.
- Route dibatasi berdasarkan role.
- Validasi tipe dan ukuran file upload.
- Output HTML menggunakan `htmlspecialchars()` untuk mencegah XSS.
- Koneksi database menggunakan mysqli dengan mode error strict.

---

## 11. Uji Sistem

Pengujian yang telah dilakukan:

| Pengujian | Hasil |
|---|---|
| Import database SQL | Berhasil |
| Pembuatan tabel | Berhasil |
| Seed role dan akun demo | Berhasil |
| Koneksi PHP ke database | Berhasil |
| Halaman login dapat diakses | Berhasil |
| Halaman pendaftaran dapat diakses | Berhasil |
| Pemeriksaan sintaks seluruh file PHP | Berhasil |

Seluruh file PHP pada proyek telah lolos pemeriksaan sintaks menggunakan PHP CLI.

---

## 12. Keterbatasan

- Pendaftaran diterima belum otomatis membuat akun login siswa.
- Laporan export PDF/Excel belum diimplementasikan.
- QR Code menggunakan external QR Server dan membutuhkan koneksi internet.
- Fungsi chat/forum dan API mobile belum diimplementasikan.
- Pengiriman notifikasi email atau WhatsApp belum tersedia.

---

## 13. Pengembangan Selanjutnya

Pengembangan lanjutan yang dapat dilakukan:

- Otomatisasi akun siswa setelah pendaftaran diterima.
- Export laporan presensi, nilai, dan keuangan ke PDF/Excel.
- Audit log aktivitas pengguna.
- Notifikasi email dan WhatsApp.
- Pembuatan QR Code secara lokal.
- Modul forum atau chat.
- API mobile.
- Backup database otomatis.

---

## 14. Kesimpulan

Website BIMBINGKU telah berhasil diimplementasikan sebagai aplikasi manajemen kursus dan bimbingan belajar berbasis PHP dan MySQL. Sistem mencakup autentikasi role, pendaftaran siswa, manajemen cabang dan kelas, presensi, penilaian, materi, pembayaran, pengumuman, serta kartu member digital.

Database dapat dibuat langsung menggunakan file `database/bimbingku.sql` dan aplikasi dapat dijalankan pada XAMPP dengan konfigurasi standar.
