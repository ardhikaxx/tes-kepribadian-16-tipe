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
                'meta_description' => 'Bagaimana PetaDiri menyusun 48 pernyataan, menghitung spektrum empat dimensi, dan menjaga independensi akses gratis 100%.',
                'content' => <<<'HTML'
<h2>Komitmen Editorial PetaDiri</h2>
<p>PetaDiri dibangun di atas keyakinan sederhana: refleksi diri yang jernih dan mendalam tidak seharusnya terkunci di balik paywall atau taktik pemasaran yang memanipulasi kecemasan pengguna. Seluruh 48 pernyataan asesmen, laporan lengkap 22 bagian, Compatibility Matrix 16 tipe, serta file PDF dapat diakses dan diunduh 100% gratis oleh siapa pun.</p>

<h2>Metodologi Empat Dimensi</h2>
<p>Asesmen ini mengukur empat spektrum preferensi psikologis yang populer dalam kerangka 16 tipe kepribadian:</p>
<ul>
<li><strong>E / I (Ekstrovert — Introvert):</strong> Dari mana seseorang lebih alami memperoleh dan mengisi ulang energi mentalnya.</li>
<li><strong>S / N (Sensing — Intuition):</strong> Bagaimana seseorang menyerap informasi—lebih bertumpu pada detail faktual indrawi atau pola konseptual jangka panjang.</li>
<li><strong>T / F (Thinking — Feeling):</strong> Kriteria utama saat menimbang keputusan—objektivitas logis atau keselarasan nilai dan dampak interpersonal.</li>
<li><strong>J / P (Judging — Perceiving):</strong> Gaya menata aktivitas—menyenangi kepastian rencana terstruktur atau keluwesan spontan yang terbuka.</li>
</ul>

<h2>Prinsip Penulisan Tanpa Label Kaku</h2>
<p>Setiap tipe memiliki kekuatan sekaligus titik buta yang manusiawi. Redaksi PetaDiri menolak membagi tipe menjadi "lebih unggul" atau "lebih lemah". Kami juga menyertakan indikator zona fleksibel apabila skor seseorang berada dekat titik tengah, sehingga pengguna memahami bahwa konteks pekerjaan dan keluarga dapat memengaruhi perilaku nyata.</p>

<h2>Batasan Non-Klinis</h2>
<p>Hasil PetaDiri bukan merupakan evaluasi psikiatris maupun diagnosis kesehatan mental. Apabila Anda membutuhkan pendampingan psikologis klinis, silakan berkonsultasi dengan psikolog berlisensi atau tenaga profesional kesehatan mental.</p>
HTML,
            ],
            [
                'page_key' => 'privasi',
                'title' => 'Kebijakan Privasi',
                'meta_description' => 'Penjelasan transparan tentang bagaimana PetaDiri menyimpan data akun, jawaban tes, dan laporan kepribadian Anda.',
                'content' => <<<'HTML'
<h2>Data yang Kami Kumpulkan</h2>
<p>Untuk menyimpan riwayat tes, melanjutkan sesi kuis yang tertunda, dan menyiapkan laporan PDF personal Anda, PetaDiri mengumpulkan data berikut:</p>
<ul>
<li>Identitas akun: nama lengkap/panggilan, alamat email, dan nomor telepon aktif yang Anda daftarkan.</li>
<li>Data asesmen: jawaban 48 pernyataan Likert, durasi pengerjaan per item, serta konteks opsional (gender untuk penyesuaian visual laporan, situasi kerja/studi, dan konteks keluarga).</li>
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
                'meta_description' => 'Ketentuan layanan penggunaan platform tes kepribadian gratis PetaDiri.',
                'content' => <<<'HTML'
<h2>Layanan Gratis &amp; Akses Terbuka</h2>
<p>Platform PetaDiri disediakan secara gratis untuk penggunaan pribadi, pendidikan, dan refleksi pengembangan diri. Tidak ada biaya tersembunyi, langganan berbayar, maupun pembatasan bab laporan.</p>

<h2>Penggunaan yang Wajar</h2>
<p>Dengan mendaftar dan menggunakan PetaDiri, Anda setuju untuk:</p>
<ul>
<li>Menggunakan informasi akun yang sah dan menjaga kerahasiaan kata sandi Anda sendiri.</li>
<li>Tidak mencoba mengakses sesi tes, hasil, atau laporan milik pengguna lain.</li>
<li>Tidak melakukan penyalahgunaan otomatis, peretasan, atau pemuatan berlebihan terhadap server aplikasi.</li>
</ul>

<h2>Sifat Informasi &amp; Penafian</h2>
<p>Seluruh artikel jurnal, profil 16 tipe, dan laporan 22 bagian disajikan untuk tujuan informasi dan refleksi diri. Keputusan besar terkait karier, medis, hukum, atau relasi tetap merupakan tanggung jawab penuh Anda sebagai pengguna.</p>
HTML,
            ],
            [
                'page_key' => 'bantuan',
                'title' => 'Pusat Bantuan & Kontak',
                'meta_description' => 'Jawaban atas pertanyaan umum seputar tes kepribadian PetaDiri serta formulir pesan langsung ke tim kami.',
                'content' => <<<'HTML'
<h2>Pertanyaan yang Sering Diajukan</h2>
<p><strong>Apakah tes dan laporan PDF di PetaDiri benar-benar gratis?</strong><br>Ya, 100% gratis. Mulai dari pendaftaran, pengerjaan 48 pernyataan, pembacaan laporan lengkap 22 bagian, hingga pengunduhan PDF tidak dikenakan biaya sama sekali.</p>
<p><strong>Bagaimana jika koneksi terputus saat mengerjakan kuis?</strong><br>Setiap jawaban yang Anda pilih langsung tersimpan aman ke database kami sekaligus dicadangkan sementara di peramban Anda. Saat login kembali, Anda dapat melanjutkan dari pertanyaan terakhir tanpa mengulang dari awal.</p>
<p><strong>Apakah hasil tipe bisa berubah jika saya mengulang tes?</strong><br>Bisa saja, terutama jika ada dimensi yang berada di zona fleksibel (dekat titik tengah) atau ketika Anda menjawab pada fase kehidupan yang sangat berbeda. Riwayat tes lama Anda tetap tersimpan rapi di dashboard.</p>
<p><strong>Apakah saya bisa login dengan nomor telepon?</strong><br>Bisa. Pada halaman Masuk, cukup masukkan email atau nomor telepon yang terdaftar beserta kata sandi Anda.</p>
HTML,
            ],
            [
                'page_key' => 'tentang',
                'title' => 'Tentang PetaDiri',
                'meta_description' => 'Mengenal visi PetaDiri sebagai platform asesmen kepribadian editorial berbahasa Indonesia yang gratis dan mendalam.',
                'content' => <<<'HTML'
<h2>Mengapa PetaDiri Hadir</h2>
<p>Banyak orang ingin memahami pola pikir, gaya komunikasi, dan lingkungan kerja yang paling cocok untuk dirinya, tetapi sering terbentur oleh tes singkat yang dangkal atau laporan penuh istilah teknis yang kaku—dan baru terbuka setelah membayar.</p>
<p>PetaDiri hadir untuk menjembatani kedalaman refleksi psikologis dengan pengalaman membaca editorial yang hangat, jernih, berbahasa Indonesia alami, dan sepenuhnya gratis untuk semua kalangan.</p>

<h2>Empat Pilar Pengalaman Kami</h2>
<ul>
<li><strong>Alur Tenang &amp; Fokus:</strong> Satu pernyataan per layar, tanpa iklan, dengan checkpoint reflektif setiap 12 soal.</li>
<li><strong>Skoring Transparan:</strong> Perhitungan deterministik dengan indikator spektrum persentase dan zona fleksibel.</li>
<li><strong>Laporan 22 Bagian yang Utuh:</strong> Membahas kekuatan, titik buta, karier, hubungan, Compatibility Matrix 16 tipe, hingga rencana aksi 30 hari.</li>
<li><strong>Arsip PDF Pribadi:</strong> Siap diunduh dan dibaca ulang kapan saja secara offline.</li>
</ul>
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
