<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Permohonan;
use App\Models\PermohonanBerkas;
use App\Services\PermohonanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PermohonanController extends Controller
{
    public function __construct(private PermohonanService $service)
    {
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->isPetugas()) {
            return redirect()->route('petugas.permohonan.index');
        }

        if ($user->isKasubag()) {
            return redirect()->route('kasubag.permohonan.index');
        }

        $permohonan = Permohonan::with('layanan')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('permohonan.index', [
            'permohonan' => $permohonan,
        ]);
    }

    public function create()
    {
        $layanan = Layanan::where('aktif', true)->orderBy('nama')->get();

        return view('permohonan.create', [
            'layanan' => $layanan,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturanValidasi(), $this->pesanValidasi());
        $layanan = Layanan::findOrFail($data['layanan_id']);

        $permohonan = DB::transaction(function () use ($data, $layanan, $request) {
            $permohonan = Permohonan::create([
                'kode_tiket' => $this->service->buatKodeTiket($layanan),
                'layanan_id' => $layanan->id,
                'user_id' => auth()->id(),
                'status' => Permohonan::STATUS_DIAJUKAN,
                'nama_pemohon' => $data['nama_pemohon'],
                'instansi' => $data['instansi'] ?? null,
                'keperluan' => $data['keperluan'],
                'tanggal_kegiatan' => $data['tanggal_kegiatan'] ?? null,
                'kontak' => $data['kontak'],
                'catatan_pemohon' => $data['catatan_pemohon'] ?? null,
            ]);

            $this->service->simpanBerkas($permohonan, [
                'surat_permohonan' => $request->file('berkas_surat_permohonan'),
                'ktp' => $request->file('berkas_ktp'),
                'pendukung' => $request->file('berkas_pendukung'),
            ]);

            $this->service->catat(
                $permohonan,
                auth()->user(),
                null,
                Permohonan::STATUS_DIAJUKAN,
                'diajukan',
            );

            return $permohonan;
        });

        return redirect()
            ->route('permohonan.show', $permohonan)
            ->with('success', 'Permohonan berhasil dikirim dengan kode tiket '.$permohonan->kode_tiket.'.');
    }

    public function show(Permohonan $permohonan)
    {
        $this->authorizeAkses($permohonan);

        $permohonan->load(['layanan', 'berkas', 'riwayat.user', 'diparafOleh']);

        return view('permohonan.show', [
            'permohonan' => $permohonan,
        ]);
    }

    public function edit(Permohonan $permohonan)
    {
        $this->authorizePemilik($permohonan);

        abort_unless($permohonan->bisaDiperbaikiPemohon(), 403, 'Permohonan ini tidak dapat diperbaiki.');

        $permohonan->load('berkas');

        return view('permohonan.edit', [
            'permohonan' => $permohonan,
            'layanan' => Layanan::where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Permohonan $permohonan)
    {
        $this->authorizePemilik($permohonan);

        abort_unless($permohonan->bisaDiperbaikiPemohon(), 403, 'Permohonan ini tidak dapat diperbaiki.');

        $data = $request->validate($this->aturanValidasi(true), $this->pesanValidasi());

        DB::transaction(function () use ($permohonan, $data, $request) {
            $statusLama = $permohonan->status;

            $permohonan->update([
                'nama_pemohon' => $data['nama_pemohon'],
                'instansi' => $data['instansi'] ?? null,
                'keperluan' => $data['keperluan'],
                'tanggal_kegiatan' => $data['tanggal_kegiatan'] ?? null,
                'kontak' => $data['kontak'],
                'catatan_pemohon' => $data['catatan_pemohon'] ?? null,
                'status' => Permohonan::STATUS_DIAJUKAN,
            ]);

            $this->service->simpanBerkas($permohonan, [
                'surat_permohonan' => $request->file('berkas_surat_permohonan'),
                'ktp' => $request->file('berkas_ktp'),
                'pendukung' => $request->file('berkas_pendukung'),
            ]);

            $this->service->catat(
                $permohonan,
                auth()->user(),
                $statusLama,
                Permohonan::STATUS_DIAJUKAN,
                'dikirim_ulang',
                'Pemohon memperbaiki berkas dan mengirim ulang permohonan.',
            );
        });

        return redirect()
            ->route('permohonan.show', $permohonan)
            ->with('success', 'Permohonan berhasil dikirim ulang.');
    }

    public function surat(Permohonan $permohonan)
    {
        $this->authorizeAkses($permohonan);

        $user = auth()->user();
        $staf = $user->isPetugas() || $user->isKasubag();

        abort_unless($staf || $permohonan->bisaDicetak(), 403, 'Surat belum tersedia.');

        $permohonan->load(['layanan', 'diparafOleh']);

        return view('permohonan.surat', [
            'permohonan' => $permohonan,
        ]);
    }

    public function unduhBerkas(PermohonanBerkas $berkas)
    {
        $this->authorizeAkses($berkas->permohonan);

        if (! Storage::disk('local')->exists($berkas->path_file)) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        return Storage::disk('local')->download($berkas->path_file, $berkas->nama_file);
    }

    private function aturanValidasi(bool $isUpdate = false): array
    {
        $fileRule = $isUpdate
            ? ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048']
            : ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'];

        return [
            'layanan_id' => ['required', Rule::exists('layanan', 'id')],
            'nama_pemohon' => ['required', 'string', 'max:255'],
            'instansi' => ['nullable', 'string', 'max:255'],
            'keperluan' => ['required', 'string', 'max:255'],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'kontak' => ['required', 'string', 'max:50'],
            'catatan_pemohon' => ['nullable', 'string', 'max:1000'],
            'berkas_surat_permohonan' => $fileRule,
            'berkas_ktp' => $fileRule,
            'berkas_pendukung' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }

    private function pesanValidasi(): array
    {
        return [
            'layanan_id.required' => 'Pilih jenis layanan.',
            'nama_pemohon.required' => 'Nama pemohon wajib diisi.',
            'keperluan.required' => 'Keperluan wajib diisi.',
            'kontak.required' => 'Nomor kontak wajib diisi.',
            'berkas_surat_permohonan.required' => 'Surat permohonan wajib diunggah.',
            'berkas_surat_permohonan.mimes' => 'Surat permohonan harus PDF, JPG, JPEG, atau PNG.',
            'berkas_surat_permohonan.max' => 'Ukuran surat permohonan maksimal 2 MB.',
            'berkas_ktp.required' => 'KTP wajib diunggah.',
            'berkas_ktp.mimes' => 'KTP harus PDF, JPG, JPEG, atau PNG.',
            'berkas_ktp.max' => 'Ukuran KTP maksimal 2 MB.',
            'berkas_pendukung.mimes' => 'Berkas pendukung harus PDF, JPG, JPEG, atau PNG.',
            'berkas_pendukung.max' => 'Ukuran berkas pendukung maksimal 2 MB.',
        ];
    }

    private function authorizeAkses(Permohonan $permohonan): void
    {
        $user = auth()->user();

        abort_unless(
            $user->id === $permohonan->user_id || $user->isPetugas() || $user->isKasubag(),
            403,
        );
    }

    private function authorizePemilik(Permohonan $permohonan): void
    {
        abort_unless(auth()->id() === $permohonan->user_id, 403);
    }
}
