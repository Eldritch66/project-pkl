<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        Layanan::updateOrCreate(
            ['kode' => 'SK'],
            [
                'nama' => 'Surat Keterangan',
                'deskripsi' => 'Penerbitan surat keterangan untuk keperluan penelitian, magang, atau kegiatan lainnya.',
                'aktif' => true,
            ],
        );
    }
}
