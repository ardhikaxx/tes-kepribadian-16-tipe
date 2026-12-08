<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personality_dimensions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 4)->unique();
            $table->string('name', 120);
            $table->string('low_letter', 2);
            $table->string('low_label', 60);
            $table->string('high_letter', 2);
            $table->string('high_label', 60);
            $table->string('tie_break_letter', 2);
            $table->unsignedTinyInteger('midpoint_threshold')->default(15);
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personality_dimensions');
    }
};
