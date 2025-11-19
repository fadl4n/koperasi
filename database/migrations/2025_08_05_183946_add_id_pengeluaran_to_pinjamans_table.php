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
        Schema::table('pinjamans', function (Blueprint $table) {
              $table->unsignedBigInteger('id_pengeluaran');
$table->foreign('id_pengeluaran')
      ->references('id')->on('pengeluarans')
      ->onDelete('cascade');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pinjamans', function (Blueprint $table) {
        $table->dropForeign(['id_pengeluaran']);
        $table->dropColumn('id_pengeluaran');
        });
    }
};
