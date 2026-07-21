<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalLetterProposalMarketing extends Model
{
    use HasFactory;

    protected $table = 'personal_letter_proposal_marketings';

    protected $fillable = [
        'user_id',
        'kop_type',

        // Header surat
        'tempat_tanggal',
        'tanggal',
        'nomor',
        'perihal',

        // Tujuan
        'nama_tujuan',
        'alamat_tujuan',
        'kota_tujuan',

        // Isi
        'isi_surat',
        'penutup',

        // PIC Marketing
        'nama_pic',
        'pic_hp',
        'pic_email',
        'jabatan_pic',

        // TTD Digital (base64 dari signature pad)
        'ttd_pic',
        'ttd_spv',

        // Supervisor
        'nama_spv',
        'jabatan_spv',

        // Lampiran
        'judul_lampiran_definisi',
        'lampiran_definisi',   // JSON array [{jenis, definisi, fungsi}]
        'judul_lampiran_paket',
        'lampiran_paket',      // JSON array [{nama_paket, rate_info, harga, items[]}]
        'lampiran_tambahan',   // JSON array [{judul, isi}]

        // Meta
        'letter_date',
        'generated_file',
    ];

    protected $casts = [
        'tanggal'            => 'date',
        'lampiran_definisi'  => 'array',
        'lampiran_paket'     => 'array',
        'lampiran_tambahan'  => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedTanggalAttribute(): string
    {
        return $this->tanggal ? $this->tanggal->translatedFormat('d F Y') : '-';
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('nomor', 'like', "%{$keyword}%")
              ->orWhere('perihal', 'like', "%{$keyword}%")
              ->orWhere('nama_tujuan', 'like', "%{$keyword}%")
              ->orWhere('nama_pic', 'like', "%{$keyword}%");
        });
    }
}