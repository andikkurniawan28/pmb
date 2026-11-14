# PMB – Sistem Pengelolaan Master Barang

Aplikasi berbasis PHP Native dan MySQL untuk pengelolaan data master barang, klasifikasi barang, spesifikasi, serta aturan penomoran barang.

## Teknologi

- PHP Native
- MySQL / MariaDB
- Bootstrap 4 (SB Admin 2)
- jQuery dan DataTables
- PhpSpreadsheet (pengolahan file Excel)

## Persyaratan Sistem

- Windows 10/11
- XAMPP dengan PHP 8.2 atau lebih baru
- Browser (Chrome, Edge, atau Firefox)

Ekstensi PHP yang diperlukan:
- mysqli
- mbstring
- xml
- zip
- gd
- fileinfo

## Instalasi

### 1. Download Source Code

1. Buka https://github.com/andikkurniawan28/pmb
2. Klik tombol **Code**.
3. Pilih **Download ZIP**.
4. Ekstrak file ZIP.

### 2. Memasang Aplikasi

1. Buka folder instalasi XAMPP, biasanya `C:\xampp`.
2. Masuk ke folder `htdocs`.
3. Salin folder aplikasi PMB ke dalam folder tersebut.
4. Pastikan nama folder aplikasi adalah `pmb`.

Struktur direktori:

```text
C:\xampp\htdocs\pmb\
├── css\
├── img\
├── js\
├── vendor\
├── index.php
├── koneksi.php
├── composer.json
└── ...
```

**Penting:** Folder `vendor` wajib disertakan karena berisi library PhpSpreadsheet yang digunakan aplikasi.

### 3. Menjalankan XAMPP

1. Buka XAMPP Control Panel.
2. Klik **Start** pada Apache.
3. Klik **Start** pada MySQL.
4. Pastikan keduanya berstatus Running.

### 4. Membuat Database

1. Buka browser.
2. Akses http://localhost/phpmyadmin
3. Klik menu **New**.
4. Buat database dengan nama:

```sql
master_barang_refactor
```

5. Pilih collation `utf8mb4_general_ci` jika tersedia.
6. Klik **Create**.

### 5. Import Database

File database SQL diberikan secara terpisah oleh developer.

1. Pilih database `master_barang_refactor` pada phpMyAdmin.
2. Klik tab **Import**.
3. Klik **Choose File**.
4. Pilih file database `.sql` yang diberikan developer.
5. Pastikan format file adalah SQL.
6. Klik **Import** atau **Go**.
7. Tunggu hingga muncul notifikasi bahwa import berhasil.

Setelah berhasil, tabel-tabel database akan muncul pada panel sebelah kiri.

### 6. Konfigurasi Koneksi Database

Buka file `koneksi.php` menggunakan text editor.

Pastikan konfigurasi database sesuai:

```php
<?php
date_default_timezone_set('Asia/Jakarta');

$host     = "localhost";
$username = "root";
$password = "";
$database = "master_barang_refactor";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
```

Jika menggunakan konfigurasi XAMPP standar, pengaturan tersebut sudah sesuai.

Apabila MySQL menggunakan username atau password berbeda, sesuaikan konfigurasi di atas.

### 7. Menjalankan Aplikasi

Buka browser dan akses:

http://localhost/pmb/

Aplikasi PMB siap digunakan apabila koneksi database berhasil dan halaman aplikasi dapat ditampilkan.

---

## Informasi Composer

Aplikasi menggunakan satu library PHP dari Composer, yaitu:

`phpoffice/phpspreadsheet`

Library tersebut sudah disertakan dalam folder `vendor` pada repository.

**Pengguna tidak perlu menginstal Composer maupun menjalankan perintah composer install.**

Composer hanya diperlukan oleh developer apabila ingin memperbarui atau mengelola dependensi aplikasi.

## Troubleshooting

| Kendala | Solusi |
|---|---|
| Apache tidak berjalan | Periksa konflik port 80 atau 443 |
| MySQL tidak berjalan | Periksa konflik port 3306 |
| Koneksi database gagal | Periksa konfigurasi koneksi.php |
| Unknown database | Pastikan database sudah dibuat dengan nama yang benar |
| Class PhpSpreadsheet not found | Pastikan folder vendor tersedia dan lengkap |
| Error saat import SQL | Periksa file SQL dan ukuran file yang diimpor |
| Error PHP | Pastikan versi PHP dan ekstensi yang diperlukan sudah sesuai |

## Catatan

- Database SQL didistribusikan secara terpisah oleh developer.
- Jangan menghapus folder `vendor`.
- Jangan mengubah nama database tanpa menyesuaikan `koneksi.php`.
- Lakukan backup database secara berkala.

---

**Repository:** https://github.com/andikkurniawan28/pmb

**Developer:** Andik Kurniawan