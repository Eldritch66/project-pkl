@extends('layouts.app')

@section('title', 'Permohonan Saya — SIMARDI')

@section('content')
    <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Beranda</a>

    <div class="card">
        <div class="card-header">
            <div>
                <h2>Permohonan Saya</h2>
                <p class="card-subtitle">Pantau status pengajuan surat keterangan Anda.</p>
            </div>
            <div class="header-actions">
                <span class="badge-count">Total: {{ $permohonan->total() }}</span>
                <a href="{{ route('permohonan.create') }}" class="btn-primary">Ajukan Permohonan</a>
            </div>
        </div>

        @if ($permohonan->isEmpty())
            <div class="empty-state">
                <p class="mb-4 mt-0">Belum ada permohonan. Mulai dengan mengajukan surat keterangan.</p>
                <a href="{{ route('permohonan.create') }}" class="btn-primary">Ajukan Sekarang</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th>Kode Tiket</th>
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
                                    <a href="{{ route('permohonan.show', $item) }}" class="table-action">
                                        {{ $item->kode_tiket }}
                                    </a>
                                </td>
                                <td class="nowrap">{{ $item->layanan->nama }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($item->keperluan, 60) }}</td>
                                <td class="nowrap">{{ $item->created_at->locale('id')->translatedFormat('d M Y') }}</td>
                                <td class="nowrap">
                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->statusClass() }}">
                                        {{ $item->statusLabel() }}
                                    </span>
                                </td>
                                <td class="nowrap">
                                    <a href="{{ route('permohonan.show', $item) }}" class="table-action">Detail</a>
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
