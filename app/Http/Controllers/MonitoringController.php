<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    public function index()
    {
        $kegiatans = DB::table('kegiatans')->orderBy('created_at', 'desc')->get();
        return view('monitoring.index', compact('kegiatans'));
    }
}