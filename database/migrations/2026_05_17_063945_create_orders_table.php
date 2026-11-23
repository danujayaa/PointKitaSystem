<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignUuid('promotion_id')->nullable()->constrained('promotions')->nullOnDelete();
            $table->foreignUuid('cashier_shift_id')->nullable()->constrained('cashier_shifts')->nullOnDelete();

            // Relasi Meja untuk F&B (Opsional, null jika tipe order = retail)
            $table->foreignUuid('table_id')->nullable();

            $table->string('order_number');

            // Status Transaksi
            $table->enum('order_status', ['open', 'preparing', 'served', 'completed', 'cancelled'])->default('open');
            $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])->default('unpaid');

            // Jenis Pesanan & Kanal
            $table->string('order_type')->default('retail'); // retail, dine_in, takeaway, delivery
            $table->string('channel')->default('pos');       // pos, qris_self_order, dll.

            // Tanggal Operasional Bisnis (Penting untuk lewat tengah malam)
            $table->date('business_date');

            // Snapshot Data Pelanggan & Kasir (Menjaga histori tetap aman)
            $table->string('customer_name')->nullable();
            $table->string('cashier_name')->nullable();

            $table->foreignUuid('store_payment_method_id')->nullable()->constrained('store_payment_methods')->nullOnDelete();

            // Nominal Keuangan
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('service_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);

            // Pembayaran Tunai
            $table->decimal('cash_paid', 12, 2)->default(0);
            $table->decimal('change_amount', 12, 2)->default(0);

            // Loyalitas Poin
            $table->integer('points_earned')->default(0);
            $table->integer('points_used')->default(0);

            $table->text('notes')->nullable();

            // Waktu Penting (Lifecycle Order)
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancel_reason')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
