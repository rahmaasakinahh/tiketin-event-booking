# **TIKETIN — Live Ticket Experience**
---

TIKETIN merupakan platform pemesanan dan pengelolaan tiket acara berbasis web yang dikembangkan menggunakan CodeIgniter 4 dan MySQL. Aplikasi ini mengintegrasikan proses pencarian acara, pemesanan tiket, pembayaran, penerbitan e-ticket, validasi QR Code, serta pengelolaan laporan dalam satu sistem.

TIKETIN mengusung konsep visual concert experience dengan dominasi warna hitam dan electric lime, poster orisinal, animasi interaktif, serta antarmuka responsif untuk memberikan pengalaman pemesanan tiket yang dinamis.

## **Fitur Utama**
---

### **1. Event Discovery**
---

- Katalog acara yang telah dipublikasikan.
- Pencarian berdasarkan nama acara.
- Filter kategori, kota, harga, dan tanggal pelaksanaan.
- Informasi detail acara dan ketersediaan tiket.
- Carousel acara unggulan.
- Pemilihan kategori dan jumlah tiket secara interaktif.

### **2. Authentication & Authorization**
---

- Registrasi dan login pengguna.
- Password hashing.
- Reset password.
- Pengelolaan profil dan perubahan password.
- Role-Based Access Control (RBAC).
- Pembatasan akses berdasarkan role dan kepemilikan data.
- Pengelolaan status akun pengguna.

### **3. Event & Ticket Management**
---

- Pengelolaan kategori acara.
- Penambahan dan pembaruan informasi acara.
- Upload dan preview poster acara.
- Pengajuan review dan persetujuan publikasi acara.
- Pengarsipan acara.
- Pengelolaan kategori, harga, dan kuota tiket.
- Pengaturan periode penjualan tiket.
- Pembatasan jumlah tiket dalam satu pemesanan.

### **4. Ticket Booking**
---

- Pemesanan beberapa kategori tiket.
- Pengisian data pemesan dan peserta.
- Perhitungan subtotal secara dinamis.
- Pembuatan kode booking unik.
- Reservasi kuota tiket.
- Batas waktu pembayaran.
- Riwayat dan pembatalan pemesanan.
- Pelepasan reservasi pada booking yang kedaluwarsa.

### **5. Payment System**
---

- Simulasi pembayaran Virtual Account BCA dan Mandiri.
- Simulasi pembayaran QRIS, E-Wallet, dan transfer bank.
- Payment countdown timer.
- Verifikasi callback menggunakan HMAC-SHA256.
- Validasi nominal dan referensi pembayaran.
- Pencegahan pemrosesan callback berulang.
- Verifikasi pembayaran manual.
- Pencatatan payment webhook logs.
- Unduh bukti transaksi dalam format PDF.

### **6. E-Ticket & QR Code**
---

- Penerbitan e-ticket setelah pembayaran berhasil.
- Kode tiket unik untuk setiap peserta.
- QR Code sebagai identitas tiket.
- Informasi acara dan peserta.
- Riwayat tiket pengguna.
- Unduh e-ticket dalam format PDF.

### **7. Gate Control & Check-in**
---

- Penugasan Ticket Officer berdasarkan acara.
- Pemindaian QR Code melalui kamera.
- Validasi melalui input kode tiket manual.
- Pemeriksaan status pembayaran dan tiket.
- Pemeriksaan kesesuaian acara.
- Pencegahan double check-in.
- Riwayat pemindaian tiket.
- Rekap kehadiran peserta.

### **8. Management Dashboard**
---

- Dashboard berdasarkan role pengguna.
- Statistik acara dan transaksi.
- Grafik pendapatan harian.
- Monitoring penjualan tiket.
- Manajemen akun pengguna.
- Manajemen booking dan pembayaran.
- Penugasan petugas acara.
- Pengaturan aplikasi.
- Activity log.

### **9. Reporting & Data Export**
---

TIKETIN menyediakan tujuh jenis laporan:

- Daftar acara.
- Penjualan tiket.
- Transaksi pembayaran.
- Pendapatan per acara.
- Penjualan per kategori tiket.
- Daftar peserta.
- Kehadiran peserta.

Laporan dapat disaring berdasarkan acara dan periode tertentu serta diekspor dalam format PDF dan Excel (.xlsx).

## **User Interface**
---

Antarmuka TIKETIN dirancang dengan pendekatan visual yang terinspirasi dari konser malam, festival musik, dan pencahayaan panggung.

Beberapa elemen visual dan interaktif yang diterapkan:

- Black & electric lime color palette.
- Original event poster design.
- Animated concert hero section.
- Interactive event carousel.
- Animated marquee.
- Equalizer animation.
- Neon hover effect.
- Spotlight effect.
- Scroll reveal animation.
- Dynamic ticket subtotal.
- Payment countdown timer.
- Concert pass e-ticket design.
- Gate Control scanner animation.
- Responsive desktop dan mobile layout.

## **Hak Akses Pengguna**
---

### **Super Admin**

- Mengelola seluruh akun pengguna.
- Mengelola kategori, acara, dan tiket.
- Menyetujui publikasi acara.
- Mengelola booking dan pembayaran.
- Melakukan verifikasi pembayaran.
- Menugaskan Ticket Officer.
- Mengakses seluruh laporan.
- Mengelola pengaturan dan activity log.

### **Event Organizer**

- Mengelola acara miliknya.
- Mengelola kategori dan kuota tiket.
- Mengajukan publikasi acara.
- Memantau booking dan pembayaran.
- Mengakses laporan acara miliknya.

### **Ticket Officer**

- Mengakses acara yang ditugaskan.
- Melakukan pemindaian QR Code.
- Memvalidasi e-ticket.
- Melihat riwayat check-in.
- Memantau kehadiran peserta.

### **Customer**

- Mencari dan melihat detail acara.
- Melakukan pemesanan tiket.
- Melakukan simulasi pembayaran.
- Melihat riwayat pemesanan.
- Mengakses dan mengunduh e-ticket.
- Mengelola profil pribadi.

## **Tech Stack**
---

| Teknologi | Kegunaan |
|---|---|
| CodeIgniter 4.7.6 | Backend framework |
| PHP 8.2+ | Server-side programming |
| MySQL 8 | Database management |
| HTML5 | Struktur antarmuka |
| CSS3 | Custom styling dan animasi |
| JavaScript | Interaktivitas aplikasi |
| SVG | Poster dan aset visual |
| Composer | Dependency management |
| chillerlan/php-qrcode | QR Code generation |
| html5-qrcode | QR Code scanner fallback |
| Dompdf | PDF generation |
| PhpSpreadsheet | Excel export |

## **Arsitektur Aplikasi**
---

TIKETIN menggunakan arsitektur Model-View-Controller (MVC) dengan tambahan service layer untuk memisahkan logika bisnis dari controller.

- **Model** = Mengelola akses dan manipulasi data.
- **View** = Menampilkan antarmuka pengguna.
- **Controller** = Menangani request dan response.
- **Service** = Menangani logika bisnis aplikasi.
- **Filter** = Mengatur autentikasi dan hak akses.
- **Migration** = Mengelola struktur database.
- **Seeder** = Menyediakan data awal aplikasi.

## **Struktur Project**
---

```text
tiketin/
├── app/
│   ├── Commands/
│   ├── Config/
│   ├── Controllers/
│   │   ├── Manage/
│   │   ├── Auth.php
│   │   ├── Customer.php
│   │   ├── Events.php
│   │   └── Webhook.php
│   ├── Database/
│   │   ├── Migrations/
│   │   └── Seeds/
│   ├── Filters/
│   ├── Helpers/
│   ├── Models/
│   ├── Services/
│   │   ├── BookingService.php
│   │   ├── PaymentService.php
│   │   ├── TicketService.php
│   │   └── ReportService.php
│   └── Views/
│       ├── auth/
│       ├── customer/
│       ├── layouts/
│       ├── manage/
│       ├── pdf/
│       └── public/
├── public/
│   ├── assets/
│   │   ├── posters/
│   │   ├── stage.svg
│   │   ├── ticketin.css
│   │   ├── ticketin.js
│   │   └── checkin.js
│   └── uploads/
├── tests/
├── writable/
├── env.example
├── composer.json
├── composer.lock
├── spark
├── install.ps1
└── README.md
```

## **Database Structure**
---

Database TIKETIN terdiri dari 14 tabel yang saling berhubungan.

| Tabel | Deskripsi |
|---|---|
| roles | Data role pengguna |
| users | Data akun pengguna |
| event_categories | Kategori acara |
| events | Informasi acara |
| ticket_categories | Jenis, harga, dan kuota tiket |
| bookings | Data pemesanan |
| booking_items | Rincian pemesanan |
| payments | Transaksi pembayaran |
| e_tickets | Data tiket elektronik |
| check_ins | Riwayat validasi tiket |
| payment_logs | Log callback pembayaran |
| activity_logs | Riwayat aktivitas pengguna |
| event_officers | Penugasan petugas acara |
| settings | Konfigurasi aplikasi |

## **Business Logic**
---

### **Ticket Availability**
---

Ketersediaan tiket dihitung berdasarkan jumlah kuota, reservasi, dan tiket terjual.

```text
Available Tickets = Quota - Reserved Quantity - Sold Quantity
```

Database transaction dan row locking digunakan untuk menjaga konsistensi kuota selama proses pemesanan.

### **Booking Flow**
---

```text
Explore Event
      ↓
Select Ticket
      ↓
Checkout
      ↓
Create Booking
      ↓
Reserve Ticket
      ↓
Payment
      ↓
Payment Verification
      ↓
Issue E-Ticket
      ↓
QR Code Check-in
```

### **Booking Status**
---

| Status | Keterangan |
|---|---|
| Pending | Menunggu pembayaran |
| Paid | Pembayaran berhasil |
| Expired | Batas pembayaran terlewati |
| Cancelled | Pemesanan dibatalkan |
| Refunded | Dana dikembalikan |

### **Event Publication Status**
---

```text
Draft → Review → Published → Archived
```

### **Ticket Validation**
---

```text
Valid Ticket
      ↓
QR Code / Manual Input
      ↓
Server-side Validation
      ↓
Check-in Accepted
      ↓
Ticket Status: Used
      ↓
Repeated Scan Rejected
```

## **Installation & Configuration**
---

### **1. Requirements**
---

- PHP 8.2 atau versi yang kompatibel.
- Composer.
- MySQL 8.
- Git.
- Visual Studio Code.
- Ekstensi PHP yang diperlukan, termasuk intl, mbstring, mysqli, gd, dan zip.

### **2. Clone Repository**
---

```bash
git clone https://github.com/rahmaasakinahh/tiketin-event-booking.git
cd tiketin-event-booking
```

### **3. Install Dependencies**
---

```bash
composer install
composer audit
```

Pastikan dependensi yang digunakan kompatibel dan tidak memiliki kerentanan keamanan yang belum ditangani.

### **4. Create Database**
---

Buat database MySQL dengan nama `tiketin`.

```sql
CREATE DATABASE tiketin
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### **5. Environment Configuration**
---

Salin file `env.example` menjadi `.env`.

Untuk pengguna Windows PowerShell:

```powershell
Copy-Item env.example .env
```

Sesuaikan konfigurasi berikut pada file `.env`.

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8086/'
app.indexPage = ''

database.default.hostname = 127.0.0.1
database.default.database = tiketin
database.default.username = root
database.default.password = 'YOUR_MYSQL_PASSWORD'
database.default.DBDriver = MySQLi
database.default.port = 3306

payment.demo = true
payment.serverKey = 'REPLACE_WITH_RANDOM_SECRET_KEY'
```

Gunakan secret key acak minimal 24 karakter untuk konfigurasi pembayaran. Jangan mengunggah file `.env` ke repository.

### **6. Database Migration**
---

```bash
php spark migrate
```

### **7. Database Seeder**
---

```bash
php spark db:seed TicketinSeeder
```

Seeder menyediakan data awal berupa:

- 4 role pengguna.
- 7 akun demo.
- 5 kategori acara.
- 11 acara.
- Kategori dan kuota tiket.
- Penugasan Ticket Officer.
- Contoh booking dan transaksi pembayaran.
- E-ticket.

Seeder hanya dijalankan pada database baru.

### **8. Run Application**
---

```bash
php spark serve --port 8086
```

Akses aplikasi melalui:

http://localhost:8086

## **Demo Accounts**
---

| Role | Email |
|---|---|
| Super Admin | admin@tiketin.test |
| Event Organizer | organizer@tiketin.test |
| Event Organizer 2 | organizer2@tiketin.test |
| Ticket Officer | officer@tiketin.test |
| Ticket Officer 2 | officer2@tiketin.test |
| Customer | customer@tiketin.test |
| Customer 2 | customer2@tiketin.test |

Password seluruh akun demo:

```text
Tiketin123!
```

Akun tersebut hanya digunakan untuk pengembangan dan pengujian lokal.

## **Security Implementation**
---

- Password hashing.
- Session regeneration.
- CSRF protection.
- Role-based authorization.
- Ownership-based authorization.
- Server-side input validation.
- Output escaping.
- Database transaction dan row locking.
- HMAC-SHA256 webhook signature verification.
- Payment callback idempotency.
- Unique booking dan ticket code.
- Conditional update untuk mencegah double check-in.
- Activity logging.

## **Application Preview**
---

### **Landing Page**

<!-- Tambahkan screenshot landing page -->

### **Event Catalog**

<!-- Tambahkan screenshot katalog event -->

### **Event Detail**

<!-- Tambahkan screenshot detail event -->

### **Checkout**

<!-- Tambahkan screenshot checkout -->

### **Payment Gateway Simulation**

<!-- Tambahkan screenshot simulasi pembayaran -->

### **E-Ticket**

<!-- Tambahkan screenshot e-ticket -->

### **Super Admin Dashboard**

<!-- Tambahkan screenshot dashboard admin -->

### **Event Organizer Dashboard**

<!-- Tambahkan screenshot dashboard organizer -->

### **Event Management**

<!-- Tambahkan screenshot manajemen event -->

### **Gate Control**

<!-- Tambahkan screenshot QR scanner -->

### **Reporting**

<!-- Tambahkan screenshot reporting -->

### **Responsive Mobile**

<!-- Tambahkan screenshot tampilan mobile -->

## **Testing**
---

Pemeriksaan statis yang telah dilakukan selama pengembangan:

- Pemeriksaan sintaks 71 file PHP.
- Pemeriksaan sintaks JavaScript.
- Validasi 12 aset SVG.
- Pemeriksaan 64 referensi routing.
- Pengujian helper dengan 4 assertion berhasil.
- Pemeriksaan integritas source archive.

Pengujian penerimaan aplikasi mencakup autentikasi, pembatasan hak akses, pengelolaan acara, booking, pembayaran, penerbitan e-ticket, validasi QR Code, serta ekspor laporan.

Dokumentasi pengujian tersedia pada `TEST-RESULTS.md` dan `tests/manual/acceptance.md`.

