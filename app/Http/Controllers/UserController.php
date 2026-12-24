<?php

namespace App\Http\Controllers;

use App\Models\Bab;
use App\Models\Bimbingan;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Skripsi;
use App\Models\Subbab;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    function landingpage()
    {
        $progres = Skripsi::orderby('progres', 'desc')->get();
        $result = $progres->groupBy('progres')
            ->map(function ($group) {
                return $group->count();
            });
        $outputData = [];

        foreach ($result as $x => $y) {
            $color = '#8592a3'; // Default color for 0
            if ($x > 0 && $x <= 50) {
                $color = '#ffab00'; // Yellow color for 1-50
            } elseif ($x >= 51 && $x <= 99) {
                $color = '#007bff'; // Blue color for 51-99
            } elseif ($x == 100) {
                $color = '#71dd37'; // Green color for 100
            }

            $outputData[] = [
                'x' => 'Progres ' . $x . '%',
                'y' => $y,
                'color' => $color, // Set color based on progress value
            ];
        }

        // echo json_encode(['data' => $outputData], JSON_PRETTY_PRINT);
        // dd($outputData);
        // dd($proges);
        return view('landing-page', ['result' => $outputData]);
    }

    public function mahasiswa()
    {
        $user = Auth::user();

        // Periksa apakah data mahasiswa sudah lengkap
        if ($user->mahasiswa) {
            $mahasiswa = $user->mahasiswa;

            // Cek jika data mahasiswa belum lengkap (misalnya: npm, nama, email, semester, dll.)
            if (empty($mahasiswa->npm) || empty($mahasiswa->nama) || empty($mahasiswa->email) || empty($mahasiswa->skripsi->judul) || empty($mahasiswa->skripsi->dosen1_id)) {
                // Jika ada data yang belum lengkap, arahkan ke form pengisian biodata
                return redirect()->route('data-diri')->with('error', 'Data Anda belum lengkap. Silakan lengkapi data diri Anda.');
            }

            // Periksa apakah mahasiswa memiliki data skripsi
            $skripsi = $mahasiswa->skripsi;

            // Jika skripsi tidak ada, arahkan ke halaman pengisian data skripsi
            if (!$skripsi) {
                return redirect()->route('data-diri')->with('error', 'Anda belum memiliki data skripsi. Silakan lengkapi data skripsi Anda.');
            }

            $dosen1 = $skripsi->dosen1;
            $jadwals = $skripsi->jadwal;
            $babs = Bab::all();
            $subBabs = Subbab::with('bab')->get();
            $bimbingans = $mahasiswa->bimbingans()->orderBy('created_at', 'desc')->get();
            $jumlahBimbingan = $bimbingans->count() + 1;
            $terbaruBimbingan = $bimbingans->shift();

            // Tampilkan halaman dashboard mahasiswa jika data lengkap
            return view('mahasiswa.index', [
                'user' => $user,
                'mahasiswa' => $mahasiswa,
                'skripsi' => $skripsi,
                'dosen1' => $dosen1,
                'jadwals' => $jadwals,
                'babs' => $babs,
                'subBabs' => $subBabs,
                'terbaruBimbingan' => $terbaruBimbingan,
                'bimbingans' => $jumlahBimbingan,
            ])->with('layout', 'layout.layout-mahasiswa');
        } else {
            $dosens = Dosen::all();

            // Tampilkan halaman pengisian data diri jika mahasiswa belum terdaftar
            return view('mahasiswa.registrasi.data-diri', [
                'user' => $user,
                'dosens' => $dosens,
            ]);
        }
    }



    function dosen()
    {
        // Mendapatkan user yang sedang login
        $user = Auth::user();

        // Mendapatkan data dosen terkait dengan user
        $dosen = $user->dosen;

        // Ambil bimbingan yang sedang menunggu konfirmasi
        $bimbingans = Bimbingan::where('dospem_id', $dosen->id)
            ->where('status', 'menunggu konfirmasi')
            ->get();

        // menghitung jumlah bimbingan yang sedang menunggu konfirmasi
        $notif = $bimbingans->count();

        // Mendapatkan skripsi yang memiliki salah satu dosen pembimbing sesuai dengan dosen yang sedang login
        $skripsis = Skripsi::whereHas('dosen1', function ($query) use ($dosen) {
            $query->where('id', $dosen->id);
        })
            ->with(['mahasiswa', 'dosen1', 'jadwal'])
            ->get();

        // Memisahkan skripsi menjadi dua kelompok: satu dengan jadwal dan satu tanpa jadwal
        $skripsiDenganJadwal = $skripsis->filter(function ($skripsi) {
            return $skripsi->jadwal->isNotEmpty();
        });

        $mahasiswajumlah = $skripsis->count();
        $skripsiSelesai = $skripsis->where('progres', 100)->count();

        // dd($skripsiDenganJadwal);


        // Mengembalikan view dengan data yang diperbarui
        return view('dosen.index', [
            'user' => $user,
            'dosen' => $dosen,
            'skripsis' => $skripsis,
            'mahasiswajumlah' => $mahasiswajumlah,
            'skripsiSelesai' => $skripsiSelesai,
            'skripsiDenganJadwal' => $skripsiDenganJadwal,
            'notif' => $notif,
        ])->with('layout', 'layout.layout-dosen');
    }
    function admin()
    {
        $user = Auth::user();
        $mahasiswajumlah = Mahasiswa::count();

        $skripsijumlah = Skripsi::count();
        $skripsiBelum = Skripsi::where('progres', '<', 100)->count();
        $skripsiSelesai = Skripsi::where('progres', 100)->count();

        if ($skripsijumlah != 0) {
            $presentaseSkripsiSelesai = ($skripsijumlah - $skripsiBelum) / $skripsijumlah * 100;
        } else {
            $presentaseSkripsiSelesai = 0;
        }

        $skripsibelumJadwal =
            Skripsi::where('progres', 100)
            ->doesntHave('jadwal')
            ->count();

        // Ambil skripsi dengan progres 100% beserta jadwalnya
        $skripsis = Skripsi::where('progres', 100)->with('jadwal', 'mahasiswa')->get();

        // Filter skripsi yang belum memiliki jadwal 'Seminar Proposal'
        $skripsiTanpaSeminarProposal = $skripsis->filter(function ($skripsi) {
            return $skripsi->jadwal->where('jenis', 'Seminar Proposal')->count() === 0;
        });

        // Filter skripsi yang belum memiliki jadwal 'Seminar Hasil'
        $skripsiTanpaSeminarHasil = $skripsis->filter(function ($skripsi) {
            return $skripsi->jadwal->where('jenis', 'Seminar Hasil')->count() === 0;
        });

        // Filter skripsi yang belum memiliki jadwal 'Sidang Skripsi'
        $skripsiTanpaSidangSkripsi = $skripsis->filter(function ($skripsi) {
            $jadwalSeminarHasil = $skripsi->jadwal->where('jenis', 'Seminar Hasil')->first();
            if ($jadwalSeminarHasil) {
                $tanggalSeminarHasilLewat = now()->gte($jadwalSeminarHasil->tanggal);
                return $tanggalSeminarHasilLewat;
            }
            return false;
        });

        // Filter skripsi yang belum memiliki jadwal 'Uji Kompetensi'
        $skripsiTanpaUjiKompetensi = $skripsis->filter(function ($skripsi) {
            return $skripsi->jadwal->where('jenis', 'Uji Kompetensi')->count() === 0;
        });

        // Menghitung jumlah skripsi yang belum memiliki jadwal untuk setiap jenis
        $jumlahSkripsiTanpaSeminarProposal = $skripsiTanpaSeminarProposal->count();
        $jumlahSkripsiTanpaSeminarHasil = $skripsiTanpaSeminarHasil->count();
        $jumlahSkripsiTanpaSidangSkripsi = $skripsiTanpaSidangSkripsi->count();
        $jumlahSkripsiTanpaUjiKompetensi = $skripsiTanpaUjiKompetensi->count();

        // Mengirim data ke view
        return view('admin.index', [
            'user' => $user,
            'skripsibelumJadwal' => $skripsibelumJadwal,
            'skripsiSelesai' => $skripsiSelesai,
            'skripsijumlah' => $skripsijumlah,
            'presentaseSkripsiSelesai' => $presentaseSkripsiSelesai,
            'mahasiswajumlah' => $mahasiswajumlah,
            'jumlahSkripsiTanpaSeminarProposal' => $jumlahSkripsiTanpaSeminarProposal,
            'jumlahSkripsiTanpaSeminarHasil' => $jumlahSkripsiTanpaSeminarHasil,
            'jumlahSkripsiTanpaSidangSkripsi' => $jumlahSkripsiTanpaSidangSkripsi,
            'jumlahSkripsiTanpaUjiKompetensi' => $jumlahSkripsiTanpaUjiKompetensi,
        ])->with('layout', 'layout.admin-layout');
    }
}
