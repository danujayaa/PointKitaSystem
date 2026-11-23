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
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignUuid('store_payment_method_id')->constrained('store_payment_methods')->cascadeOnDelete();

            $table->decimal('amount_paid', 12, 2); // Nominal yang dibayar

            // Status Pembayaran & Verifikasi Manual
            $table->enum('payment_status', ['pending', 'verified', 'rejected', 'refunded'])->default('pending');

            // Khusus Pembayaran Non-Tunai (QRIS / Transfer dengan konfirmasi manual)
            $table->string('reference_number')->nullable(); // Nomor referensi / resep dari struk pelanggan (opsional)
            $table->text('proof_image_path')->nullable();   // Bukti foto transfer / screenshot bayar QRIS yang di-upload

            // Informasi Siapa yang Memverifikasi
            $table->foreignUuid('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
