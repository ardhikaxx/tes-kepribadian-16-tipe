<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->string('question_code', 20)->unique();
            $table->string('dimension_code', 4)->index();
            $table->text('statement_text');
            $table->boolean('is_reversed')->default(false);
            $table->unsignedSmallInteger('sort_order')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->foreign('dimension_code')
                ->references('code')
                ->on('personality_dimensions')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_questions');
    }
};
