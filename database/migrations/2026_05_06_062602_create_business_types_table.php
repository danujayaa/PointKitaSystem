<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');          // Contoh: Cafe, Restoran, Toko Kelontong/Retail
            $table->string('slug')->unique(); // cafe, restaurant, retail
            $table->text('description')->nullable();

            // --- Konfigurasi Kapabilitas per Tipe Bisnis ---
            $table->boolean('uses_table')->default(false);          // True untuk Restoran/Cafe (Dine-in, pilih meja)
            $table->boolean('uses_kitchen')->default(false);        // True jika butuh sistem KDS / Tiket Dapur & Bar
            $table->boolean('uses_modifier')->default(false);       // True jika ada opsi tambahan (Topping, Level Es/Gula)
            $table->boolean('uses_variant')->default(false);        // True jika ada variasi produk (Ukuran S/M/L, Warna Baju)
            $table->boolean('uses_purchase_order')->default(false); // True untuk Retail (Kelola Supplier & Pembelian Barang)
            // ----------------------------------------------

            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_types');
    }
};
