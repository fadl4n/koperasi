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
        Schema::create('rapat_anggotas', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->string('tempat_rapat');
        $table->string('jenis_rapat');
        $table->integer('jumlah_anggota');
        $table->integer('jumlah_anggota_hadir');
        $table->string('pimpinan_rapat');
        $table->text('acara_rapat');
        $table->text('keputusan');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rapat_anggotas');
    }
};
