<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'skripsi_id',
        'jenis',
        'penguji_id',
        'penguji2_id',
        'penguji3_id',
    ];

    public function skripsi()
    {
        return $this->belongsTo(Skripsi::class);
    }

    public function penguji()
    {
        return $this->belongsTo(Dosen::class, 'penguji_id');
    }


    public function penguji2()
    {
        return $this->belongsTo(Dosen::class, 'penguji2_id');
    }

    public function penguji3()
    {
        return $this->belongsTo(Dosen::class, 'penguji3_id');
    }
}
