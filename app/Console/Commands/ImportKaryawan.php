<?php

namespace App\Console\Commands;

use App\Services\KaryawanImportService;
use Illuminate\Console\Command;

class ImportKaryawan extends Command
{
    /**
     * php artisan import:karyawan "storage/app/Setting_User_Management_LIS_Glen.xlsx"
     * php artisan import:karyawan "storage/app/data.xlsx" --sheet="Daftar Karyawan" --no-create-users
     */
    protected $signature = 'import:karyawan
                            {file : Path menuju file excel}
                            {--sheet=Daftar Karyawan : Nama sheet yang dibaca}
                            {--no-create-users : Kalau diisi, hanya isi tabel karyawan tanpa bikin akun login}
                            {--start-row=2 : Baris pertama data (setelah header)}';

    protected $description = 'Import data karyawan dari file excel dan generate akun user otomatis';

    public function handle(KaryawanImportService $service)
    {
        $path = $this->argument('file');

        if (!file_exists($path)) {
            $this->error("File tidak ditemukan: {$path}");
            return self::FAILURE;
        }

        $this->info("Membaca file: {$path}");
        $this->info("Sheet: " . $this->option('sheet'));

        $result = $service->import(
            path: $path,
            sheetName: $this->option('sheet'),
            createUsers: !$this->option('no-create-users'),
            startRow: (int) $this->option('start-row'),
        );

        $this->newLine();
        $this->info('=== HASIL IMPORT ===');
        $this->line("Baris berhasil diproses : {$result['success']}");
        $this->line("Baris dilewati (kosong/invalid) : {$result['skipped']}");
        $this->line("Akun user baru dibuat : {$result['users_created']}");

        if (!empty($result['errors'])) {
            $this->newLine();
            $this->warn('Detail error/peringatan:');
            foreach ($result['errors'] as $err) {
                $this->line("  - {$err}");
            }
        }

        return self::SUCCESS;
    }
}