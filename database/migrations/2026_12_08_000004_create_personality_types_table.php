<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personality_types', function (Blueprint $table) {
            $table->id();
            $table->string('type_code', 4)->unique();
            $table->string('nickname', 100);
            $table->string('family_name', 50)->index();
            $table->unsignedTinyInteger('family_order')->default(1);
            $table->text('short_summary');
            $table->string('illustration_path')->nullable();
            $table->json('strengths_json');
            $table->json('blindspots_json');
            $table->text('weekly_experiment');
            $table->longText('editorial_content');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personality_types');
    }
};
