<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan', 100);
            $table->string('email', 255);
            $table->string('password', 255);
            $table->date('tgl_lahir');
            $table->string('telepon', 15);
            $table->text('alamat1');
            $table->text('alamat2');
            $table->text('alamat3');
            $table->string('kartu_id', 255);
            $table->string('foto', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};
