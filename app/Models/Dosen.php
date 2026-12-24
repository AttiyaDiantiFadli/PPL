<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $fillable = [
        'nip',
        'nama',
        'email',
        'foto'
    ];


    public function skripsis()
    {
        return $this->hasMany(Skripsi::class, 'dosen1_id');
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'nip', 'npm');
    }

    public function bimbingans()
    {
        return $this->hasMany(Bimbingan::class, 'dospem_id');
    }

    public function rekapitulasi()
    {
        return $this->hasMany(Rekapitulasi::class);
    }

    public function scopeWithRekapitulasi($query)
    {
        return $query->withCount('skripsis') // Menghitung jumlah mahasiswa yang dibimbing
            ->withAvg('skripsis', 'progres'); // Menghitung rata-rata progres skripsi
    }

    public function hitungRataRataProgres(): float
    {
        // Cek jika dosen memiliki mahasiswa yang dibimbing
        if ($this->skripsis()->count() > 0) {
            // Menghitung rata-rata progres
            return $this->skripsis()->avg('progres');
        }

        // Jika tidak ada mahasiswa, kembalikan 0
        return 0;
    }

    public function komentarRevisi()
    {
        return $this->hasMany(KomentarRevisi::class, 'dosen_id');
    }
}
