<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('store_id');

            $table->foreignUuid('cashier_id')
                ->nullable();

            $table->foreignUuid('customer_id')
                ->nullable();

            $table->string('order_number');

            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
            $table->enum('payment_method', ['tunai', 'qris', 'transfer', 'card', 'ewallet'])->default('tunai');

            $table->decimal('subtotal', 12, 2)->default(0);

            $table->decimal('tax_amount', 12, 2)->default(0);

            $table->decimal('service_amount', 12, 2)->default(0);

            $table->decimal('discount_amount', 12, 2)->default(0);

            $table->decimal('total', 12, 2)->default(0);

            $table->decimal('cash_paid', 12, 2)->default(0);

            $table->decimal('change_amount', 12, 2)->default(0);

            $table->integer('points_earned')->default(0);

            $table->integer('points_used')->default(0);

            $table->text('notes')->nullable();

            $table->timestamp('cancelled_at')->nullable();

            $table->text('cancel_reason')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
