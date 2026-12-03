<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use App\Services\PermohonanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermohonanController extends Controller
{
    public function __construct(private PermohonanService $service)
    {
    }

    public function index(Request $request)
    {
        $status = $request->query('status');
        $status = is_string($status) ? $status : null;

        $permohonan = Permohonan::with(['layanan', 'user'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $hitung = Permohonan::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('petugas.permohonan.index', [
            'permohonan' => $permohonan,
            'hitung' => $hitung,
            'status' => $status,
        ]);
    }

    public function show(Permohonan $permohonan)
    {
        $permohonan->load(['layanan', 'berkas', 'riwayat.user', 'diparafOleh', 'user']);

        return view('petugas.permohonan.show', [
            'permohonan' => $permohonan,
        ]);
    }

    public function verifikasi(Request $request, Permohonan $permohonan)
    {
        abort_unless($permohonan->status === Permohonan::STATUS_DIAJUKAN, 403, 'Permohonan ini tidak sedang menunggu verifikasi.');

        $data = $request->validate([
            'aksi' => ['required', 'in:lengkap,kembalikan'],
            'catatan' => ['nullable', 'string', 'max:1000', 'required_if:aksi,kembalikan'],
        ], [
            'aksi.required' => 'Pilih tindakan verifikasi.',
            'catatan.required_if' => 'Catatan wajib diisi saat mengembalikan berkas.',
        ]);

        $statusBaru = $data['aksi'] === 'lengkap'
            ? Permohonan::STATUS_DIVERIFIKASI
            : Permohonan::STATUS_DIKEMBALIKAN;

        DB::transaction(function () use ($permohonan, $data, $statusBaru) {
            $statusLama = $permohonan->status;

            $permohonan->update([
                'status' => $statusBaru,
                'catatan_verifikasi' => $data['catatan'] ?? null,
            ]);

            $this->service->catat(
                $permohonan,
                auth()->user(),
                $statusLama,
                $statusBaru,
                $data['aksi'] === 'lengkap' ? 'berkas_lengkap' : 'berkas_dikembalikan',
                $data['catatan'] ?? null,
            );
        });

        $pesan = $data['aksi'] === 'lengkap'
            ? 'Berkas dinyatakan lengkap.'
            : 'Berkas dikembalikan ke pemohon untuk dilengkapi.';

        return redirect()
            ->route('petugas.permohonan.show', $permohonan)
            ->with('success', $pesan);
    }

    public function simpanDraft(Request $request, Permohonan $permohonan)
    {
        abort_unless(
            in_array($permohonan->status, [
                Permohonan::STATUS_DIVERIFIKASI,
                Permohonan::STATUS_REVISI,
                Permohonan::STATUS_DRAFT,
            ], true),
            403,
            'Draft surat belum dapat disimpan pada status ini.',
        );

        $data = $request->validate([
            'nomor_surat' => ['required', 'string', 'max:100'],
            'isi_surat' => ['required', 'string', 'max:5000'],
        ], [
            'nomor_surat.required' => 'Nomor surat wajib diisi.',
            'isi_surat.required' => 'Isi surat wajib diisi.',
        ]);

        DB::transaction(function () use ($permohonan, $data) {
            $statusLama = $permohonan->status;

            $permohonan->update([
                'nomor_surat' => $data['nomor_surat'],
                'isi_surat' => $data['isi_surat'],
                'status' => Permohonan::STATUS_DRAFT,
            ]);

            $this->service->catat(
                $permohonan,
                auth()->user(),
                $statusLama,
                Permohonan::STATUS_DRAFT,
                'draft_disimpan',
            );
        });

        return redirect()
            ->route('petugas.permohonan.show', $permohonan)
            ->with('success', 'Draft surat berhasil disimpan.');
    }

    public function kirimParaf(Permohonan $permohonan)
    {
        abort_unless($permohonan->status === Permohonan::STATUS_DRAFT, 403, 'Draft belum siap dikirim.');

        DB::transaction(function () use ($permohonan) {
            $statusLama = $permohonan->status;

            $permohonan->update(['status' => Permohonan::STATUS_MENUNGGU_PARAF]);

            $this->service->catat(
                $permohonan,
                auth()->user(),
                $statusLama,
                Permohonan::STATUS_MENUNGGU_PARAF,
                'dikirim_ke_kasubag',
            );
        });

        return redirect()
            ->route('petugas.permohonan.show', $permohonan)
            ->with('success', 'Draft surat dikirim ke Kasubag untuk diverifikasi dan diparaf.');
    }

    public function selesaikan(Permohonan $permohonan)
    {
        abort_unless($permohonan->status === Permohonan::STATUS_DIPARAF, 403, 'Surat belum diparaf.');

        DB::transaction(function () use ($permohonan) {
            $statusLama = $permohonan->status;

            $permohonan->update([
                'status' => Permohonan::STATUS_SELESAI,
                'selesai_at' => now(),
            ]);

            $this->service->catat(
                $permohonan,
                auth()->user(),
                $statusLama,
                Permohonan::STATUS_SELESAI,
                'diselesaikan',
                'Surat telah distempel dan siap diserahkan kepada pemohon.',
            );
        });

        return redirect()
            ->route('petugas.permohonan.show', $permohonan)
            ->with('success', 'Permohonan ditandai selesai.');
    }
}
