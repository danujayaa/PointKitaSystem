<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignUuid('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignUuid('category_id')->constrained('inventory_categories')->restrictOnDelete();
            $table->foreignUuid('unit_id')->constrained('units')->restrictOnDelete();

            $table->string('name');
            $table->string('sku')->nullable();
            $table->string('barcode')->nullable();

            // Stok dan Titik Minimum
            $table->decimal('stock', 12, 3)->default(0);
            $table->decimal('min_stock', 12, 3)->default(0);
            $table->decimal('reorder_point', 12, 3)->default(0);     // Batas minimal sebelum otomatis pesan ke supplier
            $table->decimal('reorder_quantity', 12, 3)->default(0); // Jumlah standar saat restock

            // Biaya & Metode Penilaian (Costing Method)
            $table->decimal('cost_price', 12, 2)->default(0);
            $table->string('cost_method', 20)->default('fifo'); // fifo, average, dll.

            // Supplier Utama
            $table->foreignUuid('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();

            // Fitur Khusus Makanan/Minuman & Barang Sensitif
            $table->boolean('expiry_tracking')->default(false); // Melacak tanggal kedaluwarsa
            $table->boolean('batch_tracking')->default(false);   // Melacak nomor batch/lot produksi

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // SKU unik di dalam satu toko
            $table->unique(['store_id', 'sku']);
            $table->unique(['store_id', 'barcode']);
            $table->unique(['store_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
