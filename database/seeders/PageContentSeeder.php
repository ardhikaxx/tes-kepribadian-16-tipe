<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'page_key' => 'redaksi',
                'title' => 'Standar Redaksi & Metodologi',
                'meta_description' => 'Bagaimana TipeKamu menyusun 60 pasang pernyataan, menghitung proporsi empat dimensi, dan menjaga kualitas editorial laporan.',
                'content' => <<<'HTML'
<h2>Komitmen Editorial TipeKamu</h2>
<p>TipeKamu dibangun di atas keyakinan sederhana: refleksi diri yang jernih dan mendalam harus disajikan dengan bahasa yang hangat, jujur, dan mudah dipahami tanpa taktik pemasaran yang memanipulasi kecemasan pengguna. Seluruh 60 pasang pernyataan asesmen, laporan lengkap 30 bagian, dinamika 16 tipe, serta dokumen PDF disusun dengan standar editorial yang konsisten.</p>

<h2>Metodologi Empat Dimensi</h2>
<p>Asesmen ini mengukur empat spektrum preferensi psikologis yang populer dalam kerangka 16 tipe kepribadian:</p>
<ul>
<li><strong>E / I (Ekstrovert — Introvert):</strong> Dari mana seseorang lebih alami memperoleh dan mengisi ulang energi mentalnya.</li>
<li><strong>S / N (Sensing — Intuition):</strong> Bagaimana seseorang menyerap informasi—lebih bertumpu pada detail faktual indrawi atau pola konseptual jangka panjang.</li>
<li><strong>T / F (Thinking — Feeling):</strong> Kriteria utama saat menimbang keputusan—objektivitas logis atau keselarasan nilai dan dampak interpersonal.</li>
<li><strong>J / P (Judging — Perceiving):</strong> Gaya menata aktivitas—menyenangi kepastian rencana terstruktur atau keluwesan spontan yang terbuka.</li>
</ul>

<h2>Prinsip Penulisan Tanpa Label Kaku</h2>
<p>Setiap tipe memiliki kekuatan sekaligus titik buta yang manusiawi. Redaksi TipeKamu menolak membagi tipe menjadi "lebih unggul" atau "lebih lemah". Kami juga menyertakan indikator zona fleksibel apabila skor seseorang berada dekat titik tengah, sehingga pengguna memahami bahwa konteks pekerjaan dan keluarga dapat memengaruhi perilaku nyata.</p>

<h2>Batasan Non-Klinis</h2>
<p>Hasil TipeKamu bukan merupakan evaluasi psikiatris maupun diagnosis kesehatan mental. Apabila Anda membutuhkan pendampingan psikologis klinis, silakan berkonsultasi dengan psikolog berlisensi atau tenaga profesional kesehatan mental.</p>
HTML,
            ],
            [
                'page_key' => 'privasi',
                'title' => 'Kebijakan Privasi',
                'meta_description' => 'Penjelasan transparan tentang bagaimana TipeKamu menyimpan data akun, jawaban tes, dan laporan kepribadian Anda.',
                'content' => <<<'HTML'
<h2>Data yang Kami Kumpulkan</h2>
<p>Untuk menyimpan riwayat tes, melanjutkan sesi kuis yang tertunda, dan menyiapkan laporan PDF personal Anda, TipeKamu mengumpulkan data berikut:</p>
<ul>
<li>Identitas akun: nama lengkap/panggilan, alamat email, dan nomor telepon aktif yang Anda daftarkan.</li>
<li>Data asesmen: jawaban 60 pasang pernyataan (A/B), durasi pengerjaan per item, serta konteks opsional (gender untuk penyesuaian visual laporan, situasi kerja/studi, dan konteks keluarga).</li>
</ul>

<h2>Bagaimana Data Digunakan</h2>
<p>Data jawaban Anda hanya digunakan untuk menghitung skor empat dimensi secara deterministik di server kami dan menyusun arsip laporan pribadi Anda. Konteks opsional hanya digunakan untuk menyesuaikan contoh rekomendasi pada laporan, tanpa pernah mengubah kode tipe kepribadian hasil tes Anda.</p>

<h2>Privasi &amp; Keamanan</h2>
<p>Kami tidak menjual, menyewakan, atau membagikan data pribadi dan hasil tes Anda kepada pihak ketiga mana pun. Kata sandi dienkripsi satu arah menggunakan algoritma hashing modern, dan seluruh akses hasil maupun laporan dibatasi hanya kepada pemilik akun yang terautentikasi.</p>

<h2>Hak Pengguna</h2>
<p>Anda berhak memperbarui informasi atau menghubungi tim kami melalui halaman Bantuan apabila ingin mengajukan penghapusan akun beserta seluruh riwayat sesi tes Anda.</p>
HTML,
            ],
            [
                'page_key' => 'ketentuan',
                'title' => 'Ketentuan Penggunaan',
                'meta_description' => 'Ketentuan layanan penggunaan platform tes kepribadian TipeKamu.',
                'content' => <<<'HTML'
<h2>Akses Layanan &amp; Ketentuan Umum</h2>
<p>Platform TipeKamu menyediakan asesmen kepribadian 60 pasang pernyataan dan ringkasan profil tipe untuk penggunaan pribadi, pendidikan, serta refleksi pengembangan diri. Pengunduhan laporan lengkap atau dokumen PDF mengikuti ketentuan paket layanan yang berlaku pada aplikasi.</p>

<h2>Penggunaan yang Wajar</h2>
<p>Dengan mendaftar dan menggunakan TipeKamu, Anda setuju untuk:</p>
<ul>
<li>Menggunakan informasi akun yang sah dan menjaga kerahasiaan kata sandi Anda sendiri.</li>
<li>Tidak mencoba mengakses sesi tes, hasil, atau laporan milik pengguna lain.</li>
<li>Tidak melakukan penyalahgunaan otomatis, peretasan, atau pemuatan berlebihan terhadap server aplikasi.</li>
</ul>

<h2>Sifat Informasi &amp; Penafian</h2>
<p>Seluruh artikel jurnal, profil 16 tipe, dan laporan 30 bagian disajikan untuk tujuan informasi dan refleksi diri. Keputusan besar terkait karier, medis, hukum, atau relasi tetap merupakan tanggung jawab penuh Anda sebagai pengguna.</p>
HTML,
            ],
            [
                'page_key' => 'bantuan',
                'title' => 'Pusat Bantuan & Kontak',
                'meta_description' => 'Jawaban atas pertanyaan umum seputar tes kepribadian TipeKamu serta formulir pesan langsung ke tim kami.',
                'content' => <<<'HTML'
<h2>Pertanyaan yang Sering Diajukan</h2>
<p><strong>Bagaimana cara mengakses laporan lengkap 30 bagian dan dokumen PDF?</strong><br>Setelah mendaftar dan menyelesaikan seluruh 60 pasang pernyataan serta mengisi konteks laporan, Anda dapat melihat ringkasan hasil serta mengakses laporan 30 bagian dan dokumen PDF dari halaman Hasil atau Dashboard.</p>
<p><strong>Bagaimana jika koneksi terputus saat mengerjakan kuis?</strong><br>Setiap jawaban yang Anda pilih langsung tersimpan aman ke database kami sekaligus dicadangkan sementara di peramban Anda. Saat login kembali, Anda dapat melanjutkan dari pertanyaan terakhir tanpa mengulang dari awal.</p>
<p><strong>Apakah hasil tipe bisa berubah jika saya mengulang tes?</strong><br>Bisa saja, terutama jika ada dimensi yang berada di zona fleksibel (dekat titik tengah) atau ketika Anda menjawab pada fase kehidupan yang sangat berbeda. Riwayat tes lama Anda tetap tersimpan rapi di dashboard.</p>
<p><strong>Apakah saya bisa login dengan nomor telepon?</strong><br>Bisa. Pada halaman Masuk, cukup masukkan email atau nomor telepon yang terdaftar beserta kata sandi Anda.</p>
HTML,
            ],
            [
                'page_key' => 'tentang',
                'title' => 'Tentang TipeKamu',
                'meta_description' => 'Mengenal TipeKamu sebagai sisi digital dan platform tes kepribadian dari P2JAPSI (p2japsi.id) yang didirikan oleh Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog.',
                'content' => <<<'HTML'
<h2>Sisi Tes Kepribadian dari P2JAPSI</h2>
<p><strong>TipeKamu</strong> merupakan sisi lain dan ruang digital tes kepribadian yang lahir dari ekosistem <a href="https://p2japsi.id/" target="_blank" rel="noopener noreferrer">P2JAPSI – Layanan Jasa Psikologi</a>, sebuah biro layanan dan konsultasi psikologi profesional di kawasan Harapan Indah, Bekasi yang didirikan oleh <strong>Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog</strong>.</p>
<p>Jika <a href="https://p2japsi.id/" target="_blank" rel="noopener noreferrer">p2japsi.id</a> hadir untuk mendampingi individu, anak, remaja, dewasa, pasangan, sekolah, dan perusahaan melalui konsultasi psikolog, psikoterapi, hipnoterapi, serta asesmen psikologi komprehensif, maka <strong>TipeKamu</strong> hadir sebagai pintu refleksi diri awal yang ringan, hangat, dan mudah diakses dari mana saja.</p>

<h2>Mengapa TipeKamu Hadir</h2>
<p>Banyak orang ingin memahami pola pikir, gaya komunikasi, cara mengambil keputusan, hingga lingkungan kerja yang paling selaras dengan dirinya—namun sering terbentur oleh kuis singkat yang dangkal atau laporan penuh istilah teknis yang sulit dipahami.</p>
<p>Berangkat dari semangat P2JAPSI <em>&ldquo;#melayani dengan hati dan empati&rdquo;</em>, TipeKamu menjembatani kedalaman refleksi psikologis dengan pengalaman membaca editorial berbahasa Indonesia yang jernih, manusiawi, dan bebas iklan.</p>

<h2>Empat Pilar Pengalaman TipeKamu</h2>
<ul>
<li><strong>Alur Tenang &amp; Fokus:</strong> 60 pasang pernyataan (A/B) dengan satu pasang pernyataan per layar, tanpa gangguan iklan, serta checkpoint reflektif setiap 15 soal.</li>
<li><strong>Skoring Transparan:</strong> Perhitungan proporsi empat dimensi (15 pasang per kelompok) dengan persentase yang jelas dan tanpa skor seri.</li>
<li><strong>Laporan 30 Bagian yang Utuh:</strong> Mengulas cara kerja pikiran, kekuatan utama, titik buta &amp; pagar pengaman, dinamika karier, relasi, 16 tipe, hingga rencana aksi 30 hari.</li>
<li><strong>Arsip PDF Pribadi:</strong> Tersusun rapi sebagai dokumen pribadi yang siap disimpan dan dibaca ulang kapan saja secara offline.</li>
</ul>

<h2>Dari Refleksi Mandiri ke Pendampingan Profesional</h2>
<p>Hasil TipeKamu disusun sebagai cermin reflektif untuk pengenalan dan pengembangan diri—bukan diagnosis klinis atau medis. Apabila Anda ingin menggali lebih dalam melalui konsultasi psikolog, asesmen minat bakat, tes IQ, konseling pasangan, maupun kebutuhan asesmen SDM organisasi, Anda dapat terhubung langsung dengan tim psikolog berlisensi melalui <a href="https://p2japsi.id/" target="_blank" rel="noopener noreferrer">https://p2japsi.id/</a>.</p>
HTML,
            ],
        ];

        foreach ($pages as $page) {
            PageContent::query()->updateOrCreate(
                ['page_key' => $page['page_key']],
                $page
            );
        }
    }
}
