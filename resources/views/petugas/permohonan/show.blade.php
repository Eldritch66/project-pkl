@extends('layouts.app')

@section('title', 'Proses Permohonan — SIMARDI')

@section('content')
    <a href="{{ route('petugas.permohonan.index') }}" class="back-link">&larr; Kembali ke Permohonan Masuk</a>

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="m-0">Proses Permohonan</h2>
            <p class="mb-0 mt-1 text-sm text-slate-500">
                Kode tiket <strong>{{ $permohonan->kode_tiket }}</strong> &middot; {{ $permohonan->layanan->nama }}
            </p>
        </div>
        <span class="inline-block rounded-full px-3 py-1 text-sm font-semibold {{ $permohonan->statusClass() }}">
            {{ $permohonan->statusLabel() }}
        </span>
    </div>

    @if ($permohonan->status === \App\Models\Permohonan::STATUS_DIAJUKAN)
        <div class="card mb-4">
            <h2 class="mb-1 mt-0">Verifikasi Berkas</h2>
            <p class="mb-4 mt-1 text-sm text-slate-500">
                Periksa kelengkapan berkas. Jika tidak lengkap, kembalikan ke pemohon dengan catatan.
            </p>

            <form method="POST" action="{{ route('petugas.permohonan.verifikasi', $permohonan) }}">
                @csrf

                <div class="form-group mb-4">
                    <label>Keputusan</label>
                    <div class="flex flex-wrap gap-4 text-sm">
                        <label class="flex items-center gap-2 font-normal">
                            <input type="radio" name="aksi" value="lengkap" @checked(old('aksi', 'lengkap') === 'lengkap')>
                            Berkas lengkap
                        </label>
                        <label class="flex items-center gap-2 font-normal">
                            <input type="radio" name="aksi" value="kembalikan" @checked(old('aksi') === 'kembalikan')>
                            Kembalikan ke pemohon
                        </label>
                    </div>
                    @error('aksi')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="catatan_verifikasi">Catatan</label>
                    <textarea id="catatan_verifikasi" name="catatan" rows="3" maxlength="1000"
                        placeholder="Wajib diisi jika berkas dikembalikan.">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Simpan Verifikasi</button>
                </div>
            </form>
        </div>
    @endif

    @if (in_array($permohonan->status, [
            \App\Models\Permohonan::STATUS_DIVERIFIKASI,
            \App\Models\Permohonan::STATUS_REVISI,
            \App\Models\Permohonan::STATUS_DRAFT,
        ], true))
        @php
            $isiDefault = old('isi_surat', $permohonan->isi_surat);
            if (! $isiDefault) {
                $baris = [
                    'Yang bertanda tangan di bawah ini, Kasubag Umum Badan Kesatuan Bangsa dan Politik Kota Bogor, menerangkan bahwa:',
                    '',
                    'Nama          : '.$permohonan->nama_pemohon,
                    'Instansi/Asal : '.($permohonan->instansi ?: '-'),
                    'Keperluan     : '.$permohonan->keperluan,
                ];
                if ($permohonan->tanggal_kegiatan) {
                    $baris[] = 'Tanggal       : '.$permohonan->tanggal_kegiatan->locale('id')->translatedFormat('d F Y');
                }
                $baris[] = '';
                $baris[] = 'Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.';
                $isiDefault = implode("\n", $baris);
            }
        @endphp

        <div class="card mb-4">
            <h2 class="mb-1 mt-0">Susun Surat</h2>
            <p class="mb-4 mt-1 text-sm text-slate-500">
                Isi nomor dan isi surat. Setelah tersimpan, kirim ke Kasubag untuk diverifikasi dan diparaf.
            </p>

            <form method="POST" action="{{ route('petugas.permohonan.draft', $permohonan) }}">
                @csrf

                <div class="form-group mb-4">
                    <label for="nomor_surat">Nomor Surat</label>
                    <input type="text" id="nomor_surat" name="nomor_surat" maxlength="100"
                        value="{{ old('nomor_surat', $permohonan->nomor_surat) }}"
                        placeholder="Contoh: 123/456/Bakesbangpol" required>
                    @error('nomor_surat')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="isi_surat">Isi Surat</label>
                    <textarea id="isi_surat" name="isi_surat" rows="12" maxlength="5000" required>{{ $isiDefault }}</textarea>
                    @error('isi_surat')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Simpan Draft</button>
                </div>
            </form>

            @if ($permohonan->status === \App\Models\Permohonan::STATUS_DRAFT)
                <form method="POST" action="{{ route('petugas.permohonan.kirim-paraf', $permohonan) }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn-secondary">Kirim ke Kasubag</button>
                </form>
            @endif
        </div>
    @endif

    @if ($permohonan->status === \App\Models\Permohonan::STATUS_MENUNGGU_PARAF)
        <div class="alert-success">
            Draft surat sedang menunggu verifikasi dan paraf dari Kasubag.
        </div>
    @endif

    @if ($permohonan->status === \App\Models\Permohonan::STATUS_DIPARAF)
        <div class="card mb-4">
            <h2 class="mb-1 mt-0">Surat Disetujui</h2>
            <p class="mb-4 mt-1 text-sm text-slate-500">
                Surat telah diparaf. Setelah distempel, tandai permohonan selesai agar dapat diserahkan ke pemohon.
            </p>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('permohonan.surat', $permohonan) }}" class="btn-secondary" target="_blank">
                    Lihat / Cetak Surat
                </a>
                <form method="POST" action="{{ route('petugas.permohonan.selesaikan', $permohonan) }}">
                    @csrf
                    <button type="submit" class="btn-primary">Tandai Selesai</button>
                </form>
            </div>
        </div>
    @endif

    @if ($permohonan->status === \App\Models\Permohonan::STATUS_DIKEMBALIKAN)
        <div class="alert-error">
            Permohonan dikembalikan ke pemohon. Menunggu pemohon memperbaiki dan mengirim ulang.
        </div>
    @endif

    @if ($permohonan->status === \App\Models\Permohonan::STATUS_SELESAI)
        <div class="alert-success">
            Permohonan selesai. Surat dapat diserahkan kepada pemohon.
        </div>
    @endif

    @include('permohonan._ringkasan')
@endsection
