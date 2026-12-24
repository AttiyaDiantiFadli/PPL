<?php

namespace App\Http\Controllers;

use App\Models\Bab;
use App\Models\Bimbingan;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Skripsi;
use Illuminate\Http\Request;

class BimbinganAdminController extends Controller
{
    public function index()
    {
        // Mendapatkan semua data bimbingan
        $bimbingans = Bimbingan::all();

        // Mendapatkan bimbingan terbaru berdasarkan tanggal
        $terbaruBimbingan = Bimbingan::orderBy('tanggal', 'desc')->first();

        return view('admin.bimbingan.bimbingan', [
            'bimbingans' => $bimbingans,
            'terbaruBimbingan' => $terbaruBimbingan,
        ]);
    }


    public function tambah()
    {
        $mahasiswas = Mahasiswa::all();
        $dosens = Dosen::all();
        $babs = Bab::all();
        return view('admin.bimbingan.tambah', [
            'mahasiswas' => $mahasiswas,
            'dosens' => $dosens,
            'babs' => $babs,
        ]);
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required',
            'tanggal' => 'required',
            'mahasiswa_id' => 'required',
            'dospem_id' => 'required',
            'bab_id' => 'required',
            'status' => 'required',
        ]);

        $mahasiswa = Mahasiswa::where('npm', $data['mahasiswa_id'])->first();
        $data['mahasiswa_id'] = $mahasiswa->id;

        $skripsi = Skripsi::where('mahasiswa_id', $data['mahasiswa_id'])->first();
        $data['skripsi_id'] = $skripsi->id;

        $dosen = Dosen::where('nip', $data['dospem_id'])->first();
        $data['dospem_id'] = $dosen->id;

        $newBimbingan = Bimbingan::create($data);

        if ($data['status'] == 'acc') {
            $this->updateSkripsiProgress($skripsi, $data['bab_id']);
        }

        return redirect(route('bimbingan-admin.index'))->with('success', 'Data Bimbingan berhasil disimpan.');
    }

    private function updateSkripsiProgress($skripsi, $babId)
    {
        $progressValues = [
            'Bab 1' => 20,
            'Bab 2' => 20,
            'Bab 3' => 20,
            'Bab 4' => 20,
            'Bab 5' => 20,
        ];

        $bab = Bab::find($babId);

        if ($bab) {
            $skripsi->progres += $progressValues[$bab->nama] ?? 0;
            $skripsi->progres = min($skripsi->progres, 100);
            $skripsi->save();
        }
    }

    public function edit(Bimbingan $bimbingan)
    {
        $mahasiswas = Mahasiswa::all();
        $dosens = Dosen::all();
        $babs = Bab::all();

        // Mendapatkan bimbingan terbaru berdasarkan tanggal
        $terbaruBimbingan = Bimbingan::orderBy('tanggal', 'desc')->first();

        // Riwayat bimbingan mahasiswa yang sedang diedit
        $riwayatBimbingan = Bimbingan::where('mahasiswa_id', $bimbingan->mahasiswa_id)->get();

        return view('admin.bimbingan.edit', [
            'bimbingan' => $bimbingan,
            'mahasiswas' => $mahasiswas,
            'dosens' => $dosens,
            'babs' => $babs,
            'terbaruBimbingan' => $terbaruBimbingan,
            'riwayatBimbingan' => $riwayatBimbingan,
        ]);
    }


    public function update(Request $request, Bimbingan $bimbingan)
    {
        $data = $request->validate([
            'nama' => 'required',
            'tanggal' => 'required',
            'mahasiswa_id' => 'required',
            'dospem_id' => 'required',
            'bab_id' => 'required',
            'status' => 'required',
        ]);

        $mahasiswa = Mahasiswa::where('npm', $data['mahasiswa_id'])->first();
        $data['mahasiswa_id'] = $mahasiswa->id;

        $skripsi = Skripsi::where('mahasiswa_id', $data['mahasiswa_id'])->first();
        $data['skripsi_id'] = $skripsi->id;

        $dosen = Dosen::where('nip', $data['dospem_id'])->first();
        $data['dospem_id'] = $dosen->id;

        $previousStatus = $bimbingan->status;

        $bimbingan->update($data);

        if ($data['status'] == 'acc') {
            $this->updateSkripsiProgress($skripsi, $data['bab_id']);
        }

        if ($previousStatus == 'acc' && ($data['status'] == 'revisi' || $data['status'] == 'menunggu konfirmasi')) {
            $this->deductSkripsiProgress($skripsi, $data['bab_id']);
        }

        return redirect(route('bimbingan-admin.index'))->with('success', 'Data Bimbingan berhasil diperbarui.');
    }

    private function deductSkripsiProgress($skripsi, $babId)
    {
        $progressValues = [
            'Bab 1' => 20,
            'Bab 2' => 20,
            'Bab 3' => 20,
            'Bab 4' => 20,
            'Bab 5' => 20,
        ];

        $bab = Bab::find($babId);

        if ($bab) {
            $skripsi->progres -= $progressValues[$bab->nama] ?? 0;
            $skripsi->progres = max($skripsi->progres, 0);
            $skripsi->save();
        }
    }

    public function hapus(Bimbingan $bimbingan)
    {
        $bimbingan->delete();
        return redirect(route('bimbingan-admin.index'))->with('success', 'Data Bimbingan berhasil dihapus.');
    }
}
