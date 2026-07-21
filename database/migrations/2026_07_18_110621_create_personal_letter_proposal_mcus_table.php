<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_letter_proposal_mcus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->string('kop_type')->default('lab'); // klinik, lab, pt

            // Header surat
            $table->string('tempat_tanggal')->nullable()->default('Surabaya');
            $table->date('tanggal')->nullable();
            $table->string('nomor')->nullable();
            $table->string('perihal')->nullable()->default('Penawaran Kerjasama Program Medical Check Up');

            // Tujuan (alamat & kota dipisah)
            $table->string('nama_tujuan')->nullable();
            $table->string('alamat_tujuan')->nullable();
            $table->string('kota_tujuan')->nullable();

            // Isi surat (rich text HTML) — PATEN, tapi tetap bisa diedit di form
            $table->longText('isi_surat')->nullable();
            $table->longText('penutup')->nullable();

            // PIC Marketing (manual, opsional — fallback ke data SPV jika kosong)
            $table->string('nama_pic')->nullable();
            $table->string('jabatan_pic')->nullable()->default('Staf Marketing Perusahaan');
            $table->string('pic_hp')->nullable();
            $table->string('pic_email')->nullable();

            // TTD Digital (base64 dari signature pad)
            $table->longText('ttd_pic')->nullable();
            $table->longText('ttd_spv')->nullable();

            // Supervisor — PATEN (default AMELIA DIAN ARTANTI), tetap bisa diedit
            $table->string('nama_spv')->nullable()->default('AMELIA DIAN ARTANTI');
            $table->string('jabatan_spv')->nullable()->default('Supervisor Marketing');

            // Lampiran Definisi & Fungsi Pemeriksaan — PATEN, tetap bisa diedit
            $table->string('judul_lampiran_definisi')->nullable()->default('Lampiran Definisi dan Fungsi Pemeriksaan');
            $table->json('lampiran_definisi')->nullable();

            // Lampiran tambahan (opsional, manual, bebas ditambah user)
            $table->json('lampiran_tambahan')->nullable(); // [{judul, isi}]

            // Meta
            $table->string('letter_date')->nullable();
            $table->string('generated_file')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_letter_proposal_mcus');
    }
};