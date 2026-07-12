<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('owner_id');

            $table->string('name');

            $table->foreignUuid('business_type_id')
                ->nullable();

            $table->text('address')->nullable();

            $table->string('phone')->nullable();

            $table->string('email')->nullable();

            $table->text('logo_url')->nullable();

            $table->text('website')->nullable();

            $table->decimal('tax_rate', 5, 2)
                ->default(10);

            $table->boolean('tax_enabled')
                ->default(true);

            $table->boolean('show_tax_on_receipt')->default(true);

            $table->decimal('service_rate', 5, 2)
                ->default(0);

            $table->boolean('service_enabled')->default(true);

            $table->boolean('show_service_on_receipt')->default(true);

            $table->text('receipt_footer')->nullable();

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
