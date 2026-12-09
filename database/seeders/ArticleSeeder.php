<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('role', User::ROLE_ADMIN)->first()
            ?? User::query()->first();

        if (! $author) {
            return;
        }

        $articles = [
            [
                'title' => 'Mengapa Skor Tengah (Zona Fleksibel) Justru Menjadi Keunggulan Adaptif',
                'slug' => 'mengapa-skor-tengah-zona-fleksibel-menjadi-keunggulan',
                'category' => 'Metodologi',
                'excerpt' => 'Tidak semua orang berada di ujung ekstrem Ekstrovert atau Introvert. Memahami zona fleksibel membantu kita berhenti memaksa diri masuk ke satu label kaku.',
                'reading_time_minutes' => 6,
                'cover_image_path' => 'images/types/enfp.webp',
                'content' => <<<'HTML'
<p>Banyak peserta tes kepribadian merasa bingung ketika melihat hasil mereka menunjukkan persentase 54% Ekstrovert dan 46% Introvert. Pertanyaan yang paling sering muncul adalah: "Jadi saya sebenarnya yang mana? Mengapa hasilnya tidak tegas?"</p>
<p>Dalam pengukuran psikologis berbasis spektrum, skor yang berada di dekat titik tengah justru sangat wajar dan sering dijumpai. Pada sistem TipeKamu, ketika nilai sumbu berada dalam rentang -15 hingga +15, dimensi tersebut ditandai sebagai <strong>Zona Fleksibel</strong>.</p>
<h3>Apa Artinya Berada di Zona Fleksibel?</h3>
<p>Artinya, kecenderunganmu di dimensi itu bersifat kontekstual. Kamu dapat mengakses energi sosial dengan cukup nyaman ketika situasi membutuhkan kolaborasi, tetapi juga menikmati ruang hening tanpa merasa tersiksa. Alih-alih menjadi tanda kebingungan, fleksibilitas ini sering memudahkan seseorang menjembatani dua tipe rekan kerja yang bertolak belakang.</p>
<h3>Cara Menyikapi Hasil Mendekati Titik Tengah</h3>
<p>Pertama, amati bukan hanya huruf dominannya, melainkan situasimu saat ini. Apakah pekerjaanmu menuntut kamu terus berbicara, atau justru menuntut fokus sunyi? Kedua, gunakan deskripsi kedua kutub sebagai referensi pelengkap. Dengan begitu, asesmen menjadi peta yang memperluas kesadaran, bukan tembok yang membatasi gerak.</p>
HTML,
            ],
            [
                'title' => 'Introvert di Kantor Terbuka: Strategi Menjaga Energi Tanpa Terlihat Menjauh',
                'slug' => 'introvert-di-kantor-terbuka-menjaga-energi',
                'category' => 'Karier & Kerja',
                'excerpt' => 'Bekerja di ruang terbuka penuh rapat mendadak bisa menguras tenaga seorang Introvert. Simak teknik komunikasi batas energi yang tetap profesional.',
                'reading_time_minutes' => 5,
                'cover_image_path' => 'images/types/intj.webp',
                'content' => <<<'HTML'
<p>Introversi sering disalahartikan sebagai rasa malu atau ketidaksukaan terhadap orang lain. Padahal, banyak profesional bertipe Introvert adalah pembicara yang lugas, pemimpin yang tenang, dan kolaborator yang sangat diandalkan.</p>
<p>Perbedaan utamanya terletak pada ekonomi energi: interaksi sosial beruntun tanpa jeda menyedot cadangan fokus Introvert jauh lebih cepat daripada rekan Ekstrovert mereka.</p>
<h3>Tiga Kebiasaan Sederhana yang Terbukti Membantu</h3>
<ul>
<li><strong>Jadwalkan Blok Fokus di Kalender:</strong> Tandai dua jam setiap pagi sebagai waktu kerja mendalam agar rekan tim tahu kapan waktu terbaik untuk berdiskusi dan kapan kamu sedang menuntaskan analisis.</li>
<li><strong>Siapkan Kalimat Transisi yang Hangat:</strong> Daripada menghilang diam-diam saat kelelahan, katakan: "Obrolannya menarik banget, saya izin lanjut kerja fokus dulu 45 menit ya, nanti kita sambung lagi."</li>
<li><strong>Manfaatkan Jeda Mikro Antar-Rapat:</strong> Lima menit berjalan kaki atau duduk tenang tanpa layar setelah rapat membantu mengembalikan kejernihan sebelum agenda berikutnya.</li>
</ul>
HTML,
            ],
            [
                'title' => 'Menjembatani Gaya Thinking dan Feeling dalam Diskusi Keluarga',
                'slug' => 'menjembatani-gaya-thinking-dan-feeling-dalam-keluarga',
                'category' => 'Hubungan',
                'excerpt' => 'Ketika satu pihak langsung memberi solusi logis dan pihak lain hanya ingin didengarkan perasaannya, konflik kecil mudah membesar. Begini cara menjembatani keduanya.',
                'reading_time_minutes' => 7,
                'cover_image_path' => 'images/types/infj.webp',
                'content' => <<<'HTML'
<p>Salah satu sumber kesalahpahaman paling klasik di dalam keluarga dan hubungan pasangan terjadi antara pemilik preferensi <strong>Thinking (T)</strong> dan <strong>Feeling (F)</strong>.</p>
<p>Ketika pasangan atau anggota keluarga bertipe F bercerita tentang hari yang berat, ia sering kali tidak sedang meminta daftar solusi cepat—ia ingin rasa lelahnya diakui dan dipeluk secara emosional. Sebaliknya, pasangan bertipe T menunjukkan rasa sayang justru dengan cepat menganalisis akar masalah agar beban itu segera hilang.</p>
<h3>Pertanyaan Ajaib Sebelum Merespons</h3>
<p>Satu kebiasaan sederhana dapat mengubah seluruh kualitas percakapan di rumah: sebelum masuk memberi saran, tanyakan dengan lembut, <em>"Kamu lagi butuh aku dengerin aja, atau kita cari jalan keluarnya bareng?"</em></p>
<p>Kalimat singkat ini menghindarkan tipe T dari kesan dingin, sekaligus membantu tipe F merasa aman tanpa merasa dikritik. Pada akhirnya, logika dan empati bukanlah musuh, melainkan dua tangan yang saling melengkapi.</p>
HTML,
            ],
            [
                'title' => 'Sensing vs Intuition: Mengapa Orang Bisa Melihat Masalah yang Sama Secara Berbeda',
                'slug' => 'sensing-vs-intuition-melihat-masalah-secara-berbeda',
                'category' => 'Memahami Diri',
                'excerpt' => 'Yang satu berpegang pada fakta nyata yang bisa dihitung hari ini, yang lain langsung melihat kemungkinan lima tahun ke depan. Bagaimana keduanya berkolaborasi?',
                'reading_time_minutes' => 6,
                'cover_image_path' => 'images/types/istj.webp',
                'content' => <<<'HTML'
<p>Pernahkah kamu berada dalam satu rapat di mana satu orang bersemangat memaparkan visi besar tiga tahun mendatang, sementara rekan di sebelahnya bertanya, "Anggaran minggu depan dan rincian teknisnya sudah siap belum?"</p>
<p>Itulah pertemuan langsung antara sumbu <strong>Intuition (N)</strong> dan <strong>Sensing (S)</strong>. Pemilik preferensi Sensing memercayai realitas konkret, data terverifikasi, pengalaman historis, dan langkah praktis hari ini. Pemilik preferensi Intuition menangkap pola tersembunyi, keterkaitan konsep, dan peluang masa depan yang belum berwujud.</p>
<h3>Mengapa Tim Terbaik Membutuhkan Keduanya</h3>
<p>Tanpa Intuition, organisasi berisiko berjalan di tempat karena hanya mengulang kebiasaan lama. Tanpa Sensing, visi brilian berisiko mengambang tanpa fondasi eksekusi yang realistis. Kuncinya adalah menerjemahkan ide besar ke dalam tahap uji coba konkret, dan mengaitkan detail teknis dengan tujuan jangka panjangnya.</p>
HTML,
            ],
            [
                'title' => 'Cara Menyusun Kebiasaan Produktif bagi Tipe Perceiving Tanpa Merasa Terpenjara',
                'slug' => 'kebiasaan-produktif-untuk-tipe-perceiving',
                'category' => 'Karier & Kerja',
                'excerpt' => 'Jadwal kaku per jam sering membuat tipe Perceiving cepat berontak. Coba pendekatan struktur ringan berbasis energi dan tiga prioritas harian.',
                'reading_time_minutes' => 5,
                'cover_image_path' => 'images/types/entp.webp',
                'content' => <<<'HTML'
<p>Sebagian besar tips produktivitas di internet ditulis dengan gaya Judging: bangun jam lima pagi, blok kalender menit demi menit, dan patuhi daftar tugas tanpa penyimpangan. Bagi pemilik preferensi <strong>Perceiving (P)</strong>, sistem semacam itu sering bertahan hanya tiga hari sebelum terasa menyesakkan.</p>
<h3>Tiga Prinsip Struktur Ringan</h3>
<ol>
<li><strong>Gunakan Daftar Menu, Bukan Rantai Waktu:</strong> Tentukan tiga hasil penting yang harus selesai hari ini, lalu beri dirimu kebebasan memilih urutannya sesuai lonjakan energi.</li>
<li><strong>Buat Tenggat Mini Buatan:</strong> Karena energi Perceiving sering menyala dekat batas waktu, pecah proyek besar menjadi sesi sprint 45 menit dengan target kecil yang jelas.</li>
<li><strong>Sisakan Ruang Eksplorasi Resmi:</strong> Jadwalkan slot khusus untuk ide spontan sehingga rasa penasaranmu tersalurkan tanpa mengacaukan komitmen utama.</li>
</ol>
HTML,
            ],
            [
                'title' => 'Mengubah Hasil Tes Kepribadian Menjadi Rencana Aksi 30 Hari yang Nyata',
                'slug' => 'mengubah-hasil-tes-kepribadian-menjadi-rencana-aksi-30-hari',
                'category' => 'Memahami Diri',
                'excerpt' => 'Membaca profil kepribadian sering terasa memuaskan sesaat lalu terlupakan keesokan harinya. Pelajari langkah menerjemahkan wawasan menjadi kebiasaan konkret.',
                'reading_time_minutes' => 6,
                'cover_image_path' => 'images/types/enfj.webp',
                'content' => <<<'HTML'
<p>Banyak orang merasa sangat tercerahkan saat pertama kali membaca deskripsi tipe kepribadiannya—rasanya seperti akhirnya ada bahasa yang menjelaskan mengapa kita bereaksi dengan cara tertentu. Namun, tanpa tindak lanjut nyata, wawasan tersebut mudah berhenti menjadi sekadar hiburan.</p>
<h3>Dari Wawasan Menjadi Eksperimen</h3>
<p>Alih-alih mencoba memperbaiki seluruh titik buta sekaligus, pilih cukup <strong>satu eksperimen mikro</strong> selama satu minggu. Misalnya, jika kamu tipe dengan struktur tinggi yang mudah cemas saat rencana berubah, latih dirimu memberi ruang kosong 30 menit tanpa agenda setiap hari Rabu.</p>
<p>Ketika kamu mengaitkan pemahaman tipe dengan konteks pekerjaan dan keluargamu saat ini, laporan kepribadian berubah dari bacaan statis menjadi kompas pertumbuhan yang hidup.</p>
HTML,
            ],
        ];

        foreach ($articles as $index => $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                array_merge($article, [
                    'author_id' => $author->id,
                    'status' => Article::STATUS_PUBLISHED,
                    'published_at' => now()->subDays(14 - ($index * 2)),
                ])
            );
        }
    }
}
