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
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignUuid('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignUuid('unit_id')->nullable()->constrained('units')->nullOnDelete();

            // Sifat Produk (Memisahkan Retail, Menu Kafe/Restoran, dan Jasa)
            $table->enum('product_kind', ['retail', 'menu', 'service'])->default('retail');

            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('cost_price', 12, 2)->default(0); // Estimasi harga modal / HPP dasar

            // Identifikasi Produk
            $table->string('sku')->nullable();
            $table->string('barcode')->nullable();
            $table->string('image_url')->nullable();

            // Pengaturan Stok & Operasional
            $table->boolean('track_stock')->default(true);
            $table->boolean('allow_negative_stock')->default(false); // Batasi apakah kasir boleh menjual saat stok habis
            $table->unsignedInteger('min_stock')->default(0);

            // Khusus F&B (Restoran / Cafe)
            $table->unsignedSmallInteger('preparation_time')->nullable()->default(0); // Estimasi waktu masak/buat (dalam menit) untuk KDS/Dapur

            // Status & Kontrol Tampil
            $table->boolean('is_sellable')->default(true); // False jika produk hanya berupa bahan setengah jadi (BOM)
            $table->boolean('has_variants')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            // Indeks Unik per Toko untuk SKU dan Barcode (Mencegah duplikasi dalam satu toko)
            $table->unique(['store_id', 'sku']);
            $table->unique(['store_id', 'barcode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
