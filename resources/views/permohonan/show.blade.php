@extends('layouts.app')

@section('title', 'Detail Permohonan — SIMARDI')

@section('content')
    <a href="{{ route('permohonan.index') }}" class="back-link">&larr; Kembali ke Permohonan Saya</a>

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="m-0">Detail Permohonan</h2>
            <p class="mb-0 mt-1 text-sm text-slate-500">
                Kode tiket <strong>{{ $permohonan->kode_tiket }}</strong>
            </p>
        </div>
        <span class="inline-block rounded-full px-3 py-1 text-sm font-semibold {{ $permohonan->statusClass() }}">
            {{ $permohonan->statusLabel() }}
        </span>
    </div>

    @if ($permohonan->status === \App\Models\Permohonan::STATUS_DIKEMBALIKAN)
        <div class="alert-error">
            <strong class="block">Permohonan dikembalikan.</strong>
            <span class="whitespace-pre-line">{{ $permohonan->catatan_verifikasi ?: 'Silakan perbaiki berkas dan kirim ulang.' }}</span>
            <div class="mt-3">
                <a href="{{ route('permohonan.edit', $permohonan) }}" class="btn-primary">Perbaiki &amp; Kirim Ulang</a>
            </div>
        </div>
    @endif

    @if ($permohonan->status === \App\Models\Permohonan::STATUS_SELESAI)
        <div class="alert-success">
            Permohonan telah selesai. Silakan unduh atau cetak surat keterangan Anda.
        </div>
    @endif

    @include('permohonan._ringkasan')

    @if ($permohonan->bisaDicetak() || $permohonan->nomor_surat)
        <div class="mt-4 flex justify-start">
            <a href="{{ route('permohonan.surat', $permohonan) }}" class="btn-primary" target="_blank">
                Lihat / Cetak Surat
            </a>
        </div>
    @endif
@endsection
