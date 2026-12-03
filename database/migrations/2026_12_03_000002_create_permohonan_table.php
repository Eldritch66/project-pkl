<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 30)->unique();
            $table->foreignId('layanan_id')->constrained('layanan')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 30)->default('diajukan')->index();

            // Data permohonan dari pemohon.
            $table->string('nama_pemohon');
            $table->string('instansi')->nullable();
            $table->string('keperluan');
            $table->date('tanggal_kegiatan')->nullable();
            $table->string('kontak', 50);
            $table->text('catatan_pemohon')->nullable();

            // Data surat dari petugas.
            $table->string('nomor_surat', 100)->nullable();
            $table->text('isi_surat')->nullable();
            $table->text('catatan_verifikasi')->nullable();

            // Jejak persetujuan Kasubag/ASN.
            $table->foreignId('diparaf_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diparaf_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonan');
    }
};
