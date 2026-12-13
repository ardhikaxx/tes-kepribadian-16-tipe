# 📋 Changelog

Semua perubahan penting dan riwayat pengembangan proyek **TipeKamu** didokumentasikan dalam file ini.

Format pencatatan mengacu pada [Keep a Changelog](https://keepachangelog.com/id/1.0.0/) dan mematuhi [Semantic Versioning (SemVer)](https://semver.org/).

---

## [1.2.0] - 2026-12-13
### ✨ Added (Fitur Baru)
- **Alur Lupa & Reset Kata Sandi (`AuthController`)**:
  - Tautan **Lupa kata sandi?** pada halaman masuk (`/masuk`) untuk role **Pengguna** dan **Admin**.
  - Halaman verifikasi email (`/lupa-password`) yang memeriksa keberadaan dan status aktif email di basis data.
  - Halaman ubah kata sandi baru (`/reset-password`) dengan input kata sandi baru dan konfirmasi kata sandi baru, token sesi berbatas waktu (15 menit), serta *rate limiter* `forgot-password`.
  - Pengalihan otomatis kembali ke halaman login setelah kata sandi berhasil diperbarui beserta pencatatan `AuditLog`.
- **Proteksi Pembaca Laporan 22 Bagian (`public/js/report-protection.js` & `public/css/style.css`)**:
  - Proteksi *anti-block* (seleksi teks), *anti-copy/cut*, *anti-right-click*, *anti-drag*, *anti-screenshot* (`PrintScreen`, `Win+Shift+S`, `Cmd+Shift+3/4/5/6`), dan *anti-print* (`@media print` & `Ctrl/Cmd+P`).
  - Proteksi *anti-share screen* via intersepsi `getDisplayMedia` / `getUserMedia` layar serta *Privacy Shield Overlay* otomatis saat kehilangan fokus (`blur`/`visibilitychange`).
  - Peringatan **SweetAlert2** dengan *delay* hitung mundur bertahap (**5 detik → 8 detik → 10 detik**) saat pengguna mencoba melakukan pelanggaran.
  - Halaman inspeksi laporan khusus admin (`admin.test-sessions.report`) tetap bebas dari kunci proteksi pengguna.
- **Dokumentasi Repositori Lengkap**:
  - Pembaruan `README.md` beserta bagian dukungan & donasi QRIS, serta penambahan `CHANGELOG.md`, `CITATION.md`, `CODE_OF_CONDUCT.md`, `CONTRIBUTING.md`, `SECURITY.md`, dan `SUPPORT.md`.

### 🔧 Changed (Perubahan)
- Penghapusan baris teks `"Disusun dengan pendekatan editorial berbahasa Indonesia."` dari komponen footer (`resources/views/components/footer.blade.php`).

---

## [1.1.0] - 2026-12-12
### ✨ Added (Fitur Baru)
- **Integrasi Pembayaran DOKU Checkout**:
  - Pembayaran sekali bayar untuk membuka akses unduhan dokumen PDF laporan 22 halaman (`DokuPaymentService`, `ReportPaymentController`, `DokuWebhookController`).
  - Halaman pembayaran khusus, verifikasi status transaksi, dan monitoring pembayaran di panel admin.
- **Halaman Inspeksi Laporan Admin**:
  - Rute dan tampilan khusus admin untuk menginspeksi laporan 22 bagian milik pengguna beserta status pembayaran PDF.
- **Penyederhanaan Panel Admin**:
  - Penonaktifan animasi GSAP/CSS dan animasi chart pada panel admin untuk stabilitas operasional.
  - Pembersihan modul manajemen template 22 bab dan 16 tipe kepribadian dari panel admin.

---

## [1.0.0] - 2026-12-08
### 🚀 Rilis Perdana (Initial Production Release)
Dikembangkan oleh **Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**.

### ✨ Added (Fitur Baru)
- **Autentikasi & Dashboard Pengguna**:
  - Registrasi akun, login via email atau nomor telepon, logout aman via POST + CSRF, serta dashboard riwayat sesi tes.
- **Halaman Publik, Atlas 16 Tipe, Jurnal & SEO**:
  - Beranda, Atlas 16 Tipe Kepribadian dengan fitur *Coba Pertanyaan Pertama*, halaman detail 16 tipe, Jurnal/Blog artikel, halaman informasi & kontak, serta `sitemap.xml` dan `robots.txt`.
- **Alur Kuis 48 Pertanyaan & Skoring**:
  - 48 pernyataan (12 per dimensi `E/I`, `S/N`, `T/F`, `J/P`), 3 *checkpoint* (12, 24, 36), form konteks personal, skoring server-side dengan deteksi zona fleksibel, serta pembuatan *snapshot* laporan 22 bagian yang imutabel.
- **Hasil, Story Card & PDF 22 Halaman**:
  - Halaman hasil tes, generator kartu Story 9:16 & Feed 4:5 (`StoryCardService`), pembaca web 22 bagian (`ReportController`), dan generator PDF (`ReportPdfService` via DomPDF).
- **Panel Admin & Data Seeder**:
  - Manajemen akun admin, pengguna, soal kuis, matriks kompatibilitas 16×16, artikel jurnal, sesi tes, halaman statis, pesan kontak, serta pengaturan situs.
  - Seeder lengkap untuk seluruh data master asesmen, tipe kepribadian, kompatibilitas, template laporan 22 bab, dan akun admin awal.

### 🔐 Security
- Proteksi CSRF penuh, Eloquent ORM, Blade escaping, password hashing bcrypt, validasi status pengguna aktif, serta otorisasi kepemilikan sesi UUID dan role admin di backend.

---

[1.2.0]: https://github.com/ardhikaxx/tes-kepribadian-16-tipe/releases/tag/v1.2.0
[1.1.0]: https://github.com/ardhikaxx/tes-kepribadian-16-tipe/releases/tag/v1.1.0
[1.0.0]: https://github.com/ardhikaxx/tes-kepribadian-16-tipe/releases/tag/v1.0.0
