<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_anggota');
            $table->decimal('jumlah', 15, 2); // untuk menyimpan nilai uang
            $table->date('tanggal');
            $table->tinyInteger('status')->default(0);
            // 0 = pending, 1 = disetujui, 2 = ditolak
            $table->text('tanggapan')->nullable();
            $table->timestamps();

            $table->foreign('id_anggota')->references('id')->on('anggotas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
