<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use Illuminate\Http\Request;

class LacakController extends Controller
{
    public function index(Request $request)
    {
        $kode = trim($request->string('kode')->toString());
        $permohonan = null;

        if ($kode !== '') {
            $permohonan = Permohonan::with(['layanan', 'riwayat'])
                ->where('kode_tiket', $kode)
                ->first();
        }

        return view('lacak.index', [
            'kode' => $kode,
            'permohonan' => $permohonan,
        ]);
    }
}
