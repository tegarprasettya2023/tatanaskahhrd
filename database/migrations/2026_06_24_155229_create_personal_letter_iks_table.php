<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_letter_iks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Header
            $table->string('logo_kiri')->default('klinik');
            $table->string('logo_kanan')->default('lab');
            $table->string('kop_type')->default('lab');
            $table->string('judul_ik');
            $table->string('no_dokumen');
            $table->string('no_revisi')->nullable()->default('00');
            $table->date('tanggal_terbit');
            $table->string('halaman')->nullable()->default('1/1');

            // Ditetapkan Oleh
            $table->string('jabatan_menetapkan')->nullable();
            $table->string('nama_menetapkan')->nullable();
            $table->string('nip_menetapkan')->nullable();

            // Labels (bisa di-override)
            $table->string('label_1')->nullable()->default('Pengertian');
            $table->string('label_2')->nullable()->default('Tujuan');
            $table->string('label_3')->nullable()->default('Kebijakan');
            $table->string('label_4')->nullable()->default('Pelaksana');
            $table->string('label_5')->nullable()->default('Prosedur Kerja/Langkah-langkah kerja');
            $table->string('label_5_1')->nullable()->default('Prinsip');
            $table->string('label_5_2')->nullable()->default('Metode');
            $table->string('label_5_3')->nullable()->default('Sampel');
            $table->string('label_5_4')->nullable()->default('Reagen');
            $table->string('label_5_5')->nullable()->default('Bahan Kontrol');
            $table->string('label_5_6')->nullable()->default('Kalibrator');
            $table->string('label_5_7')->nullable()->default('Prosedur');
            $table->string('label_5_8')->nullable()->default('Spesifikasi');
            $table->string('label_5_9')->nullable()->default('Nilai Rujukan');
            $table->string('label_5_10')->nullable()->default('Tindakan Keamanan');
            $table->string('label_5_11')->nullable()->default('Traceability');
            $table->string('label_6')->nullable()->default('Hal-Hal Yang Perlu Diperhatikan');
            $table->string('label_7')->nullable()->default('Unit terkait');
            $table->string('label_8')->nullable()->default('Dokumen terkait');
            $table->string('label_9')->nullable()->default('Referensi');
            $table->string('label_10')->nullable()->default('Rekaman Historis Perubahan');

            // Contents
            $table->text('content_1')->nullable();
            $table->text('content_2')->nullable();
            $table->text('content_3')->nullable();
            $table->text('content_4')->nullable();
            $table->text('content_5_1')->nullable();
            $table->json('tabel_5_2_3_4')->nullable(); // [{metode, sampel, reagen}]
            $table->json('tabel_5_5_6')->nullable();   // [{bahan_kontrol, kalibrator}]
            $table->text('content_5_7')->nullable();
            $table->text('content_5_8')->nullable();
            $table->text('content_5_9')->nullable();
            $table->text('content_5_10')->nullable();
            $table->text('content_5_11')->nullable();
            $table->text('content_6')->nullable();
            $table->text('content_7')->nullable();
            $table->text('content_8')->nullable();
            $table->text('content_9')->nullable();
            $table->json('rekaman_historis')->nullable();

            // Persetujuan
            $table->string('dibuat_jabatan')->nullable();
            $table->string('dibuat_nama')->nullable();
            $table->date('dibuat_tanggal')->nullable();
            $table->string('direview_jabatan')->nullable();
            $table->string('direview_nama')->nullable();
            $table->date('direview_tanggal')->nullable();

            // Meta
            $table->string('nomor')->nullable();
            $table->date('letter_date')->nullable();
            $table->string('generated_file')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_letter_iks');
    }
};