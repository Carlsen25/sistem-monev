<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatans';
    
    protected $fillable = [
        'nama', 'tanggal_mulai', 'tanggal_selesai', 'pic', 'lokasi',
        'deskripsi', 'status', 'progres', 'jobdesc', 'catatan', 'created_by'
    ];
    
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];
}