# Proyek Moneta - Aplikasi Pencatat Kas Kelas

Ini adalah aplikasi web sederhana untuk mencatat pemasukan dan pengeluaran kas, dibangun menggunakan PHP Native dan Tailwind CSS.

---

## 🚀 Instruksi Instalasi (Lokal/localhost)

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek di lingkungan lokal Anda (misalnya menggunakan XAMPP, WampServer, atau sejenisnya).

### 1. Prasyarat

- Web Server (Apache)
- PHP (versi 7.4 atau lebih baru direkomendasikan)
- MySQL atau MariaDB

### 2. Setup Database

1.  **Buka phpMyAdmin** atau klien database pilihan Anda.
2.  **Buat database baru** dengan nama `moneta`.
3.  Pilih database `moneta` yang baru saja dibuat.
4.  Klik tab **"Import"**.
5.  Pilih file `sql/moneta.sql` dari direktori proyek ini.
6.  Klik **"Go"** atau **"Import"** untuk menjalankan file SQL. Ini akan membuat tabel `users` dan `transaksi`.

### 3. Konfigurasi Koneksi

1.  Buka file `config/database.php`. Pastikan konfigurasinya sesuai dengan server lokal Anda (biasanya `root` dan tanpa password).
2.  Buka file `includes/header.php`. Pastikan `BASE_URL` diatur ke folder proyek Anda di localhost.
    ```php
    define('BASE_URL', 'http://localhost/moneta/');
    ```

### 4. Menjalankan Aplikasi

1.  Letakkan folder `moneta` di dalam direktori `htdocs` (untuk XAMPP) atau `www` (untuk WampServer).
2.  Buka browser Anda dan akses aplikasi melalui URL: `http://localhost/moneta/`

---

## 🌐 Panduan Deployment ke Hosting (Contoh: InfinityFree)

Setelah website berjalan lancar di localhost, ikuti langkah ini untuk membuatnya online.

### Langkah 1: Upload File Proyek

1.  Login ke akun InfinityFree Anda.
2.  Buka **File Manager**.
3.  Masuk ke dalam folder `htdocs`. **PENTING: Jangan hapus file yang sudah ada di dalamnya.**
4.  Upload **semua file dan folder** dari dalam folder `moneta` Anda ke direktori `htdocs` ini.

### Langkah 2: Setup Database di Hosting

1.  Kembali ke Control Panel InfinityFree, cari dan buka menu **"MySQL Databases"**.
2.  Buat database baru dengan memberikan nama (misal: `moneta`).
3.  InfinityFree akan membuatkan database beserta username dan password. **Catat semua detail ini:**
    -   MySQL Hostname (contoh: `sqlXXX.epizy.com`)
    -   Database Name (contoh: `epiz_XXXXXXXX_moneta`)
    -   Database Username (contoh: `epiz_XXXXXXXX`)
    -   Database Password
4.  Setelah database dibuat, buka **phpMyAdmin** dari Control Panel InfinityFree.
5.  Pilih database yang baru Anda buat.
6.  Gunakan fitur **"Import"** untuk meng-upload file `sql/moneta.sql`.

### Langkah 3: Konfigurasi File di Hosting

Ini adalah langkah paling penting. Anda perlu mengubah 2 file menggunakan File Manager di InfinityFree.

#### A. Konfigurasi Database (`config/database.php`)

1.  Buka file `config/database.php` di File Manager.
2.  Ubah detail koneksi sesuai dengan yang Anda catat pada Langkah 2.

    ```php
    // CONTOH UNTUK HOSTING (misalnya InfinityFree)
    define('DB_HOST', 'sqlXXX.epizy.com');      // Ganti dengan Hostname MySQL Anda
    define('DB_USER', 'epiz_XXXXXXXX');         // Ganti dengan Username Database Anda
    define('DB_PASS', 'XXXXXXXXXX');           // Ganti dengan Password Database Anda
    define('DB_NAME', 'epiz_XXXXXXXX_moneta'); // Ganti dengan Nama Database Anda
    ```

#### B. Konfigurasi URL Website (`includes/header.php`)

1.  Buka file `includes/header.php` di File Manager.
2.  Ubah nilai `BASE_URL` menjadi URL website Anda yang aktif di InfinityFree.

    ```php
    // Contoh:
    define('BASE_URL', 'http://namasubdomain.epizy.com/');
    ```
    Pastikan Anda menggunakan `http://` atau `https://` dan ada tanda slash (`/`) di akhir.

### Langkah 4: Selesai!

Sekarang coba akses URL website Anda (misal: `http://namasubdomain.epizy.com`). Website Moneta Anda seharusnya sudah berjalan secara online.