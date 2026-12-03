@extends('layouts.app')

@section('title', 'Verifikasi & Persetujuan — SIMARDI')

@section('content')
    <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Beranda</a>

    <div class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="m-0 text-xs font-semibold uppercase tracking-wide text-slate-500">Menunggu Paraf</p>
            <p class="m-0 text-2xl font-bold text-amber-600">{{ $jumlahMenunggu }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="m-0 text-xs font-semibold uppercase tracking-wide text-slate-500">Sudah Diparaf</p>
            <p class="m-0 text-2xl font-bold text-emerald-600">{{ $jumlahDiparaf }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="m-0 text-xs font-semibold uppercase tracking-wide text-slate-500">Selesai</p>
            <p class="m-0 text-2xl font-bold text-primary">{{ $jumlahSelesai }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h2>Verifikasi &amp; Persetujuan Surat</h2>
                <p class="card-subtitle">Periksa draft surat dari petugas, lalu setujui atau kembalikan.</p>
            </div>
            <span class="badge-count">Total: {{ $permohonan->total() }}</span>
        </div>

        @php
            $tab = [
                \App\Models\Permohonan::STATUS_MENUNGGU_PARAF => 'Menunggu Paraf',
                \App\Models\Permohonan::STATUS_DIPARAF => 'Diparaf',
                \App\Models\Permohonan::STATUS_SELESAI => 'Selesai',
                '' => 'Semua',
            ];
        @endphp

        <div class="mb-4 flex flex-wrap gap-2">
            @foreach ($tab as $nilaiTab => $label)
                <a href="{{ route('kasubag.permohonan.index', ['status' => $nilaiTab]) }}"
                    class="rounded-full border px-3 py-1 text-xs font-semibold no-underline {{ $status === $nilaiTab ? 'border-primary bg-primary text-white' : 'border-slate-300 bg-white text-slate-600 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($permohonan->isEmpty())
            <div class="empty-state">Tidak ada surat pada filter ini.</div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th>Kode Tiket</th>
                            <th>Pemohon</th>
                            <th>Nomor Surat</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permohonan as $item)
                            <tr>
                                <td class="nowrap">
                                    <a href="{{ route('kasubag.permohonan.show', $item) }}" class="table-action">
                                        {{ $item->kode_tiket }}
                                    </a>
                                </td>
                                <td class="nowrap">{{ $item->nama_pemohon }}</td>
                                <td>{{ $item->nomor_surat ?: '-' }}</td>
                                <td class="nowrap">{{ $item->updated_at->locale('id')->translatedFormat('d M Y') }}</td>
                                <td class="nowrap">
                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->statusClass() }}">
                                        {{ $item->statusLabel() }}
                                    </span>
                                </td>
                                <td class="nowrap">
                                    <a href="{{ route('kasubag.permohonan.show', $item) }}" class="table-action">
                                        {{ $item->status === \App\Models\Permohonan::STATUS_MENUNGGU_PARAF ? 'Periksa' : 'Lihat' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($permohonan->hasPages())
                <div class="pagination">
                    @if (! $permohonan->onFirstPage())
                        <a href="{{ $permohonan->previousPageUrl() }}">&laquo; Sebelumnya</a>
                    @endif

                    <span>Halaman {{ $permohonan->currentPage() }} dari {{ $permohonan->lastPage() }}</span>

                    @if ($permohonan->hasMorePages())
                        <a href="{{ $permohonan->nextPageUrl() }}">Berikutnya &raquo;</a>
                    @endif
                </div>
            @endif
        @endif
    </div>
@endsection
