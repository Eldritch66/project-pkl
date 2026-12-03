@extends('layouts.app')

@section('title', 'Lacak Permohonan — SIMARDI')

@section('content')
    <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Beranda</a>

    <div class="mx-auto w-full max-w-[640px]">
        <div class="card">
            <h2 class="mb-1 mt-0">Lacak Permohonan</h2>
            <p class="mb-5 mt-1 text-sm text-slate-500">
                Masukkan kode tiket yang Anda terima saat mengajukan permohonan.
            </p>

            <form method="GET" action="{{ route('lacak') }}" class="flex flex-col gap-3 sm:flex-row">
                <input type="text" name="kode" value="{{ $kode }}" maxlength="30"
                    placeholder="Contoh: SK-2026-0001" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                <button type="submit" class="btn-primary whitespace-nowrap">Lacak</button>
            </form>
        </div>

        @if ($kode !== '' && ! $permohonan)
            <div class="alert-error mt-4">
                Kode tiket <strong>{{ $kode }}</strong> tidak ditemukan. Periksa kembali kode Anda.
            </div>
        @endif

        @if ($permohonan)
            <div class="card mt-4">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="m-0 text-xs font-semibold uppercase tracking-wide text-slate-500">Kode Tiket</p>
                        <p class="m-0 text-lg font-bold text-primary">{{ $permohonan->kode_tiket }}</p>
                    </div>
                    <span class="inline-block rounded-full px-3 py-1 text-sm font-semibold {{ $permohonan->statusClass() }}">
                        {{ $permohonan->statusLabel() }}
                    </span>
                </div>

                <dl class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Layanan</dt>
                        <dd class="m-0">{{ $permohonan->layanan->nama }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal Pengajuan</dt>
                        <dd class="m-0">{{ $permohonan->created_at->locale('id')->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nomor Surat</dt>
                        <dd class="m-0">{{ $permohonan->nomor_surat ?: 'Belum dibuat' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Terakhir Diperbarui</dt>
                        <dd class="m-0">{{ $permohonan->updated_at->locale('id')->translatedFormat('d F Y H:i') }}</dd>
                    </div>
                </dl>

                <h3 class="mb-3 mt-6 text-base font-semibold text-primary">Riwayat Proses</h3>

                <ol class="m-0 flex list-none flex-col gap-0 p-0">
                    @foreach ($permohonan->riwayat->sortBy('created_at') as $item)
                        <li class="relative border-l-2 border-slate-200 pb-5 pl-5 last:pb-0">
                            <span class="absolute -left-[7px] top-1 h-3 w-3 rounded-full bg-primary"></span>
                            <p class="m-0 text-sm font-semibold text-slate-900">{{ $item->aksiLabel() }}</p>
                            <p class="m-0 text-xs text-slate-500">
                                {{ $item->created_at->locale('id')->translatedFormat('d M Y H:i') }}
                            </p>
                            @if ($item->catatan)
                                <p class="mb-0 mt-1 whitespace-pre-line text-sm text-slate-600">{{ $item->catatan }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>

                <p class="mb-0 mt-4 text-xs text-slate-400">
                    Demi privasi, halaman ini tidak menampilkan data pribadi pemohon.
                </p>
            </div>
        @endif
    </div>
@endsection
