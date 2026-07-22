<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('personal_letters_berita_acara', function (Blueprint $table) {
            $table->unsignedBigInteger('pihak_pertama_user_id')->nullable()->after('nama_pihak_pertama');
            $table->unsignedBigInteger('pihak_kedua_user_id')->nullable()->after('pihak_kedua');
            $table->boolean('notifikasi_terkirim')->default(false)->after('generated_file');

            $table->foreign('pihak_pertama_user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('pihak_kedua_user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('personal_letters_berita_acara', function (Blueprint $table) {
            $table->dropForeign(['pihak_pertama_user_id']);
            $table->dropForeign(['pihak_kedua_user_id']);
            $table->dropColumn(['pihak_pertama_user_id', 'pihak_kedua_user_id', 'notifikasi_terkirim']);
        });
    }
};