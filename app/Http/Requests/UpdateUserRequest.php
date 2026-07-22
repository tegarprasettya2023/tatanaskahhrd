<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

   public function rules(): array
{
    $userId = $this->route('user')?->id;

    return [
        'nik' => ['nullable', 'string', 'max:50', Rule::unique('users', 'nik')->ignore($userId)],   // ganti nip → nik
        'name' => ['required', 'string', 'max:255'],
        'nama_panggilan' => ['nullable', 'string', 'max:100'],
        'jabatan' => ['nullable', 'string', 'max:255'],
        'departemen' => ['nullable', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
        'phone' => ['nullable', 'string', 'max:20'],
        'role' => ['required', 'in:admin,staff,staff_pengawas'],
        'is_active' => ['nullable'],
        'reset_password' => ['nullable'],
    ];
}

public function messages(): array
{
    return [
        'email.unique' => 'Email ini sudah dipakai user lain.',
        'nik.unique' => 'NIK ini sudah dipakai user lain.',   // ganti key & pesan
        'role.in' => 'Role tidak valid.',
    ];
}
}