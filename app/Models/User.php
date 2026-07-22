<?php

namespace App\Models;

use App\Enums\Config as ConfigEnum;
use App\Enums\Role;
use App\Models\Config;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'nik',
        'name',
        'nama_panggilan',
        'jabatan',
        'departemen',
        'email',
        'phone',
        'password',
        'role',
        'is_active',
        'profile_picture',
        'ttd_tersimpan'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Accessor untuk default avatar
     */
    public function getProfilePictureAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }

        return "https://ui-avatars.com/api/?name=" . urlencode($this->name) .
            "&color=fff&background=696cff&size=120&bold=true";
    }

    /**
     * Relasi ke data master karyawan (kalau akun ini dibuat dari import excel)
     */
    public function karyawan()
    {
        return $this->hasOne(Karyawan::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRole($query, Role $role)
    {
        return $query->where('role', $role->status());
    }
public function scopeSearch($query, $search)
{
    return $query->when($search, function ($query, $find) {
        return $query
            ->where('name', 'LIKE', '%' . $find . '%')
            ->orWhere('phone', 'LIKE', '%' . $find . '%')
            ->orWhere('email', 'LIKE', '%' . $find . '%')
            ->orWhere('nik', 'LIKE', '%' . $find . '%');   // ganti nip → nik
    });
}

    /**
     * Filter tambahan by departemen, dipakai di halaman User Management.
     * Tidak mengubah scopeRender lama, hanya menambah scope baru yang opsional.
     */
    public function scopeDepartemen($query, $departemen)
    {
        return $query->when($departemen, function ($query, $dep) {
            return $query->where('departemen', $dep);
        });
    }

    public function scopeRoleFilter($query, $role)
    {
        return $query->when($role, function ($query, $r) {
            return $query->where('role', $r);
        });
    }

    public function scopeRender($query, $search)
    {
        return $query
            ->search($search)
            ->whereIn('role', [
                Role::STAFF->status(),
                Role::STAFF_PENGAWAS->status(),
            ])
            ->paginate(Config::getValueByCode(ConfigEnum::PAGE_SIZE))
            ->appends([
                'search' => $search,
            ]);
    }

    /**
     * Versi render baru dengan filter departemen & role tambahan,
     * dipakai khusus halaman User Management yang baru.
     * (scopeRender lama TIDAK diubah supaya fitur lain yang sudah
     * memakainya tidak terpengaruh)
     */
    public function scopeRenderManagement($query, $search, $departemen = null, $roleFilter = null, $sortBy = null, $sortDir = null, $perPage = null)
    {
        $allowedSorts = ['name', 'nik', 'jabatan', 'departemen', 'email', 'role', 'is_active'];
        $sortBy = in_array($sortBy, $allowedSorts) ? $sortBy : 'name';
        $sortDir = $sortDir === 'desc' ? 'desc' : 'asc';

        $allowedPerPage = [5, 10, 25, 50];
        $perPage = in_array((int) $perPage, $allowedPerPage) ? (int) $perPage : Config::getValueByCode(ConfigEnum::PAGE_SIZE);

        return $query
            ->search($search)
            ->departemen($departemen)
            ->when($roleFilter, function ($query, $r) {
                return $query->where('role', $r);
            })
            ->orderBy($sortBy, $sortDir)
            ->paginate($perPage)
            ->appends([
                'search' => $search,
                'departemen' => $departemen,
                'role_filter' => $roleFilter,
                'sort_by' => $sortBy,
                'sort_dir' => $sortDir,
                'per_page' => $perPage,
            ]);
    }
}