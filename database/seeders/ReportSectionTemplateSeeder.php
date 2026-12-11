<?php

namespace Database\Seeders;

use App\Models\PersonalityType;
use App\Models\ReportSectionTemplate;
use Illuminate\Database\Seeder;

class ReportSectionTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $baseSections = [
            [
                'section_number' => 1,
                'section_title' => 'Tipe dan Ringkasan Utamamu',
                'content_body' => <<<'HTML'
<p>Halo <strong>{{preferred_name}}</strong>, hasil asesmen 48 pernyataanmu memetakan kecenderunganmu paling dekat dengan profil <strong>{{type_code}} — {{nickname}}</strong> dari kelompok keluarga <strong>{{family_name}}</strong>.</p>
<p>{{short_summary}}</p>
<p>Pola ini tampak dari kombinasi empat preferensi utamamu: <strong>{{EI_letter}} ({{EI_percentage}}%)</strong> dalam mengarahkan energi, <strong>{{SN_letter}} ({{SN_percentage}}%)</strong> dalam menangkap informasi, <strong>{{TF_letter}} ({{TF_percentage}}%)</strong> dalam menimbang keputusan, serta <strong>{{JP_letter}} ({{JP_percentage}}%)</strong> dalam mengatur struktur keseharian.</p>
<p>Anggaplah laporan ini sebagai cermin reflektif yang membantu kamu menamai kebiasaan batin yang selama ini mungkin berjalan otomatis—bukan kotak kaku yang membatasi potensimu.</p>
HTML,
                'work_context_note' => 'Dalam konteks aktivitasmu saat ini ({{work_situation}}), pemahaman terhadap pola {{type_code}} membantu kamu memilih ritme kerja yang paling menopang energi alih-alih melawannya.',
                'family_context_note' => 'Dalam situasi tempat tinggal dan relasimu ({{family_context}}), kesadaran akan preferensi alami membantumu berkomunikasi lebih jernih tanpa salah paham.',
            ],
            [
                'section_number' => 2,
                'section_title' => 'Cara Kerja Sistem 16 Tipe',
                'content_body' => <<<'HTML'
<p>Model 16 tipe kepribadian bekerja dengan memetakan empat spektrum preferensi psikologis yang saling berpasangan: <strong>Ekstrovert (E) vs Introvert (I)</strong>, <strong>Sensing (S) vs Intuition (N)</strong>, <strong>Thinking (T) vs Feeling (F)</strong>, dan <strong>Judging (J) vs Perceiving (P)</strong>.</p>
<p>Berbeda dari label hitam-putih, setiap dimensi diukur sebagai kontinum persentase. Seseorang dengan skor {{EI_letter}} sebesar {{EI_percentage}}% tetap memiliki kapasitas di kutub lawannya; persentase hanya menunjukkan kecenderungan mana yang terasa lebih alami dan membutuhkan lebih sedikit tenaga mental saat digunakan berulang kali.</p>
<h4>Batasan Asesmen Non-Klinis</h4>
<p>Laporan ini disusun untuk refleksi pengembangan diri, karier, dan komunikasi. Hasil ini bukan alat diagnosis medis atau klinis, bukan penentu mutlak nasib seseorang, dan dapat bergeser seiring kematangan hidup, peran baru, maupun latihan sadar yang kamu lakukan.</p>
HTML,
                'work_context_note' => 'Di lingkungan profesional ({{work_situation}}), kemampuan menggunakan kutub non-dominan secara situasional justru menjadi tanda kematangan adaptasi.',
                'family_context_note' => 'Di rumah ({{family_context}}), sistem 16 tipe mengingatkan bahwa perbedaan kebiasaan antaranggota keluarga sering kali soal preferensi energi, bukan kurangnya rasa peduli.',
            ],
            [
                'section_number' => 3,
                'section_title' => 'Peta Empat Dimensi Dirimu',
                'content_body' => <<<'HTML'
<p>Berikut ringkasan posisi empat dimensimu berdasarkan jawaban yang kamu berikan:</p>
<ul>
<li><strong>Energi &amp; Interaksi (E/I):</strong> Dominan <strong>{{EI_letter}} ({{EI_percentage}}%)</strong> — {{EI_note}}</li>
<li><strong>Memproses Informasi (S/N):</strong> Dominan <strong>{{SN_letter}} ({{SN_percentage}}%)</strong> — {{SN_note}}</li>
<li><strong>Mengambil Keputusan (T/F):</strong> Dominan <strong>{{TF_letter}} ({{TF_percentage}}%)</strong> — {{TF_note}}</li>
<li><strong>Mengatur Struktur Hidup (J/P):</strong> Dominan <strong>{{JP_letter}} ({{JP_percentage}}%)</strong> — {{JP_note}}</li>
</ul>
<p><strong>Catatan Zona Fleksibel:</strong> {{flexible_summary}}</p>
HTML,
                'work_context_note' => 'Perhatikan dimensi dengan persentase mendekati titik tengah (zona fleksibel), karena di area itulah kamu paling mudah beradaptasi menghadapi tuntutan {{work_situation}}.',
                'family_context_note' => 'Dimensi dengan persentase paling tinggi biasanya menjadi kebutuhan yang paling sensitif kamu jaga saat berinteraksi dalam konteks {{family_context}}.',
            ],
            [
                'section_number' => 4,
                'section_title' => 'Kekuatan Alami yang Bisa Kamu Kembangkan',
                'content_body' => <<<'HTML'
<p>Sebagai seorang <strong>{{type_code}} ({{nickname}})</strong>, terdapat beberapa kekuatan bawaan yang cenderung mengalir paling alami dari cara kerja pikiran dan emosimu, {{preferred_name}}:</p>
{{strengths_list}}
<p>Kekuatan alami paling efektif bukan ketika dipamerkan di segala situasi, melainkan saat kamu menempatkannya di peran yang memang membutuhkan keunggulan tersebut, lalu menjaganya agar tidak berubah menjadi kelebihan yang kaku.</p>
HTML,
                'work_context_note' => 'Dalam kondisi {{work_situation}}, tanyakan pada dirimu setiap awal pekan: kekuatan mana dari daftar di atas yang paling bisa kamu pakai untuk memberi kontribusi paling bermakna?',
                'family_context_note' => 'Di lingkup {{family_context}}, kekuatan ini sering menjadi cara utamamu hadir membantu atau menenangkan orang-orang terdekat.',
            ],
            [
                'section_number' => 5,
                'section_title' => 'Titik Buta dan Pola yang Perlu Diwaspadai',
                'content_body' => <<<'HTML'
<p>Setiap kekuatan memiliki bayangan alami ketika digunakan berlebihan atau saat kamu berada di bawah tekanan. Bagi profil <strong>{{type_code}}</strong>, area berikut layak diamati dengan kepala dingin tanpa menghakimi diri sendiri:</p>
{{blindspots_list}}
<p>Menyadari titik buta bukan berarti kamu harus mengubah jati dirimu menjadi tipe lain, melainkan membangun "pagar pengaman" sederhana sebelum pola otomatis tersebut menimbulkan kelelahan atau gesekan relasi.</p>
HTML,
                'work_context_note' => 'Saat tenggat atau beban {{work_situation}} meningkat, titik buta di atas cenderung muncul paling awal sebagai sinyal bahwa ritme kerjamu butuh penyesuaian.',
                'family_context_note' => 'Dalam dinamika {{family_context}}, orang terdekat sering lebih dulu merasakan dampak titik buta kita sebelum kita menyadarinya sendiri.',
            ],
            [
                'section_number' => 6,
                'section_title' => 'Cara Kamu Berpikir dan Mengambil Keputusan',
                'content_body' => <<<'HTML'
<p>Pola kognitif <strong>{{type_code}}</strong> dibentuk oleh perpaduan cara kamu menyerap realitas (<strong>{{SN_letter}}</strong> sebesar <strong>{{SN_percentage}}%</strong>) dan cara kamu menimbang nilai pilihan (<strong>{{TF_letter}}</strong> sebesar <strong>{{TF_percentage}}%</strong>).</p>
<p>{{decision_pattern_text}}</p>
<p>Ketika dihadapkan pada keputusan penting, kamu cenderung merasa paling mantap apabila kriteria dari kutub dominanmu terpenuhi. Namun keputusan paling matang muncul saat kamu sengaja memeriksa perspektif kutub penyeimbang: jika kamu kuat di logika, tanyakan dampak manusianya; jika kamu kuat di empati, cek ulang kelayakan faktual dan batas nyatanya.</p>
HTML,
                'work_context_note' => 'Dalam keputusan terkait {{work_situation}}, cobalah menuliskan alasan utamamu dalam tiga poin sebelum memutuskan komitmen besar agar bias sesaat terlihat jelas.',
                'family_context_note' => 'Saat mengambil keputusan bersama di konteks {{family_context}}, jelaskan bukan hanya hasil akhirnya, tetapi juga cara berpikirmu agar pihak lain mudah memahami niatmu.',
            ],
            [
                'section_number' => 7,
                'section_title' => 'Gaya Komunikasi dan Cara Mengekspresikan Diri',
                'content_body' => <<<'HTML'
<p>Cara <strong>{{preferred_name}}</strong> berkomunikasi sangat dipengaruhi oleh arah energi <strong>{{EI_letter}} ({{EI_percentage}}%)</strong> dan sumbu persepsi–keputusanmu. {{communication_pattern_text}}</p>
<p>Banyak miskomunikasi terjadi bukan karena niat buruk, melainkan perbedaan "bahasa standar": ada yang butuh mendengar alasan logis lebih dulu sebelum merasa tenang, ada yang butuh validasi emosional lebih dulu sebelum siap mendengar solusi; ada yang berpikir sambil berbicara, ada pula yang merapikan kalimat di kepala sebelum mengucapkannya.</p>
HTML,
                'work_context_note' => 'Pada konteks {{work_situation}}, sesuaikan media komunikasi dengan jenis pesanmu: pesan penting dan kompleks kerap lebih efektif dirangkum tertulis setelah diskusi singkat.',
                'family_context_note' => 'Dalam keseharian {{family_context}}, beri tahu orang terdekat apakah kamu sedang butuh didengarkan utuh atau sedang mencari masukan solusi.',
            ],
            [
                'section_number' => 8,
                'section_title' => 'Pola Kerja, Produktivitas, dan Lingkungan Ideal',
                'content_body' => <<<'HTML'
<p>Produktivitas terbaik seorang <strong>{{type_code}} ({{nickname}})</strong> jarang lahir dari meniru metode kerja orang lain secara mentah-mentah. Dengan preferensi struktur <strong>{{JP_letter}} ({{JP_percentage}}%)</strong> dan energi <strong>{{EI_letter}} ({{EI_percentage}}%)</strong>, {{work_style_text}}</p>
<p>Lingkungan kerja yang paling mendukungmu adalah tempat yang menghormati ritme fokusmu, memberi kejelasan ekspektasi yang proporsional, serta membuka ruang untuk memaksimalkan kekuatan utama kelompok <strong>{{family_name}}</strong>.</p>
HTML,
                'work_context_note' => 'Mengingat kondisimu saat ini ({{work_situation}}), rancang blok waktu fokus utama di jam energi tertinggimu dan pisahkan dari pekerjaan administratif ringan.',
                'family_context_note' => 'Dengan kondisi {{family_context}}, pastikan batas antara ruang fokus tugas dan ruang istirahat bersama tetap terjaga jelas.',
            ],
            [
                'section_number' => 9,
                'section_title' => 'Karier dan Lingkungan Profesional yang Mungkin Cocok',
                'content_body' => <<<'HTML'
<p>Tidak ada tipe kepribadian yang hanya cocok pada satu profesi tertentu. Namun pola motivasi seorang <strong>{{type_code}}</strong> biasanya berkembang paling sehat pada peran yang memberi ruang bagi {{career_core_drivers}}.</p>
<p><strong>Arah peran yang selaras:</strong> {{career_paths_text}}</p>
<p><strong>Lingkungan yang berisiko menguras energi:</strong> peran yang menuntut kebiasaan berlawanan sepanjang hari tanpa jeda otonomi atau tanpa ruang memakai kekuatan alamimu.</p>
HTML,
                'work_context_note' => 'Dalam posisi {{work_situation}} saat ini, kamu tidak harus langsung berganti bidang untuk merasa lebih selaras—sering kali cukup menegosiasikan ulang porsi tanggung jawab yang memakai kekuatan {{type_code}}.',
                'family_context_note' => 'Pertimbangan karier terbaik selalu memperhitungkan kebutuhan stabilitas dan ritme energi dari situasimu di rumah ({{family_context}}).',
            ],
            [
                'section_number' => 10,
                'section_title' => 'Cara Kamu Membangun Hubungan dan Kedekatan',
                'content_body' => <<<'HTML'
<p>Dalam persahabatan maupun hubungan romantis, <strong>{{type_code}} ({{nickname}})</strong> mengekspresikan kedekatan melalui cara yang khas. {{relationship_pattern_text}}</p>
<p>Kunci kedekatan jangka panjang bagimu adalah kejujuran terhadap kebutuhan ritme energi: seberapa banyak waktu bersama vs waktu pribadi yang membuatmu tetap hadir dengan hati penuh, serta kesediaan menerjemahkan bentuk kepedulian ke dalam bahasa yang juga mudah dipahami pasangan atau sahabatmu.</p>
HTML,
                'work_context_note' => 'Kesibukan dalam {{work_situation}} kerap menyisakan energi sisa yang tipis; kualitas kehadiran 20 menit tanpa distraksi jauh lebih bernilai daripada berjam-jam hadir setengah hati.',
                'family_context_note' => 'Dalam konteks {{family_context}}, merawat ritual kecil bersama (seperti makan malam tenang atau obrolan rutin) menjaga rasa aman emosional tetap hangat.',
            ],
            [
                'section_number' => 11,
                'section_title' => 'Compatibility Matrix 16 Tipe Kepribadian',
                'content_body' => <<<'HTML'
<p>Bagaimana dinamika interaksi <strong>{{type_code}}</strong> dengan keenam belas tipe kepribadian lainnya? Matriks kecocokan di bawah ini memetakan kecenderungan resonansi alami, ruang saling melengkapi, serta titik yang memerlukan penyesuaian sadar dalam kolaborasi, persahabatan, maupun relasi intim.</p>
<p>Ingatlah bahwa tidak ada pasangan tipe yang otomatis berhasil atau otomatis gagal—kematangan komunikasi dan saling menghargai selalu lebih menentukan daripada kode huruf semata.</p>
HTML,
                'work_context_note' => 'Gunakan matriks ini untuk memahami gaya kerja rekan atau atasan yang berbeda tipe dalam situasi {{work_situation}}.',
                'family_context_note' => 'Dalam lingkungan {{family_context}}, mengenali dinamika tipe berbeda membantu menurunkan ekspektasi yang keliru terhadap cara orang lain menunjukkan perhatian.',
            ],
            [
                'section_number' => 12,
                'section_title' => 'Dinamika Keluarga dan Lingkungan Sosial',
                'content_body' => <<<'HTML'
<p>Di lingkup keluarga dan komunitas sosial yang lebih luas, peran seorang <strong>{{type_code}}</strong> sering terbentuk secara alami dari kombinasi kepedulian, ketegasan batas, dan cara merawat kebersamaan.</p>
<p>Dalam kondisi tempat tinggal dan keluarga saat ini (<strong>{{family_context}}</strong>), kesadaran akan kebutuhan ruang pribadimu ({{EI_letter}} {{EI_percentage}}%) dan cara kamu menyikapi rutinitas ({{JP_letter}} {{JP_percentage}}%) membantu mencegah gesekan kecil berubah menjadi kelelahan emosional berkepanjangan.</p>
HTML,
                'work_context_note' => 'Ketika tekanan {{work_situation}} terbawa pulang, beri jeda transisi 15 menit sebelum masuk ke interaksi keluarga agar responsmu tetap tenang.',
                'family_context_note' => 'Khusus untuk situasi {{family_context}}, sepakati waktu tenang dan ekspektasi tanggung jawab harian secara eksplisit alih-alih mengandalkan tebakan.',
            ],
            [
                'section_number' => 13,
                'section_title' => 'Respons terhadap Tekanan dan Situasi Sulit',
                'content_body' => <<<'HTML'
<p>Saat stres menumpuk, mekanisme pertahanan alami <strong>{{type_code}}</strong> sering mengambil alih. {{stress_pattern_text}}</p>
<p><strong>Tanda awal kelelahan yang perlu dikenali:</strong> mudah tersinggung pada detail sepele, menarik diri mendadak atau justru menjadi terlalu mengontrol, serta munculnya keraguan berlebihan terhadap hal-hal yang biasanya mampu kamu tangani dengan tenang.</p>
<p><strong>Langkah pemulihan cepat:</strong> hentikan sejenak stimulasi berlebihan, kembali ke kebutuhan fisik dasar (tidur, makan teratur, gerak ringan), dan urai satu masalah terkecil yang paling bisa dikendalikan hari ini.</p>
HTML,
                'work_context_note' => 'Jika tekanan datang dari {{work_situation}}, bedakan mana masalah struktural yang perlu dinegosiasikan dan mana tuntutan perfeksionis internal yang bisa dilonggarkan.',
                'family_context_note' => 'Dalam konteks {{family_context}}, sampaikan tanda lelahmu lebih awal ("Saya butuh waktu hening sebentar") agar orang terdekat tidak mengira kamu sedang marah pada mereka.',
            ],
            [
                'section_number' => 14,
                'section_title' => 'Cara Belajar dan Mengembangkan Kemampuan',
                'content_body' => <<<'HTML'
<p>Gaya belajar paling efektif untuk <strong>{{type_code}}</strong> mengikuti preferensi informasimu di sumbu <strong>{{SN_letter}} ({{SN_percentage}}%)</strong> dan strukturmu di sumbu <strong>{{JP_letter}} ({{JP_percentage}}%)</strong>.</p>
<p>{{learning_style_text}}</p>
<p>Untuk mempercepat penguasaan keterampilan baru, padukan materi yang sesuai seleramu dengan proyek nyata berdurasi pendek sehingga pemahaman tidak hanya berhenti di catatan, tetapi langsung teruji lewat praktik.</p>
HTML,
                'work_context_note' => 'Untuk menopang perjalananmu di situasi {{work_situation}}, pilih satu kompetensi utama per kuartal daripada mengejar sepuluh kursus sekaligus.',
                'family_context_note' => 'Manfaatkan dukungan ritme di lingkungan {{family_context}} untuk menjaga jam belajar singkat yang konsisten.',
            ],
            [
                'section_number' => 15,
                'section_title' => 'Kebiasaan, Motivasi, dan Hal yang Membuatmu Bersemangat',
                'content_body' => <<<'HTML'
<p>Motivasi jangka panjang seorang <strong>{{type_code}} ({{nickname}})</strong> menyala paling kuat ketika aktivitas hariannya terhubung dengan tiga penggerak utama keluarga <strong>{{family_name}}</strong>: rasa makna atau ketajaman tujuan, otonomi ruang berpikir, serta kemajuan yang terasa nyata.</p>
<p>Kebiasaan kecil yang paling menopang semangatmu adalah ritual transisi harian yang sederhana, ruang refleksi berkala untuk melihat progres, serta lingkungan yang tidak membunuh rasa ingin tahumu dengan aturan tak berdasar.</p>
HTML,
                'work_context_note' => 'Jika semangatmu dalam {{work_situation}} sedang turun, periksa apakah tugasmu kehilangan unsur tantangan, makna, atau kejelasan arah.',
                'family_context_note' => 'Pastikan rutinitas {{family_context}} tetap menyisakan satu kegiatan mingguan yang murni mengisi ulang antusiasmemu.',
            ],
            [
                'section_number' => 16,
                'section_title' => 'Potensi Konflik dan Cara Mengelolanya',
                'content_body' => <<<'HTML'
<p>Konflik bagi tipe <strong>{{type_code}}</strong> umumnya muncul di persimpangan antara cara kamu menimbang keputusan (<strong>{{TF_letter}} {{TF_percentage}}%</strong>) dan ekspektasi kepastian (<strong>{{JP_letter}} {{JP_percentage}}%</strong>).</p>
<p>{{conflict_pattern_text}}</p>
<p>Strategi resolusi paling sehat adalah memisahkan <em>masalah yang perlu dipecahkan</em> dari <em>hubungan yang perlu dijaga</em>: turunkan nada bertahan, klarifikasi maksud sebenarnya dengan kalimat "Yang saya tangkap...", lalu sepakati satu langkah perbaikan bersama.</p>
HTML,
                'work_context_note' => 'Dalam gesekan profesional di situasi {{work_situation}}, fokuskan diskusi pada standar kerja dan hasil bersama daripada niat personal.',
                'family_context_note' => 'Di lingkungan {{family_context}}, hindari membahas topik sensitif saat kedua pihak sedang sangat lelah atau terburu-buru.',
            ],
            [
                'section_number' => 17,
                'section_title' => 'Pola Pengembangan Diri yang Bisa Dilatih',
                'content_body' => <<<'HTML'
<p>Kematangan kepribadian bukan tentang menghapus sisi alamimu sebagai <strong>{{type_code}}</strong>, melainkan memperluas rentang kelenturanmu pada sisi-sisi yang jarang terlatih.</p>
<ul>
<li><strong>Latihan Keseimbangan Persepsi:</strong> Biasakan memadukan intuisi gambaran besar dengan verifikasi detail nyata di lapangan.</li>
<li><strong>Latihan Keseimbangan Keputusan:</strong> Latih dialog antara ketajaman objektivitas dan kepekaan terhadap dampak perasaan manusia.</li>
<li><strong>Latihan Keluwesan Ritme:</strong> Bangun jadwal yang cukup terstruktur untuk memberi hasil, tetapi cukup lentur untuk menampung kejutan hidup.</li>
</ul>
HTML,
                'work_context_note' => 'Jadikan tantangan harian dalam {{work_situation}} sebagai ruang latihan sadar untuk mengasah satu keterampilan penyeimbang.',
                'family_context_note' => 'Orang-orang dalam lingkungan {{family_context}} dapat menjadi cermin paling jujur untuk melihat kemajuan kelenturan sikapmu.',
            ],
            [
                'section_number' => 18,
                'section_title' => 'Rekomendasi Praktis Berdasarkan Konteks Pekerjaan atau Studi',
                'content_body' => <<<'HTML'
<p>Laporan ini disesuaikan secara khusus untuk situasimu saat ini: <strong>{{work_situation}}</strong>.</p>
<p>{{work_tailored_advice}}</p>
<p>Terapkan prinsip "penyesuaian mikro": ubah cara kamu mengatur awal hari, cara meminta kejelasan ekspektasi, dan cara menutup pekerjaan agar energi khas <strong>{{type_code}}</strong> bekerja untukmu, bukan melawan arus.</p>
HTML,
                'work_context_note' => 'Evaluasi kembali strategi ini setiap dua minggu agar selalu relevan dengan dinamika nyata {{work_situation}}.',
                'family_context_note' => 'Keselarasan antara tuntutan kerja/studi dan ritme {{family_context}} adalah fondasi ketahanan energimu.',
            ],
            [
                'section_number' => 19,
                'section_title' => 'Rekomendasi Praktis Berdasarkan Konteks Keluarga',
                'content_body' => <<<'HTML'
<p>Bagian ini merangkum penyesuaian praktis untuk situasi tempat tinggal dan keluargamu: <strong>{{family_context}}</strong>.</p>
<p>{{family_tailored_advice}}</p>
<p>Dengan mengenali kebutuhan ruang dan pola komunikasi <strong>{{type_code}}</strong>, kamu dapat hadir dengan kualitas perhatian yang lebih utuh sekaligus menjaga kesehatan batas batinmu.</p>
HTML,
                'work_context_note' => 'Jangan biarkan kelelahan dari {{work_situation}} menguras kesabaranmu terhadap hal-hal kecil di rumah.',
                'family_context_note' => 'Langkah kecil yang disepakati bersama jauh lebih efektif daripada menahan ekspektasi dalam diam.',
            ],
            [
                'section_number' => 20,
                'section_title' => 'Eksperimen Mingguan untuk Mengenal Diri Lebih Dalam',
                'content_body' => <<<'HTML'
<p>Pemahaman diri menjadi nyata ketika diuji dalam pengalaman sehari-hari. Untuk profil <strong>{{type_code}} ({{nickname}})</strong>, berikut eksperimen terfokus yang dirancang khusus untukmu minggu ini:</p>
<blockquote><p><strong>Eksperimen Mingguan {{type_code}}:</strong> {{weekly_experiment}}</p></blockquote>
<p>Di akhir minggu, luangkan lima menit untuk mencatat apa yang terasa mengejutkan, bagian mana yang terasa canggung, dan perubahan kecil apa yang berdampak positif pada suasana hati serta relasimu.</p>
HTML,
                'work_context_note' => 'Amati bagaimana eksperimen ini memengaruhi ketenangan dan kualitas komunikasimu saat menjalani {{work_situation}}.',
                'family_context_note' => 'Kamu juga bisa mengamati dampaknya secara langsung dalam interaksi sehari-hari di konteks {{family_context}}.',
            ],
            [
                'section_number' => 21,
                'section_title' => 'Peta Pertumbuhan dan Target Pengembangan Berikutnya',
                'content_body' => <<<'HTML'
<p>Jika fase pertama adalah mengenali pola <strong>{{type_code}}</strong>, maka fase berikutnya adalah mengintegrasikannya secara sadar. Berikut tiga tonggak pertumbuhan yang realistis untuk 3 hingga 6 bulan ke depan:</p>
<ol>
<li><strong>Kejernihan Batas Energi:</strong> Mampu mengenali lebih awal kapan energi perlu diisi ulang sebelum kelelahan atau ledakan emosi terjadi.</li>
<li><strong>Komunikasi Dua Arah yang Lentur:</strong> Mampu menyampaikan pikiran atau kebutuhanmu dengan cara yang tetap jujur sekaligus mudah diterima lawan bicara berbeda tipe.</li>
<li><strong>Eksekusi Konsisten Berbasis Nilai:</strong> Menghubungkan kekuatan khas <strong>{{family_name}}</strong> dengan kebiasaan harian kecil yang terukur hasilnya.</li>
</ol>
HTML,
                'work_context_note' => 'Tentukan satu target profesional atau studi yang selaras dengan posisi {{work_situation}} untuk kuartal ini.',
                'family_context_note' => 'Pilih satu kebiasaan relasional di konteks {{family_context}} yang ingin kamu jaga konsistensinya.',
            ],
            [
                'section_number' => 22,
                'section_title' => 'Rencana Aksi 30 Hari',
                'content_body' => <<<'HTML'
<p>Berikut peta aksi 30 hari yang ringkas dan realistis bagi <strong>{{preferred_name}} ({{type_code}})</strong> agar wawasan dari laporan ini benar-benar hidup dalam keseharian:</p>
<ul>
<li><strong>Pekan 1 — Observasi Pola:</strong> Amati setiap hari satu momen di mana kecenderungan {{EI_letter}}, {{SN_letter}}, {{TF_letter}}, atau {{JP_letter}} terasa sangat menonjol tanpa menghakiminya.</li>
<li><strong>Pekan 2 — Eksperimen Mikro:</strong> Jalankan eksperimen mingguan {{type_code}} secara konsisten di konteks {{work_situation}} maupun {{family_context}}.</li>
<li><strong>Pekan 3 — Kalibrasi Komunikasi:</strong> Latih satu percakapan terbuka menggunakan bahasa yang menjembatani tipe lawan bicara yang berbeda darimu.</li>
<li><strong>Pekan 4 — Evaluasi &amp; Ritual Baru:</strong> Pertahankan dua kebiasaan kecil yang terbukti paling meningkatkan ketenangan, fokus, dan kehangatan relasimu.</li>
</ul>
<p>Selamat bertumbuh, {{preferred_name}}. Kamu selalu dapat menyimpan laporan PDF ini sebagai arsip pribadi atau mengulang asesmen di masa mendatang saat fase hidupmu berubah.</p>
HTML,
                'work_context_note' => 'Tandai progres setiap pekan di kalender kerjamu agar momentum 30 hari tidak tenggelam oleh kesibukan {{work_situation}}.',
                'family_context_note' => 'Bagikan satu pembelajaran terbesarmu selama 30 hari kepada orang yang kamu percaya di lingkup {{family_context}}.',
            ],
        ];

        foreach ($baseSections as $section) {
            ReportSectionTemplate::query()->updateOrCreate(
                [
                    'section_number' => $section['section_number'],
                    'personality_type_code' => 'ALL',
                ],
                $section
            );
        }

        // Also seed type-specific rich Section 1 and Section 8 overrides for all 16 types so admins see concrete per-type templates ready to customize
        $types = PersonalityType::query()->orderBy('id')->get();
        foreach ($types as $type) {
            ReportSectionTemplate::query()->updateOrCreate(
                [
                    'section_number' => 1,
                    'personality_type_code' => $type->type_code,
                ],
                [
                    'section_title' => 'Tipe dan Ringkasan Utamamu',
                    'content_body' => <<<HTML
<p>Halo <strong>{{preferred_name}}</strong>, selamat datang di peta reflektif pribadimu. Hasil 48 pernyataan menempatkan kecenderunganmu pada tipe <strong>{$type->type_code} — {$type->nickname}</strong> dalam keluarga besar <strong>{$type->family_name}</strong>.</p>
<p>{$type->short_summary}</p>
<p>Spektrum empat dimensimu menunjukkan komposisi <strong>{{EI_letter}} ({{EI_percentage}}%)</strong>, <strong>{{SN_letter}} ({{SN_percentage}}%)</strong>, <strong>{{TF_letter}} ({{TF_percentage}}%)</strong>, dan <strong>{{JP_letter}} ({{JP_percentage}}%)</strong>. Setiap persentase ini menggambarkan seberapa kuat preferensi tersebut hadir saat kamu menghadapi pilihan keseharian.</p>
<p>Laporan 22 bagian ini disusun 100% gratis untuk menemani proses mengenal diri, menyusun strategi karier, serta memperdalam kualitas hubunganmu tanpa membatasi halaman apa pun.</p>
HTML,
                    'work_context_note' => "Untuk peranmu saat ini ({{work_situation}}), karakter {$type->nickname} paling bertenaga ketika diberi ruang menyalurkan pola pikir {$type->family_name}.",
                    'family_context_note' => "Dalam konteks {{family_context}}, memahami kebutuhan energi {$type->type_code} membantumu menjaga kehangatan tanpa mengorbankan ketenangan batin.",
                ]
            );
        }
    }
}
