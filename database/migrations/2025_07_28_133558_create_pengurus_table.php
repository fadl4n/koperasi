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
       Schema::create('pengurus', function (Blueprint $table) {
    $table->id();
    $table->string('nama');
    $table->integer('umur');
    $table->string('jenis_kelamin');
    $table->string('pekerjaan');
    $table->string('tempat_tinggal');
    $table->string('jabatan');
    $table->date('tanggal_dipilih');
    $table->integer('status')->default(1); // 1 = aktif, 0 = tidak aktif
    $table->date('tanggal_berhenti')->nullable();
    $table->string('sebab')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengurus');
    }
};
