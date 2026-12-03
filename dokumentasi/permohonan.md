# Prototipe Alur Permohonan Surat Keterangan (SK)

Dokumen ini menjelaskan prototipe alur layanan **Surat Keterangan** yang mengikuti
SOP Pelayanan Bakesbangpol (`SOP PELAYANAN KESBANGPOL (1).xlsx`, sheet 1).

## Alur

```
Pemohon                Petugas                     Kasubag / ASN
   |                      |                              |
   |-- ajukan + berkas -->|                              |
   |                      |-- verifikasi berkas          |
   |<-- dikembalikan -----|   (jika tidak lengkap)       |
   |                      |-- susun draft surat          |
   |                      |-- kirim untuk paraf -------->|
   |                      |                              |-- periksa
   |                      |<-- revisi (jika perlu) ------|
   |                      |<-- disetujui & diparaf ------|
   |                      |-- stempel & selesaikan       |
   |<-- surat selesai ----|                              |
```

Status yang dipakai:

| Status | Arti | Pelaku berikutnya |
|---|---|---|
| `diajukan` | Permohonan baru dikirim pemohon | Petugas |
| `diverifikasi` | Berkas dinyatakan lengkap | Petugas |
| `draft` | Draft surat sudah disusun | Petugas |
| `menunggu_paraf` | Menunggu persetujuan | Kasubag |
| `revisi` | Dikembalikan Kasubag untuk diperbaiki | Petugas |
| `diparaf` | Disetujui dan diparaf | Petugas |
| `selesai` | Surat siap diserahkan | - |
| `dikembalikan` | Berkas dikembalikan ke pemohon | Pemohon |

## Akun demo

| Peran | Username | Password |
|---|---|---|
| Pemohon | `pemohon` | `pemohon123` |
| Petugas | `petugas` | `petugas123` |
| Kasubag | `kasubag` | `kasubag123` |

## Halaman

| URL | Akses | Fungsi |
|---|---|---|
| `/permohonan` | Pemohon | Daftar permohonan milik sendiri |
| `/permohonan/baru` | Pemohon | Form pengajuan + unggah berkas |
| `/permohonan/{id}` | Pemohon/petugas/kasubag | Detail + timeline |
| `/permohonan/{id}/surat` | Pemohon/petugas/kasubag | Halaman cetak surat A4 |
| `/petugas/permohonan` | Petugas | Antrean verifikasi & penyusunan surat |
| `/kasubag/permohonan` | Kasubag | Antrean persetujuan/paraf |
| `/lacak?kode=SK-2026-0001` | Publik | Lacak status tanpa login |

## Berkas persyaratan

- Surat Permohonan (wajib)
- KTP (wajib)
- Berkas Pendukung (opsional)

Format PDF/JPG/JPEG/PNG, maksimal 2 MB per berkas. Berkas disimpan di disk
`local` (`storage/app/private/permohonan/{id}`) dan hanya bisa diunduh oleh
pemilik, petugas, atau kasubag.

## Yang belum termasuk (sengaja ditunda)

- Tanda tangan elektronik / QR verifikasi (prototipe hanya mencatat siapa yang memparaf).
- Notifikasi email/WhatsApp dan hitung SLA otomatis.
- Empat layanan lain (Izin Keramaian, Bantuan Parpol, Hibah Ormas, Pencatatan Ormas).
- Paraf berjenjang Kabid/Sekban/Kaban.
- Laporan/rekap.

## Berkas teknis utama

- Migrasi: `database/migrations/2026_12_03_00000{1..4}_*.php`
- Model: `app/Models/{Layanan,Permohonan,PermohonanBerkas,PermohonanRiwayat}.php`
- Service: `app/Services/PermohonanService.php`
- Controller: `app/Http/Controllers/{PermohonanController,LacakController}.php`,
  `app/Http/Controllers/{Petugas,Kasubag}/PermohonanController.php`
- View: `resources/views/permohonan/*`, `resources/views/{petugas,kasubag}/permohonan/*`,
  `resources/views/lacak/index.blade.php`
- Test: `tests/Feature/PermohonanFlowTest.php`
