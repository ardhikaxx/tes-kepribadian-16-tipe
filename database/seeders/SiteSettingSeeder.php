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
            'hero_subtitle' => 'Tes kepribadian 16 tipe berbasis psikologi preferensi empat dimensi. Jawab 60 pasang pernyataan reflektif dalam 8–12 menit dan dapatkan laporan mendalam 30 bagian serta dokumen PDF pribadimu.',
            'estimated_duration' => '8–12 menit',
            'participant_count' => '48.200+',
            'reports_downloaded' => '31.500+',
            'satisfaction_rate' => '96%',
            'disclaimer_text' => 'Asesmen TipeKamu bersifat edukatif dan reflektif untuk pengembangan diri, bukan alat diagnosis psikologis klinis atau medis.',
            'checkpoint_1_instruction' => 'Kamu baru saja menyelesaikan Kelompok 1: Arah Energi (15/60 pasang pernyataan). Amati pembacaan awal arah energimu—ingat bahwa hasil final baru dikunci setelah seluruh 60 soal selesai.',
            'checkpoint_2_instruction' => 'Separuh perjalanan selesai (30/60). Dua dimensi utamamu (E/I dan S/N) mulai membentuk pola awal cara kamu memproses informasi dan energi.',
            'checkpoint_3_instruction' => 'Tinggal 15 pasang pernyataan terakhir (45/60). Tiga dari empat huruf sudah terbaca jelas, sementara huruf keempat (J/P) menunggu pilihan terakhirmu.',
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
