<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Mengubah kolom status dari ENUM menjadi VARCHAR agar bisa menampung
     * nilai 'Dibatalkan' dan mencegah error MySQL strict mode.
     */
    public function up(): void
    {
        // MySQL ENUM tidak bisa di-add nilai baru tanpa ALTER TABLE MODIFY
        // Ubah ke VARCHAR agar lebih fleksibel untuk semua status:
        // Menunggu Konfirmasi, Diproses, Selesai, Dibatalkan
        DB::statement("ALTER TABLE bookings MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'Menunggu Konfirmasi'");
    }

    /**
     * Reverse the migrations.
     * Kembalikan ke ENUM dengan nilai awal.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('Menunggu Konfirmasi', 'Diproses', 'Selesai') NOT NULL DEFAULT 'Menunggu Konfirmasi'");
    }
};
