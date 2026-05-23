<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_mutations', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('store_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignUuid('item_id')
                ->nullable()
                ->constrained('inventory_items')
                ->nullOnDelete();

            $table->foreignUuid('product_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->enum('type', ['in','out','adjusment']);

            $table->decimal('quantity', 12, 2);

            $table->decimal('stock_before', 12, 2);

            $table->decimal('stock_after', 12, 2);

            $table->uuid('reference_id')->nullable();

            $table->string('reference_type')->nullable();

            $table->text('notes')->nullable();

            $table->foreignUuid('created_by')
                ->nullable()
                ->constrained('store_members')
                ->nullOnDelete();

            $table->timestamp('created_at')
                ->useCurrent();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('stock_mutations');
    }
};
