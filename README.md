# 🧠 TipeKamu — Platform Asesmen 16 Tipe Kepribadian

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Pest](https://img.shields.io/badge/Tested%20with-Pest-EB4432?style=for-the-badge&logo=pest&logoColor=white)](https://pestphp.com)
[![License](https://img.shields.io/badge/License-Proprietary-red?style=for-the-badge)](#%EF%B8%8F-ketentuan-penggunaan)
[![Author](https://img.shields.io/badge/Author-Yanuar%20Ardhika%20Rahmadhani%20Ubaidillah-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/ardhikaxx)

**TipeKamu** (*"Kenali dirimu dengan 16 tipe kepribadian"*) adalah aplikasi web asesmen kepribadian berbasis **Laravel 13** & **PHP 8.4** yang dirancang dengan pendekatan editorial berbahasa Indonesia. Platform ini mencakup alur publik & SEO, autentikasi aman (login email/nomor telepon, registrasi, serta lupa/reset kata sandi), kuis 48 pernyataan dengan 3 *checkpoint*, skoring server-side 4 dimensi dengan zona fleksibel, laporan lengkap 22 bagian berproteksi anti-capture, kartu hasil Story 9:16 & Feed 4:5, pembayaran **DOKU Checkout** untuk unduh PDF 22 halaman, serta panel administrasi lengkap.

---

## ✨ Fitur Utama

### 1. 🔑 Autentikasi, Lupa Kata Sandi & Kontrol Akses (RBAC)
- Login fleksibel menggunakan **email atau nomor telepon** (normalisasi otomatis format `+62`/`62`/`08...`), dengan validasi status aktif (`EnsureUserIsAuthenticated`) dan regenerasi sesi.
- Fitur **Lupa Kata Sandi & Reset Kata Sandi** untuk role **Pengguna** maupun **Admin**: verifikasi email terdaftar ke database, proteksi token sesi berbatas waktu (15 menit), dan konfirmasi kata sandi baru sebelum diarahkan kembali ke halaman masuk.
- Toggle **tampilkan/sembunyikan kata sandi** pada seluruh formulir autentikasi.
- Otorisasi berbasis role (`user` dan `admin`) menggunakan middleware `auth.user` dan `admin`, serta pencatatan aktivitas ke **Audit Log**.

### 2. 🌐 Halaman Publik, Atlas 16 Tipe & Jurnal
- **Beranda & Atlas 16 Tipe Kepribadian:** Eksplorasi seluruh 16 tipe kepribadian dalam 4 keluarga kepribadian beserta fitur **Coba Pertanyaan Pertama** yang otomatis tersimpan dan terbawa setelah mendaftar.
- **Halaman Detail Tipe:** Ulasan lengkap masing-masing tipe kepribadian beserta dinamika kecocokan antartipe.
- **Jurnal & Halaman Informasi:** Artikel/jurnal berkategori dengan pencarian & paginasi, serta halaman Tentang (kolaborasi dengan **P2JAPSI**), Standar Redaksi, Kebijakan Privasi, Ketentuan Penggunaan, dan Bantuan/Kontak.
- **SEO & Terindeks Rapi:** Open Graph, Twitter Card, JSON-LD Schema, `sitemap.xml` (termasuk `image:sitemap`), dan `robots.txt`.

### 3. 📝 Asesmen 48 Pertanyaan & Konteks Personal
- **48 Pernyataan Reflektif** (12 per dimensi: `E/I`, `S/N`, `T/F`, `J/P`) dengan penyimpanan progres jawaban otomatis per langkah.
- **3 Titik Checkpoint** (setelah soal ke-12, 24, dan 36) untuk menjaga fokus pengguna.
- **Personalisasi Konteks:** Nama panggilan, jenis kelamin, situasi pekerjaan/studi, dan konteks keluarga — memperkaya narasi laporan tanpa memengaruhi hasil tipe inti.
- **Skoring Server-Side (`PersonalityScoringService`):** Penghitungan skor dimensi, deteksi **Zona Fleksibel**, dan pembuatan **snapshot laporan 22 bagian yang imutabel** (*immutable snapshot*).

### 4. 📊 Ringkasan Hasil, Story Card & Laporan Lengkap 22 Bagian
- **Ringkasan Hasil:** Spektrum 4 dimensi, catatan zona fleksibel, kekuatan utama, titik buta, serta pratinjau kartu bagikan.
- **Story & Feed Card Generator (`StoryCardService`):** Unduh kartu hasil siap pakai dalam format **Story 9:16 (1080×1920)** untuk WhatsApp/Instagram Story dan **Feed 4:5 (1080×1350)**.
- **Laporan Lengkap 22 Bagian:** Navigasi daftar isi 22 bab, *Compatibility Matrix 16 Tipe*, catatan konteks pekerjaan & keluarga, serta *Rencana Aksi 30 Hari*.

### 5. 🛡️ Proteksi Pembaca Laporan 22 Bagian
- Walaupun pengguna dapat membaca laporan 22 bagian di web sebelum membayar unduhan PDF, halaman baca laporan dilindungi di sisi klien:
  - **Anti-Block & Anti-Copy:** Memblokir seleksi teks (`selectstart`, seret/drag, klik ganda), `copy`, `cut`, `contextmenu` (klik kanan), dan pintasan `Ctrl/Cmd+C/X/A`.
  - **Anti-Screenshot & Anti-Print:** Mendeteksi `PrintScreen`, kombinasi screenshot OS (`Win+Shift+S`, `Cmd+Shift+3/4/5/6`), pintasan cetak/simpan/DevTools (`Ctrl+P/S/U`, `F12`), serta aturan `@media print` yang menyembunyikan isi laporan.
  - **Anti-Share Screen:** Mengintersep `navigator.mediaDevices.getDisplayMedia` / `getUserMedia` layar serta mengaktifkan **Privacy Shield Overlay** seketika saat jendela kehilangan fokus (`blur`/`visibilitychange`).
  - **SweetAlert Peringatan Ber-Delay:** Setiap pelanggaran memunculkan modal SweetAlert2 dengan hitung mundur bertahap (**5 detik → 8 detik → 10 detik**) sebelum pengguna dapat melanjutkan membaca.

### 6. 💳 Pembayaran DOKU Checkout & Ekspor PDF 22 Halaman
- Integrasi **DOKU Checkout** (`DokuPaymentService`) beserta webhook verifikasi notifikasi (`DokuWebhookController`) dan tombol cek status pembayaran.
- Setelah lunas, pengguna dapat mengunduh dokumen **PDF 22 halaman** (`ReportPdfService` via DomPDF) kapan saja dari halaman hasil, laporan, maupun dashboard.

### 7. 🛠️ Panel Administrasi (`admin.*`)
- **Dashboard Analitik:** Ringkasan metrik pengguna, sesi tes, pembayaran, dan grafik distribusi tipe.
- **Manajemen Akun Admin & Pengguna:** Tambah/ubah/nonaktifkan akun admin dan pantau pengguna beserta riwayat sesi tesnya.
- **Manajemen Konten & Bank Soal:** CRUD pertanyaan kuis 4 dimensi, matriks kompatibilitas 16×16, artikel jurnal, halaman statis, pesan kontak masuk, serta pengaturan situs & harga PDF.
- **Monitoring Sesi Tes & Transaksi:** Daftar sesi tes, inspeksi laporan 22 bagian khusus admin (bebas dari kunci anti-capture pengguna), dan riwayat pembayaran DOKU.

---

## 👥 Hak Akses Pengguna (Role-Based Access Control)

| Role | Akses & Wewenang |
| :--- | :--- |
| **Pengguna (`user`)** | Dashboard pribadi, mengerjakan tes 48 pertanyaan, melihat ringkasan hasil, mengunduh kartu Story 9:16 & Feed 4:5, membaca laporan 22 bagian terproteksi, melakukan pembayaran DOKU, serta mengunduh PDF laporan miliknya sendiri (dilindungi proteksi IDOR berbasis UUID sesi). |
| **Administrator (`admin`)** | Panel admin lengkap: manajemen admin, pengguna, soal kuis, matriks kompatibilitas 16×16, artikel jurnal, monitoring sesi tes & inspeksi laporan, transaksi pembayaran, halaman statis, pesan kontak, dan pengaturan situs. |

> Otorisasi ditegakkan di backend melalui middleware `auth.user` (`EnsureUserIsAuthenticated`), `admin` (`EnsureAdmin`), serta pemeriksaan kepemilikan sesi di setiap controller.

---

## 🛠️ Tech Stack & Dependensi

* **Backend:** Laravel 13.x (PHP 8.4+), Barryvdh Laravel DomPDF
* **Database:** MySQL 8.0+ (pengembangan/produksi) & SQLite in-memory (pengujian)
* **Frontend:** Blade, Bootstrap 5.3 (CDN), Lucide Icons (CDN), SweetAlert2 (CDN), GSAP & Lenis (CDN), Vite + Tailwind CSS v4
* **Testing:** Pest 5 (`pestphp/pest` & `pestphp/pest-plugin-laravel`)
* **Code Style:** Laravel Pint

---

## ⚙️ Panduan Instalasi & Menjalankan Aplikasi

### 1. Kloning Repositori
```bash
git clone https://github.com/ardhikaxx/tes-kepribadian-16-tipe.git
cd tes-kepribadian-16-tipe
```

### 2. Install Dependensi PHP & Node.js
```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)
Salin file konfigurasi dan buat application key:
```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database MySQL, akun admin awal, serta kredensial DOKU (bila menguji pembayaran) pada file `.env`:
```env
APP_NAME="TipeKamu"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tes_kepribadian
DB_USERNAME=root
DB_PASSWORD=

ADMIN_NAME="Administrator Utama"
ADMIN_EMAIL="admin@petadiri.id"
ADMIN_PHONE="081234567890"
ADMIN_PASSWORD="ganti-dengan-password-kuat"

DOKU_CLIENT_ID=
DOKU_SECRET_KEY=
DOKU_IS_PRODUCTION=false
DOKU_PDF_PRICE=189000
```

### 4. Eksekusi Migrasi & Seeding Data
Aplikasi dilengkapi seeder lengkap (16 tipe kepribadian, 4 dimensi, 48 soal kuis, 256 matriks kompatibilitas, 22 template bab laporan, artikel, halaman statis, pengaturan situs, dan akun admin awal):
```bash
php artisan migrate --seed
```

### 5. Build Asset & Jalankan Server Lokal
```bash
npm run build
php artisan serve
```
Buka browser dan akses: `http://127.0.0.1:8000`

### 6. Menjalankan Pengujian Otomatis
```bash
php artisan test --compact
```

---

## 📚 Dokumentasi Sistem

* [🛡️ **SECURITY.md**](./SECURITY.md) — Kebijakan keamanan, lapisan proteksi, & pelaporan celah (*Responsible Disclosure*).
* [🤝 **CONTRIBUTING.md**](./CONTRIBUTING.md) — Pedoman kontribusi kode, standar PSR-12/Pint, & alur Git.
* [📜 **CODE_OF_CONDUCT.md**](./CODE_OF_CONDUCT.md) — Pedoman perilaku komunitas pengembang.
* [💬 **SUPPORT.md**](./SUPPORT.md) — Kanal bantuan teknis, panduan pemecahan masalah, & donasi.
* [📋 **CHANGELOG.md**](./CHANGELOG.md) — Riwayat rilis & pembaruan fitur (*Keep a Changelog* & SemVer).
* [📚 **CITATION.md**](./CITATION.md) — Format sitasi karya untuk keperluan akademik.

---

## 💖 Dukungan & Donasi

Jika proyek **TipeKamu** ini bermanfaat bagi Anda dan telah menghemat banyak jam kerja Anda, Anda dapat menunjukkan apresiasi dengan memberikan traktiran kopi (donasi) melalui pemindaian kode QRIS di bawah ini:

<p align="center">
  <img src="./qris.png" alt="QRIS Donasi" width="300"/>
</p>

> Donasi sepenuhnya bersifat sukarela dan tidak mengikat. Aplikasi tetap dapat digunakan secara utuh tanpa donasi.

---

## ⚠️ Ketentuan Penggunaan

Seluruh desain sistem, arsitektur kode, konten asesmen, dan dokumentasi proyek **TipeKamu** merupakan karya intelektual pengembang (**Proprietary — All Rights Reserved**). Anda **dilarang** menyalin, memodifikasi, mendistribusikan ulang, atau mengomersialkan kode ini tanpa izin tertulis dari pemilik hak cipta.

---

## 👨‍💻 Pengembang & Hak Cipta

Dirancang dan dikembangkan dengan penuh dedikasi oleh:  
**[Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)](https://github.com/ardhikaxx)**  
*Lead Software Architect & Maintainer*

> **Copyright (c) 2026 Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx). All Rights Reserved.**
