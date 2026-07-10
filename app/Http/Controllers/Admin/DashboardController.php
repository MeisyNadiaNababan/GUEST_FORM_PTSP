<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TamuModel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Tanggal yang dipilih admin (default: hari ini)
        $tanggalPilih = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)->startOfDay()
            : Carbon::today();

        $totalTamu = TamuModel::count();

        // Total tamu pada tanggal terpilih
        $totalTamuTanggal = TamuModel::whereDate('tanggal_waktu', $tanggalPilih)->count();

        // Persentase kenaikan dibanding hari sebelum tanggal terpilih
        $totalHariSebelumnya = TamuModel::whereDate('tanggal_waktu', $tanggalPilih->copy()->subDay())->count();
        $persenNaik = $totalHariSebelumnya > 0
            ? round((($totalTamuTanggal - $totalHariSebelumnya) / $totalHariSebelumnya) * 100)
            : ($totalTamuTanggal > 0 ? 100 : 0);

        // Daftar tamu pada tanggal terpilih, dipaginate 5 per halaman
        $tamuTanggal = TamuModel::whereDate('tanggal_waktu', $tanggalPilih)
            ->orderBy('tanggal_waktu')
            ->paginate(5)
            ->withQueryString();

        $menungguTanggal = TamuModel::whereDate('tanggal_waktu', $tanggalPilih)
            ->where('status', 'belum_ditangani')
            ->count();

        // Tren kedatangan tamu pada tanggal terpilih: Pagi (<12), Siang (12-15), Sore (>=15)
        $tamuWaktu = TamuModel::whereDate('tanggal_waktu', $tanggalPilih)->get(['tanggal_waktu']);
        $pagi = $siang = $sore = 0;
        foreach ($tamuWaktu as $t) {
            $jam = (int) Carbon::parse($t->tanggal_waktu)->format('H');
            if ($jam < 12) $pagi++;
            elseif ($jam < 15) $siang++;
            else $sore++;
        }
        $maxTren = max($pagi, $siang, $sore, 1);

        // ===================== INFORMASI PENTING (REAL-TIME) =====================

        // Pertemuan belum ditangani dengan jam paling awal pada tanggal terpilih.
        // Tidak dibatasi "harus di masa depan" agar konsisten dengan jumlah
        // $menungguTanggal — kalau ada yang belum ditangani, ini harus ikut muncul
        // meskipun jam kedatangannya sudah lewat.
        $pertemuanTerdekat = TamuModel::whereDate('tanggal_waktu', $tanggalPilih)
            ->where('status', 'belum_ditangani')
            ->orderBy('tanggal_waktu')
            ->first();

        return view('admin.dashboard', [
            'title'               => 'Dashboard Admin - PTSP Guest Form',
            'activeMenu'          => 'dashboard',
            'tanggalPilih'        => $tanggalPilih,
            'totalTamu'           => $totalTamu,
            'totalTamuHariIni'    => $totalTamuTanggal,
            'persenNaik'          => $persenNaik,
            'tamuHariIni'         => $tamuTanggal,
            'menungguHariIni'     => $menungguTanggal,
            'tren'                => compact('pagi', 'siang', 'sore', 'maxTren'),
            'pertemuanTerdekat'   => $pertemuanTerdekat,
        ]);
    }
}