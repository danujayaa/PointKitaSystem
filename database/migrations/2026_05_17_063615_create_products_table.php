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

            $table->foreignUuid('store_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignUuid('category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('name');

            $table->text('description')->nullable();

            $table->decimal('price', 12, 2)->default(0);

            $table->decimal('cost_price', 12, 2)->default(0);

            $table->string('sku')->nullable();

            $table->string('barcode')->nullable();

            $table->text('image_url')->nullable();

            $table->string('emoji')->nullable();

            $table->string('unit')->default('pcs');

            $table->integer('stock')->default(0);

            $table->integer('min_stock')->default(5);

            $table->boolean('track_stock')->default(true);

            $table->boolean('is_active')->default(true);

            $table->integer('sort_order')->default(0);

            $table->timestamps();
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
