<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permohonan extends Model
{
    protected $table = 'permohonan';

    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DIKEMBALIKAN = 'dikembalikan';
    public const STATUS_DIVERIFIKASI = 'diverifikasi';
    public const STATUS_DRAFT = 'draft';
    public const STATUS_MENUNGGU_PARAF = 'menunggu_paraf';
    public const STATUS_REVISI = 'revisi';
    public const STATUS_DIPARAF = 'diparaf';
    public const STATUS_SELESAI = 'selesai';

    protected $fillable = [
        'kode_tiket',
        'layanan_id',
        'user_id',
        'status',
        'nama_pemohon',
        'instansi',
        'keperluan',
        'tanggal_kegiatan',
        'kontak',
        'catatan_pemohon',
        'nomor_surat',
        'isi_surat',
        'catatan_verifikasi',
        'diparaf_oleh',
        'diparaf_at',
        'selesai_at',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
        'diparaf_at' => 'datetime',
        'selesai_at' => 'datetime',
    ];

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function berkas(): HasMany
    {
        return $this->hasMany(PermohonanBerkas::class);
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(PermohonanRiwayat::class)->latest();
    }

    public function diparafOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diparaf_oleh');
    }

    public static function daftarStatus(): array
    {
        return [
            self::STATUS_DIAJUKAN => 'Diajukan',
            self::STATUS_DIKEMBALIKAN => 'Dikembalikan ke Pemohon',
            self::STATUS_DIVERIFIKASI => 'Berkas Diverifikasi',
            self::STATUS_DRAFT => 'Draft Surat',
            self::STATUS_MENUNGGU_PARAF => 'Menunggu Persetujuan',
            self::STATUS_REVISI => 'Revisi Draft',
            self::STATUS_DIPARAF => 'Disetujui / Diparaf',
            self::STATUS_SELESAI => 'Selesai',
        ];
    }

    public function statusLabel(): string
    {
        return self::daftarStatus()[$this->status] ?? ucfirst($this->status);
    }

    public function statusClass(): string
    {
        return match ($this->status) {
            self::STATUS_DIAJUKAN => 'bg-amber-100 text-amber-700',
            self::STATUS_DIVERIFIKASI => 'bg-sky-100 text-sky-700',
            self::STATUS_DRAFT => 'bg-indigo-100 text-indigo-700',
            self::STATUS_MENUNGGU_PARAF => 'bg-orange-100 text-orange-700',
            self::STATUS_REVISI, self::STATUS_DIKEMBALIKAN => 'bg-red-100 text-red-700',
            self::STATUS_DIPARAF, self::STATUS_SELESAI => 'bg-emerald-100 text-emerald-700',
            default => 'bg-slate-100 text-slate-600',
        };
    }

    public function bisaDiperbaikiPemohon(): bool
    {
        return $this->status === self::STATUS_DIKEMBALIKAN;
    }

    public function bisaDicetak(): bool
    {
        return in_array($this->status, [self::STATUS_DIPARAF, self::STATUS_SELESAI], true);
    }
}
