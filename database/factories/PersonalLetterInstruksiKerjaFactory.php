<?php

namespace Database\Factories;

use App\Models\PersonalLetterInstruksiKerja;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PersonalLetterInstruksiKerjaFactory extends Factory
{
    protected $model = PersonalLetterInstruksiKerja::class;

    public function definition(): array
    {
        $logos    = ['klinik', 'lab', 'pt'];
        $bulanIdx = $this->faker->numberBetween(1, 12);
        $tahunIdx = $this->faker->numberBetween(2023, 2026);

        return [
            'user_id'      => User::inRandomOrder()->value('id'),

            // Header
            'logo_kiri'    => $this->faker->randomElement($logos),
            'logo_kanan'   => $this->faker->randomElement($logos),
            'kop_type'     => $this->faker->randomElement($logos),
            'judul_ik'     => $this->faker->randomElement([
                'Pemeriksaan Darah Lengkap',
                'Pemeriksaan Gula Darah',
                'Pemeriksaan Urinalisis',
                'Pemeriksaan Kimia Klinik',
                'Pemeriksaan Mikrobiologi',
                'Kalibrasi Alat Spektrofotometer',
                'Penanganan Sampel Rujukan',
                'Pengoperasian Alat Hematology Analyzer',
            ]),
            'no_dokumen'      => 'IK/' . $this->faker->unique()->numberBetween(1, 999) . '/' . $this->faker->randomElement(['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII']) . '/' . $tahunIdx,
            'no_revisi'       => $this->faker->randomElement(['00', '01', '02']),
            'tanggal_terbit'  => $this->faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'halaman'         => '1/' . $this->faker->numberBetween(1, 3),

            // Ditetapkan Oleh
            'jabatan_menetapkan' => 'Kepala Laboratorium Utama Trisensa',
            'nama_menetapkan'    => 'Dr. dr. ' . $this->faker->name() . ', M. Kes',
            'nip_menetapkan'     => (string) $this->faker->numberBetween(100000000, 999999999),

            // Contents
            'content_1'   => $this->faker->paragraph(2),
            'content_2'   => $this->faker->paragraph(2),
            'content_3'   => $this->faker->paragraph(2),
            'content_4'   => $this->faker->sentence(8),
            'content_5_1' => $this->faker->paragraph(2),

            'tabel_5_2_3_4' => [
                [
                    'metode' => $this->faker->randomElement(['Spektrofotometri', 'Elektrokimia', 'Imunokromatografi', 'Mikroskopis']),
                    'sampel' => $this->faker->randomElement(['Serum', 'Plasma', 'Darah Lengkap', 'Urine']),
                    'reagen' => $this->faker->randomElement(['Reagen A', 'Reagen B', 'Reagen C']),
                ],
            ],
            'tabel_5_5_6' => [
                [
                    'bahan_kontrol' => $this->faker->randomElement(['Kontrol Normal', 'Kontrol Patologis']),
                    'kalibrator'    => $this->faker->randomElement(['Kalibrator Standar', 'Kalibrator Multi-Level']),
                ],
            ],

            'content_5_7'  => $this->faker->paragraph(3),
            'content_5_8'  => $this->faker->sentence(10),
            'content_5_9'  => $this->faker->sentence(10),
            'content_5_10' => $this->faker->paragraph(2),
            'content_5_11' => $this->faker->paragraph(2),

            'content_6' => $this->faker->paragraph(2),
            'content_7' => $this->faker->randomElement(['Unit Laboratorium', 'Unit Rawat Jalan', 'Unit Rawat Inap']),
            'content_8' => $this->faker->randomElement(['SOP Pengambilan Sampel', 'SOP Pelaporan Hasil']),
            'content_9' => $this->faker->randomElement(['Buku Pedoman Praktik Laboratorium Kesehatan', 'Permenkes No. 43 Tahun 2013']),

            'rekaman_historis' => [
                [
                    'no'              => '1',
                    'yang_diubah'     => $this->faker->randomElement(['Prosedur kerja', 'Metode pemeriksaan', 'Reagen']),
                    'isi_perubahan'   => $this->faker->sentence(8),
                    'tanggal_berlaku' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
                ],
            ],

            // Persetujuan
            'dibuat_jabatan'    => 'Analis Laboratorium',
            'dibuat_nama'       => $this->faker->name(),
            'dibuat_tanggal'    => $this->faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'direview_jabatan'  => 'Kepala Laboratorium',
            'direview_nama'     => $this->faker->name(),
            'direview_tanggal'  => $this->faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),

            // Meta
            'nomor'           => 'IK/' . $this->faker->numberBetween(1, 999) . '/' . $tahunIdx,
            'letter_date'     => $this->faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'generated_file'  => null,
        ];
    }
}