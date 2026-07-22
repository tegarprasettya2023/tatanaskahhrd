<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawan';

    protected $fillable = [
        'nip',
        'nama_lengkap',
        'jabatan',
        'departemen',
        'role_user',
        'nama_panggilan',
        'email',
        'status',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeSearch($query, $search)
    {
        return $query->when($search, function ($query, $find) {
            return $query->where('nama_lengkap', 'LIKE', '%' . $find . '%');
        });
    }

    public function scopeBelumPunyaAkun($query)
    {
        return $query->whereNull('user_id');
    }
}