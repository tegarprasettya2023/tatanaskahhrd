<?php

namespace App\Services;

use App\Enums\Config as ConfigEnum;
use App\Models\Config;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;

class KaryawanImportService
{
    /**
     * @return array{success:int, skipped:int, users_created:int, errors:array}
     */
    public function import(string $path, string $sheetName = 'Daftar Karyawan', bool $createUsers = true, int $startRow = 2): array
    {
        $spreadsheet = IOFactory::load($path);

        if (!$spreadsheet->sheetNameExists($sheetName)) {
            return [
                'success' => 0,
                'skipped' => 0,
                'users_created' => 0,
                'errors' => ["Sheet '{$sheetName}' tidak ditemukan. Sheet yang tersedia: " . implode(', ', $spreadsheet->getSheetNames())],
            ];
        }

        $sheet = $spreadsheet->getSheetByName($sheetName);
        $highestRow = $sheet->getHighestRow();

        $success = 0;
        $skipped = 0;
        $usersCreated = 0;
        $errors = [];

        $defaultPassword = '1234';
        try {
            $defaultPassword = Config::getValueByCode(ConfigEnum::DEFAULT_PASSWORD) ?: $defaultPassword;
        } catch (\Throwable $e) {
            // Kalau config default_password belum ada di tabel configs, pakai fallback di atas
        }

        for ($row = $startRow; $row <= $highestRow; $row++) {
            $nip = trim((string) $sheet->getCell("B{$row}")->getValue());
            $namaLengkap = trim((string) $sheet->getCell("C{$row}")->getValue());
            $jabatan = trim((string) $sheet->getCell("D{$row}")->getValue());
            $departemen = trim((string) $sheet->getCell("E{$row}")->getValue());
            $roleUser = trim((string) $sheet->getCell("F{$row}")->getValue());
            $namaPanggilan = trim((string) $sheet->getCell("G{$row}")->getValue());
            $email = trim((string) $sheet->getCell("J{$row}")->getValue());
            $status = trim((string) $sheet->getCell("K{$row}")->getValue());

            if ($namaLengkap === '' || $email === '') {
                $skipped++;
                continue;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Baris {$row}: email tidak valid ({$email})";
                $skipped++;
                continue;
            }

            $nipValue = ($nip === '-' || $nip === '') ? null : $nip;
            $isActive = strtolower($status) === 'aktif';

            $karyawan = Karyawan::updateOrCreate(
                ['email' => $email],
                [
                    'nip' => $nipValue,
                    'nama_lengkap' => $namaLengkap,
                    'jabatan' => $jabatan ?: null,
                    'departemen' => $departemen ?: null,
                    'role_user' => $roleUser ?: null,
                    'nama_panggilan' => $namaPanggilan ?: null,
                    'status' => $isActive ? 'Aktif' : 'Tidak Aktif',
                ]
            );

            $success++;

            if ($createUsers) {
                $existingUser = User::where('email', $email)->first();

                if (!$existingUser) {
                    $user = User::create([
                        'nip' => $nipValue,
                        'name' => $namaLengkap,
                        'nama_panggilan' => $namaPanggilan ?: null,
                        'jabatan' => $jabatan ?: null,
                        'departemen' => $departemen ?: null,
                        'email' => $email,
                        'password' => Hash::make($defaultPassword),
                        'role' => 'staff',
                        'is_active' => $isActive,
                    ]);

                    $karyawan->user_id = $user->id;
                    $karyawan->save();
                    $usersCreated++;
                } else {
                    $karyawan->user_id = $existingUser->id;
                    $karyawan->save();
                }
            }
        }

        return [
            'success' => $success,
            'skipped' => $skipped,
            'users_created' => $usersCreated,
            'errors' => $errors,
        ];
    }
}