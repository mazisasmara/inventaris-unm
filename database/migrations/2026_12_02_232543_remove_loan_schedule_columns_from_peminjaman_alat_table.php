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
        Schema::table('peminjaman_alat', function (Blueprint $table) {
            $table->dropColumn([
                'tanggal_peminjaman',
                'tanggal_pengembalian_rencana',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman_alat', function (Blueprint $table) {
            $table->dateTime('tanggal_peminjaman')->nullable();
            $table->dateTime('tanggal_pengembalian_rencana')->nullable();
        });
    }
};
