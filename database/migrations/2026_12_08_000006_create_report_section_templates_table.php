<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_section_templates', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('section_number');
            $table->string('section_title');
            $table->string('personality_type_code', 4)->default('ALL')->index();
            $table->longText('content_body');
            $table->text('work_context_note')->nullable();
            $table->text('family_context_note')->nullable();
            $table->timestamps();

            $table->unique(['section_number', 'personality_type_code'], 'report_section_type_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_section_templates');
    }
};
