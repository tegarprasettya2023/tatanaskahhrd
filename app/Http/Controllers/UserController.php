<?php

namespace App\Http\Controllers;

use App\Enums\Config as ConfigEnum;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Config;
use App\Models\DepartmentTemplateAccess;
use App\Models\Karyawan;
use App\Models\User;
use App\Services\KaryawanImportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $data = User::renderManagement(
            $request->search,
            $request->departemen,
            $request->role_filter,
            $request->sort_by,
            $request->sort_dir,
            $request->per_page
        );

        // Daftar departemen unik (dari users + karyawan) buat dropdown filter & form
        $departemenList = User::query()
            ->whereNotNull('departemen')
            ->distinct()
            ->pluck('departemen')
            ->merge(
                Karyawan::query()->whereNotNull('departemen')->distinct()->pluck('departemen')
            )
            ->unique()
            ->sort()
            ->values();

        // Data untuk matrix akses template per departemen
        $templateKeys = config('template_access');
        $accessMatrix = DepartmentTemplateAccess::all()
            ->groupBy('departemen')
            ->map(fn ($items) => $items->pluck('template_key')->toArray());

        return view('pages.user', [
            'data' => $data,
            'search' => $request->search,
            'departemenFilter' => $request->departemen,
            'roleFilter' => $request->role_filter,
            'departemenList' => $departemenList,
            'templateKeys' => $templateKeys,
            'accessMatrix' => $accessMatrix,
        ]);
    }

    /**
     * AJAX: cari karyawan berdasarkan nama untuk fitur autocomplete
     * saat admin menambah user baru.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function searchKaryawan(Request $request): JsonResponse
    {
        $q = trim((string) $request->get('q', ''));

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $results = Karyawan::query()
            ->search($q)
            ->limit(10)
            ->get(['id', 'nip', 'nama_lengkap', 'jabatan', 'departemen', 'nama_panggilan', 'email', 'user_id']);

        return response()->json($results);
    }

    /**
     * AJAX: cari akun User aktif untuk dipilih sebagai pihak dalam surat
     * (Pihak Pertama/Pihak Kedua di Berita Acara, dan surat lain ke depannya).
     * Berbeda dari searchKaryawan yang mencari dari tabel master karyawan.
     *
     * @param Request $request
     * @return JsonResponse
     */
   public function searchUsers(Request $request): JsonResponse
{
    $q = trim((string) $request->get('q', ''));

    if (strlen($q) < 2) {
        return response()->json([]);
    }

    $results = User::query()
        ->where('is_active', true)
        ->where(function ($query) use ($q) {
            $query->where('name', 'LIKE', '%' . $q . '%')
                ->orWhere('nik', 'LIKE', '%' . $q . '%')
                ->orWhere('email', 'LIKE', '%' . $q . '%');
        })
        ->limit(10)
        ->get(['id', 'nik', 'name', 'jabatan', 'departemen', 'email']);

    return response()->json($results);
}
    /**
     * AJAX: ambil tanda tangan tersimpan milik seorang user,
     * dipakai supaya user tidak perlu tanda tangan ulang di surat baru.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getSavedSignature(Request $request): JsonResponse
    {
        $user = User::find($request->get('user_id'));

        return response()->json([
            'ttd' => $user?->ttd_tersimpan,
        ]);
    }

    /**
     * Upload & proses file excel untuk generate akun user otomatis
     * (versi web, tanpa perlu buka terminal).
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function importExcel(Request $request, KaryawanImportService $service): RedirectResponse
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls'],
            'sheet_name' => ['nullable', 'string'],
        ]);

        try {
            $path = $request->file('file_excel')->getRealPath();

            $result = $service->import(
                path: $path,
                sheetName: $request->sheet_name ?: 'Daftar Karyawan',
                createUsers: true,
            );

            $message = "Import selesai. Berhasil: {$result['success']}, Dilewati: {$result['skipped']}, Akun baru dibuat: {$result['users_created']}.";

            if (!empty($result['errors'])) {
                $message .= ' Ada ' . count($result['errors']) . ' catatan/error, cek detail di server log jika perlu.';
            }

            return back()->with('success', $message);
        } catch (\Throwable $exception) {
            return back()->with('error', 'Import gagal: ' . $exception->getMessage());
        }
    }

    /**
     * Simpan pengaturan akses template per departemen.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function updateTemplateAccess(Request $request): RedirectResponse
    {
        $request->validate([
            'departemen' => ['required', 'string'],
            'template_keys' => ['nullable', 'array'],
        ]);

        $departemen = $request->departemen;
        $selected = $request->template_keys ?? [];

        DepartmentTemplateAccess::where('departemen', $departemen)->delete();

        foreach ($selected as $key) {
            DepartmentTemplateAccess::create([
                'departemen' => $departemen,
                'template_key' => $key,
            ]);
        }

        return back()->with('success', "Akses template untuk departemen {$departemen} berhasil diperbarui.");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreUserRequest $request
     * @return RedirectResponse
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        try {
            $newUser = $request->validated();
            $newUser['password'] = Hash::make(Config::getValueByCode(ConfigEnum::DEFAULT_PASSWORD));
            User::create($newUser);
            return back()->with('success', __('menu.general.success'));
        } catch (\Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateUserRequest $request
     * @param User $user
     * @return RedirectResponse
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        try {
            $newUser = $request->validated();
            $newUser['is_active'] = isset($newUser['is_active']);
            if ($request->reset_password)
                $newUser['password'] = Hash::make(Config::getValueByCode(ConfigEnum::DEFAULT_PASSWORD));
            $user->update($newUser);
            return back()->with('success', __('menu.general.success'));
        } catch (\Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param User $user
     * @return RedirectResponse
     * @throws \Exception
     */
    public function destroy(User $user): RedirectResponse
    {
        try {
            $user->delete();
            return back()->with('success', __('menu.general.success'));
        } catch (\Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }
}