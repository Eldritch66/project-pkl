@extends('layouts.app')

@section('title', 'Periksa Surat — SIMARDI')

@section('content')
    <a href="{{ route('kasubag.permohonan.index') }}" class="back-link">&larr; Kembali ke Daftar Persetujuan</a>

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="m-0">Periksa Surat</h2>
            <p class="mb-0 mt-1 text-sm text-slate-500">
                Kode tiket <strong>{{ $permohonan->kode_tiket }}</strong> &middot; {{ $permohonan->layanan->nama }}
            </p>
        </div>
        <span class="inline-block rounded-full px-3 py-1 text-sm font-semibold {{ $permohonan->statusClass() }}">
            {{ $permohonan->statusLabel() }}
        </span>
    </div>

    @if ($permohonan->status === \App\Models\Permohonan::STATUS_MENUNGGU_PARAF)
        <div class="card mb-4">
            <h2 class="mb-1 mt-0">Persetujuan Surat</h2>
            <p class="mb-4 mt-1 text-sm text-slate-500">
                Periksa draft surat terlebih dahulu. Setujui untuk memparaf, atau kembalikan ke petugas dengan catatan revisi.
            </p>

            <div class="mb-5 flex flex-wrap gap-2">
                <a href="{{ route('permohonan.surat', $permohonan) }}" class="btn-secondary" target="_blank">
                    Lihat / Cetak Draft Surat
                </a>
            </div>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <form method="POST" action="{{ route('kasubag.permohonan.setujui', $permohonan) }}"
                    class="rounded-lg border border-emerald-200 bg-emerald-50/50 p-4">
                    @csrf

                    <h3 class="mb-2 mt-0 text-base font-semibold text-emerald-700">Setujui &amp; Paraf</h3>

                    <div class="form-group">
                        <label for="catatan_setuju">Catatan (opsional)</label>
                        <textarea id="catatan_setuju" name="catatan" rows="3" maxlength="1000"
                            placeholder="Catatan persetujuan (opsional).">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Setujui &amp; Paraf</button>
                    </div>
                </form>

                <form method="POST" action="{{ route('kasubag.permohonan.kembalikan', $permohonan) }}"
                    class="rounded-lg border border-red-200 bg-red-50/50 p-4">
                    @csrf

                    <h3 class="mb-2 mt-0 text-base font-semibold text-red-700">Kembalikan untuk Revisi</h3>

                    <div class="form-group">
                        <label for="catatan_revisi">Catatan Revisi</label>
                        <textarea id="catatan_revisi" name="catatan" rows="3" maxlength="1000"
                            placeholder="Jelaskan bagian yang perlu diperbaiki." required>{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-danger">Kembalikan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($permohonan->status === \App\Models\Permohonan::STATUS_DIPARAF)
        <div class="alert-success">
            Surat sudah disetujui dan diparaf. Menunggu petugas menyelesaikan proses.
        </div>
    @endif

    @if ($permohonan->status === \App\Models\Permohonan::STATUS_REVISI)
        <div class="alert-error">
            Surat sedang direvisi oleh petugas.
        </div>
    @endif

    @if ($permohonan->status === \App\Models\Permohonan::STATUS_SELESAI)
        <div class="alert-success">
            Permohonan telah selesai.
        </div>
    @endif

    @include('permohonan._ringkasan')
@endsection
