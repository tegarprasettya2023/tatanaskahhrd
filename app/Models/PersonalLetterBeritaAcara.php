<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalLetterBeritaAcara extends Model
{
    use HasFactory;

    protected $table = 'personal_letters_berita_acara';

    protected $fillable = [
        'user_id',
        'kop_type',
        'nomor',
        'tanggal_acara',
        'nama_pihak_pertama',
        'pihak_pertama_user_id',
        'nip_pihak_pertama',
        'jabatan_pihak_pertama',
        'ttd_pihak_pertama',
        'pihak_kedua',
        'pihak_kedua_user_id',
        'nik_pihak_kedua',
        'ttd_pihak_kedua',
        'telah_melaksanakan',
        'kegiatan',
        'dibuat_berdasarkan',
        'tempat_ttd',
        'tanggal_ttd',
        'nama_mengetahui',
        'jabatan_mengetahui',
        'nik_mengetahui',
        'ttd_mengetahui',
        'generated_file',
        'notifikasi_terkirim',
    ];

    protected $casts = [
        'tanggal_acara' => 'date',
        'tanggal_ttd' => 'date',
        'kegiatan' => 'array',
        'notifikasi_terkirim' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function pihakPertamaUser()
    {
        return $this->belongsTo(\App\Models\User::class, 'pihak_pertama_user_id');
    }

    public function pihakKeduaUser()
    {
        return $this->belongsTo(\App\Models\User::class, 'pihak_kedua_user_id');
    }

    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('nomor', 'like', "%{$term}%")
              ->orWhere('nama_pihak_pertama', 'like', "%{$term}%")
              ->orWhere('pihak_kedua', 'like', "%{$term}%");
        });
    }
}