<?php

namespace App\Http\Controllers;

use App\Karyawan;
use App\Departemen;
use App\LogKeluarMasuk;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $tanggalHariIni = date('Y-m-d');

        $totalKaryawan = Karyawan::count();
        $totalDepartemen = Departemen::count();

        $totalLogHariIni = LogKeluarMasuk::where('tanggal', $tanggalHariIni)->count();

        $totalMasukHariIni = LogKeluarMasuk::where('tanggal', $tanggalHariIni)
            ->where('status', 'Masuk')
            ->count();

        $totalKeluarHariIni = LogKeluarMasuk::where('tanggal', $tanggalHariIni)
            ->where('status', 'Keluar')
            ->count();

        $logTerbaru = LogKeluarMasuk::with(['karyawan', 'user'])
            ->orderBy('tanggal', 'DESC')
            ->orderBy('jam', 'DESC')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'totalKaryawan',
            'totalDepartemen',
            'totalLogHariIni',
            'totalMasukHariIni',
            'totalKeluarHariIni',
            'logTerbaru'
        ));
    }
}