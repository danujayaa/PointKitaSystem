<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('store_id')->constrained('stores')->cascadeOnDelete();

            $table->foreignUuid('parent_id')
                ->nullable()
                ->constrained('inventory_categories')
                ->nullOnDelete(); // Kategori bertingkat

            $table->string('code')->nullable(); // Kode kategori inventori
            $table->string('name');

            // Tipe inventori spesifik
            $table->enum('type', ['raw_material', 'packaging', 'finished_goods', 'consumable'])
                ->default('raw_material');

            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_categories');
    }
};
