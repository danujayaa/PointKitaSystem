<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignUuid('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignUuid('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete();

            // Snapshot Produk (Nama & Kode aman dari perubahan master data)
            $table->string('product_name');
            $table->string('variant_name')->nullable();
            $table->string('product_sku')->nullable();

            // Harga & Biaya per Item
            $table->decimal('product_price', 12, 2);         // Harga satuan dasar
            $table->decimal('variant_price_adjustment', 12, 2)->default(0);
            $table->decimal('cost_amount', 12, 2)->default(0); // Harga modal (HPP) saat transaksi untuk laporan laba
            $table->decimal('modifier_total', 12, 2)->default(0); // Total tambahan harga dari modifier/topping
            $table->decimal('discount_amount', 12, 2)->default(0);

            $table->integer('quantity')->default(1);
            $table->decimal('subtotal', 12, 2);              // (price + modifier_total - discount) * quantity

            // Status Item & Void (Pembatalan per item)
            $table->string('status')->default('active');     // active, voided, prepared, served
            $table->text('void_reason')->nullable();
            $table->foreignUuid('voided_by')->nullable()->constrained('users')->nullOnDelete();

            $table->text('notes')->nullable();               // Catatan khusus item, misal: "Jangan pakai es"
            $table->timestamp('prepared_at')->nullable();    // Untuk rekam jejak dapur/KDS

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
