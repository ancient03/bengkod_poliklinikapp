<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPoliController extends Controller
{
    public function index()
    {
        $riwayatPolis = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas',
        ])
            ->where('id_pasien', Auth::id())
            ->latest('created_at')
            ->orderByDesc('id')
            ->get();

        return view('pasien.riwayat.index', compact('riwayatPolis'));
    }

    public function show(string $id)
    {
        $daftarPoli = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas.detailPeriksas.obat',
        ])
            ->where('id_pasien', Auth::id())
            ->findOrFail($id);

        $periksa = $daftarPoli->periksas->first();

        if (! $periksa) {
            return redirect()
                ->route('pasien.riwayat.index')
                ->with('error', 'Pendaftaran ini belum diperiksa oleh dokter.');
        }

        return view('pasien.riwayat.show', compact('daftarPoli', 'periksa'));
    }
}
