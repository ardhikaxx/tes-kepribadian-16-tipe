<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_session_id')->unique()->constrained('test_sessions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('result_type_code', 4)->index();
            $table->json('raw_scores_json');
            $table->json('axis_values_json');
            $table->json('axis_percentages_json');
            $table->json('flexible_axes_json');
            $table->json('generated_report_snapshot_json');
            $table->timestamps();

            $table->foreign('result_type_code')
                ->references('type_code')
                ->on('personality_types')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_results');
    }
};
