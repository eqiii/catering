<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            // Ubah kolom status_pesan jadi VARCHAR(50) agar bisa menampung semua status
            $table->string('status_pesan', 50)->change();
        });
    }

    public function down(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->string('status_pesan', 20)->change();
        });
    }
};
