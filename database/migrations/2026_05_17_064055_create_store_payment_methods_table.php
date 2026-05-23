<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_payment_methods', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('store_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('method', ['tunai','qris','transfer','card','ewallet'])->default('tunai');

            $table->boolean('is_enabled')
                ->default(true);

            $table->integer('sort_order')
                ->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_payment_methods');
    }
};
