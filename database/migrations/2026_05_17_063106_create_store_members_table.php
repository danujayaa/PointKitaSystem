<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('role', ['owner', 'manager', 'cashier'])->default('cashier');
            $table->string('employee_code')->nullable(); // Kode pegawai / NIK (opsional)
            $table->string('job_title')->nullable();      // Jabatan fungsional, misal: "Barista", "Kepala Toko"
            $table->string('pin')->nullable();            // PIN sandi cepat untuk kasir (4-6 digit)
            $table->boolean('is_active')->default(true);  // Status keaktifan akun di toko ini
            $table->boolean('can_login_pos')->default(true); // Hak khusus apakah diizinkan membuka aplikasi kasir/POS
            $table->date('joined_at')->nullable();        // Tanggal mulai bergabung / bekerja
            $table->timestamps();
            $table->unique(['store_id', 'user_id']);
            $table->unique(['store_id', 'pin']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_members');
    }
};
