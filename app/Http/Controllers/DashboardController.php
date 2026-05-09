<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKegiatan = DB::table('kegiatans')->count();
        $aktif = DB::table('kegiatans')->where('status', 'Berlangsung')->count();
        $selesai = DB::table('kegiatans')->where('status', 'Selesai')->count();
        
        $kegiatanSelesaiIds = DB::table('kegiatans')->where('status', 'Selesai')->pluck('id')->toArray();
        $sudahDievaluasi = DB::table('evaluasis')->pluck('kegiatan_id')->toArray();
        $evalPending = count(array_diff($kegiatanSelesaiIds, $sudahDievaluasi));
        
        $recentKegiatan = DB::table('kegiatans')->orderBy('created_at', 'desc')->limit(5)->get();
        
        $perencanaan = DB::table('kegiatans')->where('status', 'Perencanaan')->count();
        $persiapan = DB::table('kegiatans')->where('status', 'Persiapan')->count();
        $berlangsung = DB::table('kegiatans')->where('status', 'Berlangsung')->count();
        $statusSelesai = DB::table('kegiatans')->where('status', 'Selesai')->count();

        $statusData = [$perencanaan, $persiapan, $berlangsung, $statusSelesai];
        $statusLabels = ['Perencanaan', 'Persiapan', 'Berlangsung', 'Selesai'];
        
        return view('dashboard', compact(
            'totalKegiatan', 'aktif', 'selesai', 'evalPending',
            'recentKegiatan', 'statusData', 'statusLabels'
        ));
    }
}