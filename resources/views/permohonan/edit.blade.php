@extends('layouts.app')

@section('title', 'Perbaiki Permohonan — SIMARDI')

@section('content')
    <a href="{{ route('permohonan.show', $permohonan) }}" class="back-link">&larr; Kembali ke Detail Permohonan</a>

    <div class="card">
        <div class="card-header">
            <div>
                <h2>Perbaiki Permohonan</h2>
                <p class="card-subtitle">
                    Kode tiket {{ $permohonan->kode_tiket }}. Perbaiki data/berkas lalu kirim ulang.
                </p>
            </div>
        </div>

        @if ($permohonan->catatan_verifikasi)
            <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 px-3.5 py-3 text-sm text-amber-800">
                <strong class="block">Catatan dari petugas:</strong>
                <span class="whitespace-pre-line">{{ $permohonan->catatan_verifikasi }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('permohonan.update', $permohonan) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('permohonan._form', ['permohonan' => $permohonan, 'layanan' => $layanan, 'isEdit' => true])

            <div class="form-actions">
                <button type="submit" class="btn-primary">Kirim Ulang Permohonan</button>
                <a href="{{ route('permohonan.show', $permohonan) }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
