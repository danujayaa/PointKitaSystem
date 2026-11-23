<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('store_code', 12)->unique();
            $table->string('kds_token', 64)->nullable()->unique();
            $table->foreignUuid('business_type_id')->nullable()->constrained('business_types')->nullOnDelete();
            $table->boolean('uses_table')->nullable();
            $table->boolean('uses_kitchen')->nullable();
            $table->boolean('uses_modifier')->nullable();
            $table->boolean('uses_variant')->nullable();
            $table->boolean('uses_purchase_order')->nullable();

            // Informasi Kontak & Alamat Toko
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('logo_url')->nullable();

            // Pengaturan Operasional & Format Struk (Sangat berguna untuk single store)
            $table->string('currency', 3)->default('IDR');                  // Mata uang, misal IDR
            $table->string('timezone')->default('Asia/Jakarta');            // Zona waktu operasional
            $table->string('receipt_prefix', 10)->default('INV');           // Prefiks nomor struk (misal: INV-20261020-0001)
            $table->string('order_prefix', 10)->default('ORD');             // Prefiks nomor order dapur/kasir
            $table->time('business_date_cutoff')->default('04:00:00');      // Batas pergantian hari laporan (misal jam 4 pagi untuk kafe)

            // Pengaturan Pajak & Service Charge
            $table->decimal('tax_rate', 5, 2)->default(10);
            $table->boolean('tax_enabled')->default(true);
            $table->boolean('show_tax_on_receipt')->default(true);
            $table->decimal('service_rate', 5, 2)->default(0);
            $table->boolean('service_enabled')->default(true);
            $table->boolean('show_service_on_receipt')->default(true);

            // Pengaturan Cetak Struk
            $table->boolean('show_logo_on_receipt')->default(true);
            $table->boolean('show_address_on_receipt')->default(true);
            $table->boolean('show_cashier_on_receipt')->default(true);
            $table->boolean('digital_receipt_enabled')->default(false);
            $table->text('receipt_footer')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
