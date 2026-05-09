<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        $totalKegiatan = DB::table('kegiatans')->count();
        $avgProgres = $totalKegiatan > 0 ? round(DB::table('kegiatans')->avg('progres')) : 0;
        $totalUsers = DB::table('users')->where('is_active', 1)->count();
        
        $allNilai = [];
        $evaluasis = DB::table('evaluasis')->get();
        foreach ($evaluasis as $eval) {
            $nilai = json_decode($eval->nilai, true);
            if (is_array($nilai)) {
                $allNilai = array_merge($allNilai, $nilai);
            }
        }
        $avgEvaluasi = count($allNilai) > 0 ? round(array_sum($allNilai) / count($allNilai), 1) : null;
        
        $kegiatans = DB::table('kegiatans')->orderBy('created_at', 'desc')->get();
        foreach ($kegiatans as $k) {
            $eval = DB::table('evaluasis')->where('kegiatan_id', $k->id)->first();
            if ($eval) {
                $nilaiArray = json_decode($eval->nilai, true);
                $k->nilai_rata = $nilaiArray ? array_sum($nilaiArray) / 5 : null;
            } else {
                $k->nilai_rata = null;
            }
        }
        
        return view('laporan.index', compact('totalKegiatan', 'avgProgres', 'totalUsers', 'avgEvaluasi', 'kegiatans'));
    }
}