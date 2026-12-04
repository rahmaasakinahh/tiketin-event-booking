# **Instalasi TIKETIN di Windows**
---
ZIP berisi source overlay, bukan vendor/framework. Ekstrak ke folder sementara, jangan langsung ke folder project tujuan. Internet diperlukan untuk Composer. Gunakan PHP 8.2+ dan MySQL. Script tidak membuat atau menghapus database.

## **1. Pasang framework dan dependensi**
---
Buka PowerShell di folder hasil ekstrak yang memuat install.ps1:

```powershell
powershell -ExecutionPolicy Bypass -File .\install.ps1 -Destination 'D:\xamp\htdocs\tiketin'
```

Tujuan belum boleh ada. Jika composer gagal, baca pesan error dan selesaikan dependensi di folder yang sudah dibuat; jangan hapus project lain. Alternatif manual: `composer create-project codeigniter4/appstarter tiketin 4.7.6`, salin isi folder app, public, tests beserta env.example ke root appstarter, lalu jalankan `composer require "chillerlan/php-qrcode:^5.0" "dompdf/dompdf:^3.0" "phpoffice/phpspreadsheet:^2.4"`. Salin env.example menjadi .env dan ganti payment.serverKey dengan nilai acak minimal 24 karakter. Jangan commit .env.

## **2. Siapkan database**
---
Pastikan service MySQL80 berjalan. Jangan jalankan server MySQL XAMPP kedua jika port 3306 sudah digunakan.

```powershell
& 'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe' -h 127.0.0.1 -P 3306 -u root -p
```

```sql
CREATE DATABASE tiketin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

## **3. Konfigurasi dan jalankan**
---
```powershell
cd D:\xamp\htdocs\tiketin
code .env
```
Isi `database.default.password` dengan password MySQL lokal. Default URL port 8086. Script menghasilkan kunci pembayaran demo acak.

```powershell
php spark migrate
php spark db:seed TicketinSeeder
php spark serve --port 8086
```
Buka http://localhost:8086. Seeder hanya untuk database baru. Jangan seed ulang setiap restart. Untuk membuka kembali, pastikan MySQL80 aktif, masuk ke folder project, jalankan spark serve.

## **4. Uji**
---
Baca `TEST-RESULTS.md` dan `tests/manual/acceptance.md`. Semua akun demo memakai `Tiketin123!`. Pembayaran hanya simulasi; tidak boleh transfer sungguhan. Kamera perlu izin dan localhost/HTTPS; fallback html5-qrcode menggunakan CDN. Input manual tidak membutuhkan CDN.
