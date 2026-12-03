<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermohonanRiwayat extends Model
{
    protected $table = 'permohonan_riwayat';

    protected $fillable = [
        'permohonan_id',
        'user_id',
        'dari_status',
        'ke_status',
        'aksi',
        'catatan',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function aksiLabel(): string
    {
        return match ($this->aksi) {
            'diajukan' => 'Permohonan diajukan',
            'berkas_lengkap' => 'Berkas dinyatakan lengkap',
            'berkas_dikembalikan' => 'Berkas dikembalikan ke pemohon',
            'draft_disimpan' => 'Draft surat disimpan',
            'dikirim_ke_kasubag' => 'Dikirim ke Kasubag untuk diparaf',
            'disetujui' => 'Disetujui dan diparaf',
            'dikembalikan_untuk_revisi' => 'Dikembalikan untuk revisi',
            'diselesaikan' => 'Permohonan diselesaikan',
            'dikirim_ulang' => 'Dikirim ulang oleh pemohon',
            default => ucfirst(str_replace('_', ' ', $this->aksi)),
        };
    }
}
