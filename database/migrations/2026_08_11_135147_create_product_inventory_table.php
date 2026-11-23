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
        Schema::create('product_inventory', function (Blueprint $table) {
            $table->foreignUuid('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->foreignUuid('inventory_item_id')
                ->constrained('inventory_items')
                ->cascadeOnDelete();

            // Hanya menyisakan jumlah pemakaian bahan baku per 1 porsi produk
            $table->decimal('quantity', 12, 3)->default(1);
            $table->decimal('yield_quantity', 12, 3)->default(1);
            $table->decimal('waste_percentage', 5, 2)->default(0);
            $table->boolean('is_optional')->default(false);
            $table->integer('sort_order')->default(0);

            $table->timestamps();

            // Mencegah duplikasi bahan yang sama pada satu produk
            $table->unique(['product_id', 'inventory_item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_inventory');
    }
};
