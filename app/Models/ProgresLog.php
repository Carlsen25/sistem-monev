<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgresLog extends Model
{
    protected $table = 'progres_logs';
    
    protected $fillable = [
        'kegiatan_id', 'progres_sebelum', 'progres_sesudah',
        'status_sebelum', 'status_sesudah', 'catatan', 'updated_by'
    ];
}