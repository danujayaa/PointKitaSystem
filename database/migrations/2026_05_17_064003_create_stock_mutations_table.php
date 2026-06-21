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

            $table->foreignUuid('store_id');

            $table->foreignUuid('item_id')
                ->nullable();

            $table->foreignUuid('product_id')
                ->nullable();

            $table->enum('type', ['in','out','adjustment']);

            $table->decimal('quantity', 12, 2);

            $table->decimal('stock_before', 12, 2);

            $table->decimal('stock_after', 12, 2);

            $table->uuid('reference_id')->nullable();

            $table->string('reference_type')->nullable();

            $table->text('notes')->nullable();

            $table->foreignUuid('created_by')
                ->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('stock_mutations');
    }
};
