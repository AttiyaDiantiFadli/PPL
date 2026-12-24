<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;

class RekapitulasiDosenController extends Controller
{
    public function index()
    {
        $skripsis = Skripsi::with(['mahasiswa', 'dosen1'])->get();

        // Mengambil data dosen beserta jumlah mahasiswa bimbingan dan rata-rata progres
        $dosens = Dosen::withRekapitulasi()->paginate(10); // Mengambil data dosen dengan pagination

        // Menghitung total progres dan total mahasiswa bimbingan
        $totalProgres = 0;
        $totalMahasiswa = 0;

        // Menghitung total progres dan jumlah mahasiswa
        foreach ($dosens as $dosen) {
            $totalProgres += $dosen->skripsis_avg_progres * $dosen->skripsis_count; // total progres
            $totalMahasiswa += $dosen->skripsis_count; // total mahasiswa
        }

        // Menghitung rata-rata progres secara keseluruhan
        $rataRataProgres = $totalMahasiswa > 0 ? $totalProgres / $totalMahasiswa : 0;

        dd($rataRataProgres, $dosens);

        return view('Admin.Data Dosen.rekapitulasi', compact('skripsis', 'dosens','rataRataProgres'));
    }

    public function rekapitulasi($id)
    {
        $dosen = Dosen::find($id); 

        return view('Admin.Data Dosen.rekapitulasi', compact('dosen'));
    }
}
