@php
    $riwayat = $permohonan->riwayat->sortBy('created_at');
@endphp

<div class="grid grid-cols-1 gap-[18px] lg:grid-cols-[1.15fr_.85fr]">
    <section class="card">
        <div class="card-header">
            <div>
                <h2>Data Permohonan</h2>
                <p class="card-subtitle">Informasi yang diisi oleh pemohon.</p>
            </div>
            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $permohonan->statusClass() }}">
                {{ $permohonan->statusLabel() }}
            </span>
        </div>

        <dl class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kode Tiket</dt>
                <dd class="m-0 font-semibold text-slate-900">{{ $permohonan->kode_tiket }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Layanan</dt>
                <dd class="m-0">{{ $permohonan->layanan->nama }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nama Pemohon</dt>
                <dd class="m-0">{{ $permohonan->nama_pemohon }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Instansi / Asal</dt>
                <dd class="m-0">{{ $permohonan->instansi ?: '-' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Keperluan</dt>
                <dd class="m-0">{{ $permohonan->keperluan }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal Kegiatan</dt>
                <dd class="m-0">
                    {{ $permohonan->tanggal_kegiatan?->locale('id')->translatedFormat('d F Y') ?: '-' }}
                </dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kontak</dt>
                <dd class="m-0">{{ $permohonan->kontak }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal Pengajuan</dt>
                <dd class="m-0">{{ $permohonan->created_at->locale('id')->translatedFormat('d F Y H:i') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nomor Surat</dt>
                <dd class="m-0">{{ $permohonan->nomor_surat ?: 'Belum dibuat' }}</dd>
            </div>
            @if ($permohonan->catatan_pemohon)
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Catatan Pemohon</dt>
                    <dd class="m-0 whitespace-pre-line">{{ $permohonan->catatan_pemohon }}</dd>
                </div>
            @endif
        </dl>

        @if ($permohonan->catatan_verifikasi)
            <div class="mt-5 rounded-lg border border-amber-200 bg-amber-50 px-3.5 py-3 text-sm text-amber-800">
                <strong class="block">Catatan verifikasi:</strong>
                <span class="whitespace-pre-line">{{ $permohonan->catatan_verifikasi }}</span>
            </div>
        @endif

        <div class="mt-6">
            <h3 class="mb-2 mt-0 text-base font-semibold text-primary">Berkas Persyaratan</h3>

            @if ($permohonan->berkas->isEmpty())
                <p class="m-0 text-sm text-slate-500">Belum ada berkas yang diunggah.</p>
            @else
                <ul class="m-0 flex list-none flex-col gap-2 p-0">
                    @foreach ($permohonan->berkas as $berkas)
                        <li class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm">
                            <span>
                                <strong>{{ $berkas->jenisLabel() }}</strong>
                                <span class="text-slate-500">&middot; {{ $berkas->nama_file }}</span>
                            </span>
                            <a href="{{ route('permohonan.berkas.unduh', $berkas) }}" class="table-action">Unduh</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <section class="card">
        <h2 class="mb-1 mt-0">Riwayat Proses</h2>
        <p class="mb-4 mt-1 text-sm text-slate-500">Jejak setiap tahap permohonan.</p>

        <ol class="m-0 flex list-none flex-col gap-0 p-0">
            @foreach ($riwayat as $item)
                <li class="relative border-l-2 border-slate-200 pb-5 pl-5 last:pb-0">
                    <span class="absolute -left-[7px] top-1 h-3 w-3 rounded-full bg-primary"></span>
                    <p class="m-0 text-sm font-semibold text-slate-900">{{ $item->aksiLabel() }}</p>
                    <p class="m-0 text-xs text-slate-500">
                        {{ $item->created_at->locale('id')->translatedFormat('d M Y H:i') }}
                        @if ($item->user)
                            &middot; {{ $item->user->name }}
                        @endif
                    </p>
                    @if ($item->catatan)
                        <p class="mb-0 mt-1 whitespace-pre-line text-sm text-slate-600">{{ $item->catatan }}</p>
                    @endif
                </li>
            @endforeach
        </ol>
    </section>
</div>
