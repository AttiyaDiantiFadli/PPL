<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::all();

        return view('admin.Data Dosen.data-dosen', ['dosens' => $dosens]);
    }

    public function tambah()
    {
        return view('admin.Data Dosen.tambah');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nip' => 'required',
            'nama' => 'required',
            'email' => 'required|email',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png',
        ]);

        $foto_file = $request->file('foto');

        if ($foto_file) {
            $foto_ekstensi = $foto_file->getClientOriginalExtension();
            $nip_lowercase = Str::lower($data['nip']);
            $foto_nama = $nip_lowercase . date('ymdhis') . "." . $foto_ekstensi;
            $foto_file->move(public_path('Foto Dosen'), $foto_nama);

            $data['foto'] = $foto_nama;
        } else {
            $data['foto'] = null;
        }

        $newDosen = Dosen::create($data);

        return redirect(route('data-dosen.index'))->with('success', 'Data Dosen berhasil disimpan.');
    }

    public function edit(Dosen $dosen)
    {
        return view('admin.Data Dosen.edit', ['dosen' => $dosen]);
    }

    public function update(Dosen $dosen, Request $request)
    {
        $data = $request->validate([
            'nip' => 'required',
            'nama' => 'required',
            'email' => 'required|email',
        ]);

        if ($request->hasFile('foto')) {
            $request->validate([
                'foto' => 'nullable|image|mimes:jpeg,jpg,png',
            ]);
            $foto_file = $request->file('foto');
            $foto_ekstensi = $foto_file->getClientOriginalExtension();
            $npm_lowercase = Str::lower($data['nip']);
            $foto_nama = $npm_lowercase . date('ymdhis') . "." . $foto_ekstensi;
            $foto_file->move(public_path('Foto Dosen'), $foto_nama);

            if ($dosen->foto && file_exists(public_path('Foto Dosen') . '/' . $dosen->foto)) {
                unlink(public_path('Foto Dosen') . '/' . $dosen->foto);
            }

            $data['foto'] = $foto_nama;
        }

        if ($request->has('hapus_foto') && $dosen->foto) {
            // Hapus avatar dari penyimpanan fisik
            if (file_exists(public_path('Foto Dosen') . '/' . $dosen->foto)) {
                unlink(public_path('Foto Dosen') . '/' . $dosen->foto);
            }

            // Hapus referensi avatar dari database
            $data['foto'] = null;
        }

        $dosen->update($data);

        return redirect(route('data-dosen.index'))->with('success', 'Data Dosen Telah Berhasil di Update');
    }

    public function hapus(Dosen $dosen)
    {
        if ($dosen->foto && file_exists(public_path('Foto Dosen') . '/' . $dosen->foto)) {
            unlink(public_path('Foto Dosen') . '/' . $dosen->foto);
        }

        $dosen->delete();

        return redirect(route('data-dosen.index'))->with('success', 'Data Dosen Telah Berhasil di Hapus');
    }

    public function rekapitulasi($id)
    {
        // Ambil data dosen berdasarkan id yang diterima
        $dosen = Dosen::findOrFail($id);

        // Ambil data skripsi terkait dengan dosen
        // Misalnya, jika dosen membimbing beberapa mahasiswa, kita ambil data skripsi yang relevan
        $skripsis = $dosen->skripsis()->with(['mahasiswa', 'bimbingans', 'dosen1'])->get();

        // Kembalikan view dengan data dosen dan skripsi
        return view('admin.Data Dosen.rekapitulasi', [
            'dosen' => $dosen,
            'skripsis' => $skripsis
        ]);
    }
}
