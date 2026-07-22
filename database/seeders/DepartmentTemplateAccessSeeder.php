<?php

namespace Database\Seeders;

use App\Models\DepartmentTemplateAccess;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentTemplateAccessSeeder extends Seeder
{
    /**
     * Default mapping berdasarkan departemen yang ada di excel kamu.
     * Ini cuma DEFAULT AWAL — admin bisa ubah kapan saja lewat halaman
     * User Management > tab Akses Template, tanpa perlu ubah kode lagi.
     */
    public function run(): void
    {
        // Template "umum" yang boleh diakses hampir semua departemen
        $templateUmum = [
            'surat_dinas',
            'surat_keterangan',
            'surat_undangan',
            'surat_panggilan',
            'memo',
            'pengumuman',
            'notulen',
            'beritaacara',
            'suratdisposisi',
        ];

        $mapping = [
            'Dokter' => $templateUmum,
            'Keperawatan' => $templateUmum,
            'Laboratorium' => array_merge($templateUmum, ['spo', 'ik']),
            'Radiologi' => array_merge($templateUmum, ['spo', 'ik']),
            'Pendaftaran' => $templateUmum,
            'Rekam Medis' => $templateUmum,
            'Keuangan' => $templateUmum,
            'Marketing' => array_merge($templateUmum, ['proposalmarketing', 'proposalmcu']),
            'SDM' => array_merge($templateUmum, ['surat_perintah', 'surat_keputusan']),
            'IT' => $templateUmum,
            'Logistik & Gudang' => $templateUmum,
            'Umum & Maintenance' => $templateUmum,
            'Farmasi' => $templateUmum,
            'Manajemen' => array_merge($templateUmum, [
                'perjanjian',
                'suratkuasa',
                'surat_perintah',
                'surat_keputusan',
                'spo',
                'ik',
                'proposalmarketing',
                'proposalmcu',
            ]),
        ];

        foreach ($mapping as $departemen => $templateKeys) {
            foreach ($templateKeys as $key) {
                DepartmentTemplateAccess::updateOrCreate([
                    'departemen' => $departemen,
                    'template_key' => $key,
                ]);
            }
        }
    }
}