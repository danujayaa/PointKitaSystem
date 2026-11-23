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
        Schema::create('cashier_shifts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignUuid('store_member_id')->constrained('store_members')->cascadeOnDelete();

            // Modal & Rekonsiliasi Kas
            $table->decimal('starting_cash', 12, 2)->default(0); // Modal awal di laci
            $table->decimal('expected_cash', 12, 2)->default(0); // Perhitungan sistem (modal + tunai masuk - keluar)
            $table->decimal('closing_cash', 12, 2)->default(0);   // Hasil hitung fisik uang di laci saat tutup shift
            $table->decimal('difference', 12, 2)->default(0);    // Selisih (actual - expected)

            // Waktu & Status Shift
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->timestamp('opened_at');
            $table->timestamp('closed_at')->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cashier_shifts');
    }
};
