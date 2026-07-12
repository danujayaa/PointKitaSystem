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
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('store_id');

            $table->foreignUuid('user_id');

            $table->string('ticket_no')
                ->unique();
            $table->foreignUuid('support_category_id');

            $table->string('subject');

            $table->text('description');

            $table->enum('status', [
                'sent',
                'open',
                'process',
                'resolved',
                'closed'
            ])->default('sent');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};
