<?php

namespace Database\Seeders;

use App\Models\QuizQuestion;
use Illuminate\Database\Seeder;

class QuizQuestionSeeder extends Seeder
{
    public function run(): void
    {
        // Kelompok 1: EI (1-15) -> A = E, B = I
        // Kelompok 2: SN (16-30) -> A = S, B = N
        // Kelompok 3: TF (31-45) -> A = T, B = F
        // Kelompok 4: JP (46-60) -> A = J, B = P
        $questions = [
            // Kelompok 1: E vs I (1 - 15)
            ['EI01', 'EI', 'E', 'I', 'Saya suka berkelompok', 'Saya suka menyendiri', 1],
            ['EI02', 'EI', 'E', 'I', 'Saya tergolong orang yang santai', 'Saya orang yang serius', 2],
            ['EI03', 'EI', 'E', 'I', 'Saya antusias', 'Saya suka menjauhkan diri dari orang lain', 3],
            ['EI04', 'EI', 'E', 'I', 'Saya suka mengemukakan pendapat dalam kelompok', 'Saya banyak menyerap informasi dalam kelompok', 4],
            ['EI05', 'EI', 'E', 'I', 'Saya merasa energik dalam pesta-pesta', 'Saya merasa energi berkurang dalam pesta-pesta', 5],
            ['EI06', 'EI', 'E', 'I', 'Saya mempunyai banyak teman', 'Saya hanya berteman dengan orang-orang tertentu', 6],
            ['EI07', 'EI', 'E', 'I', 'Saya mampu menyatakan pikiran saya', 'Saya banyak menyimpan pemikiran saya', 7],
            ['EI08', 'EI', 'E', 'I', 'Saya suka mencari kegiatan', 'Saya suka mencari waktu yang tenang', 8],
            ['EI09', 'EI', 'E', 'I', 'Saya senang berbicara', 'Saya lebih suka mendengarkan', 9],
            ['EI10', 'EI', 'E', 'I', 'Saya suka membagikan pengalaman pribadi saya', 'Saya sulit didekati', 10],
            ['EI11', 'EI', 'E', 'I', 'Saya menyukai pengalaman baru', 'Saya menyukai rutinitas', 11],
            ['EI12', 'EI', 'E', 'I', 'Saya selalu ingin bersama orang lain', 'Saya lebih menyukai obyektivitas', 12],
            ['EI13', 'EI', 'E', 'I', 'Saya mudah terpengaruh pendapat orang lain', 'Saya lebih banyak bertanya pada diri sendiri', 13],
            ['EI14', 'EI', 'E', 'I', 'Saya mudah mengekspresikan emosi', 'Saya berlatih untuk mengontrol diri', 14],
            ['EI15', 'EI', 'E', 'I', 'Saya memberi tanggapan terhadap sesuatu dengan cepat', 'Saya berhati-hati dalam menanggapi sesuatu', 15],

            // Kelompok 2: S vs N (16 - 30)
            ['SN01', 'SN', 'S', 'N', 'Saya realistis', 'Saya inspirational', 16],
            ['SN02', 'SN', 'S', 'N', 'Saya menyukai rutinitas', 'Saya suka kegiatan yang variatif', 17],
            ['SN03', 'SN', 'S', 'N', 'Saya berfikir menggunakan fakta', 'Saya berfikir tentang kemungkinan-kemungkinan', 18],
            ['SN04', 'SN', 'S', 'N', 'Saya suka dengan ketepatan', 'Saya suka menampung sumbang saran', 19],
            ['SN05', 'SN', 'S', 'N', 'Saya sangat memperhatikan fakta saat ini', 'Saya lebih berorientasi pada masa mendatang', 20],
            ['SN06', 'SN', 'S', 'N', 'Saya lebih mengandalkan panca indera', 'Saya mengandalkan indera keenam saya', 21],
            ['SN07', 'SN', 'S', 'N', 'Saya lebih mendasarkan diri pada kenyataan', 'Saya suka membayangkan apa yang akan terjadi', 22],
            ['SN08', 'SN', 'S', 'N', 'Saya berfikir secara harfiah', 'Saya melihat sesuatu dengan interpretasi', 23],
            ['SN09', 'SN', 'S', 'N', 'Saya suka membuat pernyataan langsung', 'Saya suka membuat pernyataan kiasan', 24],
            ['SN10', 'SN', 'S', 'N', 'Saya lebih suka memperhatikan hal-hal pokok', 'Saya lebih memperhatikan pada hal-hal lain yang berkaitan', 25],
            ['SN11', 'SN', 'S', 'N', 'Saya biasa menggunakan ketrampilan yang sudah terlatih', 'Saya belajar dengan ketrampilan baru', 26],
            ['SN12', 'SN', 'S', 'N', 'Perhatian saya adalah pada realita', 'Perhatian saya pada inspirasi', 27],
            ['SN13', 'SN', 'S', 'N', 'Saya tidak suka berubah-ubah', 'Saya suka berubah-ubah, tergantung situasi', 28],
            ['SN14', 'SN', 'S', 'N', 'Saya bekerja untuk memecahkan masalah', 'Saya bekerja untuk menemukan masalah', 29],
            ['SN15', 'SN', 'S', 'N', 'Saya menyukai rincian-rincian', 'Saya menyukai gambaran besarnya', 30],

            // Kelompok 3: T vs F (31 - 45)
            ['TF01', 'TF', 'T', 'F', 'Cara berfikir saya logis dan analitis', 'Saya mempunyai orientasi pada nilai pribadi', 31],
            ['TF02', 'TF', 'T', 'F', 'Saya kritis', 'Saya menarik', 32],
            ['TF03', 'TF', 'T', 'F', 'Saya cenderung taat pada peraturan', 'Saya suka mencari celah peraturan yang menguntungkan', 33],
            ['TF04', 'TF', 'T', 'F', 'Saya lebih memperhatikan faktor teknis daripada faktor manusianya dalam pengambilan kebijakan', 'Saya cenderung mempunyai keterlibatan pribadi yang kuat dalam memecahkan masalah', 34],
            ['TF05', 'TF', 'T', 'F', 'Saya suka mengemukakan apa adanya', 'Saya mengemukakan secara taktis dan menyembunyikan apa yang kurang menguntungkan', 35],
            ['TF06', 'TF', 'T', 'F', 'Saya memperhatikan rasa keadilan', 'Saya memperlihatkan kemurahan hati', 36],
            ['TF07', 'TF', 'T', 'F', 'Saya keras kepala', 'Saya lembut', 37],
            ['TF08', 'TF', 'T', 'F', 'Saya berorientasi pada keadilan', 'Saya simpatik', 38],
            ['TF09', 'TF', 'T', 'F', 'Saya lebih berorientasi pada ide', 'Saya memusatkan diri pada hal-hal ideal', 39],
            ['TF10', 'TF', 'T', 'F', 'Saya tegas', 'Saya lemah lembut', 40],
            ['TF11', 'TF', 'T', 'F', 'Saya tidak mudah terpengaruh oleh suasana', 'Saya mudah terbawa suasana', 41],
            ['TF12', 'TF', 'T', 'F', 'Saya berkonsentrasi pada tugas', 'Saya lebih berkonsentrasi untuk menjaga hubungan dengan rekan kerja', 42],
            ['TF13', 'TF', 'T', 'F', 'Saya lebih menyukai kebenaran dan kejujuran', 'Saya menghindari hal-hal yang tidak menyenangkan', 43],
            ['TF14', 'TF', 'T', 'F', 'Saya bingung dengan hal-hal yang tidak logis', 'Saya dapat memahami hal-hal diluar logika', 44],
            ['TF15', 'TF', 'T', 'F', 'Saya lebih mudah menyelaraskan dengan hal teknis', 'Saya akan menyelaraskan diri dengan orang-orang yang ada di sekitar saya', 45],

            // Kelompok 4: J vs P (46 - 60)
            ['JP01', 'JP', 'J', 'P', 'Saya tenang dan berhati-hati', 'Saya spontan', 46],
            ['JP02', 'JP', 'J', 'P', 'Saya lebih suka sesuatu yang terstruktur', 'Saya lebih suka sesuatu yang tidak terstruktur', 47],
            ['JP03', 'JP', 'J', 'P', 'Saya tegas dalam mengambil keputusan', 'Saya berhati-hati dalam mengambil keputusan', 48],
            ['JP04', 'JP', 'J', 'P', 'Saya mengikuti aturan-aturan yang pasti', 'Saya berpikiran terbuka', 49],
            ['JP05', 'JP', 'J', 'P', 'Saya keras hati, tekun', 'Saya suka menunda-nunda', 50],
            ['JP06', 'JP', 'J', 'P', 'Saya suka rapi dan sistematis', 'Saya fleksibel', 51],
            ['JP07', 'JP', 'J', 'P', 'Saya mengatur diri sendiri', 'Saya terbuka dan mudah menerima masukan', 52],
            ['JP08', 'JP', 'J', 'P', 'Saya tepat waktu', 'Saya santai tidak tergesa-gesa', 53],
            ['JP09', 'JP', 'J', 'P', 'Saya sistematis', 'Saya menuruti kata hati', 54],
            ['JP10', 'JP', 'J', 'P', 'Saya selalu benar', 'Saya menerima kalah atau salah', 55],
            ['JP11', 'JP', 'J', 'P', 'Saya kritis', 'Saya mudah menyetujui', 56],
            ['JP12', 'JP', 'J', 'P', 'Saya berbuat sesuatu sesuai dengan norma standar', 'Saya suka mencari pengalaman baru', 57],
            ['JP13', 'JP', 'J', 'P', 'Saya menyukai persahabatan yang langgeng', 'Saya mudah berkenalan dengan orang lain', 58],
            ['JP14', 'JP', 'J', 'P', 'Tindakan saya cenderung terencana', 'Saya menyukai kegiatan yang spontan', 59],
            ['JP15', 'JP', 'J', 'P', 'Saya menjalankan segala perintah agama', 'Saya menjalankan perintah agama yang utama saja', 60],
        ];

        $activeCodes = [];

        foreach ($questions as [$code, $dimension, $letterA, $letterB, $statementA, $statementB, $sortOrder]) {
            $activeCodes[] = $code;

            QuizQuestion::query()->updateOrCreate(
                ['question_code' => $code],
                [
                    'dimension_code' => $dimension,
                    'statement_text' => "{$statementA} / {$statementB}",
                    'statement_a' => $statementA,
                    'statement_b' => $statementB,
                    'option_a_letter' => $letterA,
                    'option_b_letter' => $letterB,
                    'is_reversed' => false,
                    'sort_order' => $sortOrder,
                    'is_active' => true,
                ]
            );
        }

        // Remove unused legacy questions and deactivate any that already have historical answers
        QuizQuestion::query()
            ->whereNotIn('question_code', $activeCodes)
            ->whereDoesntHave('answers')
            ->delete();

        QuizQuestion::query()
            ->whereNotIn('question_code', $activeCodes)
            ->update(['is_active' => false]);
    }
}
