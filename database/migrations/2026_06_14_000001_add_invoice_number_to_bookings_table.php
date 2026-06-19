<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('invoice_number', 20)->nullable()->unique()->after('id');
        });

        // Backfill invoice numbers for existing bookings
        DB::table('bookings')->whereNull('invoice_number')->orderBy('id')->each(function ($b) {
            $date = Carbon::parse($b->created_at)->format('Ymd');
            $seq = str_pad($b->id, 4, '0', STR_PAD_LEFT);
            DB::table('bookings')->where('id', $b->id)->update([
                'invoice_number' => 'INV/' . $date . '/' . $seq,
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('invoice_number');
        });
    }
};
