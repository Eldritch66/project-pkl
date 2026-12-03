<?php

namespace App\Services;

use App\Models\Layanan;
use App\Models\Permohonan;
use App\Models\PermohonanRiwayat;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PermohonanService
{
    /**
     * Buat kode tiket berurutan, misal SK-2026-0001.
     * Harus dipanggil di dalam transaksi database.
     */
    public function buatKodeTiket(Layanan $layanan): string
    {
        $prefix = $layanan->kode.'-'.now()->format('Y').'-';

        $terakhir = Permohonan::where('kode_tiket', 'like', $prefix.'%')
            ->lockForUpdate()
            ->orderByDesc('kode_tiket')
            ->value('kode_tiket');

        $urut = $terakhir ? ((int) substr($terakhir, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Simpan berkas permohonan. Berkas lama dengan jenis yang sama akan diganti.
     *
     * @param  array<string, UploadedFile|null>  $berkas
     */
    public function simpanBerkas(Permohonan $permohonan, array $berkas): void
    {
        foreach ($berkas as $jenis => $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $lama = $permohonan->berkas()->where('jenis', $jenis)->first();

            if ($lama) {
                Storage::disk('local')->delete($lama->path_file);
                $lama->delete();
            }

            $permohonan->berkas()->create([
                'jenis' => $jenis,
                'nama_file' => $file->getClientOriginalName(),
                'path_file' => $file->store('permohonan/'.$permohonan->id, 'local'),
            ]);
        }
    }

    /**
     * Catat satu perpindahan status ke riwayat/audit trail.
     */
    public function catat(
        Permohonan $permohonan,
        ?User $user,
        ?string $dariStatus,
        string $keStatus,
        string $aksi,
        ?string $catatan = null,
    ): void {
        PermohonanRiwayat::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => $user?->id,
            'dari_status' => $dariStatus,
            'ke_status' => $keStatus,
            'aksi' => $aksi,
            'catatan' => $catatan,
        ]);
    }
}
