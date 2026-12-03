<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PermohonanFlowTest extends TestCase
{
    use DatabaseTransactions;

    private function pengguna(string $role, string $username): User
    {
        return User::create([
            'name' => ucfirst($role).' Test',
            'username' => $username,
            'email' => $username.'@example.test',
            'password' => 'rahasia123',
            'role' => $role,
        ]);
    }

    private function layanan(): Layanan
    {
        return Layanan::updateOrCreate(
            ['kode' => 'SK'],
            ['nama' => 'Surat Keterangan', 'deskripsi' => 'Tes', 'aktif' => true],
        );
    }

    public function test_alur_permohonan_surat_keterangan_berjalan_penuh(): void
    {
        Storage::fake('local');

        $pemohon = $this->pengguna('pemohon', 'pemohon_test_'.uniqid());
        $petugas = $this->pengguna('petugas', 'petugas_test_'.uniqid());
        $kasubag = $this->pengguna('kasubag', 'kasubag_test_'.uniqid());
        $layanan = $this->layanan();

        // 1. Pemohon mengajukan.
        $response = $this->actingAs($pemohon)->post(route('permohonan.store'), [
            'layanan_id' => $layanan->id,
            'nama_pemohon' => 'Budi Santoso',
            'instansi' => 'Universitas Pakuan',
            'keperluan' => 'Penelitian tugas akhir',
            'tanggal_kegiatan' => now()->addWeek()->toDateString(),
            'kontak' => '081234567890',
            'catatan_pemohon' => 'Mohon diproses.',
            'berkas_surat_permohonan' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            'berkas_ktp' => UploadedFile::fake()->create('ktp.jpg', 100, 'image/jpeg'),
        ]);

        $permohonan = Permohonan::firstOrFail();

        $response->assertRedirect(route('permohonan.show', $permohonan));
        $this->assertSame(Permohonan::STATUS_DIAJUKAN, $permohonan->status);
        $this->assertMatchesRegularExpression('/^SK-\d{4}-\d{4}$/', $permohonan->kode_tiket);
        $this->assertCount(2, $permohonan->berkas);

        // 2. Petugas memverifikasi berkas.
        $this->actingAs($petugas)
            ->post(route('petugas.permohonan.verifikasi', $permohonan), ['aksi' => 'lengkap'])
            ->assertRedirect(route('petugas.permohonan.show', $permohonan));

        $this->assertSame(Permohonan::STATUS_DIVERIFIKASI, $permohonan->fresh()->status);

        // 3. Petugas menyusun draft lalu mengirim ke Kasubag.
        $this->actingAs($petugas)
            ->post(route('petugas.permohonan.draft', $permohonan), [
                'nomor_surat' => '123/456/Bakesbangpol',
                'isi_surat' => 'Yang bertanda tangan di bawah ini menerangkan bahwa ...',
            ])
            ->assertRedirect(route('petugas.permohonan.show', $permohonan));

        $this->assertSame(Permohonan::STATUS_DRAFT, $permohonan->fresh()->status);

        $this->actingAs($petugas)
            ->post(route('petugas.permohonan.kirim-paraf', $permohonan))
            ->assertRedirect(route('petugas.permohonan.show', $permohonan));

        $this->assertSame(Permohonan::STATUS_MENUNGGU_PARAF, $permohonan->fresh()->status);

        // 4. Kasubag menyetujui dan memparaf.
        $this->actingAs($kasubag)
            ->post(route('kasubag.permohonan.setujui', $permohonan), ['catatan' => 'Disetujui.'])
            ->assertRedirect(route('kasubag.permohonan.show', $permohonan));

        $permohonan->refresh();
        $this->assertSame(Permohonan::STATUS_DIPARAF, $permohonan->status);
        $this->assertSame($kasubag->id, $permohonan->diparaf_oleh);
        $this->assertNotNull($permohonan->diparaf_at);

        // 5. Petugas menyelesaikan.
        $this->actingAs($petugas)
            ->post(route('petugas.permohonan.selesaikan', $permohonan))
            ->assertRedirect(route('petugas.permohonan.show', $permohonan));

        $permohonan->refresh();
        $this->assertSame(Permohonan::STATUS_SELESAI, $permohonan->status);
        $this->assertNotNull($permohonan->selesai_at);

        // Pemohon bisa melihat detail, surat, dan lacak publik.
        $this->actingAs($pemohon)->get(route('permohonan.show', $permohonan))->assertOk();
        $this->actingAs($pemohon)->get(route('permohonan.surat', $permohonan))->assertOk();
        $this->get(route('lacak', ['kode' => $permohonan->kode_tiket]))
            ->assertOk()
            ->assertSee($permohonan->kode_tiket)
            ->assertSee('Selesai');
    }

    public function test_halaman_utama_tiap_peran_dapat_dibuka(): void
    {
        $pemohon = $this->pengguna('pemohon', 'pemohon_hal_'.uniqid());
        $petugas = $this->pengguna('petugas', 'petugas_hal_'.uniqid());
        $kasubag = $this->pengguna('kasubag', 'kasubag_hal_'.uniqid());
        $this->layanan();

        $this->actingAs($pemohon)->get(route('permohonan.index'))->assertOk();
        $this->actingAs($pemohon)->get(route('permohonan.create'))->assertOk()->assertSee('Kirim Permohonan');
        $this->actingAs($petugas)->get(route('petugas.permohonan.index'))->assertOk();
        $this->actingAs($kasubag)->get(route('kasubag.permohonan.index'))->assertOk();
        $this->get(route('lacak'))->assertOk()->assertSee('Lacak Permohonan');
    }

    public function test_pemohon_tidak_bisa_melihat_permohonan_orang_lain(): void
    {
        Storage::fake('local');

        $pemohon = $this->pengguna('pemohon', 'pemohon_a_'.uniqid());
        $lain = $this->pengguna('pemohon', 'pemohon_b_'.uniqid());
        $layanan = $this->layanan();

        $this->actingAs($pemohon)->post(route('permohonan.store'), [
            'layanan_id' => $layanan->id,
            'nama_pemohon' => 'Pemohon A',
            'keperluan' => 'Tes',
            'kontak' => '0812',
            'berkas_surat_permohonan' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            'berkas_ktp' => UploadedFile::fake()->create('ktp.jpg', 100, 'image/jpeg'),
        ]);

        $permohonan = Permohonan::firstOrFail();

        $this->actingAs($lain)
            ->get(route('permohonan.show', $permohonan))
            ->assertForbidden();
    }
}
