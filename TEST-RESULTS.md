# **Hasil pemeriksaan TIKETIN**
---
| Pemeriksaan | Hasil aktual |
|---|---|
| Sintaks PHP | 71 file lulus |
| Sintaks JavaScript | 2 file lulus |
| XML aset SVG | 12 file dapat diparse |
| Route → controller/method | 64 referensi ditemukan |
| Helper stok, rupiah, status | 4 assertion lulus |

Pemeriksaan di atas bersifat statis/helper, bukan uji end-to-end. PHP lokal di lingkungan penyusunan adalah 8.4; Composer, MySQL, ekstensi mysqli, GD, dan framework/vendor tidak tersedia. Installer PowerShell belum dijalankan pada Windows. Rendering browser, kamera, migrasi, transaksi paralel, keamanan runtime, dan ekspor PDF/XLSX belum diverifikasi. Ikuti tests/manual/acceptance.md untuk uji di laptop.
