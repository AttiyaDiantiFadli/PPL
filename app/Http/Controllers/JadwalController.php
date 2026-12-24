<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Mahasiswa;
use App\Models\Skripsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

use App\Models\Dosen;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::with('skripsi.mahasiswa', 'skripsi.dosen1', 'penguji')->get();

        return view('admin.jadwal.jadwal', ['jadwals' => $jadwals]);
    }

    public function tambah(Request $request)
    {
        // Menentukan progres berdasarkan jenis status yang dipilih
        $jenisStatus = $request->query('jenis'); // Mendapatkan jenis dari query string
        $skripsis = Skripsi::with('jadwal', 'mahasiswa');

        // Filter mahasiswa berdasarkan progres
        if ($jenisStatus == 'Seminar Proposal') {
            // Menampilkan mahasiswa dengan progres 60% untuk Seminar Proposal
            $skripsis->where('progres', 60);
        } elseif ($jenisStatus == 'Seminar Hasil') {
            // Menampilkan mahasiswa dengan progres 80% untuk Seminar Hasil
            $skripsis->where('progres', 80);
        } elseif ($jenisStatus == 'Sidang Skripsi') {
            // Menampilkan mahasiswa dengan progres 100% untuk Sidang Skripsi
            $skripsis->where('progres', 100);
        } elseif ($jenisStatus == 'Uji Kompetensi') {
            // Memastikan ada 3 seminar/sidang dengan status selesai
            $skripsis->whereHas('jadwal', function ($query) {
                $query->whereIn('jenis', ['Seminar Proposal', 'Seminar Hasil', 'Sidang Skripsi'])
                    ->where('status', 'Selesai'); // Menggunakan status "Selesai"
            }, '>=', 3);  // Pastikan ada 3 jadwal dengan status 'Selesai
        }


        // Ambil data skripsi yang sudah sesuai dengan filter progres dan jenis status
        $skripsis = $skripsis->get();

        // Mengambil data dosen untuk penguji
        $dosens = Dosen::all();

        // Mengambil mahasiswa yang relevan sesuai skripsi yang terfilter
        $mahasiswas = $skripsis->pluck('mahasiswa')->unique();

        // Menghitung skripsi yang belum memiliki jadwal tertentu
        $skripsiTanpaSeminarProposal = $skripsis->filter(function ($skripsi) {
            return $skripsi->jadwal->where('jenis', 'Seminar Proposal')->count() === 0;
        });

        $skripsiTanpaSeminarHasil = $skripsis->filter(function ($skripsi) {
            return $skripsi->jadwal->where('jenis', 'Seminar Hasil')->count() === 0;
        });

        $skripsiTanpaSidangSkripsi = $skripsis->filter(function ($skripsi) {
            $jadwalSeminarHasil = $skripsi->jadwal->where('jenis', 'Seminar Hasil')->first();
            if ($jadwalSeminarHasil) {
                $tanggalSeminarHasilLewat = now()->gte($jadwalSeminarHasil->tanggal);
                return $tanggalSeminarHasilLewat && !$skripsi->jadwal->where('jenis', 'Sidang Skripsi')->count();
            }
            return false;
        });

        $skripsiTanpaUjiKompetensi = $skripsis->filter(function ($skripsi) {
            return $skripsi->jadwal->where('jenis', 'Uji Kompetensi')->count() === 0;
        });

        // Menghitung jumlah skripsi yang belum memiliki jadwal masing-masing
        $jumlahSkripsiTanpaSeminarProposal = $skripsiTanpaSeminarProposal->count();
        $jumlahSkripsiTanpaSeminarHasil = $skripsiTanpaSeminarHasil->count();
        $jumlahSkripsiTanpaSidangSkripsi = $skripsiTanpaSidangSkripsi->count();
        $jumlahSkripsiTanpaUjiKompetensi = $skripsiTanpaUjiKompetensi->count();

        // Menggunakan View::share untuk berbagi data ke layout
        View::share([
            'mahasiswas' => $mahasiswas,
            'dosens' => $dosens,
            'jumlahSkripsiTanpaSeminarProposal' => $jumlahSkripsiTanpaSeminarProposal,
            'jumlahSkripsiTanpaSeminarHasil' => $jumlahSkripsiTanpaSeminarHasil,
            'jumlahSkripsiTanpaSidangSkripsi' => $jumlahSkripsiTanpaSidangSkripsi,
            'jumlahSkripsiTanpaUjiKompetensi' => $jumlahSkripsiTanpaUjiKompetensi,
        ]);
        // Ambil data mahasiswa dari skripsi yang telah difilter


        return view('admin.jadwal.tambah', compact('mahasiswas'))->with('layout.layout-admin');
    }

    public function simpan(Request $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validate([
                'jenis' => 'required|in:Seminar Proposal,Seminar Hasil,Sidang Skripsi,Uji Kompetensi',
                'tanggal' => 'required|date',
                'skripsi_id' => 'required|exists:skripsis,id', // Validasi berdasarkan ID skripsi
                'penguji_id' => 'required|exists:dosens,id',
                'penguji2_id' => 'required|exists:dosens,id',
                'penguji3_id' => 'required|exists:dosens,id',
            ]);

            // Ambil skripsi berdasarkan ID
            $skripsi = Skripsi::find($data['skripsi_id']);

            if ($skripsi) {
                // Mengisi data untuk jadwal
                $data['skripsi_id'] = $skripsi->id;

                // Simpan data jadwal
                Jadwal::create($data);

                DB::commit();

                return redirect(route('jadwal-sidang.index'))->with('success', 'Jadwal berhasil disimpan.');
            } else {
                DB::rollBack();
                return redirect()->back()->with('error', 'Skripsi tidak ditemukan.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit(Jadwal $jadwal)
    {
        // Ambil semua mahasiswa dengan nilai progres 100
        $mahasiswas = Skripsi::where('progres', 100)->with('mahasiswa')->get()->pluck('mahasiswa');

        // Ambil semua ID Jadwal yang sudah ada
        $adaJadwal = Jadwal::pluck('skripsi_id')->toArray();

        // Buat koleksi Mahasiswa yang belum memiliki Jadwal
        $mahasiswasBelumJadwal = $mahasiswas->reject(function ($mahasiswa) use ($adaJadwal) {
            return in_array($mahasiswa->skripsi->id, $adaJadwal);
        });

        // Daftar jenis seminar yang tersedia
        $jenisSeminar = ['Seminar Proposal', 'Seminar Hasil', 'Sidang Skripsi', 'Uji Kompetensi'];

        // Ambil semua dosen sebagai daftar penguji
        $dosens = Dosen::all();

        // Kirim data ke view
        return view('admin.jadwal.edit', compact('jadwal', 'dosens', 'mahasiswasBelumJadwal', 'mahasiswas', 'jenisSeminar'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        // Validasi data yang diterima, termasuk pilihan jenis seminar
        $data = $request->validate([
            'jenis' => 'required|in:Seminar Proposal,Seminar Hasil,Sidang Skripsi,Uji Kompetensi',
            'tanggal' => 'required|date',
            'skripsi_id' => 'required|string',
            'penguji_id' => 'required|exists:dosens,id', //validasi penguji
            'penguji2_id' => 'required|exists:dosens,id', //validasi penguji
            'penguji3_id' => 'required|exists:dosens,id', //validasi penguji
        ]);

        // Cari mahasiswa berdasarkan NPM
        $npm = $data['skripsi_id'];
        $mahasiswa = Mahasiswa::where('npm', $npm)->first();

        if ($mahasiswa) {
            // Cari skripsi berdasarkan mahasiswa
            $skripsi = Skripsi::where('mahasiswa_id', $mahasiswa->id)->first();

            if ($skripsi) {
                // Update data skripsi_id dengan ID yang ditemukan
                $data['skripsi_id'] = $skripsi->id;

                // Update jadwal dengan data yang baru
                $jadwal->update($data);

                // Redirect kembali ke halaman index dengan pesan sukses
                return redirect(route('jadwal-sidang.index'))->with('success', 'Jadwal berhasil diperbarui.');
            } else {
                return redirect()->back()->with('error', 'Skripsi tidak ditemukan untuk mahasiswa ini.');
            }
        } else {
            return redirect()->back()->with('error', 'Mahasiswa dengan NPM ini tidak ditemukan.');
        }
    }


    public function hapus(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwal-sidang.index')->with('success', 'Jadwal berhasil dihapus');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required',
            'skripsi_id' => 'required',
            'penguji_id' => 'required|exists:dosens,id',
            'tanggal' => 'required|date',
        ]);




        $skripsi = Skripsi::findOrFail($request->skripsi_id);
        $mahasiswa = $skripsi->mahasiswa;
        $jenis = $request->jenis;

        // Logika untuk validasi status berdasarkan progres skripsi
        if ($jenis == 'Seminar Proposal' && $skripsi->progres <= 60) {
            return back()->with('error', 'Progres skripsi belum mencapai 60%, tidak dapat memilih Seminar Proposal.');
        }

        if ($jenis == 'Seminar Hasil' && $skripsi->progres <= 80) {
            return back()->with('error', 'Progres skripsi belum mencapai 80%, tidak dapat memilih Seminar Hasil.');
        }

        if ($jenis == 'Sidang Skripsi' && $skripsi->progres <= 100) {
            return back()->with('error', 'Progres skripsi belum mencapai 100%, tidak dapat memilih Sidang Skripsi.');
        }

        // Logika untuk Uji Kompetensi jika sudah 3 seminar/sidang selesai
        if ($jenis == 'Uji Kompetensi') {
            $seminarSelesaiCount = Jadwal::where('skripsi_id', $skripsi->id)
                ->whereIn('jenis', ['Seminar Proposal', 'Seminar Hasil', 'Sidang Skripsi'])
                ->where('status', 'Selesai') // Sesuaikan dengan status selesai
                ->count();

            if ($seminarSelesaiCount < 3) {
                return back()->with('error', 'Minimal 3 seminar/sidang harus selesai sebelum memilih Uji Kompetensi.');
            }
        }

        // Simpan jadwal jika semua validasi berhasil
        Jadwal::create([
            'skripsi_id' => $skripsi->id,
            'penguji_id' => $request->penguji_id,
            'jenis' => $jenis,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('jadwal-sidang.index')->with('success', 'Jadwal Sidang berhasil disimpan.');
    }
    public function getMahasiswa(Request $request)
    {
        $jenis = $request->query('jenis');
        $skripsis = Skripsi::with('mahasiswa');  // Mengambil relasi mahasiswa dengan lebih efisien

        // Menambahkan filter berdasarkan jenis
        if ($jenis == 'Seminar Proposal') {
            $skripsis->where('progres', 60);
        } elseif ($jenis == 'Seminar Hasil') {
            $skripsis->where('progres', 80);
        } elseif ($jenis == 'Sidang Skripsi') {
            $skripsis->where('progres', 100);
        } elseif ($jenis == 'Uji Kompetensi') {
            // Pastikan ada 3 seminar/sidang dengan status 'Selesai' sebelum tampil
            $skripsis->whereHas('jadwal', function ($query) {
                $query->whereIn('jenis', ['Seminar Proposal', 'Seminar Hasil', 'Sidang Skripsi'])
                    ->where('status', 'Selesai');
            }, '>=', 3);
        }




        // Ambil data mahasiswa dari skripsi yang telah difilter
        $mahasiswas = $skripsis->get()->map(function ($skripsi) {
            return $skripsi->mahasiswa;  // Mengambil data mahasiswa dari skripsi
        });

        // Mengembalikan response dalam bentuk JSON
        return response()->json($mahasiswas);
    }
}
