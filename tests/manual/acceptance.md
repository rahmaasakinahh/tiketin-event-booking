# Uji penerimaan lokal (belum dijalankan)

1. Migrate dan seed database baru; cek 14 tabel aplikasi dan tabel migrations.
2. Buka beranda, uji carousel, pencarian, kategori, mobile, dan reduced motion.
3. Registrasi customer, login/logout, validasi email duplikat dan reset password lewat outbox.
4. Buka event, pilih 2 tiket, cek subtotal, isi peserta, buat booking. Pastikan reserved bertambah dan sold tetap.
5. Pilih QRIS demo, lakukan simulasi sukses; cek booking paid, reserved turun, sold naik, dua tiket terbit.
6. Uji simulasi gagal dan percobaan bayar ulang; batalkan booking pending, pastikan reservasi kembali. Uji expiry dengan menunggu batas bayar atau command `php spark bookings:expire` setelah batas lewat.
7. Uji pembelian melebihi kuota, maksimal per pesanan, harga dari server, dan dua transaksi bersamaan untuk tiket terakhir.
8. Uji webhook dengan signature salah, nominal salah, replay callback valid, serta verifikasi manual. Pastikan tiket tidak terbit dua kali.
9. Uji download PDF e-ticket dan bukti transaksi; buka file dan pindai QR.
10. Organizer tambah event dan kategori tiket, upload poster, ajukan review, admin terbitkan; cek katalog. Uji arsip event dan validasi kuota.
11. Admin kelola kategori, akun, pengaturan, penugasan officer, log aktivitas dan callback.
12. Uji akses role lain dan akses organizer/officer terhadap event tanpa kewenangan. Uji customer membuka tiket customer lain.
13. Uji Gate Control Afterdark dengan officer yang ditugaskan: valid, duplikat, kode palsu, event berbeda; cek statistik dan riwayat. Uji kamera dan scan paralel.
14. Uji tujuh laporan, filter, export PDF dan XLSX; cocokkan dengan booking paid. Uji scope organizer dan akses officer/customer yang ditolak.
15. Uji tampilan mobile di halaman publik, checkout, e-ticket, dashboard, dan scanner.

Catat hasil aktual, screenshot, dan error sebelum menyatakan uji lulus. Detail gate/reporting ada di stage-3c.md.
