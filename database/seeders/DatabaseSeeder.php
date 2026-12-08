<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            PersonalityDimensionSeeder::class,
            QuizQuestionSeeder::class,
            PersonalityTypeSeeder::class,
            PersonalityCompatibilitySeeder::class,
            ReportSectionTemplateSeeder::class,
            SiteSettingSeeder::class,
            PageContentSeeder::class,
            ArticleSeeder::class,
        ]);
    }
}
