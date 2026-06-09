<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->string('bukti_bayar')->nullable()->after('total_pajak');
            $table->string('status_bayar')->default('Belum Bayar')->after('bukti_bayar');
        });
    }

    public function down(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->dropColumn(['bukti_bayar', 'status_bayar']);
        });
    }
};
