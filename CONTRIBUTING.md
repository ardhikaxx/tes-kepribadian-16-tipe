# 🤝 Panduan Kontribusi (Contributing Guidelines)

Terima kasih atas minat Anda pada proyek **TipeKamu (Platform Asesmen 16 Tipe Kepribadian)**!

Aplikasi ini dikelola dan dirancang oleh **Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**. Karena proyek dilindungi hak cipta (**Proprietary — All Rights Reserved**), kontribusi berlangsung dengan ketentuan sebagai berikut.

---

## 📌 Prinsip & Kebijakan Hak Cipta

1. **Kepemilikan Kode**: Proyek ini dilindungi hak cipta atas nama **Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**.
2. **Larangan Plagiarisme**: Dilarang keras menghapus watermark, metadata hak cipta, atau mengubah *author attribution* yang tertanam dalam sistem.
3. Setiap kontribusi kode yang diterima menjadi bagian dari basis kode proyek resmi, dan hak ciptanya melekat pada pemilik proyek.
4. Kontribusi dilakukan melalui *pull request*; dengan mengirimkan kontribusi, Anda menyatakan bahwa kode tersebut adalah karya Anda sendiri dan Anda memberikannya kepada pemilik proyek.

---

## 🛠️ Standar Pengembangan Kode (Code Standards)

* **Bahasa & Framework**: PHP 8.4+ dan Laravel 13.x.
* **Standar Kode PHP**: Mematuhi **PSR-12** — jalankan `vendor/bin/pint --dirty --format agent` sebelum finalisasi perubahan.
* **Struktur**: Ikuti struktur direktori dan konvensi yang sudah ada (`Controller` → `FormRequest` → `Service` → `Model`). Logika bisnis kompleks wajib berada di `app/Services/` (seperti `PersonalityScoringService`, `PersonalityReportService`, `DokuPaymentService`, `ReportPdfService`, `StoryCardService`).
* **Keamanan**:
  * Semua rute terautentikasi wajib dilindungi middleware `auth.user`, dan rute panel admin wajib menggunakan `admin` (`EnsureAdmin`).
  * Validasi form menggunakan `FormRequest` dengan pesan berbahasa Indonesia, bukan validasi inline di controller.
  * Sesi tes dan laporan menggunakan UUID (`session_uuid`) dengan pemeriksaan kepemilikan user di controller (proteksi IDOR).
  * Jangan pernah menyimpan kata sandi dalam bentuk plaintext; selalu gunakan `Hash::make()` / cast `hashed`.
* **Identitas & Desain TipeKamu**:
  * Selalu gunakan nama merek **TipeKamu** dengan tagline **"Kenali dirimu dengan 16 tipe kepribadian"**.
  * Patuhi palet warna 60·30·10 TipeKamu, aturan kontras teks, serta aturan tanpa gradien CSS/SVG (kecuali logo merek).
* **Bahasa Antarmuka**: Seluruh label UI dan pesan validasi menggunakan **Bahasa Indonesia**.
* **Frontend**: Gunakan Bootstrap 5.3 + Lucide Icons + SweetAlert2 yang sudah tersedia di layout utama. Dilarang memakai `alert()`, `confirm()`, atau `prompt()` bawaan browser.
* **Testing**: Setiap fitur baru wajib disertai test Pest (`php artisan make:test --pest`). Pastikan seluruh test suite lolos: `php artisan test --compact`.

---

## 🌿 Alur Kerja Git (Git Workflow)

1. **Fork & Clone Repository**:
   ```bash
   git clone https://github.com/ardhikaxx/tes-kepribadian-16-tipe.git
   cd tes-kepribadian-16-tipe
   ```

2. **Buat Branch Fitur / Perbaikan**:
   * `feat/nama-fitur` (untuk fitur baru)
   * `fix/nama-bug` (untuk perbaikan bug)
   * `docs/nama-dokumentasi` (untuk dokumentasi)

   ```bash
   git checkout -b feat/modul-baru
   ```

3. **Format Commit Message**:
   Gunakan konvensi [Conventional Commits](https://www.conventionalcommits.org/) dengan deskripsi berbahasa Indonesia:
   * `feat: penambahan fitur lupa dan reset kata sandi`
   * `fix: perbaikan tampilan footer`
   * `test: penambahan pengujian alur laporan 22 bagian`

4. **Kirim Pull Request**:
   * Satu PR berfokus pada satu perubahan logis.
   * Sertakan deskripsi perubahan, alasan, dan bukti verifikasi test lolos.
   * PR akan ditinjau oleh maintainer sebelum digabungkan.

---

## 🐞 Melaporkan Bug

* Gunakan [GitHub Issues](https://github.com/ardhikaxx/tes-kepribadian-16-tipe/issues) dengan informasi yang jelas.
* Sertakan versi PHP/Laravel, langkah reproduksi, dan perilaku yang diharapkan.
* Untuk celah keamanan, **jangan** gunakan Issues publik — ikuti [SECURITY.md](./SECURITY.md).

---

Terima kasih telah membantu proyek ini berkembang!

**Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**
