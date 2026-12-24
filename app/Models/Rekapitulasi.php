<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekapitulasi extends Model
{
    protected $table = 'rekapitulasi';

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }
    
}
