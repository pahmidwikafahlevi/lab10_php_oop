# Praktikum 10: PHP OOP dan Framework Modular

**Nama:** PAHMI DWIKA FAHLEVI
**NIM:** 312510389  
**Kelas:** I253C
**Mata Kuliah:** Pemrograman Web  

---

## Deskripsi Project
Repository **Lab10Web** berisi implementasi konsep *Object-Oriented Programming* (OOP) pada PHP yang dikembangkan menjadi kerangka aplikasi web CRUD (*Create, Read, Update, Delete*) modular. Aplikasi ini menerapkan pemisahan komponen antara pustaka class (`Form` dan `Database`), konfigurasi koneksi, tata letak template bersama, modul fitur, serta mekanisme *front controller* dan *whitelist routing* menggunakan `.htaccess`.

## Kebutuhan Perangkat
* **Web Server:** Apache (XAMPP / Laragon) dengan modul `mod_rewrite` aktif
* **Bahasa Pemrograman:** PHP >= 8.0
* **Database:** MySQL / MariaDB
* **Editor & Browser:** Visual Studio Code dan Web Browser (Chrome/Edge/Firefox)

## Instalasi & Konfigurasi Database
1. Salin atau *clone* repository ini ke dalam direktori root web server (`C:\xampp\htdocs\lab10_php_oop`).
2. Jalankan layanan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), buat database baru bernama `latihan_oop`, lalu jalankan perintah SQL berikut:

```sql
CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
Sesuaikan kredensial koneksi database pada file config.php:
<?php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
?>

Struktur Folder

lab10_php_oop/
├── .htaccess               # Aturan URL rewrite Apache
├── config.php              # Konfigurasi koneksi database
├── index.php               # Front controller dan whitelist router
├── mobil.php               # Praktik awal class dan object Mobil
├── Mahasiswa.php           # Latihan 1: Class dan object Mahasiswa
├── form_input.php          # Latihan 2: Implementasi form dinamis & POST
├── uji_db.php              # Latihan 3: Pengujian koneksi dan operasi Database
├── class/
│   ├── Database.php        # Class library koneksi & query MySQLi (prepared statement)
│   └── Form.php            # Class library pembangkit elemen form HTML dinamis
├── module/
│   └── artikel/
│       ├── index.php       # Halaman daftar artikel (Read)
│       ├── tambah.php      # Halaman tambah artikel (Create)
│       ├── ubah.php        # Halaman ubah artikel (Update)
│       └── hapus.php       # Proses hapus artikel (Delete)
└── template/
    ├── header.php          # Komponen header dan CSS layout
    ├── sidebar.php         # Komponen navigasi menu samping
    └── footer.php          # Komponen footer halaman

Daftar Route

URL Endpoint:                          	    File Modul Tujuan	                           Fungsi
/lab10_php_oop/artikel/index	          module/artikel/index.php	         Menampilkan seluruh data artikel
/lab10_php_oop/artikel/tambah	          module/artikel/tambah.php	         Menampilkan form & menyimpan artikel baru
/lab10_php_oop/artikel/ubah?id={id}	      module/artikel/ubah.php	         Menampilkan form & memperbarui data artikel
/lab10_php_oop/artikel/hapus?id={id}      module/artikel/hapus.php	         Menghapus data artikel berdasarkan ID

Langkah Pengujian

-Pengujian Latihan OOP: Akses http://localhost/lab10_php_oop/mobil.php, Mahasiswa.php, form_input.php, dan uji_db.php untuk memverifikasi pembuatan object, pemrosesan form POST, serta koneksi database.
-Pengujian CRUD Modular: Akses http://localhost/lab10_php_oop/artikel/index, lalu uji penambahan data melalui menu Tambah Artikel, pengubahan data melalui tombol Ubah, dan penghapusan data melalui tombol Hapus.
-Pengujian Whitelist Routing & 404: Akses URL yang tidak terdaftar pada router seperti http://localhost/lab10_php_oop/admin/rahasia dan pastikan sistem menampilkan respons HTTP 404 - Modul atau halaman tidak ditemukan.

Kendala dan Solusi

Kendala: Permintaan URL bersih (tanpa index.php) menghasilkan error 404 Not Found bawaan Apache.
Solusi: Mengaktifkan modul mod_rewrite dan mengatur AllowOverride All pada konfigurasi Apache (httpd.conf), serta memastikan nilai RewriteBase /lab10_php_oop/ di dalam .htaccess sesuai dengan nama folder proyek di htdocs.
