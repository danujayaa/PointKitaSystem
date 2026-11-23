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
        Schema::create('units', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('store_id')->constrained('stores')->cascadeOnDelete();

            $table->string('name');                         // Nama satuan, misal: "Kilogram", "Pcs", "Box"
            $table->string('code', 20);                     // Kode singkat, misal: "KG", "PCS", "BOX"
            $table->string('symbol', 10)->nullable();       // Simbol satuan untuk ditampilkan di struk/UI, misal: "kg", "pcs"

            // Pengaturan presisi desimal (0 untuk pcs, 3 untuk kg/gram yang butuh angka desimal misal 1.250 kg)
            $table->unsignedTinyInteger('decimal_precision')->default(0);

            // Fitur Konversi Satuan (Opsional tapi sangat berguna untuk multi-satuan)
            $table->foreignUuid('base_unit_id')
                ->nullable()
                ->constrained('units')
                ->nullOnDelete();                           // Referensi ke satuan terkecil, misal PCS atau Gram

            $table->decimal('conversion_factor', 12, 4)->default(1); // Faktor pengali terhadap satuan dasar (misal: 1 Box = 12 Pcs, maka conversion_factor = 12)

            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            // Memastikan kode unit unik di dalam satu toko yang sama
            $table->unique(['store_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
