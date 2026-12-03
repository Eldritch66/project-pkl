<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan — {{ $permohonan->kode_tiket }}</title>
    <style>
        @page {
            size: A4;
            margin: 18mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            color: #000;
            background: #e5e7eb;
        }

        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            padding: 18mm;
            background: #fff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .15);
            position: relative;
        }

        .kop {
            padding-bottom: 8px;
            margin-bottom: 18px;
            text-align: center;
            border-bottom: 3px double #000;
        }

        .kop h3,
        .kop h2,
        .kop p {
            margin: 0;
            text-transform: uppercase;
        }

        .kop h3 {
            font-size: 13pt;
        }

        .kop h2 {
            font-size: 15pt;
        }

        .kop p {
            font-size: 9pt;
            text-transform: none;
        }

        .judul {
            margin: 22px 0 4px;
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .nomor {
            margin: 0 0 24px;
            text-align: center;
            font-size: 11pt;
        }

        .isi {
            line-height: 1.65;
            text-align: justify;
            white-space: pre-line;
        }

        .ttd {
            width: 62mm;
            margin: 42px 0 0 auto;
            text-align: center;
        }

        .ttd .nama {
            margin-top: 60px;
            font-weight: bold;
            text-decoration: underline;
        }

        .draft {
            position: absolute;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-28deg);
            font-size: 90pt;
            font-weight: bold;
            color: rgba(220, 38, 38, .14);
            letter-spacing: 10px;
            pointer-events: none;
        }

        .toolbar {
            max-width: 210mm;
            margin: 16px auto 0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 0 18mm;
        }

        .toolbar a,
        .toolbar button {
            font-family: Arial, sans-serif;
            font-size: 13px;
            font-weight: bold;
            padding: 9px 16px;
            border-radius: 6px;
            border: 1px solid #0b3a63;
            background: #0b3a63;
            color: #fff;
            text-decoration: none;
            cursor: pointer;
        }

        .toolbar a {
            background: #fff;
            color: #0b3a63;
        }

        @media print {
            body {
                background: #fff;
            }

            .sheet {
                margin: 0;
                padding: 0;
                box-shadow: none;
                width: auto;
                min-height: auto;
            }

            .toolbar {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="toolbar">
        <a href="{{ url()->previous() }}">&larr; Kembali</a>
        <button type="button" onclick="window.print()">Cetak</button>
    </div>

    <div class="sheet">
        @unless ($permohonan->diparaf_at)
            <div class="draft">DRAFT</div>
        @endunless

        <div class="kop">
            <h3>Pemerintah Kota Bogor</h3>
            <h2>Badan Kesatuan Bangsa dan Politik</h2>
            <p>Jalan Ir. H. Juanda No. 1, Kota Bogor &middot; Telepon (0251) 000000</p>
        </div>

        <div class="judul">Surat Keterangan</div>
        <p class="nomor">Nomor: {{ $permohonan->nomor_surat ?: '-' }}</p>

        <div class="isi">{{ $permohonan->isi_surat ?: 'Isi surat belum disusun oleh petugas.' }}</div>

        <div class="ttd">
            <p class="m-0">Bogor, {{ ($permohonan->diparaf_at ?? $permohonan->updated_at)->locale('id')->translatedFormat('d F Y') }}</p>
            <p class="m-0">Kasubag Umum</p>
            <p class="nama">{{ $permohonan->diparafOleh?->name ?: '................................' }}</p>
        </div>
    </div>
</body>

</html>
