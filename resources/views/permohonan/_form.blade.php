@php
    $isEdit = $isEdit ?? false;
    $permohonan = $permohonan ?? null;
    $nilai = fn (string $field, $default = '') => old($field, $permohonan?->{$field} ?? $default);
    $berkasLama = fn (string $jenis) => $isEdit ? $permohonan->berkas->firstWhere('jenis', $jenis) : null;
    $tanggalKegiatan = old('tanggal_kegiatan', $permohonan?->tanggal_kegiatan?->format('Y-m-d'));
@endphp

<div class="form-grid">
    <div class="form-group full">
        <label for="layanan_id">Jenis Layanan</label>
        @if ($isEdit)
            <input type="hidden" name="layanan_id" value="{{ $permohonan->layanan_id }}">
            <input type="text" value="{{ $permohonan->layanan->nama }}" readonly>
        @else
            <select id="layanan_id" name="layanan_id" required>
                <option value="">-- Pilih layanan --</option>
                @foreach ($layanan as $item)
                    <option value="{{ $item->id }}" @selected((int) old('layanan_id') === $item->id)>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>
            @error('layanan_id')
                <span class="form-error">{{ $message }}</span>
            @enderror
        @endif
    </div>

    <div class="form-group">
        <label for="nama_pemohon">Nama Pemohon</label>
        <input type="text" id="nama_pemohon" name="nama_pemohon"
            value="{{ $nilai('nama_pemohon', auth()->user()->name) }}" maxlength="255" required>
        @error('nama_pemohon')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="instansi">Instansi / Asal</label>
        <input type="text" id="instansi" name="instansi" value="{{ $nilai('instansi') }}"
            maxlength="255" placeholder="Contoh: Universitas Pakuan">
        @error('instansi')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group full">
        <label for="keperluan">Keperluan</label>
        <input type="text" id="keperluan" name="keperluan" value="{{ $nilai('keperluan') }}"
            maxlength="255" placeholder="Contoh: Permohonan surat keterangan penelitian" required>
        @error('keperluan')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="tanggal_kegiatan">Tanggal Kegiatan</label>
        <input type="date" id="tanggal_kegiatan" name="tanggal_kegiatan" value="{{ $tanggalKegiatan }}">
        <span class="form-hint">Opsional, isi jika kegiatan memiliki tanggal pelaksanaan.</span>
        @error('tanggal_kegiatan')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="kontak">Nomor Kontak</label>
        <input type="text" id="kontak" name="kontak" value="{{ $nilai('kontak') }}"
            maxlength="50" placeholder="Contoh: 0812xxxxxxx" required>
        @error('kontak')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group full">
        <label for="catatan_pemohon">Catatan Tambahan</label>
        <textarea id="catatan_pemohon" name="catatan_pemohon" rows="4" maxlength="1000"
            placeholder="Informasi tambahan yang perlu diketahui petugas (opsional).">{{ $nilai('catatan_pemohon') }}</textarea>
        @error('catatan_pemohon')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>

<hr class="my-6 border-slate-200">

<h3 class="mb-1 mt-0 text-base font-semibold text-primary">Berkas Persyaratan</h3>
<p class="mb-4 mt-1 text-sm text-slate-500">
    Format PDF, JPG, JPEG, atau PNG. Ukuran maksimal 2 MB per berkas.
    @if ($isEdit)
        Kosongkan input jika tidak ingin mengganti berkas lama.
    @endif
</p>

<div class="form-grid">
    @php
        $daftarBerkas = [
            'surat_permohonan' => ['label' => 'Surat Permohonan', 'input' => 'berkas_surat_permohonan', 'wajib' => true],
            'ktp' => ['label' => 'KTP', 'input' => 'berkas_ktp', 'wajib' => true],
            'pendukung' => ['label' => 'Berkas Pendukung', 'input' => 'berkas_pendukung', 'wajib' => false],
        ];
    @endphp

    @foreach ($daftarBerkas as $jenis => $info)
        <div class="form-group">
            <label for="{{ $info['input'] }}">
                {{ $info['label'] }}
                @unless ($info['wajib'])
                    <span class="font-normal text-slate-500">(opsional)</span>
                @endunless
            </label>
            <input type="file" id="{{ $info['input'] }}" name="{{ $info['input'] }}"
                accept=".pdf,.jpg,.jpeg,.png" @if ($info['wajib'] && ! $berkasLama($jenis)) required @endif>
            @if ($berkasLama($jenis))
                <span class="form-hint">
                    Berkas saat ini: {{ $berkasLama($jenis)->nama_file }}
                </span>
            @endif
            @error($info['input'])
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
    @endforeach
</div>
