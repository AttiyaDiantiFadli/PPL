<?php

namespace App\Http\Controllers;

use App\Models\Bab;
use App\Models\KomentarRevisi;
use App\Models\Bimbingan;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Skripsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BimbinganMahasiswaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;

        // Mahasiswa belum mengisi data diri -> arahkan ke form registrasi
        if (! $mahasiswa) {
            return redirect()->route('data-diri')
                ->with('info', 'Silakan lengkapi data diri terlebih dahulu.');
        }

        // Ambil bimbingan terbaru
        //  $bimbingans = $mahasiswa->bimbingans()->orderBy('created_at', 'desc')->get();
        $bimbingans = $mahasiswa->bimbingans()->with('komentarRevisis', 'bab', 'dosen')->orderBy('created_at', 'desc')->get();

        // Pisahkan bimbingan terbaru dan riwayat bimbingan
        $terbaruBimbingan = $bimbingans->shift(); // Mengambil bimbingan terbaru
        $riwayatBimbingan = $bimbingans; // Riwayat bimbingan yang lainnya

        // Mengambil riwayat bimbingan beserta komentar revisinya
        // $riwayatBimbingan = Bimbingan::with('KomentarRevisi')->where('mahasiswa_id', Auth::id())->get(); // Filter berdasarkan mahasiswa yang sedang login 

        return view('mahasiswa.bimbingan', [
            'user' => $user,
            'mahasiswa' => $mahasiswa,
            'terbaruBimbingan' => $terbaruBimbingan,
            'riwayatBimbingan' => $riwayatBimbingan, // Menampilkan riwayat bimbingan dengan komentar revisinya
            'bimbingans' => $bimbingans,
        ]);
    }

    public function simpan(Request $request)
    {
        // dd($request);
        $data = $request->validate([
            'nama' => 'required|string',
            'tanggal' => 'required|date',
            'mahasiswa_id' => 'required',
            'dospem_id' => 'required',
            'bab_id' => 'required',
        ], [
            'tanggal.required' => 'Tanggal harus diisi.',
            'dospem_id.required' => 'Dosen pembimbing harus dipilih.',
            'bab_id.required' => 'Bab harus dipilih.',
        ]);

        $skripsi = Skripsi::where('mahasiswa_id', $data['mahasiswa_id'])->first();
        $data['skripsi_id'] = $skripsi->id;

        $newBimbingan = Bimbingan::create($data);

        return redirect(route('bimbingan-mahasiswa'))->with('success', 'Bimbingan berhasil ditambahkan');
    }
}
