<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Latihan Laravel - Noval

Repository ini berisi project latihan Laravel. Ikuti panduan berikut
untuk memasang dan menjalankannya di laptop sendiri.

Repository: https://github.com/novalard2/latihan_noval

## 1. Persiapan

Pastikan aplikasi berikut sudah terpasang:

-   **PHP** dengan versi yang sesuai dengan kebutuhan project di
    `composer.json`
-   **Composer**
-   **Git**
-   **Node.js dan NPM**
-   **MySQL** (misalnya dari XAMPP atau Laragon)
-   **VS Code** (opsional, untuk membuka dan mengedit kode)

Cek instalasi melalui terminal:

``` bash
php -v
composer -V
git --version
node -v
npm -v
```

## 2. Clone repository

Buka terminal atau PowerShell, lalu jalankan:

``` bash
git clone https://github.com/novalard2/latihan_noval.git
cd latihan_noval
```

Buka folder tersebut di VS Code jika diperlukan:

``` bash
code .
```

## 3. Install dependency

Jalankan perintah berikut dari folder utama project:

``` bash
composer install
npm install
```

## 4. Buat file environment

Di Windows PowerShell atau CMD, jalankan:

``` powershell
copy .env.example .env
```

Jika menggunakan Git Bash, gunakan:

``` bash
cp .env.example .env
```

Buat application key:

``` bash
php artisan key:generate
```

## 5. Siapkan database

1.  Jalankan MySQL melalui XAMPP atau Laragon.
2.  Buat database baru, misalnya `latihan_noval`, melalui phpMyAdmin
    atau aplikasi database yang digunakan.
3.  Buka file `.env` di folder project.
4.  Sesuaikan konfigurasi database dengan pengaturan MySQL di laptop
    masing-masing.

Contoh konfigurasi MySQL lokal:

``` env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=latihan_noval
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, dan port jika
pengaturan lokal berbeda.

Jalankan migration:

``` bash
php artisan migrate
```

Jika project menyediakan seeder dan membutuhkan data contoh, jalankan:

``` bash
php artisan db:seed
```

Jika ingin menjalankan migration sekaligus seeder dari database kosong,
bisa gunakan:

``` bash
php artisan migrate --seed
```

Catatan: Seeder hanya akan mengisi data yang memang sudah didefinisikan
di dalam project. Jika project belum memiliki seeder, lewati langkah
ini.

## 6. Jalankan project

Buka **dua terminal** dari folder project.

Terminal pertama:

``` bash
php artisan serve
```

Terminal kedua:

``` bash
npm run dev
```

Buka alamat berikut di browser:

http://127.0.0.1:8000

Biarkan kedua terminal tetap berjalan selama menggunakan aplikasi.

## 7. Mengambil update terbaru

Jika ada perubahan terbaru dari repository, masuk ke folder project lalu
jalankan:

``` bash
git pull
```

Jika ada perubahan dependency, jalankan kembali perintah yang sesuai:

``` bash
composer install
npm install
```

Jika ada migration baru dari project, jalankan:

``` bash
php artisan migrate
```

## Troubleshooting singkat

-   **`php` atau `composer` tidak dikenali:** pastikan PHP dan Composer
    sudah terpasang serta masuk ke PATH, lalu buka ulang terminal.
-   **Database connection error:** pastikan MySQL aktif dan konfigurasi
    di `.env` sesuai.
-   **`No application encryption key has been specified`:** jalankan
    `php artisan key:generate`.
-   **Halaman atau aset frontend tidak tampil:** pastikan `npm install`
    sudah selesai dan `npm run dev` sedang berjalan.
-   **Dependency tidak cocok:** periksa versi PHP yang diminta pada
    `composer.json`.

## Catatan penting

-   Jangan membagikan file `.env` karena berisi konfigurasi lokal dan
    kemungkinan informasi rahasia.
-   Jangan mengunggah password database, API key, atau kredensial
    pribadi ke repository.
-   Setiap orang membuat file `.env` sendiri di laptop masing-masing.
-   Database lokal setiap orang terpisah. Untuk mendapatkan data awal
    yang sama, project perlu menyediakan seeder atau dump database yang
    aman untuk dibagikan.
