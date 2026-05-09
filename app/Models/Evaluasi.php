<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluasi extends Model
{
    protected $table = 'evaluasis';
    
    protected $fillable = ['kegiatan_id', 'nilai', 'catatan', 'penilai'];
}