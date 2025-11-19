<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
         Schema::table('pinjamans', function (Blueprint $table) {
        $table->integer('status')
              ->default(0)
              ->nullable()
              ->comment('0=belum bayar, 1=sudah bayar')
              ->after('tipe');

        $table->string('bukti_pembayaran')
              ->nullable()
              ->after('status');
    });
    }

    public function down(): void
    {
        Schema::table('pinjamans', function (Blueprint $table) {
            $table->dropColumn(['status', 'bukti_pembayaran']);
        });
    }
};
