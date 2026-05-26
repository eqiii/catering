<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengirimans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pesan')->constrained('pemesanans')->onDelete('cascade');
            $table->date('tgl_kirim');
            $table->date('tgl_tiba');
            $table->enum('status_kirim', ['Sedang Dikirim', 'Tiba Ditujuan']);
            $table->string('bukti_foto', 255)->nullable();
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengirimans');
    }
};
