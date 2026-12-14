<?php

namespace Database\Seeders;

use App\Models\PersonalityType;
use Illuminate\Database\Seeder;

class PersonalityTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'type_code' => 'INTJ',
                'nickname' => 'Perancang Strategis',
                'family_name' => 'Analis',
                'family_order' => 1,
                'short_summary' => 'Pemikir independen yang menyusun peta jangka panjang dengan ketajaman logika, visi sistemik, dan standar eksekusi yang tinggi.',
                'strengths_json' => [
                    ['title' => 'Arsitektur Pemikiran Jangka Panjang', 'desc' => 'Mampu melihat pola tersembunyi dan merancang jalur strategis bertahun-tahun ke depan sebelum orang lain menyadari urgensinya.'],
                    ['title' => 'Kemandirian Intelektual', 'desc' => 'Tidak mudah goyah oleh opini populer; berani mempertahankan kesimpulan yang teruji secara rasional dan berbasis bukti.'],
                    ['title' => 'Efisiensi Sistem & Proses', 'desc' => 'Cepat mendeteksi pemborosan waktu, birokrasi berulang, dan celah struktural lalu menyederhanakannya menjadi sistem yang elegan.'],
                    ['title' => 'Fokus Mendalam saat Eksekusi', 'desc' => 'Ketika sudah berkomitmen pada suatu visi, mampu bekerja dengan disiplin tinggi dan konsistensi yang sulit diganggu distraksi.'],
                    ['title' => 'Pembelajar Otodidak yang Cepat', 'desc' => 'Menyerap kerangka konsep baru secara menyeluruh dan langsung menerjemahkannya ke dalam model mental yang aplikatif.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Terlalu Kritis terhadap Ketidakefisienan', 'desc' => 'Nada penyampaian yang lugas dan berorientasi perbaikan kadang terbaca dingin atau meremehkan usaha emosional rekan kerja.'],
                    ['title' => 'Mengabaikan Isyarat Sosial Halus', 'desc' => 'Fokus pada kebenaran argumen dapat membuat kebutuhan pengakuan dan rasa aman psikologis orang lain terlewatkan.'],
                    ['title' => 'Perfeksionisme Perencanaan', 'desc' => 'Menunda peluncuran ide atau delegasi karena merasa rancangan belum sepenuhnya kedap celah.'],
                    ['title' => 'Keengganan Membuka Kerentanan', 'desc' => 'Cenderung memproses tekanan seorang diri hingga kelelahan mental sebelum meminta dukungan orang terdekat.'],
                ],
                'weekly_experiment' => 'Selama tujuh hari ke depan, pilih satu percakapan dengan rekan atau anggota keluarga di mana kamu menahan dorongan untuk langsung memperbaiki masalah mereka. Dengarkan utuh selama tiga menit dan validasi perasaan di balik ceritanya sebelum menawarkan perspektif strategis.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Perancang Strategis</h3>
<p>INTJ memandang dunia sebagai rangkaian sistem yang saling terhubung dan selalu memiliki ruang untuk disempurnakan. Di balik ketenangan sikapnya, pikiran mereka aktif memetakan hubungan sebab-akibat, menguji asumsi lama, dan merancang skenario alternatif. Mereka jarang puas dengan jawaban "memang dari dulu begitu" dan lebih tertarik memahami prinsip dasar yang menggerakkan suatu keadaan.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>Mengandalkan intuisi terarah ke dalam dipadukan dengan logika objektif, INTJ memproses informasi secara sintetis. Mereka menyerap fakta bukan untuk ditumpuk, melainkan untuk menemukan benang merah strategis. Saat mengambil keputusan, objektivitas, efisiensi jangka panjang, dan integritas rencana menjadi ukuran utama, sering kali mengesampingkan preferensi pribadi sesaat.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>Dalam berkomunikasi, INTJ menghargai kejelasan, ringkasnya struktur pesan, dan substansi. Basa-basi yang berlarut terasa menguras energi, sementara diskusi mendalam mengenai gagasan besar, strategi, atau pemecahan masalah kompleks justru menghidupkan semangat mereka. Dalam keseharian, mereka menyukai jadwal yang terprediksi dan ruang pribadi yang tenang untuk berpikir utuh.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Meski selektif membuka lingkaran terdekat, INTJ sangat setia, jujur, dan bersedia berinvestasi besar bagi orang-orang yang mereka hormati. Ruang pertumbuhan terbesar INTJ hadir ketika ketajaman analisis diseimbangkan dengan kehangatan empati, kesabaran menghadapi ritme belajar orang lain, serta keberanian berbagi keraguan secara manusiawi.</p>
HTML,
            ],
            [
                'type_code' => 'INTP',
                'nickname' => 'Pemikir Analitis',
                'family_name' => 'Analis',
                'family_order' => 2,
                'short_summary' => 'Penjelajah konsep yang haus ketepatan logika, gemar membongkar cara kerja sesuatu hingga ke akarnya, dan terbuka terhadap kemungkinan baru.',
                'strengths_json' => [
                    ['title' => 'Ketajaman Analisis Konseptual', 'desc' => 'Mampu membedah masalah rumit menjadi prinsip-prinsip dasar yang jernih dan menemukan kontradiksi logis dengan cepat.'],
                    ['title' => 'Keterbukaan pada Gagasan Orisinal', 'desc' => 'Tidak terikat dogma lama; selalu siap merevisi pemahaman ketika menemukan argumen atau data yang lebih kuat.'],
                    ['title' => 'Ketenangan di Tengah Kompleksitas', 'desc' => 'Tetap objektif dan tidak mudah terbawa kepanikan emosional saat situasi membutuhkan kejernihan berpikir.'],
                    ['title' => 'Kreativitas Teoretis Tinggi', 'desc' => 'Menghubungkan disiplin ilmu atau sudut pandang yang tampak berjauhan menjadi kerangka pemikiran baru yang segar.'],
                    ['title' => 'Kebebasan dari Prasangka Sosial', 'desc' => 'Menilai ide berdasarkan kekuatan isinya, bukan status sosial atau popularitas penyampainya.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Terjebak Analisis Tanpa Eksekusi', 'desc' => 'Terus menyempurnakan teori di kepala sehingga langkah nyata tertunda dan banyak proyek berhenti di tengah jalan.'],
                    ['title' => 'Jarak Emosional dalam Relasi', 'desc' => 'Menanggapi keluhan perasaan dengan analisis logis sehingga pasangan atau sahabat merasa kurang dipahami secara emosional.'],
                    ['title' => 'Ketidakkonsistenan pada Rutinitas Administratif', 'desc' => 'Mudah bosan dengan detail prosedural, tenggat administratif, dan pekerjaan repetitif setelah konsep intinya terpecahkan.'],
                    ['title' => 'Keraguan Mengambil Kepastian', 'desc' => 'Selalu melihat celah pengecualian membuat keputusan final terasa berat untuk dikunci.'],
                ],
                'weekly_experiment' => 'Pilih satu ide atau proyek yang sudah lama tertunda di catatanmu, lalu tetapkan versi paling sederhana yang bisa diselesaikan dalam 48 jam tanpa menunggu kesempurnaan konsep.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Pemikir Analitis</h3>
<p>INTP digerakkan oleh rasa ingin tahu yang nyaris tak pernah padam terhadap bagaimana dunia sebenarnya bekerja. Bagi mereka, kepuasan terbesar bukan sekadar menyelesaikan tugas, melainkan memahami struktur logika di balik fenomena. Mereka sering tampak tenang di permukaan sementara di dalam pikirannya berlangsung eksplorasi argumen, pertanyaan "bagaimana jika", dan pemetaan konsep tanpa henti.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>INTP memeriksa setiap informasi melalui kerangka logika internal yang sangat presisi. Mereka cepat mengenali inkonsistensi dan jarang menerima klaim mentah-mentah. Ketika memutuskan sesuatu, mereka menimbang kebenaran prinsip dan fleksibilitas masa depan, sehingga cenderung menahan kesimpulan sampai cukup banyak sudut pandang dieksplorasi.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>Bahasa INTP cenderung presisi, penuh nuansa, dan terkadang disertai kualifikasi agar tidak menyesatkan secara logis. Mereka menikmati debat sehat yang menguji ide tanpa menyerang pribadi. Dalam keseharian, ritme kerja mereka sering bergelombang—lonjakan fokus luar biasa saat menemukan topik menarik, diselingi jeda perenungan yang tenang.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Dalam hubungan dekat, INTP menawarkan ruang aman tanpa penghakiman dan ketulusan yang bebas manipulasi. Pertumbuhan diri mereka berkembang pesat saat belajar menerjemahkan gagasan brilian menjadi komitmen tindakan nyata serta melatih kepekaan untuk hadir secara emosional bagi orang-orang tersayang.</p>
HTML,
            ],
            [
                'type_code' => 'ENTJ',
                'nickname' => 'Komandan Visioner',
                'family_name' => 'Analis',
                'family_order' => 3,
                'short_summary' => 'Pemimpin tegas yang menyatukan arah strategis, keberanian mengambil keputusan, dan kapasitas menggerakkan tim menuju target besar.',
                'strengths_json' => [
                    ['title' => 'Kepemimpinan Terarah & Tegas', 'desc' => 'Cepat menyusun struktur di tengah kekacauan dan memberikan arah yang jelas saat kelompok ragu melangkah.'],
                    ['title' => 'Orientasi Hasil yang Kuat', 'desc' => 'Tidak berhenti pada wacana; langsung menerjemahkan visi besar menjadi peta jalan, ukuran kinerja, dan langkah eksekusi.'],
                    ['title' => 'Keberanian Menghadapi Tantangan Besar', 'desc' => 'Melihat hambatan kompleks sebagai arena pembuktian strategi dan peluang pertumbuhan.'],
                    ['title' => 'Komunikasi Persuasif Berbasis Logika', 'desc' => 'Menyampaikan argumen secara terstruktur, lugas, dan meyakinkan di hadapan berbagai pemangku kepentingan.'],
                    ['title' => 'Kapasitas Skalabilitas Sistem', 'desc' => 'Melihat potensi optimalisasi sumber daya manusia maupun proses agar organisasi tumbuh lebih cepat.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Dominasi & Ketidaksabaran', 'desc' => 'Keinginan bergerak cepat dapat membuat anggota tim yang lebih reflektif merasa tertekan atau tidak diberi ruang bersuara.'],
                    ['title' => 'Standar Terlalu Keras pada Diri & Orang Lain', 'desc' => 'Menilai segalanya lewat pencapaian produktivitas sehingga momen apresiasi dan istirahat sering terabaikan.'],
                    ['title' => 'Rentan Meremehkan Faktor Emosional', 'desc' => 'Menganggap dinamika perasaan sebagai hambatan efisiensi alih-alih informasi penting tentang moral tim atau keluarga.'],
                    ['title' => 'Sulit Melepas Kendali Penuh', 'desc' => 'Cenderung langsung mengambil alih saat melihat eksekusi pihak lain berjalan lebih lambat dari target.'],
                ],
                'weekly_experiment' => 'Dalam rapat atau diskusi keluarga minggu ini, sengaja ajukan dua pertanyaan terbuka dan tunggu minimal lima detik setelah orang lain selesai bicara sebelum kamu menyampaikan arahan atau kesimpulanmu.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Komandan Visioner</h3>
<p>ENTJ adalah penggerak alami yang memandang masa depan sebagai sesuatu yang dapat dirancang dan diwujudkan melalui ketegasan langkah. Mereka menikmati tanggung jawab besar, tantangan organisasi, dan kesempatan mengubah gagasan ambisius menjadi realitas terukur. Energi mereka meningkat ketika berinteraksi untuk menyelaraskan strategi dan membangun momentum bersama.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>Menggabungkan objektivitas eksternal dengan visi intuitif jangka panjang, ENTJ mengevaluasi situasi secara cepat berdasarkan efektivitas, dampak, dan keselarasan target. Mereka tidak takut membuat keputusan tidak populer selama itu paling masuk akal bagi keberhasilan sistem secara keseluruhan.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>Gaya bicara ENTJ langsung ke inti persoalan, terorganisasi, dan penuh keyakinan. Mereka menghargai umpan balik yang tegas dan argumentatif daripada sindiran halus yang berputar-putar. Keseharian mereka umumnya terstruktur dengan target mingguan, daftar prioritas, dan dorongan konstan untuk naik tingkat.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Di balik citra tangguhnya, ENTJ sangat melindungi lingkaran terdekatnya dan ingin orang-orang yang mereka cintai bertumbuh menjadi versi terkuatnya. Pengembangan diri terbesar terjadi saat mereka melatih empati aktif, memberi ruang bagi kerentanan tanpa rasa bersalah, dan menyadari bahwa kecepatan bukan satu-satunya ukuran keberhasilan.</p>
HTML,
            ],
            [
                'type_code' => 'ENTP',
                'nickname' => 'Penjelajah Gagasan',
                'family_name' => 'Analis',
                'family_order' => 4,
                'short_summary' => 'Inovator lincah yang gemar menantang batas konvensi, merangkai kemungkinan tak terduga, dan menghidupkan diskusi cerdas.',
                'strengths_json' => [
                    ['title' => 'Generasi Ide Tanpa Batas', 'desc' => 'Mampu melihat puluhan sudut pandang alternatif dan solusi kreatif dalam situasi yang tampak buntu bagi orang lain.'],
                    ['title' => 'Kelincahan Intelektual & Adaptasi', 'desc' => 'Cepat beradaptasi dengan perubahan mendadak dan lihai merangkai argumen secara spontan.'],
                    ['title' => 'Berani Menantang Status Quo', 'desc' => 'Tidak segan mempertanyakan prosedur usang demi menemukan cara kerja yang jauh lebih cerdas.'],
                    ['title' => 'Energi Diskusi yang Menular', 'desc' => 'Mampu membangkitkan antusiasme kelompok melalui humor cerdas, pertanyaan provokatif, dan visi segar.'],
                    ['title' => 'Pemecahan Masalah Lintas Bidang', 'desc' => 'Menghubungkan ide dari industri atau pengalaman berbeda menjadi inovasi yang orisinal.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Mudah Kehilangan Minat saat Fase Rutin', 'desc' => 'Bersemangat di awal perancangan, tetapi sering meninggalkan proyek ketika masuk tahap penyempurnaan detail yang berulang.'],
                    ['title' => 'Berdebat Demi Stimulasi Intelektual', 'desc' => 'Kebiasaan menguji argumen lawan bicara kadang melukai perasaan orang yang sedang mencari dukungan, bukan perdebatan.'],
                    ['title' => 'Over-Commitment pada Terlalu Banyak Ide', 'desc' => 'Mengiyakan banyak peluang menarik sekaligus hingga fokus dan energi terpecah.'],
                    ['title' => 'Mengabaikan Kebiasaan Praktis Dasar', 'desc' => 'Lupa mengelola aspek teknis harian seperti arsip, jadwal tidur, atau penyelesaian administrasi kecil.'],
                ],
                'weekly_experiment' => 'Pilih satu komitmen yang sudah kamu mulai bulan ini dan selesaikan tahap penutupannya sebelum mengizinkan dirimu memulai ide baru apa pun selama seminggu penuh.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Penjelajah Gagasan</h3>
<p>ENTP melihat hidup sebagai laboratorium ide yang penuh teka-teki menarik untuk dibongkar dan disusun ulang. Mereka bersemangat ketika berhadapan dengan tantangan baru, perspektif tak biasa, dan kesempatan untuk mendesain ulang cara sesuatu dilakukan. Kebosanan terbesar bagi mereka adalah rutinitas kaku yang melarang pertanyaan kritis.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>Dengan radar kemungkinan yang sangat luas, ENTP memproses informasi secara asosiatif dan cepat. Saat memutuskan sesuatu, mereka menimbang sisi logis, peluang inovasi, serta ruang fleksibilitas. Mereka lebih nyaman menjaga pintu opsi tetap terbuka ketimbang mengunci diri pada satu jalur terlalu dini.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>Komunikasi ENTP penuh energi, jenaka, cepat, dan menantang pikiran. Mereka suka bermain dengan gagasan sebagai cara memahami dunia lebih dalam. Dalam kebiasaan kerja, mereka bersinar di fase eksplorasi, perumusan konsep, dan pemecahan krisis yang membutuhkan improvisasi cerdas.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Sebagai teman dan pasangan, ENTP membawa kesegaran, tawa, dan dorongan untuk terus berkembang. Kunci kematangan mereka terletak pada disiplin menyelesaikan hal yang sudah dimulai, menghargai kepekaan emosional lawan bicara, serta membangun ritme konsistensi yang menopang kreativitas besar mereka.</p>
HTML,
            ],
            [
                'type_code' => 'INFJ',
                'nickname' => 'Penasihat Hening',
                'family_name' => 'Diplomat',
                'family_order' => 1,
                'short_summary' => 'Pribadi reflektif dengan intuisi mendalam terhadap makna dan motif manusia, yang bergerak tenang demi perubahan yang tulus dan bermakna.',
                'strengths_json' => [
                    ['title' => 'Empati Mendalam & Tajam', 'desc' => 'Mampu menangkap kebutuhan emosional dan motif terdalam orang lain bahkan sebelum kata-kata terucapkan.'],
                    ['title' => 'Visi Nilai yang Konsisten', 'desc' => 'Memegang kompas etika dan makna hidup yang kuat sebagai penunjuk arah setiap pilihan besar.'],
                    ['title' => 'Pendengar yang Menenangkan', 'desc' => 'Hadir secara utuh sehingga orang lain merasa aman bercerita tanpa takut dihakimi secara dangkal.'],
                    ['title' => 'Pemikiran Holistik & Simbolis', 'desc' => 'Memadukan kepekaan rasa dengan ketajaman wawasan jangka panjang untuk memahami akar persoalan manusia.'],
                    ['title' => 'Keteguhan Diam-Diam', 'desc' => 'Di balik kelembutan sikap, memiliki ketahanan batin tinggi untuk memperjuangkan hal yang diyakini benar.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Menyerap Beban Emosi Orang Lain', 'desc' => 'Sering kelelahan batin karena merasa bertanggung jawab menyelesaikan luka atau konflik di sekitar.'],
                    ['title' => 'Menghindari Konflik Hingga Terlambat', 'desc' => 'Menahan kekecewaan terlalu lama demi menjaga harmoni, lalu tiba-tiba menarik diri secara total.'],
                    ['title' => 'Ekspektasi Idealis yang Terlalu Tinggi', 'desc' => 'Kecewa berat pada diri sendiri maupun lingkungan ketika realitas tidak sejalan dengan standar nilai ideal.'],
                    ['title' => 'Sulit Mengekspresikan Kebutuhan Pribadi', 'desc' => 'Berharap orang lain bisa membaca isi hatinya tanpa perlu diutarakan secara langsung.'],
                ],
                'weekly_experiment' => 'Ungkapkan satu batasan pribadi atau kebutuhan nyata secara jelas dan lembut minggu ini—misalnya menolak permintaan tambahan saat energimu menipis—tanpa merasa bersalah.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Penasihat Hening</h3>
<p>INFJ menggabungkan kepekaan mendalam terhadap dunia batin manusia dengan dorongan tenang untuk menciptakan dampak yang selaras dengan nilai hidupnya. Mereka bukan sekadar pengamat, melainkan pencari makna yang selalu bertanya apa tujuan terdalam di balik aktivitas sehari-hari. Keramaian permukaan jarang memuaskan mereka dibanding percakapan jujur tentang harapan dan nilai.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>INFJ menyerap kesan emosional dan pola jangka panjang secara intuitif, lalu menyaringnya melalui nilai kemanusiaan dan tanggung jawab moral. Keputusan mereka kerap lahir dari keyakinan batin yang telah diendapkan dengan tenang, mempertimbangkan bagaimana suatu langkah memengaruhi martabat dan pertumbuhan semua pihak.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>Dalam berkomunikasi, INFJ cenderung hangat, reflektif, dan sering menggunakan metafora yang menyentuh inti perasaan. Banyak dari mereka lebih fasih menata isi pikiran lewat tulisan daripada bicara spontan di forum besar. Waktu menyendiri setiap hari adalah kebutuhan vital agar kejernihan batin mereka tidak tergerus.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>INFJ mendambakan hubungan yang autentik, saling bertumbuh, dan dilandasi kepercayaan mendalam. Pengembangan diri mereka bersinar ketika belajar menjaga batas energi emosional, berbicara jujur sebelum rasa lelah menumpuk, dan menerima ketidaksempurnaan hidup dengan lebih lembut.</p>
HTML,
            ],
            [
                'type_code' => 'INFP',
                'nickname' => 'Idealis Puitis',
                'family_name' => 'Diplomat',
                'family_order' => 2,
                'short_summary' => 'Jiwa autentik yang setia pada suara hati, kaya imajinasi makna, dan penuh welas asih dalam memahami keunikan setiap manusia.',
                'strengths_json' => [
                    ['title' => 'Keaslian Diri & Integritas Batin', 'desc' => 'Sangat setia pada nilai pribadi dan sulit dipaksa berpura-pura demi kepantasan sosial semu.'],
                    ['title' => 'Kreativitas Ekspresif yang Kaya', 'desc' => 'Melihat keindahan, nuansa cerita, dan potensi kebaikan di tempat yang sering dilewatkan orang lain.'],
                    ['title' => 'Welas Asih Tanpa Menghakimi', 'desc' => 'Mampu merangkul cerita unik setiap individu dengan penerimaan yang tulus dan hangat.'],
                    ['title' => 'Keterbukaan Terhadap Perspektif Baru', 'desc' => 'Selalu siap mengeksplorasi cara pandang segar selama tidak mengkhianati nilai kemanusiaan intinya.'],
                    ['title' => 'Dedikasi Tinggi pada Hal Bermakna', 'desc' => 'Jika sudah terhubung secara hati dengan sebuah tujuan, mampu menghasilkan karya penuh jiwa.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Terlalu Peka terhadap Kritik', 'desc' => 'Umpan balik teknis atas pekerjaan mudah terasa sebagai penilaian terhadap nilai diri secara keseluruhan.'],
                    ['title' => 'Menunda Tindakan Praktis', 'desc' => 'Terlalu asyik menyusun visi ideal di dunia batin sehingga langkah kecil di realitas sehari-hari tertunda.'],
                    ['title' => 'Menarik Diri Saat Terluka', 'desc' => 'Cenderung diam dan menjauh daripada membicarakan kekecewaan secara terbuka dan konstruktif.'],
                    ['title' => 'Kelelahan Mengatur Struktur Rutin', 'desc' => 'Kesulitan mempertahankan disiplin jadwal administratif ketika suasana hati sedang tidak selaras.'],
                ],
                'weekly_experiment' => 'Ubah satu nilai atau aspirasi yang selama ini hanya kamu tulis atau bayangkan menjadi tindakan nyata berdurasi 20 menit setiap pagi selama lima hari berturut-turut.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Idealis Puitis</h3>
<p>INFP menjalani hidup dari dalam ke luar. Mereka memiliki kompas nilai personal yang sangat kaya dan mendambakan keselarasan antara siapa mereka sebenarnya dengan apa yang mereka kerjakan setiap hari. Di balik pembawaan yang lembut dan tenang, tersimpan gairah kuat terhadap keadilan, kejujuran batin, serta ekspresi kreatif.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>Ketika dihadapkan pada pilihan, pertanyaan pertama INFP hampir selalu: "Apakah ini terasa benar dan jujur bagi hati nurani saya?" Mereka menimbang makna personal dan dampak emosional jauh lebih berat daripada kalkulasi untung-rugi semata, sembari tetap terbuka mengeksplorasi berbagai kemungkinan jalur.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>INFP lebih nyaman berdialog satu lawan satu atau dalam kelompok kecil yang aman. Mereka menyimak dengan penuh perhatian dan merespons dengan kehangatan yang tulus. Dalam keseharian, mereka membutuhkan fleksibilitas untuk mengikuti arus inspirasi, sekaligus ruang hening untuk merawat dunia batin mereka.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Dalam kedekatan, INFP adalah pendamping yang setia, penuh pengertian, dan menghargai keunikan pasangan maupun sahabatnya. Mereka berkembang paling sehat saat memisahkan kritik terhadap karya dari harga diri pribadi serta membangun kebiasaan struktur ringan agar mimpi indahnya benar-benar membumi.</p>
HTML,
            ],
            [
                'type_code' => 'ENFJ',
                'nickname' => 'Penggerak Hangat',
                'family_name' => 'Diplomat',
                'family_order' => 3,
                'short_summary' => 'Pemimpin berhati hangat yang peka membaca potensi orang lain, membangun jembatan kebersamaan, dan menginspirasi aksi nyata.',
                'strengths_json' => [
                    ['title' => 'Karisma Empatik & Menggerakkan', 'desc' => 'Mampu menyatukan orang dari beragam latar belakang di bawah visi bersama yang menggugah hati.'],
                    ['title' => 'Kepekaan Melihat Potensi Orang Lain', 'desc' => 'Cepat mengenali bakat tersembunyi rekan atau sahabat dan mendorong mereka berani bertumbuh.'],
                    ['title' => 'Komunikasi Ekspresif & Persuasif', 'desc' => 'Mampu menyampaikan gagasan dengan kehangatan, kejelasan struktur, dan sentuhan emosional yang tepat.'],
                    ['title' => 'Tanggung Jawab Sosial yang Tinggi', 'desc' => 'Tanggap memastikan tidak ada anggota kelompok yang merasa terabaikan atau tertinggal di belakang.'],
                    ['title' => 'Terorganisasi dalam Kolaborasi', 'desc' => 'Menggabungkan kepedulian manusia dengan kemampuan menata koordinasi dan rencana bersama secara rapi.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Mengorbankan Diri Secara Berlebihan', 'desc' => 'Terus mendahulukan kebutuhan semua orang hingga lupa merawat kesehatan fisik dan ruang batin sendiri.'],
                    ['title' => 'Terlalu Bergantung pada Penerimaan Sosial', 'desc' => 'Merasa sangat terganggu apabila ada pihak yang tidak menyukai keputusannya meski keputusan itu sudah tepat.'],
                    ['title' => 'Cenderung Terlalu Mengarahkan', 'desc' => 'Niat baik membantu orang lain kadang terasa seperti mengatur hidup mereka terlalu jauh.'],
                    ['title' => 'Menutupi Kesedihan Demi Citra Kuat', 'desc' => 'Tetap tersenyum menenangkan orang lain saat dirinya sendiri sebenarnya sedang rapuh.'],
                ],
                'weekly_experiment' => 'Jadwalkan satu blok waktu 90 menit akhir pekan ini khusus untuk dirimu sendiri tanpa tugas membantu siapa pun, dan ceritakan secara jujur kepada satu orang terdekat bagaimana perasaanmu sebenarnya minggu ini.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Penggerak Hangat</h3>
<p>ENFJ merasa paling hidup ketika dapat membimbing, mendukung, dan menghubungkan orang lain menuju versi terbaik dari diri mereka. Mereka memiliki kepekaan alami terhadap dinamika emosional ruangan dan cepat mengambil inisiatif agar suasana menjadi produktif sekaligus penuh penghargaan. Bagi mereka, kesuksesan sejati selalu bersifat kolektif.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>Dengan fokus kuat pada hubungan manusia dan gambaran masa depan, ENFJ mengambil keputusan dengan menilai dampaknya terhadap kesejahteraan bersama serta keselarasan nilai komunitas. Mereka cenderung membuat keputusan dengan sigap agar kelompok memiliki kejelasan arah dan rasa aman.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>ENFJ adalah komunikator yang hangat, antusias, dan pandai menyesuaikan bahasa dengan lawan bicara. Mereka suka merayakan pencapaian kecil orang lain dan cepat menangkap ketegangan terselubung. Dalam bekerja, mereka menyukai alur terencana yang melibatkan diskusi aktif dan umpan balik manusiawi.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Sebagai sahabat, pasangan, maupun pemimpin, ENFJ sangat murah hati dengan waktu dan perhatiannya. Pertumbuhan diri terbesar muncul saat mereka belajar bahwa membiarkan orang lain menghadapi konsekuensi pilihannya sendiri adalah bentuk kepercayaan, sekaligus berani menerima bantuan untuk dirinya sendiri.</p>
HTML,
            ],
            [
                'type_code' => 'ENFP',
                'nickname' => 'Pemantik Inspirasi',
                'family_name' => 'Diplomat',
                'family_order' => 4,
                'short_summary' => 'Pribadi antusias yang penuh kehangatan, daya imajinasi sosial, dan keyakinan bahwa selalu ada makna serta peluang indah untuk dikejar.',
                'strengths_json' => [
                    ['title' => 'Antusiasme yang Menghidupkan Ruangan', 'desc' => 'Membawa energi positif, rasa ingin tahu yang tulus, dan kehangatan yang cepat mencairkan suasana kaku.'],
                    ['title' => 'Kreativitas Relasional & Ide Segar', 'desc' => 'Menghubungkan cerita manusia dengan gagasan inovatif yang membangkitkan harapan baru.'],
                    ['title' => 'Keterbukaan Hati & Inklusivitas', 'desc' => 'Mudah membuat orang merasa dihargai keunikannya dan diterima apa adanya tanpa syarat rumit.'],
                    ['title' => 'Keberanian Memulai Hal Baru', 'desc' => 'Tidak gentar melangkah ke wilayah kreatif yang belum terpetakan ketika hatinya terpanggil.'],
                    ['title' => 'Kepekaan Terhadap Nuansa Makna', 'desc' => 'Cepat menangkap pesan emosional di balik peristiwa sehari-hari dan menjadikannya inspirasi bagi sesama.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Energi Mudah Tersebar ke Banyak Arah', 'desc' => 'Terlalu banyak proyek inspiratif dimulai berbarengan sehingga sulit menuntaskan satu per satu hingga tuntas.'],
                    ['title' => 'Menghindari Detail Rutin & Administrasi', 'desc' => 'Tugas berulang yang kaku cepat menyedot semangat sehingga sering tertumpuk hingga detik terakhir.'],
                    ['title' => 'Keputusan Terlalu Mengikuti Suasana Hati', 'desc' => 'Antusiasme sesaat dapat mendorong komitmen berlebih sebelum mengecek kapasitas waktu nyata.'],
                    ['title' => 'Kelelahan Emosional Tersembunyi', 'desc' => 'Terlihat ceria di luar padahal diam-diam kewalahan memikirkan penilaian orang lain atau ekspektasi diri.'],
                ],
                'weekly_experiment' => 'Tentukan maksimal tiga prioritas utama setiap pagi sebelum membuka pesan masuk, dan selesaikan minimal satu prioritas tersebut sebelum mengizinkan dirimu mengeksplorasi ide sampingan.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Pemantik Inspirasi</h3>
<p>ENFP memandang kehidupan sebagai kanvas kemungkinan yang penuh cerita, koneksi bermakna, dan ruang eksplorasi. Mereka tertarik bukan hanya pada apa yang terjadi saat ini, tetapi pada potensi tersembunyi di balik setiap pertemuan dan gagasan. Rasa ingin tahu mereka terhadap manusia terasa tulus, membuat banyak orang cepat merasa akrab.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>Mengandalkan kombinasi intuisi kreatif dan kepekaan nilai pribadi, ENFP menghubungkan berbagai inspirasi dengan cepat. Saat mengambil keputusan, mereka mencari pilihan yang terasa autentik, memberi ruang pertumbuhan, dan tidak mengurung kebebasan ekspresi dalam kotak rutinitas yang terlalu sempit.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>Cara bicara ENFP penuh warna, ekspresif, kaya analogi, dan mampu melompat dari satu ide menarik ke ide lain dengan mulus. Mereka menikmati kolaborasi terbuka di mana ide dapat berkembang bebas. Meski tampak sangat sosial, mereka tetap membutuhkan jeda tenang untuk mencerna perasaan dan memulihkan kejernihan.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Dalam hubungan, ENFP membawa kehangatan, kejujuran emosional, dan kesetiaan pada pertumbuhan bersama. Langkah pendewasaan terpenting bagi mereka adalah membangun struktur sederhana yang menjaga energi kreatif tetap terarah hingga menghasilkan karya dan komitmen yang tuntas.</p>
HTML,
            ],
            [
                'type_code' => 'ISTJ',
                'nickname' => 'Penjaga Ketertiban',
                'family_name' => 'Penjaga',
                'family_order' => 1,
                'short_summary' => 'Pribadi tenang yang sangat dapat diandalkan, menjunjung akurasi fakta, ketepatan janji, serta struktur kerja yang teruji waktu.',
                'strengths_json' => [
                    ['title' => 'Keandalan & Integritas Janji', 'desc' => 'Jika sudah berjanji, hampir selalu menuntaskan tanggung jawab tepat waktu dengan kualitas yang konsisten.'],
                    ['title' => 'Ketelitian pada Detail Faktual', 'desc' => 'Mampu memeriksa dokumen, angka, dan prosedur dengan kecermatan tinggi sehingga kesalahan kecil jarang lolos.'],
                    ['title' => 'Stabilitas di Bawah Tekanan', 'desc' => 'Tetap tenang, metodis, dan berpegang pada fakta saat lingkungan sekitar dilanda kepanikan.'],
                    ['title' => 'Kedisiplinan Sistem & Prosedur', 'desc' => 'Menjaga keberlanjutan standar operasional dan tradisi baik agar organisasi tetap berdiri kokoh.'],
                    ['title' => 'Kemandirian Kerja Tanpa Pengawasan', 'desc' => 'Mampu bekerja tekun secara mandiri tanpa membutuhkan dorongan emosional atau pujian konstan.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Terlalu Kaku terhadap Perubahan Mendadak', 'desc' => 'Cenderung skeptis terhadap cara baru yang belum teruji meski situasi menuntut penyesuaian cepat.'],
                    ['title' => 'Kesulitan Mengungkapkan Kehangatan secara Lisan', 'desc' => 'Menunjukkan kasih sayang lewat tindakan nyata, sehingga orang lain kadang mengira sikapnya terlalu dingin.'],
                    ['title' => 'Beban Tanggung Jawab Berlebih', 'desc' => 'Sering mengambil alih tugas yang berantakan karena merasa lebih aman jika dikerjakan sendiri dengan benar.'],
                    ['title' => 'Terlalu Berfokus pada Kesalahan Teknis', 'desc' => 'Refleks mengoreksi rincian yang meleset dapat menutupi apresiasi atas usaha kreatif orang lain.'],
                ],
                'weekly_experiment' => 'Saat seseorang di rumah atau kantor mengusulkan cara kerja baru minggu ini, tahan reaksi penolakan awal dan coba uji ide tersebut dalam skala kecil selama dua hari sebelum menilainya.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Penjaga Ketertiban</h3>
<p>ISTJ adalah tulang punggung keandalan dalam tim, keluarga, maupun institusi. Mereka menghormati fakta nyata, pengalaman yang teruji, serta kejelasan aturan main. Daripada membuat janji muluk yang belum pasti, ISTJ lebih memilih bekerja tenang di balik layar dan membiarkan hasil kerja yang berbicara.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>ISTJ menyimpan memori yang kuat atas detail praktis dan pelajaran masa lalu. Ketika mengambil keputusan, mereka membandingkan kondisi saat ini dengan bukti konkret yang sudah terbukti efektif, lalu memilih jalur yang paling logis, terukur risikonya, dan bertanggung jawab.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>Gaya komunikasi ISTJ lugas, sopan, teratur, dan langsung mengarah pada fakta atau langkah praktis yang dibutuhkan. Mereka menghargai ketepatan waktu, persiapan matang sebelum rapat, dan kejelasan pembagian peran. Keseharian mereka tertata rapi dengan rutinitas yang memberi rasa kendali.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Meski tidak gemar mengumbar kata-kata manis, kesetiaan ISTJ terwujud dalam kehadiran konsisten saat dibutuhkan. Pengembangan diri mereka terbuka luas ketika belajar lebih luwes menghadapi ketidakpastian serta melatih diri menyampaikan apresiasi emosional secara lebih eksplisit.</p>
HTML,
            ],
            [
                'type_code' => 'ISFJ',
                'nickname' => 'Pelindung Setia',
                'family_name' => 'Penjaga',
                'family_order' => 2,
                'short_summary' => 'Sosok hangat yang penuh perhatian pada detail kebutuhan orang lain, tekun menjaga keharmonisan, dan setia merawat hal-hal berharga.',
                'strengths_json' => [
                    ['title' => 'Kepedulian Praktis yang Mendalam', 'desc' => 'Mengingat hal-hal kecil yang disukai atau dibutuhkan orang lain lalu mewujudkannya tanpa diminta.'],
                    ['title' => 'Ketekunan & Kesabaran Tinggi', 'desc' => 'Sanggup merawat proses panjang dan detail pekerjaan penting dengan konsistensi yang menenangkan.'],
                    ['title' => 'Penjaga Suasana Aman & Harmonis', 'desc' => 'Peka menjaga kenyamanan emosional keluarga maupun rekan kerja agar semua pihak merasa dirawat.'],
                    ['title' => 'Ingatan Tajam terhadap Pengalaman', 'desc' => 'Belajar cermat dari pengalaman nyata sehingga mampu mengantisipasi kendala operasional dengan baik.'],
                    ['title' => 'Kerendahan Hati dalam Melayani', 'desc' => 'Tidak mengejar sorotan pribadi, melainkan kepuasan melihat orang-orang terdekat terbantu dan tenang.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Sulit Berkata Tidak pada Permintaan', 'desc' => 'Takut mengecewakan orang lain sehingga terus menerima beban tambahan hingga kelelahan fisik dan batin.'],
                    ['title' => 'Memendam Kekecewaan Terlalu Dalam', 'desc' => 'Menghindari konfrontasi demi kedamaian semu sampai rasa lelah menumpuk menjadi jarak emosional.'],
                    ['title' => 'Cemas Berlebihan pada Ketidakpastian', 'desc' => 'Perubahan besar tanpa persiapan jelas dapat memicu kekhawatiran akan keselamatan dan stabilitas.'],
                    ['title' => 'Meremehkan Kontribusi Diri Sendiri', 'desc' => 'Sering menganggap kerja kerasnya sebagai kewajiban biasa sehingga enggan meminta pengakuan yang layak.'],
                ],
                'weekly_experiment' => 'Catat tiga hal baik yang sudah kamu selesaikan untuk dirimu sendiri setiap malam, dan latih mengucapkan "Saya bantu nanti setelah tugas utama saya selesai" pada satu permintaan mendadak minggu ini.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Pelindung Setia</h3>
<p>ISFJ memadukan ketelitian praktis dengan kehangatan hati yang tulus. Mereka memperhatikan detail kehidupan orang-orang di sekitarnya—mulai dari kebiasaan kecil, kenyamanan ruangan, hingga perubahan nada suara yang menandakan seseorang sedang lelah. Keberadaan mereka sering menjadi jangkar emosional yang menjaga komunitas tetap utuh.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>Memproses dunia melalui ingatan konkret dan nilai kepedulian, ISFJ memutuskan sesuatu dengan bertanya: "Apa yang paling menjaga kebaikan, keamanan, dan perasaan orang-orang yang saya tanggung?" Mereka lebih nyaman mengambil langkah teruji dan bertahap daripada pertaruhan berisiko tinggi.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>ISFJ berbicara dengan nada tenang, penuh kesopanan, dan memilih kata-kata yang tidak melukai. Mereka lebih nyaman mendengarkan dan memastikan orang lain dipahami sebelum berbicara panjang lebar. Dalam rutinitas, mereka menyukai keteraturan yang akrab dan lingkungan kerja yang kooperatif.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Kesetiaan ISFJ tampak dalam kesiapan mereka mendampingi orang terkasih melewati masa sulit tanpa banyak keluhan. Pertumbuhan mereka semakin kuat ketika belajar menetapkan batas sehat, menyuarakan kebutuhan diri sebelum kelelahan, serta memberi ruang bagi perubahan baru.</p>
HTML,
            ],
            [
                'type_code' => 'ESTJ',
                'nickname' => 'Pengelola Tegas',
                'family_name' => 'Penjaga',
                'family_order' => 3,
                'short_summary' => 'Koordinator tangguh yang membangun keteraturan nyata, menegakkan standar jelas, dan menuntaskan target melalui eksekusi disiplin.',
                'strengths_json' => [
                    ['title' => 'Kemampuan Organisasi & Eksekusi', 'desc' => 'Cepat membagi tugas, mengatur tenggat, dan memastikan seluruh sumber daya bergerak sesuai rencana.'],
                    ['title' => 'Kejelasan Standar & Akuntabilitas', 'desc' => 'Memberikan ekspektasi yang tegas dan adil sehingga tidak ada kebingungan mengenai siapa mengerjakan apa.'],
                    ['title' => 'Keberanian Mengambil Tanggung Jawab', 'desc' => 'Siap maju ke depan saat situasi menuntut keputusan cepat dan ketertiban operasional.'],
                    ['title' => 'Dedikasi pada Komunitas & Tradisi', 'desc' => 'Menjaga aturan, komitmen keluarga, dan nilai kerja keras agar kelompok tetap kokoh.'],
                    ['title' => 'Fokus Realistis pada Solusi', 'desc' => 'Tidak terjebak teori melambung; segera mencari langkah konkret yang bisa dikerjakan hari ini.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Terlalu Direktif Saat Tertekan', 'desc' => 'Keinginan menjaga kendali membuat gaya komunikasi terdengar memerintah dan kurang memberi ruang diskusi perasaan.'],
                    ['title' => 'Kurang Sabar pada Keraguan Emosional', 'desc' => 'Menganggap pertimbangan perasaan yang berlarut sebagai penghambat penyelesaian tugas.'],
                    ['title' => 'Sulit Menerima Cara Alternatif', 'desc' => 'Meyakini prosedur yang sudah terbukti sebagai satu-satunya jalan terbaik meski konteks berubah.'],
                    ['title' => 'Lupa Memperlambat Ritme untuk Refleksi', 'desc' => 'Terlalu sibuk menyelesaikan daftar tugas hingga jarang mengevaluasi apakah arahnya masih selaras dengan hati.'],
                ],
                'weekly_experiment' => 'Sebelum mengoreksi pekerjaan rekan atau anggota keluarga minggu ini, awali dengan mengakui satu hal spesifik yang sudah mereka kerjakan dengan baik, lalu ajak mereka mencari solusi bersama.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Pengelola Tegas</h3>
<p>ESTJ adalah arsitek keteraturan di dunia nyata. Mereka memiliki energi tinggi untuk merapikan kekacauan, menyusun prosedur yang jelas, dan memastikan komitmen bersama benar-benar dijalankan. Bagi ESTJ, rasa hormat dibangun melalui konsistensi tindakan, kejujuran fakta, dan kesediaan memikul beban bersama.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>Berpijak pada logika praktis dan tolok ukur yang teruji, ESTJ mengambil keputusan dengan cepat berdasarkan efisiensi, kepatuhan pada prinsip, dan dampak langsung terhadap hasil. Mereka tidak suka menggantung persoalan dan lebih tenang ketika setiap masalah segera mendapat kepastian tindakan.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>ESTJ berkomunikasi secara terbuka, tegas, dan tidak berbelit-belit. Mereka menyukai rapat yang tepat waktu, agenda jelas, serta kesimpulan tindakan yang nyata. Dalam keseharian, jadwal teratur dan kejelasan peran membuat energi mereka bekerja pada performa terbaik.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Di lingkungan keluarga dan persahabatan, ESTJ adalah pelindung yang sigap mengurus kebutuhan praktis orang-orang yang mereka sayangi. Kematangan diri mereka semakin utuh ketika melatih kesabaran mendengar sudut pandang berbeda serta memberi ruang lebih lembut bagi nuansa emosi.</p>
HTML,
            ],
            [
                'type_code' => 'ESFJ',
                'nickname' => 'Perangkul Komunitas',
                'family_name' => 'Penjaga',
                'family_order' => 4,
                'short_summary' => 'Pribadi ramah yang sigap merawat kehangatan relasi, menciptakan rasa memiliki, dan menjaga kelancaran acara maupun tanggung jawab bersama.',
                'strengths_json' => [
                    ['title' => 'Kehangatan Sosial yang Alami', 'desc' => 'Mudah membuat orang baru merasa disambut, dihargai, dan menjadi bagian dari kelompok.'],
                    ['title' => 'Kepekaan Praktis Terhadap Suasana', 'desc' => 'Cepat menyadari siapa yang canggung, lelah, atau membutuhkan bantuan nyata dalam sebuah acara atau tim.'],
                    ['title' => 'Koordinasi Kebersamaan yang Rapi', 'desc' => 'Pandai mengatur detail kegiatan bersama sehingga tradisi, perayaan, dan kerja tim berjalan lancar.'],
                    ['title' => 'Loyalitas Tinggi dalam Relasi', 'desc' => 'Selalu hadir di momen penting sahabat dan keluarga dengan dukungan nyata maupun emosional.'],
                    ['title' => 'Komunikasi Kooperatif & Membangun', 'desc' => 'Terampil meredam ketegangan dengan bahasa yang bersahabat dan berorientasi kebersamaan.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Terlalu Cemas Memikirkan Penilaian Orang', 'desc' => 'Keinginan kuat agar semua pihak senang membuat kritik kecil terasa sangat membebani pikiran.'],
                    ['title' => 'Menghindari Keputusan Tegas yang Tidak Populer', 'desc' => 'Sering menunda sikap tegas karena khawatir merusak keharmonisan suasana.'],
                    ['title' => 'Lupa Mengisi Ulang Energi Pribadi', 'desc' => 'Terus melayani kebutuhan acara, keluarga, dan teman hingga kelelahan tanpa sadar.'],
                    ['title' => 'Rentan Terlalu Terlibat dalam Urusan Orang Lain', 'desc' => 'Kepedulian yang besar kadang terasa berlebihan jika pihak lain sedang membutuhkan jarak.'],
                ],
                'weekly_experiment' => 'Saat menerima kritik atau perbedaan pendapat minggu ini, catat di kertas apa fakta yang bisa diperbaiki tanpa langsung menyimpulkan bahwa orang tersebut tidak menyukaimu.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Perangkul Komunitas</h3>
<p>ESFJ membawa kehangatan dan keteraturan sosial ke mana pun mereka melangkah. Mereka percaya bahwa hidup menjadi lebih kaya ketika orang saling terhubung, saling mengingat, dan saling menopang lewat tindakan konkret. Kemampuan mereka menjaga ikatan antaranggota keluarga maupun tim kerja sangat bernilai.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>ESFJ memproses keputusan dengan mempertimbangkan tradisi yang baik, kebutuhan nyata saat ini, serta dampaknya terhadap keharmonisan hubungan. Mereka tanggap bertindak dan merasa paling nyaman ketika peran sosial serta ekspektasi bersama disepakati dengan jelas.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>Komunikasi ESFJ ramah, ekspresif, suportif, dan penuh perhatian terhadap cerita keseharian lawan bicara. Mereka senang menjadi tuan rumah yang sigap dan menjaga komunikasi tetap hangat. Dalam kebiasaan kerja, mereka produktif di lingkungan terstruktur yang menghargai kolaborasi aktif.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Sebagai pasangan maupun teman, ESFJ memberikan perhatian konsisten dan kepedulian yang langsung terasa. Pengembangan diri mereka tumbuh kuat saat berani mengambil keputusan jujur meski berisiko berbeda pendapat, serta rutin menyediakan waktu tenang bagi kebutuhan diri sendiri.</p>
HTML,
            ],
            [
                'type_code' => 'ISTP',
                'nickname' => 'Perajin Taktis',
                'family_name' => 'Penjelajah',
                'family_order' => 1,
                'short_summary' => 'Pemecah masalah praktis yang berkepala dingin, lihai membaca mekanisme situasi nyata, dan bergerak efisien dengan kebebasan penuh.',
                'strengths_json' => [
                    ['title' => 'Ketenangan Ekstrem Saat Krisis', 'desc' => 'Saat situasi mendadak genting, tetap jernih membaca kondisi dan langsung mengeksekusi langkah paling efektif.'],
                    ['title' => 'Ketangkasan Memecahkan Masalah Teknis', 'desc' => 'Cepat memahami cara kerja alat, sistem, atau proses nyata dan memperbaikinya dengan tepat sasaran.'],
                    ['title' => 'Efisiensi Energi & Tindakan', 'desc' => 'Tidak membuang kata atau tenaga untuk hal seremonial; fokus langsung pada apa yang berfungsi.'],
                    ['title' => 'Kemandirian & Fleksibilitas Tinggi', 'desc' => 'Nyaman bekerja tanpa pengawasan ketat dan cepat menyesuaikan strategi saat kondisi lapangan berubah.'],
                    ['title' => 'Objektivitas Tanpa Drama', 'desc' => 'Melihat kenyataan apa adanya tanpa melebih-lebihkan beban emosional atau prasangka.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Terlalu Tertutup soal Perasaan & Rencana', 'desc' => 'Kebiasaan menyimpan proses berpikir sendiri sering membuat pasangan atau tim merasa sulit menebak maksudnya.'],
                    ['title' => 'Cepat Bosan dengan Komitmen Kaku', 'desc' => 'Aturan prosedural yang terasa tidak masuk akal mudah memicu sikap acuh atau menjauh.'],
                    ['title' => 'Mengabaikan Dampak Emosional Ucapannya', 'desc' => 'Kejujuran yang sangat ringkas dan dingin kadang terdengar kurang peduli bagi pribadi yang sensitif.'],
                    ['title' => 'Kurang Minat pada Perencanaan Jangka Panjang', 'desc' => 'Terlalu mengandalkan kemampuan improvisasi saat ini hingga kurang menyiapkan antisipasi masa depan.'],
                ],
                'weekly_experiment' => 'Bagikan secara singkat satu rencana atau alasan di balik keputusanmu kepada rekan atau pasangan sebelum bertindak, agar mereka merasa dilibatkan dan memahami maksud baikmu.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Perajin Taktis</h3>
<p>ISTP memahami dunia dengan menyentuh, menguji, dan mengamati langsung bagaimana sesuatu bekerja. Mereka memiliki rasa ingin tahu yang tenang tetapi sangat tajam terhadap realitas fisik maupun teknis. Alih-alih terjebak teori panjang, mereka lebih percaya pada eksperimen langsung dan ketepatan keterampilan di lapangan.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>Menggunakan logika internal yang efisien dipadukan pengamatan indrawi yang tajam, ISTP menyaring informasi hingga tersisa inti yang paling berguna. Saat memutuskan, mereka memilih langkah paling rasional, hemat tenaga, dan menjaga ruang gerak tetap leluasa.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>ISTP berbicara hemat, tepat guna, dan bebas basa-basi berlebihan. Mereka menunjukkan perhatian lewat kesediaan membantu memperbaiki masalah nyata daripada pidato panjang. Kebiasaan mereka menyukai otonomi, variasi aktivitas tangan, serta waktu jeda yang tenang tanpa terlalu banyak tuntutan sosial.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Dalam kedekatan, ISTP menawarkan kehadiran yang santai, jujur, dan tidak mengekang. Ruang pertumbuhan terbaik bagi mereka terbuka saat melatih keterbukaan komunikasi emosional, menghargai kebutuhan kepastian orang lain, dan merencanakan langkah jangka menengah secara lebih sadar.</p>
HTML,
            ],
            [
                'type_code' => 'ISFP',
                'nickname' => 'Seniman Peka',
                'family_name' => 'Penjelajah',
                'family_order' => 2,
                'short_summary' => 'Pribadi lembut yang hidup penuh rasa pada momen kini, peka terhadap keindahan estetika, dan tulus setia pada kebenaran hati.',
                'strengths_json' => [
                    ['title' => 'Kepekaan Estetika & Nuansa Kini', 'desc' => 'Menangkap keindahan detail visual, suara, warna, dan atmosfer yang memperkaya pengalaman hidup sehari-hari.'],
                    ['title' => 'Ketulusan & Penerimaan Hangat', 'desc' => 'Menerima orang lain tanpa pretensi, menghadirkan ruang relasi yang rileks dan penuh empati tenang.'],
                    ['title' => 'Ekspresi Nyata Melalui Karya', 'desc' => 'Menerjemahkan nilai dan perasaan mendalam ke dalam sentuhan desain, kerajinan, atau tindakan perhatian yang berkesan.'],
                    ['title' => 'Kelenturan Menghadapi Momen', 'desc' => 'Mampu menikmati alur hidup saat ini tanpa memaksakan kendali berlebihan atas setiap hal.'],
                    ['title' => 'Keberanian Nilai yang Halus', 'desc' => 'Meski tampak lembut, sangat teguh menolak kompromi jika bertentangan dengan nurani pribadinya.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Menghindari Konfrontasi Terbuka', 'desc' => 'Lebih memilih diam atau menjauh saat tersinggung daripada menyampaikan ketidaksesuaian sejak awal.'],
                    ['title' => 'Kesulitan Perencanaan Struktur Jangka Panjang', 'desc' => 'Target keuangan, jadwal jangka panjang, atau administrasi rutin terasa membebani jika tidak dibuat ramah visual.'],
                    ['title' => 'Terlalu Keras Menyalahkan Diri', 'desc' => 'Ketika kritik datang atau hubungan renggang, mudah menyimpulkan kekurangan ada pada dirinya.'],
                    ['title' => 'Menunda Keputusan Penting', 'desc' => 'Menunggu perasaan terasa benar-benar selaras dapat membuat peluang praktis terlewat.'],
                ],
                'weekly_experiment' => 'Sisihkan 30 menit minggu ini untuk menata satu rencana praktis (keuangan, tugas, atau jadwal bulan depan) dengan format visual yang nyaman bagimu agar rasa tenangmu tetap terjaga.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Seniman Peka</h3>
<p>ISFP mengalami hidup secara langsung melalui pancaindra dan kedalaman hati. Mereka memiliki selera kepekaan yang halus terhadap suasana, keindahan, dan ketulusan manusia. Tidak suka panggung yang bising, ISFP mengekspresikan jati dirinya melalui pilihan gaya hidup, karya kreatif, serta kepedulian nyata pada momen kini.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>Ketika memilih jalan, ISFP mendengarkan keselarasan hati nurani dan kenyataan pengalaman yang dirasakan langsung. Mereka menghargai kebebasan autentik dan lebih suka merasakan kecocokan secara nyata sebelum mengikatkan diri pada komitmen jangka panjang.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>Bahasa ISFP lembut, tidak memaksa, dan jauh lebih nyaman diungkapkan lewat gestur perhatian daripada perdebatan keras. Mereka membutuhkan ruang pribadi untuk memproses emosi secara tenang dan berenergi kembali lewat aktivitas seni, alam, atau kegiatan tangan yang menenangkan.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Sebagai sahabat dan pasangan, ISFP menghadirkan kehangatan tanpa tuntutan berlebihan dan kesetiaan yang tulus. Pertumbuhan diri mereka semakin kokoh ketika belajar mengutarakan batas secara langsung sebelum terluka serta membiasakan perencanaan ringan demi stabilitas masa depan.</p>
HTML,
            ],
            [
                'type_code' => 'ESTP',
                'nickname' => 'Eksekutor Lincah',
                'family_name' => 'Penjelajah',
                'family_order' => 3,
                'short_summary' => 'Penggerak spontan yang cepat membaca peluang nyata di lapangan, berani mengambil aksi langsung, dan lincah beradaptasi.',
                'strengths_json' => [
                    ['title' => 'Kecepatan Membaca Situasi Nyata', 'desc' => 'Menangkap peluang, perubahan ekspresi lawan bicara, dan celah taktis secara instan di tengah aksi.'],
                    ['title' => 'Keberanian Bertindak Cepat', 'desc' => 'Saat orang lain masih ragu berdiskusi, sudah melangkah menguji solusi nyata di lapangan.'],
                    ['title' => 'Daya Tarik Sosial yang Karismatik', 'desc' => 'Tampil percaya diri, humoris, dan lihai mencairkan ketegangan dalam negosiasi atau kerja tim.'],
                    ['title' => 'Ketangguhan Menghadapi Krisis', 'desc' => 'Justru bersemangat dan fokus ketika keadaan membutuhkan respon cepat serta improvisasi taktis.'],
                    ['title' => 'Pragmatisme Berorientasi Hasil', 'desc' => 'Memilih cara kerja yang langsung memberi dampak terlihat daripada teori rumit tanpa aplikasi.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Terlalu Impulsif Mengambil Risiko', 'desc' => 'Sensasi tantangan cepat kadang mengaburkan pertimbangan konsekuensi jangka panjang.'],
                    ['title' => 'Kurang Sabar dengan Proses Teoretis', 'desc' => 'Cepat gelisah ketika harus membaca dokumen panjang atau mendengarkan kajian abstrak berlarut-larut.'],
                    ['title' => 'Ucapan Terlalu Terus Terang Tanpa Saringan', 'desc' => 'Spontanitas bicara sering melukai pihak yang membutuhkan penyampaian lebih halus dan empatik.'],
                    ['title' => 'Kesulitan Mempertahankan Konsistensi Rutin', 'desc' => 'Setelah sensasi awal mereda, minat untuk merawat bagian administratif jangka panjang cepat turun.'],
                ],
                'weekly_experiment' => 'Sebelum menyetujui komitmen besar atau mengambil langkah berisiko minggu ini, terapkan jeda wajib 24 jam dan tuliskan tiga potensi dampak jangka panjangnya.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Eksekutor Lincah</h3>
<p>ESTP adalah pribadi penuh daya gerak yang hidup di garis depan realitas. Mereka belajar paling cepat dengan langsung terjun mencoba, mengamati respons nyata, lalu menyesuaikan langkah seketika. Energi mereka terasa segar, berani, dan menularkan keberanian pada orang di sekitar untuk keluar dari kebuntuan.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>Menggabungkan observasi tajam terhadap lingkungan dengan logika taktis, ESTP membuat keputusan secara cepat berdasarkan apa yang masuk akal dan memberikan hasil paling konkret saat ini. Aturan yang kaku tanpa alasan praktis sering terasa menghambat kelincahan mereka.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>Gaya bicara ESTP lugas, jenaka, penuh energi, dan cepat membangun keakraban dengan siapa saja. Mereka menikmati aktivitas dinamis, tantangan fisik atau bisnis, dan lingkungan kerja yang memberi imbal balik hasil secara langsung tanpa birokrasi berbelit.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Sebagai teman dan pasangan, ESTP penuh petualangan, murah hati, dan membuat hidup terasa lebih bersemangat. Mereka berkembang paling matang saat belajar memperlambat tempo untuk mendengar perasaan terdalam orang tersayang serta menyeimbangkan aksi cepat dengan visi jangka panjang.</p>
HTML,
            ],
            [
                'type_code' => 'ESFP',
                'nickname' => 'Pembawa Semarak',
                'family_name' => 'Penjelajah',
                'family_order' => 4,
                'short_summary' => 'Pribadi ekspresif yang membawa keceriaan tulus, kehangatan sosial, dan kemampuan merayakan kebaikan momen bersama orang lain.',
                'strengths_json' => [
                    ['title' => 'Kehadiran yang Hangat & Menghibur', 'desc' => 'Mampu mengubah suasana tegang atau datar menjadi pengalaman kebersamaan yang hidup dan berkesan.'],
                    ['title' => 'Kepekaan Praktis Terhadap Kebutuhan Teman', 'desc' => 'Cepat tanggap memberikan dukungan nyata, pelukan emosional, atau bantuan spontan saat orang terdekat kesulitan.'],
                    ['title' => 'Keterbukaan pada Pengalaman Hidup', 'desc' => 'Berani mencoba hal baru dan menikmati kekayaan momen tanpa terlalu banyak rasa takut berlebihan.'],
                    ['title' => 'Keterampilan Interpersonal Alami', 'desc' => 'Luwes berkomunikasi dengan berbagai kalangan usia dan latar belakang secara tulus tanpa jarak kaku.'],
                    ['title' => 'Estetika & Gaya Ekspresif', 'desc' => 'Memiliki naluri baik terhadap hal-hal yang membuat ruang, acara, atau penampilan terasa menarik dan ramah.'],
                ],
                'blindspots_json' => [
                    ['title' => 'Menghindari Percakapan Sulit atau Konflik', 'desc' => 'Sering mengalihkan topik berat ke candaan karena tidak ingin suasana hati menjadi kelabu.'],
                    ['title' => 'Kurang Disiplin pada Perencanaan Jangka Panjang', 'desc' => 'Fokus menikmati momen kini kadang membuat tabungan, tenggat jauh, atau jadwal kurang terpantau.'],
                    ['title' => 'Mudah Terpengaruh Suasana Sekitar', 'desc' => 'Kritik tajam atau penolakan sosial dapat langsung meruntuhkan semangat jika tidak punya jangkar batin.'],
                    ['title' => 'Sulit Fokus dalam Kesendirian Sunyi', 'desc' => 'Terus mencari stimulasi luar sehingga jarang memberi waktu cukup untuk refleksi mendalam.'],
                ],
                'weekly_experiment' => 'Sisihkan 15 menit tenang tanpa gawai di akhir minggu untuk merencanakan satu target realistis bulan depan sekaligus mengevaluasi satu percakapan penting yang sempat kamu tunda.',
                'editorial_content' => <<<'HTML'
<h3>Karakteristik Inti Pembawa Semarak</h3>
<p>ESFP memandang hidup sebagai pengalaman bersama yang layak dinikmati dengan hati terbuka. Mereka memiliki bakat langka untuk hadir utuh di momen sekarang, menangkap sisi menyenangkan dari hal sederhana, dan membuat orang di sekitar merasa nyaman menjadi diri sendiri. Di tengah tekanan hidup modern, energi mereka terasa membumi dan menyegarkan.</p>

<h3>Pola Berpikir & Pengambilan Keputusan</h3>
<p>Keputusan ESFP berakar pada apa yang terasa tulus secara pribadi dan berdampak baik secara langsung bagi kebahagiaan bersama. Mereka belajar paling efektif melalui pengalaman langsung, keterlibatan aktif, dan contoh nyata dibandingkan teori kering di atas kertas.</p>

<h3>Gaya Komunikasi & Kebiasaan</h3>
<p>ESFP berkomunikasi dengan ekspresi hangat, cerita hidup yang menarik, dan bahasa tubuh yang terbuka. Mereka lebih menyukai percakapan nyata tentang pengalaman, relasi, serta hal-hal praktis yang membahagiakan orang lain. Ritme mereka berkembang baik dalam kerja tim yang dinamis dan apresiatif.</p>

<h3>Hubungan Sosial & Pengembangan Diri</h3>
<p>Dalam relasi, ESFP adalah sahabat yang paling siap merayakan keberhasilanmu dan menemani saat suasana hati runtuh. Langkah pertumbuhan terbesar hadir saat mereka melatih ketahanan menghadapi percakapan serius, menata rencana jangka panjang secara konsisten, dan menikmati waktu sunyi untuk mengenal diri lebih dalam.</p>
HTML,
            ],
        ];

        $reportJsonPath = database_path('seeders/data/personality_reports_16.json');
        $reportDataset = is_file($reportJsonPath)
            ? (json_decode((string) file_get_contents($reportJsonPath), true) ?: [])
            : [];

        foreach ($types as $type) {
            $code = $type['type_code'];
            $cover = $reportDataset[$code]['cover'] ?? null;

            $payload = array_merge($type, [
                'illustration_path' => 'images/types/'.strtolower($code).'.webp',
            ]);

            if (is_array($cover)) {
                $payload['short_summary'] = $cover['short_summary'] ?: $type['short_summary'];
                $payload['three_words'] = $cover['three_words'] ?? null;
                $payload['cognitive_stack'] = $cover['cognitive_stack'] ?? null;
                $payload['top_matches_json'] = $cover['top_2_matches'] ?? null;
            }

            PersonalityType::query()->updateOrCreate(
                ['type_code' => $code],
                $payload
            );
        }
    }
}
