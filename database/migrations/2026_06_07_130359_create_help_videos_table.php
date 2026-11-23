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
        Schema::create('help_videos', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Relasi opsional ke jenis bisnis
            $table->foreignUuid('business_type_id')
                ->nullable()
                ->constrained('business_types')
                ->nullOnDelete();

            $table->string('title');
            $table->string('category')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('video_url');
            $table->integer('duration')->default(0);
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
        Schema::dropIfExists('help_videos');
    }
};
