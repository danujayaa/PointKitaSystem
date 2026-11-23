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
        Schema::create('promotions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('store_id')->constrained('stores')->cascadeOnDelete();

            $table->string('name');                         // Nama promo, misal: "Promo Kemerdekaan", "Diskon Akhir Pekan"
            $table->string('code')->nullable();             // Kode kupon jika harus diketik kasir/pelanggan (misal: "MERDEKA17")

            // Jenis Diskon
            $table->enum('type', ['percentage', 'fixed_amount', 'bundle'])->default('percentage');
            $table->decimal('value', 12, 2)->default(0);    // Nilai diskon (misal: 10 untuk 10%, atau 5000 untuk potongan Rp 5.000)

            // Batasan Minimum Transaksi (Opsional)
            $table->decimal('min_purchase', 12, 2)->default(0); // Minimal belanja agar promo aktif
            $table->decimal('max_discount', 12, 2)->default(0); // Batas maksimal potongan (jika diskon persen dibatasi)

            // Periode Berlaku Promo
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();

            // Batas Penggunaan (Opsional)
            $table->integer('usage_limit')->nullable();     // Maksimal total penggunaan kupon ini
            $table->integer('usage_count')->default(0);     // Berapa kali sudah digunakan

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Kode kupon unik per toko jika diisi
            $table->unique(['store_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
