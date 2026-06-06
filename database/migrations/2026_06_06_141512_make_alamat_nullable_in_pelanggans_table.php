<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelanggans', function (Blueprint $table) {
            $table->text('alamat2')->nullable()->change();
            $table->text('alamat3')->nullable()->change();
            $table->string('kartu_id', 255)->nullable()->change();
            $table->string('foto', 255)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pelanggans', function (Blueprint $table) {
            $table->text('alamat2')->nullable(false)->change();
            $table->text('alamat3')->nullable(false)->change();
        });
    }
};
