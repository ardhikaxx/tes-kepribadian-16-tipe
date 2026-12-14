<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->text('statement_a')->nullable()->after('statement_text');
            $table->text('statement_b')->nullable()->after('statement_a');
            $table->string('option_a_letter', 1)->nullable()->after('statement_b');
            $table->string('option_b_letter', 1)->nullable()->after('option_a_letter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->dropColumn(['statement_a', 'statement_b', 'option_a_letter', 'option_b_letter']);
        });
    }
};
