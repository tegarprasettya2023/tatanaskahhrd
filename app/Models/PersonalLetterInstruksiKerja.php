<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class PersonalLetterInstruksiKerja extends Model
{
    use HasFactory;

    protected $table = 'personal_letter_iks';

    protected $fillable = [
        'user_id',
        'logo_kiri',
        'logo_kanan',
        'kop_type',
        'judul_ik',
        'no_dokumen',
        'no_revisi',
        'tanggal_terbit',
        'halaman',
        'jabatan_menetapkan',
        'nama_menetapkan',
        'nip_menetapkan',

        // Labels
        'label_1', 'label_2', 'label_3', 'label_4',
        'label_5',
        'label_5_1', 'label_5_2', 'label_5_3', 'label_5_4',
        'label_5_5', 'label_5_6', 'label_5_7', 'label_5_8',
        'label_5_9', 'label_5_10', 'label_5_11',
        'label_6', 'label_7', 'label_8', 'label_9', 'label_10',

        // Contents
        'content_1', 'content_2', 'content_3', 'content_4',
        'content_5_1',
        'content_5_7', 'content_5_8', 'content_5_9', 'content_5_10', 'content_5_11',
        'content_6', 'content_7', 'content_8', 'content_9',

        // JSON tables
        'tabel_5_2_3_4',  // metode, sampel, reagen
        'tabel_5_5_6',    // bahan kontrol, kalibrator
        'rekaman_historis',

        // Persetujuan
        'dibuat_jabatan', 'dibuat_nama', 'dibuat_tanggal',
        'direview_jabatan', 'direview_nama', 'direview_tanggal',

        // Meta
        'nomor',
        'letter_date',
        'generated_file',
    ];

    protected $casts = [
        'tanggal_terbit'  => 'date',
        'dibuat_tanggal'  => 'date',
        'direview_tanggal' => 'date',
        'tabel_5_2_3_4'   => 'array',
        'tabel_5_5_6'     => 'array',
        'rekaman_historis' => 'array',
    ];

    // ─── Relationships ─────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─── Accessors ─────────────────────────────────────────────────────────────

    public function getFormattedTanggalTerbitAttribute(): string
    {
        return $this->tanggal_terbit
            ? $this->tanggal_terbit->format('d/m/Y')
            : '-';
    }

    // ─── Scopes ────────────────────────────────────────────────────────────────

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('judul_ik', 'like', "%{$keyword}%")
              ->orWhere('no_dokumen', 'like', "%{$keyword}%");
        });
    }
}