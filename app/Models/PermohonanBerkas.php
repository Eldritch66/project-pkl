<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermohonanBerkas extends Model
{
    protected $table = 'permohonan_berkas';

    protected $fillable = [
        'permohonan_id',
        'jenis',
        'nama_file',
        'path_file',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }

    public function jenisLabel(): string
    {
        return match ($this->jenis) {
            'surat_permohonan' => 'Surat Permohonan',
            'ktp' => 'KTP',
            'pendukung' => 'Berkas Pendukung',
            default => ucfirst($this->jenis),
        };
    }
}
