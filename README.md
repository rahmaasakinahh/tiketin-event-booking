# **TIKETIN — Live Ticket Experience**
---
Platform pemesanan dan pengelolaan tiket online dengan CodeIgniter 4 dan MySQL. Identitas visual terinspirasi konser malam, dengan warna hitam dan electric lime, poster SVG orisinal, marquee, animasi equalizer, carousel, dan layout responsif.

## **Fitur**
---
- Katalog dan pencarian acara, filter kategori, kota, harga dan tanggal.
- Registrasi, login, reset password lokal, profil, RBAC empat role.
- Manajemen event, poster, kategori acara, kategori tiket, review publikasi, pengarsipan.
- Booking per peserta, reservasi kuota, batas pembayaran, pembatalan, pelepasan kuota.
- Simulasi pembayaran, callback HMAC-SHA256, idempotency dan verifikasi manual.
- E-ticket QR unik, PDF tiket dan bukti pembayaran.
- Gate Control: kamera atau input kode, validasi sekali pakai, rekap dan riwayat scan.
- Dashboard sesuai role, tujuh laporan, ekspor PDF/XLSX, pengaturan dan audit log.

## **Teknologi**
---
PHP 8.2+, CodeIgniter 4.7.6, MySQL 8, HTML/CSS/JavaScript, chillerlan/php-qrcode, Dompdf, PhpSpreadsheet. UI memakai custom CSS (bukan Bootstrap 5); ini merupakan keputusan desain untuk identitas visual khusus. QR scanner menggunakan dukungan browser atau fallback CDN. Empat belas tabel: 13 tabel PRD dan settings.

## **Instalasi**
---
Ikuti `INSTALL-WINDOWS.md`. ZIP merupakan overlay source dan script installer, tanpa framework/vendor. Composer harus mengunduh dependensi. Database: `tiketin`, URL: http://localhost:8086.

## **Akun Demo**
---
| Role | Email |
|---|---|
| Super Admin | admin@tiketin.test |
| Event Organizer | organizer@tiketin.test, organizer2@tiketin.test |
| Ticket Officer | officer@tiketin.test, officer2@tiketin.test |
| Customer | customer@tiketin.test, customer2@tiketin.test |

Password seluruh akun: `Tiketin123!`. Hanya untuk pengembangan lokal.

## **Catatan**
---
Pembayaran merupakan simulator lokal, bukan layanan payment gateway resmi. Notifikasi email lokal disimpan pada writable/outbox. Pengujian runtime belum dilakukan di lingkungan penyusunan source. Baca TEST-RESULTS.md untuk hasil pemeriksaan dan daftar uji penerimaan. Jangan gunakan konfigurasi demo untuk produksi.
