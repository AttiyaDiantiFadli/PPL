<?php

namespace App\Http\Controllers;

use App\Models\Bimbingan;
use App\Models\Skripsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\KomentarRevisi;

class BimbinganDosenController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $dosen = $user->dosen;

        // Ambil bimbingan yang sedang menunggu konfirmasi
        $bimbingans = Bimbingan::where('dospem_id', $dosen->id)
            ->where('status', 'menunggu konfirmasi')
            ->get();
        // menghitung jumlah bimbingan yang sedang menunggu konfirmasi
        $notif = $bimbingans->count();

        // Inisialisasi array untuk menyimpan riwayat bimbingan mahasiswa
        $riwayatmahasiswas = [];

        // Loop melalui bimbingans untuk mengumpulkan riwayat bimbingan
        foreach ($bimbingans as $bimbingan) {
            $mahasiswa = $bimbingan->mahasiswa;

            // Ambil semua bimbingan untuk mahasiswa dengan dosen ini
            $riwayatBimbingans = Bimbingan::where('mahasiswa_id', $mahasiswa->id)
                ->where('dospem_id', $dosen->id)
                ->get();

            // Tambahkan data ke array riwayatmahasiswas
            $riwayatmahasiswas[$mahasiswa->id] = [
                'mahasiswa' => $mahasiswa,
                'riwayatBimbingans' => $riwayatBimbingans,
            ];
        }

        // Return view with data
        return view('dosen.bimbingan', [
            'user' => $user,
            'dosen' => $dosen,
            'bimbingans' => $bimbingans,
            'riwayatmahasiswas' => $riwayatmahasiswas,
            'notif' => $notif,
        ])->with('layout', 'layout.layout-dosen');
    }


    public function hasilBimbingan(Request $request)
    {
        // Validasi input
        $request->validate([
            'hasil' => 'required|in:acc,revisi',
            'komentar' => 'required_if:hasil,revisi|string|max:500',
        ]);

        $bimbinganId = $request->input('bimbingan_id');
        $hasil = $request->input('hasil');
        $bimbingan = Bimbingan::find($bimbinganId);
        $komentar = $request->input('komentar'); // Input komentar

        if (!$bimbingan) {
            return redirect()->back()->with('error', 'Bimbingan tidak ditemukan.');
        }

        if ($hasil == 'acc') {
            $progres = $bimbingan->skripsi->progres;
            $babName = $bimbingan->bab->nama;

            // Definisikan nilai progres untuk setiap Bab
            $progressValues = [
                'Bab 1' => 20,
                'Bab 2' => 20,
                'Bab 3' => 20,
                'Bab 4' => 20,
                'Bab 5' => 20,
            ];

            // Tambahkan progres berdasarkan bab yang dipilih
            if (array_key_exists($babName, $progressValues)) {
                $progres += $progressValues[$babName];
            }

            // Pastikan progres tidak melebihi 100
            $progres = min($progres, 100);

            // Update progres skripsi
            $bimbingan->skripsi->progres = $progres;
            $bimbingan->skripsi->save();

            $message = 'Bimbingan berhasil di ACC';
        } elseif ($hasil == 'revisi') {
            // Tambahkan komentar revisi
            KomentarRevisi::create([
                'bimbingan_id' => $bimbingan->id,
                'dosen_id' => Auth::user()->dosen->id, // ID dosen saat ini
                'komentar' => $komentar,
            ]);
            $message = 'Hasil Bimbingan adalah Revisi. Komentar telah ditambahkan.';
        }

        // Update status bimbingan
        $bimbingan->status = $hasil;
        $bimbingan->save();

        // Kembalikan ke halaman sebelumnya dengan pesan
        return redirect()->back()->with('message', $message);
    }
}
