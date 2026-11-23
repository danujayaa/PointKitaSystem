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
        Schema::create('categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('store_id')->constrained('stores')->cascadeOnDelete();

            // Penambahan sesuai saran:
            $table->foreignUuid('parent_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete(); // Untuk sub-kategori / kategori bertingkat

            $table->string('code')->nullable(); // Kode kategori (opsional untuk pencarian cepat)
            $table->string('name');

            // Scope penggunaan untuk sistem hybrid (menu kafe, produk retail, atau jasa)
            $table->enum('scope', ['menu', 'retail', 'service'])->default('menu');

            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
