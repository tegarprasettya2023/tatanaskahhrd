<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

 public function rules(): array
{
    return [
        'nik' => ['nullable', 'string', 'max:50', 'unique:users,nik'],   // ganti nip → nik
        'name' => ['required', 'string', 'max:255'],
        'nama_panggilan' => ['nullable', 'string', 'max:100'],
        'jabatan' => ['nullable', 'string', 'max:255'],
        'departemen' => ['nullable', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'phone' => ['nullable', 'string', 'max:20'],
        'role' => ['required', 'in:admin,staff,staff_pengawas'],
    ];
}

public function messages(): array
{
    return [
        'email.unique' => 'Email ini sudah terdaftar sebagai akun user.',
        'nik.unique' => 'NIK ini sudah terdaftar sebagai akun user.',   // ganti key & pesan
        'role.in' => 'Role tidak valid.',
    ];
}
}