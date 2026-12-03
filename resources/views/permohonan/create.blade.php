@extends('layouts.app')

@section('title', 'Ajukan Permohonan — SIMARDI')

@section('content')
    <a href="{{ route('permohonan.index') }}" class="back-link">&larr; Kembali ke Permohonan Saya</a>

    <div class="card">
        <div class="card-header">
            <div>
                <h2>Ajukan Permohonan Surat Keterangan</h2>
                <p class="card-subtitle">
                    Lengkapi data dan unggah berkas persyaratan. Setelah dikirim, Anda akan menerima kode tiket
                    untuk memantau proses.
                </p>
            </div>
        </div>

        <div class="mb-6 rounded-lg border border-[#c7d9ea] bg-primary-light px-4 py-3 text-sm text-[#375a78]">
            Alur: <strong>ajukan</strong> &rarr; <strong>verifikasi petugas</strong> &rarr;
            <strong>penyusunan surat</strong> &rarr; <strong>persetujuan Kasubag</strong> &rarr;
            <strong>selesai</strong>.
        </div>

        <form method="POST" action="{{ route('permohonan.store') }}" enctype="multipart/form-data">
            @csrf

            @include('permohonan._form', ['layanan' => $layanan, 'isEdit' => false])

            <div class="form-actions">
                <button type="submit" class="btn-primary">Kirim Permohonan</button>
                <a href="{{ route('permohonan.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
