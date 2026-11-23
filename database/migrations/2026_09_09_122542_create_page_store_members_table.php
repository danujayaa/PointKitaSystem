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
        Schema::create('page_store_members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('store_member_id')->constrained('store_members')->cascadeOnDelete();
            $table->foreignUuid('page_id')->constrained('pages')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['store_member_id', 'page_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_store_members');
    }
};
