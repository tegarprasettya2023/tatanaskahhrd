<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('karyawan', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->nullable();
            $table->string('nama_lengkap');
            $table->string('jabatan')->nullable();
            $table->string('departemen')->nullable();
            $table->string('role_user')->nullable(); // Role User dari excel (Dokter, Perawat, ATLM, dst)
            $table->string('nama_panggilan')->nullable();
            $table->string('email')->unique();
            $table->string('status')->default('Aktif'); // Aktif / Tidak Aktif
            $table->unsignedBigInteger('user_id')->nullable(); // terisi kalau sudah dibuatkan akun login
            $table->timestamps();

            $table->index('nama_lengkap');
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('karyawan');
    }
};