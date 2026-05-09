<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EvaluasiController extends Controller
{
    public function index()
    {
        $kegiatanSelesai = DB::table('kegiatans')
            ->where('status', 'Selesai')
            ->orderBy('tanggal_selesai', 'desc')
            ->get();
        
        foreach ($kegiatanSelesai as $k) {
            $evalExists = DB::table('evaluasis')->where('kegiatan_id', $k->id)->exists();
            $k->has_evaluasi = $evalExists;
        }
        
        $riwayatEvaluasi = DB::table('evaluasis')->orderBy('created_at', 'desc')->get();
        foreach ($riwayatEvaluasi as $eval) {
            $kegiatan = DB::table('kegiatans')->where('id', $eval->kegiatan_id)->first();
            $eval->kegiatan_nama = $kegiatan ? $kegiatan->nama : '-';
            $eval->nilai_array = json_decode($eval->nilai, true) ?? [0,0,0,0,0];
        }

        return view('evaluasi.index', compact('kegiatanSelesai', 'riwayatEvaluasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kegiatan_id' => 'required',
            'nilai' => 'required|array|size:5',
        ]);

        $exists = DB::table('evaluasis')->where('kegiatan_id', $request->kegiatan_id)->exists();
        if ($exists) {
            return response()->json(['error' => 'Evaluasi sudah ada'], 422);
        }

        DB::table('evaluasis')->insert([
            'kegiatan_id' => $request->kegiatan_id,
            'nilai' => json_encode($request->nilai),
            'catatan' => $request->catatan,
            'penilai' => Auth::user()->name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function getEvaluasi($id)
    {
        $evaluasi = DB::table('evaluasis')->where('kegiatan_id', $id)->first();
        if ($evaluasi) {
            $evaluasi->nilai = json_decode($evaluasi->nilai, true);
        }
        return response()->json($evaluasi);
    }
}