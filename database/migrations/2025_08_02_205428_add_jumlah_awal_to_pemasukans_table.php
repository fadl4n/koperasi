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
    Schema::table('pinjamans', function (Blueprint $table) {
        $table->integer('jumlah_awal')->nullable()->after('jumlah');
        $table->integer('bunga_awal')->nullable();
    $table->integer('angsuran_awal')->nullable();

    });
}

public function down()
{
    Schema::table('pinjamans', function (Blueprint $table) {
        $table->dropColumn('jumlah_awal');
         $table->dropColumn('bunga_awal');
          $table->dropColumn('angsuran_awal');
    });
}

};
