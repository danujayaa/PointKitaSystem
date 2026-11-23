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
            $table->foreignUuid('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignUuid('inventory_item_id')->constrained('inventory_items')->cascadeOnDelete();

            $table->enum('type', ['initial', 'in', 'out', 'adjustment', 'transfer', 'return']);
            $table->dateTime('movement_date'); // Tanggal riil pergerakan stok

            $table->decimal('quantity', 12, 3); // Nilai positif (tambah) atau negatif (kurang)
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);

            $table->decimal('stock_before', 12, 3); // Saldo sebelum mutasi (audit trail)
            $table->decimal('stock_after', 12, 3);  // Saldo sesudah mutasi

            // Sumber Mutasi (Polimorfik / Referensi Dokumen Asal)
            $table->string('source_type')->nullable(); // Contoh: 'orders', 'purchase_orders', 'stock_opnames'
            $table->uuid('source_id')->nullable();

            $table->string('reason_code')->nullable(); // Alasan mutasi: 'sold', 'damaged', 'expired', 'restock'
            $table->text('notes')->nullable();

            // Otorisasi & Pelacakan Koreksi
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('reversed_mutation_id')->nullable()->constrained('stock_mutations')->nullOnDelete(); // Jika mutasi ini dibatalkan/dikoreksi

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_mutations');
    }
};
