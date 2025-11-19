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
    Schema::create('saran_anggotas', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->unsignedBigInteger('id_anggota'); // <- foreign key
        $table->string('saran');
        $table->tinyInteger('status')->default(0);
        $table->text('tanggapan')->nullable();
        $table->timestamps();

        // Foreign key constraint
        $table->foreign('id_anggota')->references('id')->on('anggotas')->onDelete('cascade');
    });



    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saran_anggotas');
    }
};
