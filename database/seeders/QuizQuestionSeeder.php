<?php

namespace Database\Seeders;

use App\Models\QuizQuestion;
use Illuminate\Database\Seeder;

class QuizQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            // EI (1 - 12): Positif = E, Reversed = I
            ['EI01', 'EI', 'Setelah seharian beraktivitas, bertemu dan berbincang dengan banyak orang justru membuat energi saya terasa kembali terisi.', false, 1],
            ['EI02', 'EI', 'Saya lebih cepat memulihkan tenaga ketika menghabiskan waktu sendirian di ruangan yang tenang.', true, 2],
            ['EI03', 'EI', 'Dalam diskusi kelompok atau rapat baru, saya biasanya termasuk orang yang lebih dulu memulai percakapan.', false, 3],
            ['EI04', 'EI', 'Saya cenderung berpikir matang-matang di dalam kepala terlebih dahulu sebelum berani menyuarakan pendapat saya.', true, 4],
            ['EI05', 'EI', 'Saya menikmati suasana acara sosial yang ramai dan mudah akrab dengan orang-orang yang baru saya kenal.', false, 5],
            ['EI06', 'EI', 'Percakapan basa-basi dengan banyak kenalan terasa cepat menguras tenaga saya dibanding obrolan mendalam satu lawan satu.', true, 6],
            ['EI07', 'EI', 'Saat menghadapi masalah, saya merasa lebih terbantu jika langsung mendiskusikannya secara lisan bersama rekan atau sahabat.', false, 7],
            ['EI08', 'EI', 'Saya lebih nyaman bekerja secara mandiri tanpa terlalu banyak interupsi komunikasi sepanjang hari.', true, 8],
            ['EI09', 'EI', 'Saya suka memiliki lingkar pertemanan yang luas dari berbagai latar belakang dan rutin menjalin kontak dengan mereka.', false, 9],
            ['EI10', 'EI', 'Pada akhir pekan, rencana tinggal di rumah melakukan hobi pribadi terasa jauh lebih menarik daripada menghadiri pesta.', true, 10],
            ['EI11', 'EI', 'Saya mudah mengekspresikan antusiasme secara terbuka ketika sedang bersemangat tentang suatu hal.', false, 11],
            ['EI12', 'EI', 'Orang lain sering menganggap saya pribadi yang pendiam, terjaga, dan selektif dalam membuka diri.', true, 12],

            // SN (13 - 24): Positif = N, Reversed = S
            ['SN01', 'SN', 'Saya lebih tertarik mengeksplorasi kemungkinan masa depan dan konsep besar daripada sekadar fakta yang tampak di depan mata.', false, 13],
            ['SN02', 'SN', 'Saya lebih mempercayai pengalaman langsung yang sudah terbukti berhasil daripada teori abstrak yang belum diuji.', true, 14],
            ['SN03', 'SN', 'Saat membaca atau mendengar ide baru, pikiran saya langsung menghubungkannya dengan berbagai pola dan makna tersembunyi.', false, 15],
            ['SN04', 'SN', 'Ketika mempelajari keterampilan baru, saya membutuhkan panduan langkah demi langkah yang konkret dan jelas.', true, 16],
            ['SN05', 'SN', 'Saya sering membayangkan berbagai skenario jangka panjang tentang bagaimana hidup atau pekerjaan saya bisa berkembang.', false, 17],
            ['SN06', 'SN', 'Saya sangat memperhatikan detail praktis, angka yang tepat, dan ketelitian teknis dalam pekerjaan sehari-hari.', true, 18],
            ['SN07', 'SN', 'Saya menikmati percakapan filosofis, metafora, dan gagasan orisinal meskipun belum tentu langsung bisa diterapkan besok.', false, 19],
            ['SN08', 'SN', 'Saya lebih nyaman menangani tugas yang realistis, terukur, dan hasilnya dapat dilihat secara nyata dalam waktu dekat.', true, 20],
            ['SN09', 'SN', 'Saya sering terinspirasi oleh cara pandang baru yang menantang kebiasaan lama, meskipun terdengar tidak lazim.', false, 21],
            ['SN10', 'SN', 'Saat menjelaskan sesuatu kepada orang lain, saya terbiasa menyampaikannya secara runtut sesuai fakta tanpa banyak berandai-andai.', true, 22],
            ['SN11', 'SN', 'Saya kerap menangkap gambaran besar dari sebuah situasi sebelum memperhatikan rincian kecilnya.', false, 23],
            ['SN12', 'SN', 'Rutinitas harian yang jelas dan konsisten membuat saya merasa lebih tenang dan produktif.', true, 24],

            // TF (25 - 36): Positif = F, Reversed = T
            ['TF01', 'TF', 'Saat mengambil keputusan penting, saya selalu mempertimbangkan bagaimana perasaan dan dampak emosionalnya bagi orang-orang yang terlibat.', false, 25],
            ['TF02', 'TF', 'Dalam menilai sebuah argumen, konsistensi logika dan bukti objektif lebih menentukan bagi saya daripada siapa yang menyampaikannya.', true, 26],
            ['TF03', 'TF', 'Menjaga kehangatan dan keharmonisan hubungan sering kali lebih penting bagi saya daripada memenangkan perdebatan.', false, 27],
            ['TF04', 'TF', 'Saya lebih mudah menyampaikan kritik secara lugas dan apa adanya demi perbaikan, meskipun terkadang terdengar tajam.', true, 28],
            ['TF05', 'TF', 'Saya cepat merasakan suasana hati orang lain di sekitar saya dan terdorong untuk memastikan mereka merasa diterima.', false, 29],
            ['TF06', 'TF', 'Ketika teman bercerita tentang masalahnya, refleks pertama saya adalah menganalisis akar masalah dan menawarkan solusi praktis.', true, 30],
            ['TF07', 'TF', 'Nilai kemanusiaan, keadilan personal, dan empati menjadi kompas utama saya saat menghadapi dilema moral.', false, 31],
            ['TF08', 'TF', 'Saya mampu mengambil jarak secara emosional agar tetap objektif ketika harus menilai kinerja atau situasi yang sulit.', true, 32],
            ['TF09', 'TF', 'Apresiasi tulus dan pengakuan emosional sangat memengaruhi semangat saya dalam bekerja maupun menjalin relasi.', false, 33],
            ['TF10', 'TF', 'Prinsip keadilan bagi saya berarti menerapkan aturan yang sama secara konsisten tanpa pengecualian emosional.', true, 34],
            ['TF11', 'TF', 'Saya merasa sangat tidak nyaman jika harus menyaksikan konflik terbuka atau melihat seseorang tersisih dalam kelompok.', false, 35],
            ['TF12', 'TF', 'Efisiensi, kejelasan standar, dan hasil yang rasional lebih saya utamakan daripada sekadar membuat semua pihak merasa senang.', true, 36],

            // JP (37 - 48): Positif = J, Reversed = P
            ['JP01', 'JP', 'Saya merasa jauh lebih tenang ketika jadwal harian, daftar tugas, dan tenggat waktu sudah tersusun rapi sebelumnya.', false, 37],
            ['JP02', 'JP', 'Saya senang membiarkan rencana tetap terbuka agar bisa menyesuaikan diri secara spontan ketika ada peluang menarik.', true, 38],
            ['JP03', 'JP', 'Saya lebih suka menyelesaikan pekerjaan jauh sebelum tenggat waktu daripada mengerjakannya mepet batas akhir.', false, 39],
            ['JP04', 'JP', 'Tekanan mendekati tenggat waktu sering kali justru memicu lonjakan ide dan energi kerja terbaik saya.', true, 40],
            ['JP05', 'JP', 'Membuat keputusan yang pasti dan menutup daftar pilihan memberi saya rasa lega yang jelas.', false, 41],
            ['JP06', 'JP', 'Saya merasa terlalu kaku jika setiap hari harus mengikuti jadwal yang sudah dipetakan jam demi jam.', true, 42],
            ['JP07', 'JP', 'Meja kerja, berkas digital, atau barang pribadi saya umumnya tertata dalam sistem kategori yang mudah ditemukan.', false, 43],
            ['JP08', 'JP', 'Saya sering memulai beberapa proyek atau ide sekaligus karena penasaran, lalu berpindah mengikuti ketertarikan saat itu.', true, 44],
            ['JP09', 'JP', 'Perubahan rencana secara mendadak tanpa pemberitahuan sebelumnya biasanya membuat saya cukup terganggu.', false, 45],
            ['JP10', 'JP', 'Saat berlibur atau bepergian, saya lebih menikmati petualangan tanpa rencana detail yang terlalu mengikat.', true, 46],
            ['JP11', 'JP', 'Saya menepati komitmen waktu dengan ketat dan menganggap ketuntasan tugas sebagai prioritas sebelum bersantai.', false, 47],
            ['JP12', 'JP', 'Saya nyaman menunda keputusan akhir selama masih ada informasi baru yang bisa digali dan dipertimbangkan.', true, 48],
        ];

        foreach ($questions as [$code, $dimension, $statement, $isReversed, $sortOrder]) {
            QuizQuestion::query()->updateOrCreate(
                ['question_code' => $code],
                [
                    'dimension_code' => $dimension,
                    'statement_text' => $statement,
                    'is_reversed' => $isReversed,
                    'sort_order' => $sortOrder,
                    'is_active' => true,
                ]
            );
        }
    }
}
