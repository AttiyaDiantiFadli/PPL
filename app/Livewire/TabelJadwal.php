<?php
namespace App\Livewire;

use App\Models\Jadwal;
use Livewire\Component;
use Livewire\WithPagination;

class TabelJadwal extends Component
{
    public $search = '';

    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        // Menggunakan relasi yang benar pada query
        $jadwals = Jadwal::with(['skripsi.mahasiswa', 'skripsi.dosen1'])
            ->where(function ($query) {
                // Pencarian berdasarkan nama mahasiswa melalui relasi yang benar
                $query->whereHas('skripsi.mahasiswa', function ($subquery) {
                    $subquery->where('mahasiswas.nama', 'like', '%' . $this->search . '%');
                })
                    ->orWhereHas('skripsi', function ($subquery) {
                        $subquery->where('judul', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('skripsi.dosen1', function ($subquery) {
                        $subquery->where('nama', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('penguji', function ($subquery) { // Tambahkan pencarian untuk penguji
                        $subquery->where('nama', 'like', '%' . $this->search . '%');
                    })
                    ->orWhere('tanggal', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);

        return view('livewire.tabel-jadwal', ['jadwals' => $jadwals]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
}
