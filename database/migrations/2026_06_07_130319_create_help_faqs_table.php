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
        Schema::create('help_faqs', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Relasi opsional ke jenis bisnis
            $table->foreignUuid('business_type_id')
                ->nullable()
                ->constrained('business_types')
                ->nullOnDelete();

            $table->string('question');
            $table->text('answer');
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
        Schema::dropIfExists('help_faqs');
    }
};
