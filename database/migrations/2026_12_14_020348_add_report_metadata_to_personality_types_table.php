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
        Schema::table('personality_types', function (Blueprint $table) {
            $table->string('three_words', 150)->nullable()->after('short_summary');
            $table->string('cognitive_stack', 60)->nullable()->after('three_words');
            $table->json('top_matches_json')->nullable()->after('blindspots_json');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personality_types', function (Blueprint $table) {
            $table->dropColumn(['three_words', 'cognitive_stack', 'top_matches_json']);
        });
    }
};
