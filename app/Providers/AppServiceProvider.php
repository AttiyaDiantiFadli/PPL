<?php

namespace App\Providers;

use App\Models\Skripsi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layout.layout-admin', 'other.layouts.*'], function ($view) {
            $user = Auth::user();
    
            // Mengambil semua skripsi beserta jadwalnya
            $skripsis = Skripsi::with('jadwal', 'mahasiswa')->get();
            $mahasiswas = $skripsis->pluck('mahasiswa')->unique();
    
            // Filter skripsi berdasarkan progres untuk setiap tahap
            $skripsiTanpaSeminarProposal = $skripsis->filter(function ($skripsi) {
                return $skripsi->progres >= 60 && 
                       $skripsi->jadwal->where('jenis', 'Seminar Proposal')->count() === 0;
            });
    
            $skripsiTanpaSeminarHasil = $skripsis->filter(function ($skripsi) {
                $hasSeminarProposal = $skripsi->jadwal->where('jenis', 'Seminar Proposal')->count() > 0;
                return $skripsi->progres >= 80 && 
                       $hasSeminarProposal && 
                       $skripsi->jadwal->where('jenis', 'Seminar Hasil')->count() === 0;
            });
    
            $skripsiTanpaSidangSkripsi = $skripsis->filter(function ($skripsi) {
                $hasSeminarHasil = $skripsi->jadwal->where('jenis', 'Seminar Hasil')->count() > 0;
                return $skripsi->progres == 100 && 
                       $hasSeminarHasil && 
                       $skripsi->jadwal->where('jenis', 'Sidang Skripsi')->count() === 0;
            });
    
            $skripsiTanpaUjiKompetensi = $skripsis->filter(function ($skripsi) {
                $hasSeminarProposal = $skripsi->jadwal->where('jenis', 'Seminar Proposal')->count() > 0;
                $hasSeminarHasil = $skripsi->jadwal->where('jenis', 'Seminar Hasil')->count() > 0;
                $hasSidangSkripsi = $skripsi->jadwal->where('jenis', 'Sidang Skripsi')->count() > 0;
    
                // Notifikasi Uji Kompetensi jika semua seminar/sidang sudah selesai
                return $hasSeminarProposal && $hasSeminarHasil && $hasSidangSkripsi &&
                       $skripsi->jadwal->where('jenis', 'Uji Kompetensi')->count() === 0;
            });
    
            // Menghitung jumlah skripsi yang belum memiliki jadwal untuk setiap jenis
            $jumlahSkripsiTanpaSeminarProposal = $skripsiTanpaSeminarProposal->count();
            $jumlahSkripsiTanpaSeminarHasil = $skripsiTanpaSeminarHasil->count();
            $jumlahSkripsiTanpaSidangSkripsi = $skripsiTanpaSidangSkripsi->count();
            $jumlahSkripsiTanpaUjiKompetensi = $skripsiTanpaUjiKompetensi->count();
    
            // Menambahkan data ke view layout-admin
            $view->with([
                'user' => $user,
                'mahasiswas' => $mahasiswas,
                'jumlahSkripsiTanpaSeminarProposal' => $jumlahSkripsiTanpaSeminarProposal,
                'jumlahSkripsiTanpaSeminarHasil' => $jumlahSkripsiTanpaSeminarHasil,
                'jumlahSkripsiTanpaSidangSkripsi' => $jumlahSkripsiTanpaSidangSkripsi,
                'jumlahSkripsiTanpaUjiKompetensi' => $jumlahSkripsiTanpaUjiKompetensi,
            ]);
        });
    }
    
    
}
