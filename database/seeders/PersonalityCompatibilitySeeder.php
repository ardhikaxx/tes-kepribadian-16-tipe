<?php

namespace Database\Seeders;

use App\Models\PersonalityCompatibility;
use App\Models\PersonalityType;
use Illuminate\Database\Seeder;

class PersonalityCompatibilitySeeder extends Seeder
{
    public function run(): void
    {
        $types = PersonalityType::query()->orderBy('id')->get()->keyBy('type_code');
        $codes = $types->keys()->all();

        foreach ($codes as $typeCode) {
            foreach ($codes as $partnerCode) {
                [$level, $note] = $this->evaluatePair(
                    $types[$typeCode],
                    $types[$partnerCode]
                );

                PersonalityCompatibility::query()->updateOrCreate(
                    [
                        'type_code' => $typeCode,
                        'partner_type_code' => $partnerCode,
                    ],
                    [
                        'compatibility_level' => $level,
                        'compatibility_note' => $note,
                    ]
                );
            }
        }
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function evaluatePair(PersonalityType $a, PersonalityType $b): array
    {
        $codeA = $a->type_code;
        $codeB = $b->type_code;

        $sameEI = $codeA[0] === $codeB[0];
        $sameSN = $codeA[1] === $codeB[1];
        $sameTF = $codeA[2] === $codeB[2];
        $sameJP = $codeA[3] === $codeB[3];

        $shared = ($sameEI ? 1 : 0) + ($sameSN ? 1 : 0) + ($sameTF ? 1 : 0) + ($sameJP ? 1 : 0);

        // Complementary golden-like pairing: same N/S core perception, complementary E/I and J/P or balanced T/F
        if ($codeA === $codeB) {
            return [
                'Sangat Selaras',
                "Sesama {$codeA} ({$a->nickname}) langsung memahami cara pandang dan ritme batin satu sama lain tanpa banyak penjelasan ulang. Kekuatan utamanya adalah kesamaan nilai dan tempo, sementara tantangannya adalah menjaga agar titik buta yang sama tidak saling memperkuat.",
            ];
        }

        if ($sameSN && ! $sameEI && ! $sameJP) {
            return [
                'Sangat Selaras',
                "Kombinasi {$codeA} ({$a->nickname}) dan {$codeB} ({$b->nickname}) memadukan cara memproses informasi yang sefrekuensi dengan energi sosial dan ritme eksekusi yang saling menyeimbangkan. Diskusi mengalir alami sekaligus saling melengkapi celah masing-masing.",
            ];
        }

        if ($sameSN && ($sameTF || ! $sameEI)) {
            return [
                'Saling Melengkapi',
                "Antara {$codeA} dan {$codeB} terdapat kesamaan cara menangkap realitas sehingga visi atau detail mudah disepakati. Perbedaan gaya pengambilan keputusan atau struktur harian justru memperkaya kualitas pilihan ketika komunikasi dijaga terbuka.",
            ];
        }

        if ($shared >= 2) {
            return [
                'Saling Melengkapi',
                "{$codeA} dan {$codeB} memiliki cukup banyak titik temu untuk membangun kepercayaan cepat, sambil tetap menawarkan sudut pandang segar di dimensi yang berbeda. Kuncinya adalah menyepakati cara berkomunikasi saat menghadapi perbedaan prioritas.",
            ];
        }

        if ($shared === 1) {
            return [
                'Dinamis & Bertumbuh',
                "Relasi {$codeA} ({$a->nickname}) dengan {$codeB} ({$b->nickname}) mempertemukan dua gaya hidup yang sangat kontras. Awalnya mungkin terasa mengejutkan karena perbedaan fokus fakta vs gagasan atau logika vs rasa, namun justru berpotensi memicu pertumbuhan pribadi tercepat jika dilandasi rasa ingin tahu.",
            ];
        }

        return [
            'Butuh Penyesuaian Sadar',
            "Pasangan {$codeA} dan {$codeB} berada pada kutub berseberangan di keempat dimensi. Daya tarik saling melengkapi sangat besar untuk proyek maupun keluarga, tetapi menuntut kesabaran ekstra menerjemahkan bahasa komunikasi agar perbedaan tidak terbaca sebagai penolakan.",
        ];
    }
}
