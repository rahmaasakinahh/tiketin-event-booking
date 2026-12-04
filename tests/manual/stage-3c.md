# Uji penerimaan Tahap 3C (belum dijalankan pada runtime)
1. Login customer demo, buka tiket berstatus valid untuk Afterdark, salin kode.
2. Login officer pertama, Gate Control → Afterdark, input kode. Harapkan accepted, hadir +1, satu log.
3. Input kode yang sama lagi. Harapkan already_used, hadir tetap, ditolak +1.
4. Input kode acak, harapkan invalid. Input tiket acara lain, harapkan wrong_event tanpa nama peserta acara lain.
5. Login officer2, akses URL gate Afterdark secara langsung: 404. Customer akses /manage/checkin: 403.
6. Uji scan QR lewat kamera pada localhost dan izin aktif; pastikan kode terisi dan validasi hanya lewat POST dengan CSRF.
7. Admin: buka tujuh jenis laporan, bandingkan total pendapatan dengan booking paid. Filter acara dan periode, termasuk rentang kosong.
8. Organizer: laporan hanya acara miliknya, termasuk URL ekspor; event milik organizer lain: 404. Officer dan customer tidak dapat membuka laporan.
9. Unduh PDF dan XLSX masing-masing jenis laporan. Buka file dan cocokkan data dengan pratinjau, termasuk nilai numerik dan status.
10. Uji scan tiket yang sama secara paralel dengan dua petugas berwenang: satu accepted, satu already_used.
