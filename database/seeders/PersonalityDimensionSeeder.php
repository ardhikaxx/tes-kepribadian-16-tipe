<?php

namespace Database\Seeders;

use App\Models\PersonalityDimension;
use Illuminate\Database\Seeder;

class PersonalityDimensionSeeder extends Seeder
{
    public function run(): void
    {
        $dimensions = [
            [
                'code' => 'EI',
                'name' => 'Arah Energi & Interaksi Sosial',
                'low_letter' => 'I',
                'low_label' => 'Introvert',
                'high_letter' => 'E',
                'high_label' => 'Ekstrovert',
                'tie_break_letter' => 'E',
                'midpoint_threshold' => 15,
                'sort_order' => 1,
            ],
            [
                'code' => 'SN',
                'name' => 'Cara Memproses Informasi',
                'low_letter' => 'S',
                'low_label' => 'Sensing',
                'high_letter' => 'N',
                'high_label' => 'Intuition',
                'tie_break_letter' => 'S',
                'midpoint_threshold' => 15,
                'sort_order' => 2,
            ],
            [
                'code' => 'TF',
                'name' => 'Cara Mengambil Keputusan',
                'low_letter' => 'T',
                'low_label' => 'Thinking',
                'high_letter' => 'F',
                'high_label' => 'Feeling',
                'tie_break_letter' => 'T',
                'midpoint_threshold' => 15,
                'sort_order' => 3,
            ],
            [
                'code' => 'JP',
                'name' => 'Pola Mengatur Hidup & Waktu',
                'low_letter' => 'P',
                'low_label' => 'Perceiving',
                'high_letter' => 'J',
                'high_label' => 'Judging',
                'tie_break_letter' => 'J',
                'midpoint_threshold' => 15,
                'sort_order' => 4,
            ],
        ];

        foreach ($dimensions as $dimension) {
            PersonalityDimension::query()->updateOrCreate(
                ['code' => $dimension['code']],
                $dimension
            );
        }
    }
}
