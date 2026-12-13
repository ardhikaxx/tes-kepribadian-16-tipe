# 🛡️ Kebijakan Keamanan (Security Policy)

Keamanan informasi dan kerahasiaan data pengguna, jawaban asesmen, hasil laporan kepribadian 22 bagian, serta transaksi pembayaran adalah prioritas utama dalam pengembangan sistem **TipeKamu**.

Aplikasi ini dirancang dengan mematuhi prinsip pengembangan aman (*secure development*), **Undang-Undang Perlindungan Data Pribadi (UU PDP No. 27 Tahun 2022)**, serta standar enkripsi modern.

---

## 📦 Versi yang Didukung

Pembaruan keamanan dan perbaikan celah (*security patches*) aktif diberikan untuk versi berikut:

| Versi | Status Keamanan |
| :--- | :--- |
| **v1.2.x** | ✅ Didukung Penuh (*Active Security Support*) |
| **v1.0.x – v1.1.x** | ⚠️ Pembaruan Terbatas |
| < 1.0.0 | ❌ Tidak Didukung |

---

## 🔒 Lapisan Keamanan Bawaan (Built-in Security Layers)

1. **Autentikasi, Reset Kata Sandi & Otorisasi RBAC**:
   * Otorisasi berbasis role (`user` dan `admin`) menggunakan middleware `auth.user` (`EnsureUserIsAuthenticated`) dan `admin` (`EnsureAdmin`).
   * Akun nonaktif ditolak saat login, ditolak saat verifikasi lupa kata sandi, serta otomatis dikeluarkan dari sesi.
   * Regenerasi sesi saat login serta invalidasi sesi dan token CSRF saat logout.
   * Fitur lupa & reset kata sandi dilindungi *rate limiter* (`throttle:forgot-password`), token sesi acak 64 karakter (`hash_equals`), dan batas waktu kedaluwarsa 15 menit.
   * Password disimpan menggunakan hashing bcrypt (`Hash::make` / cast `hashed`).
2. **Proteksi IDOR & Integritas Asesmen**:
   * Sesi tes, hasil, kartu story, laporan 22 bagian, dan pembayaran diakses via `session_uuid` dengan verifikasi kepemilikan user di backend (mengembalikan `403 Forbidden` bila diakses user lain).
   * Skoring dimensi dihitung sepenuhnya di backend (`PersonalityScoringService`), serta hasil laporan 22 bagian disimpan sebagai *snapshot* imutabel.
   * Unduhan PDF laporan (`laporan.pdf`) memverifikasi status pembayaran lunas (`hasPaidPdfAccess()`) sebelum menghasilkan dokumen PDF.
3. **Proteksi Pembaca Laporan Web 22 Bagian**:
   * Halaman laporan pengguna dilengkapi proteksi sisi klien terhadap seleksi/blok teks, penyalinan (`copy`/`cut`), klik kanan, cetak browser (`@media print`), tangkapan layar (*screenshot*), dan berbagi layar (*getDisplayMedia* & *privacy shield overlay* saat kehilangan fokus) dengan peringatan **SweetAlert2** ber-delay.
4. **Perlindungan Injeksi, Pembayaran & Serangan Web**:
   * Proteksi penuh **CSRF** pada seluruh formulir (dikecualikan khusus untuk webhook resmi DOKU dengan verifikasi signature `DokuPaymentService`).
   * Perlindungan **SQL Injection** melalui Eloquent ORM & PDO Prepared Statements, serta escaping output Blade terhadap **XSS**.
   * *Rate limiting* pada endpoint sensitif (`login`, `register`, `forgot-password`, `contact`, `quiz-answer`, `payment-checkout`).
5. **Audit Trail & Logging**:
   * Aktivitas penting (login, registrasi, verifikasi lupa password, reset password, logout, dan aksi admin) dicatat pada tabel `audit_logs`.

---

## 🚨 Melaporkan Celah Keamanan (Reporting a Vulnerability)

Jika Anda menemukan kerentanan atau celah keamanan (*security vulnerability*) dalam sistem ini:

> [!CAUTION]
> **JANGAN** membuat laporan publik melalui GitHub Issues terbuka demi melindungi pengguna sistem.

Silakan kirimkan laporan celah keamanan secara privat dan bertanggung jawab (*Responsible Disclosure*) melalui:

* **Email Penanggung Jawab Keamanan**: `ardhikayanuar58@gmail.com`
* **Subjek Email**: `[SECURITY VULNERABILITY] - TipeKamu`

### Informasi yang Wajib Disertakan:
1. Deskripsi mendalam mengenai celah keamanan yang ditemukan.
2. Langkah-langkah detail atau *proof-of-concept (PoC)* untuk mereproduksi masalah.
3. Estimasi potensi dampak terhadap data pengguna, laporan kepribadian, maupun sistem pembayaran.

Tim pengembang akan merespons laporan dalam waktu **1x24 jam** dan segera merilis perbaikan (*patch*).

---

Terima kasih atas kerja sama Anda dalam menjaga keamanan ekosistem platform asesmen kepribadian Indonesia.  
**Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**
