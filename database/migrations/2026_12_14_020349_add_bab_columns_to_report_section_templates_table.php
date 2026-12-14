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
        Schema::table('report_section_templates', function (Blueprint $table) {
            $table->unsignedTinyInteger('bab_number')->nullable()->after('section_title');
            $table->string('bab_title')->nullable()->after('bab_number');
            $table->string('bab_subtitle')->nullable()->after('bab_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('report_section_templates', function (Blueprint $table) {
            $table->dropColumn(['bab_number', 'bab_title', 'bab_subtitle']);
        });
    }
};
