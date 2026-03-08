# CRUD Barang (PHP Native)

Aplikasi web sederhana berbasis **PHP + MySQL** untuk mengelola data barang dengan 2 level akses:
- **Admin**: kelola data barang dan data user
- **User**: hanya melihat daftar barang (view only)

Aplikasi ini cocok untuk latihan CRUD, autentikasi dasar, dan manajemen hak akses berbasis session.

## Fitur Utama

- Login dan registrasi terpisah untuk **admin** dan **user**
- Dashboard admin berisi ringkasan:
  - total jenis barang
  - total stok barang
  - total user
- CRUD data barang (tambah, lihat, edit, hapus)
- CRUD data user oleh admin (tambah, lihat, edit, hapus)
- Dashboard user untuk melihat daftar barang dan status stok
- Proteksi halaman menggunakan `$_SESSION` sesuai role
- Tampilan menggunakan Bootstrap 5 + CSS custom (`style.css`)

## Teknologi

- PHP (native/procedural)
- MySQL / MariaDB
- Bootstrap 5 (CDN)
- XAMPP (Apache + MySQL)

## Struktur Folder

```text
crud-barang/
|-- index.php
|-- style.css
|-- README.md
|-- config/
|   `-- koneksi.php
|-- auth/
|   |-- login_admin.php
|   |-- login_user.php
|   |-- register_admin.php
|   |-- register_user.php
|   |-- proses_login_admin.php
|   |-- proses_login_user.php
|   |-- proses_register_admin.php
|   |-- proses_register_user.php
|   `-- logout.php
|-- admin/
|   |-- dashboard.php
|   |-- barang.php
|   |-- tambah_barang.php
|   |-- edit_barang.php
|   |-- hapus_barang.php
|   |-- users.php
|   |-- tambah_user.php
|   |-- edit_user.php
|   `-- hapus_user.php
`-- user/
    `-- dashboard.php
```

## Persiapan & Instalasi (XAMPP)

1. Simpan project di:
   - `C:\xampp\htdocs\crud-barang`
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buat database baru di phpMyAdmin dengan nama:
   - `crud_barang`
4. Import/eksekusi SQL berikut untuk membuat tabel.
5. Pastikan konfigurasi koneksi di `config/koneksi.php` sesuai environment Anda.
6. Akses aplikasi melalui browser:
   - `http://localhost/crud-barang/`

## Skema Database (SQL)

```sql
CREATE DATABASE IF NOT EXISTS crud_barang;
USE crud_barang;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0
);
```

## Alur Penggunaan

1. Buka `http://localhost/crud-barang/`.
2. Pilih login/registrasi sebagai **Admin** atau **User**.
3. Jika login sebagai admin:
   - masuk ke dashboard admin
   - kelola data barang
   - kelola data user
4. Jika login sebagai user:
   - masuk ke dashboard user
   - melihat daftar barang saja

## Catatan Keamanan

Implementasi saat ini masih untuk pembelajaran. Beberapa peningkatan yang disarankan:
- Gunakan `password_hash()` dan `password_verify()` (jangan simpan password plain text).
- Gunakan prepared statement (`mysqli_prepare`) untuk mencegah SQL injection.
- Tambahkan validasi input yang lebih ketat di sisi server.
- Batasi akses berdasarkan role di semua endpoint aksi.

## Pengembangan Lanjutan (Opsional)

- Tambah fitur pencarian dan pagination data barang
- Tambah laporan stok minimum
- Tambah logging aktivitas admin
- Migrasi ke arsitektur MVC/Framework (misalnya Laravel)

## Lisensi

Project ini bebas digunakan untuk keperluan belajar dan pengembangan pribadi.
