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
        Schema::create('attendances', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('store_member_id');

            // tanggal absensi
            $table->date('attendance_date');

            // jam masuk
            $table->timestamp('check_in_at')
                ->nullable();

            // jam pulang
            $table->timestamp('check_out_at')
                ->nullable();

            // status absensi
            $table->enum('status', [
                'hadir',
                'izin',
                'sakit',
                'cuti',
                'alpha',
            ])->default('hadir');

            // catatan
            $table->text('notes')
                ->nullable();

            $table->timestamps();

            // satu absensi per hari
            $table->unique([
                'store_member_id',
                'attendance_date'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
