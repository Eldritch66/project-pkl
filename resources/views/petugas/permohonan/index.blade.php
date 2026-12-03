@extends('layouts.app')

@section('title', 'Permohonan Masuk — SIMARDI')

@section('content')
    <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Beranda</a>

    <div class="card">
        <div class="card-header">
            <div>
                <h2>Permohonan Masuk</h2>
                <p class="card-subtitle">Verifikasi berkas dan susun surat keterangan.</p>
            </div>
            <span class="badge-count">Total: {{ $permohonan->total() }}</span>
        </div>

        @php
            $tab = [
                null => 'Semua',
                \App\Models\Permohonan::STATUS_DIAJUKAN => 'Diajukan',
                \App\Models\Permohonan::STATUS_DIVERIFIKASI => 'Diverifikasi',
                \App\Models\Permohonan::STATUS_DRAFT => 'Draft',
                \App\Models\Permohonan::STATUS_MENUNGGU_PARAF => 'Menunggu Paraf',
                \App\Models\Permohonan::STATUS_DIPARAF => 'Diparaf',
                \App\Models\Permohonan::STATUS_SELESAI => 'Selesai',
            ];
        @endphp

        <div class="mb-4 flex flex-wrap gap-2">
            @foreach ($tab as $nilaiTab => $label)
                @php
                    $jumlah = $nilaiTab === null ? $permohonan->total() : ($hitung[$nilaiTab] ?? 0);
                    $aktif = $status === $nilaiTab || ($status === null && $nilaiTab === null);
                @endphp
                <a href="{{ route('petugas.permohonan.index', $nilaiTab ? ['status' => $nilaiTab] : []) }}"
                    class="rounded-full border px-3 py-1 text-xs font-semibold no-underline {{ $aktif ? 'border-primary bg-primary text-white' : 'border-slate-300 bg-white text-slate-600 hover:bg-slate-50' }}">
                    {{ $label }} ({{ $jumlah }})
                </a>
            @endforeach
        </div>

        @if ($permohonan->isEmpty())
            <div class="empty-state">Tidak ada permohonan pada filter ini.</div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th>Kode Tiket</th>
                            <th>Pemohon</th>
                            <th>Layanan</th>
                            <th>Keperluan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permohonan as $item)
                            <tr>
                                <td class="nowrap">
                                    <a href="{{ route('petugas.permohonan.show', $item) }}" class="table-action">
                                        {{ $item->kode_tiket }}
                                    </a>
                                </td>
                                <td class="nowrap">{{ $item->nama_pemohon }}</td>
                                <td class="nowrap">{{ $item->layanan->nama }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($item->keperluan, 50) }}</td>
                                <td class="nowrap">{{ $item->created_at->locale('id')->translatedFormat('d M Y') }}</td>
                                <td class="nowrap">
                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->statusClass() }}">
                                        {{ $item->statusLabel() }}
                                    </span>
                                </td>
                                <td class="nowrap">
                                    <a href="{{ route('petugas.permohonan.show', $item) }}" class="table-action">Proses</a>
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
