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
        Schema::create('paket', function (Blueprint $table) {
            $table->increments('id_paket');
            $table->string('kode_resi', 20)->unique();
            $table->string('nama_pengirim', 100);
            $table->string('tujuan_kota', 100);
            $table->integer('berat_kg');
            $table->date('tanggal_kirim');
            $table->enum('status', ['Diproses', 'Terkirim'])->default('Diproses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket');
    }
};
