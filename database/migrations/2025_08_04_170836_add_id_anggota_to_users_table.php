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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('id_anggota')->nullable()->after('id');

        $table->foreign('id_anggota')
              ->references('id')
              ->on('anggotas')
              ->onDelete('cascade'); // ← ini penting
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
                    $table->dropForeign(['id_anggota']);
        $table->dropColumn('id_anggota');

        });
    }
};
