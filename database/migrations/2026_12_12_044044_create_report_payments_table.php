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
        Schema::create('report_payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('test_session_id')->constrained('test_sessions')->cascadeOnDelete();
            $table->string('invoice_number', 64)->unique();
            $table->unsignedInteger('amount');
            $table->string('currency', 3)->default('IDR');
            $table->string('status', 20)->default('pending');
            $table->string('payment_channel', 60)->nullable();
            $table->text('doku_payment_url')->nullable();
            $table->string('doku_token_id', 191)->nullable();
            $table->string('doku_request_id', 100)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->json('last_payload_json')->nullable();
            $table->timestamps();

            $table->index(['test_session_id', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_payments');
    }
};
