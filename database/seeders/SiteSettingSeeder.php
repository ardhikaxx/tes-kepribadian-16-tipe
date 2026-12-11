<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'TipeKamu',
            'site_tagline' => 'Kenali dirimu dengan 16 tipe kepribadian',
            'hero_headline' => 'Kenali Pola Dirimu, Pahami Cara Kamu Menjalani Dunia.',
            'hero_subtitle' => 'Tes kepribadian 16 tipe berbasis psikologi preferensi empat dimensi. Jawab 48 pernyataan reflektif dalam 8–10 menit dan dapatkan laporan mendalam 22 bagian serta dokumen PDF pribadimu.',
            'estimated_duration' => '8–10 menit',
            'participant_count' => '48.200+',
            'reports_downloaded' => '31.500+',
            'satisfaction_rate' => '96%',
            'disclaimer_text' => 'Asesmen TipeKamu bersifat edukatif dan reflektif untuk pengembangan diri, bukan alat diagnosis psikologis klinis atau medis.',
            'checkpoint_1_instruction' => 'Kamu baru saja menyelesaikan seperempat perjalanan (12/48 pernyataan). Amati pembacaan awal arah energimu—ingat bahwa hasil final baru dikunci setelah seluruh 48 pernyataan selesai.',
            'checkpoint_2_instruction' => 'Separuh perjalanan selesai (24/48). Dua dimensi utamamu mulai membentuk pola awal yang memengaruhi cara kamu memandang karier, hubungan, dan keluarga.',
            'checkpoint_3_instruction' => 'Tinggal 12 pernyataan terakhir (36/48). Tiga dari empat huruf sudah terbaca jelas, sementara huruf keempat menunggu jawaban terakhirmu.',
            'contact_email' => 'halo@tipekamu.id',
            'contact_phone' => '+62 811-2233-4455',
            'contact_address' => 'Ruang Redaksi TipeKamu, Jl. Kemang Timur No. 42, Jakarta Selatan',
            'google_site_verification' => '',
            'bing_site_verification' => '',
            'scoring_midpoint_threshold' => '15',
            'scoring_tie_break_ei' => 'E',
            'scoring_tie_break_sn' => 'S',
            'scoring_tie_break_tf' => 'T',
            'scoring_tie_break_jp' => 'J',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        SiteSetting::clearCache();
    }
}
