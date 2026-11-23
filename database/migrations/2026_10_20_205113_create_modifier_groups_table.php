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
        Schema::create('modifier_groups', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('store_id')->constrained('stores')->cascadeOnDelete();

            $table->string('name');                      // Contoh: "Level Sugar", "Extra Topping"
            $table->boolean('is_required')->default(false); // Wajib pilih atau opsional
            $table->integer('min_selection')->default(0);  // Minimal opsi yang dipilih
            $table->integer('max_selection')->default(1);  // Maksimal opsi yang dipilih

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modifier_groups');
    }
};
