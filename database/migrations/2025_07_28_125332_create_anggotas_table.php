<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('anggotas', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('alamat');
        $table->integer('umur');
        $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
        $table->date('tanggal_masuk');
        $table->string('mata_pencaharian');
        $table->tinyInteger('status')->default(1);
        $table->date('tanggal_minta_berhenti')->nullable();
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
        Schema::dropIfExists('anggotas');
    }
};
