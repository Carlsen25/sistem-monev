<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatans = DB::table('kegiatans')->orderBy('created_at', 'desc')->get();
        return view('kegiatan.index', compact('kegiatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'tanggal_mulai' => 'required|date',
            'pic' => 'required',
        ]);

        $jobdesc = [];
        if ($request->jobdesc) {
            $lines = explode("\n", $request->jobdesc);
            foreach ($lines as $line) {
                if (trim($line)) {
                    $jobdesc[] = ['label' => trim($line), 'done' => false];
                }
            }
        }

        DB::table('kegiatans')->insert([
            'nama' => $request->nama,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'pic' => $request->pic,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status ?? 'Perencanaan',
            'progres' => $request->progres ?? 0,
            'jobdesc' => json_encode($jobdesc),
            'created_by' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'tanggal_mulai' => 'required|date',
            'pic' => 'required',
        ]);

        $jobdesc = [];
        if ($request->jobdesc) {
            $lines = explode("\n", $request->jobdesc);
            foreach ($lines as $line) {
                if (trim($line)) {
                    $jobdesc[] = ['label' => trim($line), 'done' => false];
                }
            }
        }

        DB::table('kegiatans')->where('id', $id)->update([
            'nama' => $request->nama,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'pic' => $request->pic,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
            'progres' => $request->progres ?? 0,
            'jobdesc' => json_encode($jobdesc),
            'updated_at' => now(),
        ]);

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui');
    }

    public function destroy($id)
    {
        DB::table('kegiatans')->where('id', $id)->delete();
        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan dihapus');
    }

    public function updateProgres(Request $request, $id)
    {
        $kegiatan = DB::table('kegiatans')->where('id', $id)->first();
        
        DB::table('kegiatans')->where('id', $id)->update([
            'progres' => $request->progres,
            'status' => $request->status,
            'updated_at' => now(),
        ]);

        if ($request->catatan) {
            $catatan = json_decode($kegiatan->catatan, true) ?? [];
            $catatan[] = ['tgl' => now()->format('d/m/Y'), 'text' => $request->catatan];
            DB::table('kegiatans')->where('id', $id)->update(['catatan' => json_encode($catatan)]);
        }

        return redirect()->back()->with('success', 'Progres berhasil diperbarui');
    }

    public function getKegiatan($id)
    {
        $kegiatan = DB::table('kegiatans')->where('id', $id)->first();
        if ($kegiatan) {
            $kegiatan->jobdesc = json_decode($kegiatan->jobdesc, true) ?? [];
        }
        return response()->json($kegiatan);
    }
}