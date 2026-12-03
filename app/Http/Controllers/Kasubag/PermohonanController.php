<?php

namespace App\Http\Controllers\Kasubag;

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
        $status = $request->query('status', Permohonan::STATUS_MENUNGGU_PARAF);
        $status = is_string($status) ? $status : null;

        $permohonan = Permohonan::with(['layanan', 'user'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $jumlahMenunggu = Permohonan::where('status', Permohonan::STATUS_MENUNGGU_PARAF)->count();
        $jumlahDiparaf = Permohonan::where('status', Permohonan::STATUS_DIPARAF)->count();
        $jumlahSelesai = Permohonan::where('status', Permohonan::STATUS_SELESAI)->count();

        return view('kasubag.permohonan.index', [
            'permohonan' => $permohonan,
            'status' => $status,
            'jumlahMenunggu' => $jumlahMenunggu,
            'jumlahDiparaf' => $jumlahDiparaf,
            'jumlahSelesai' => $jumlahSelesai,
        ]);
    }

    public function show(Permohonan $permohonan)
    {
        $permohonan->load(['layanan', 'berkas', 'riwayat.user', 'diparafOleh', 'user']);

        return view('kasubag.permohonan.show', [
            'permohonan' => $permohonan,
        ]);
    }

    public function setujui(Request $request, Permohonan $permohonan)
    {
        abort_unless($permohonan->status === Permohonan::STATUS_MENUNGGU_PARAF, 403, 'Surat ini tidak menunggu persetujuan.');

        $data = $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($permohonan, $data) {
            $statusLama = $permohonan->status;

            $permohonan->update([
                'status' => Permohonan::STATUS_DIPARAF,
                'diparaf_oleh' => auth()->id(),
                'diparaf_at' => now(),
            ]);

            $this->service->catat(
                $permohonan,
                auth()->user(),
                $statusLama,
                Permohonan::STATUS_DIPARAF,
                'disetujui',
                $data['catatan'] ?? null,
            );
        });

        return redirect()
            ->route('kasubag.permohonan.show', $permohonan)
            ->with('success', 'Surat disetujui dan diparaf.');
    }

    public function kembalikan(Request $request, Permohonan $permohonan)
    {
        abort_unless($permohonan->status === Permohonan::STATUS_MENUNGGU_PARAF, 403, 'Surat ini tidak menunggu persetujuan.');

        $data = $request->validate([
            'catatan' => ['required', 'string', 'max:1000'],
        ], [
            'catatan.required' => 'Catatan revisi wajib diisi.',
        ]);

        DB::transaction(function () use ($permohonan, $data) {
            $statusLama = $permohonan->status;

            $permohonan->update(['status' => Permohonan::STATUS_REVISI]);

            $this->service->catat(
                $permohonan,
                auth()->user(),
                $statusLama,
                Permohonan::STATUS_REVISI,
                'dikembalikan_untuk_revisi',
                $data['catatan'],
            );
        });

        return redirect()
            ->route('kasubag.permohonan.show', $permohonan)
            ->with('success', 'Surat dikembalikan ke petugas untuk direvisi.');
    }
}
