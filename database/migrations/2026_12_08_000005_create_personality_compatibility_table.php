<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personality_compatibility', function (Blueprint $table) {
            $table->id();
            $table->string('type_code', 4);
            $table->string('partner_type_code', 4);
            $table->string('compatibility_level', 50);
            $table->text('compatibility_note');
            $table->timestamps();

            $table->unique(['type_code', 'partner_type_code']);

            $table->foreign('type_code')
                ->references('type_code')
                ->on('personality_types')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('partner_type_code')
                ->references('type_code')
                ->on('personality_types')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personality_compatibility');
    }
};
