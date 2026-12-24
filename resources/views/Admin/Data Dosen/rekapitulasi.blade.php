@extends('layout.layout-admin')

@section('title', 'Rekapitulasi Dosen')

@section('main')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-column flex-md-row">
                <div class="head-label text">
                    <h4 class="card-title mb-0">Rekapitulasi Dosen <i class="fas fa-arrow-right"></i> {{ $dosen->nama }}</h4>
                </div>
                    <!-- Tombol Cetak -->
                    <button class="btn btn-primary ms-auto" onclick="printTable()">
                        <i class="fas fa-print"></i> Cetak
                    </button>
                </div>

                <!-- Rata-rata Progres Skripsi -->
                <div class="row">
                    <div class="card-title mb-0 ms-4">
                        <h5>Rata-rata Progres Skripsi Secara Keseluruhan: {{ $dosen->hitungRataRataProgres() }} %</h5>
                    </div>
                </div>


                <?php $no = 1; ?>
                <div class="table-responsive">
                    <table class="table table-hover" id="skripsiTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Mahasiswa</th>
                                <th>Judul Skripsi</th>
                                <th>Progres</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($skripsis as $skripsi)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>
                                        <div class="d-flex justify-content-start align-items-center user-name">
                                            <div class="avatar-wrapper">
                                                <div class="avatar me-2">
                                                    @if ($skripsi->mahasiswa->foto)
                                                        <!-- Foto Mahasiswa (akan dihilangkan saat print) -->
                                                        <div class="avatar-popup">
                                                            <img class="foto-mahasiswa" 
                                                                src="{{ asset('Foto Mahasiswa/' . $skripsi->mahasiswa->foto) }}"
                                                                alt="{{ $skripsi->mahasiswa->nama }} Avatar" 
                                                                style="min-width: 100px; min-height: 100px;">
                                                        </div>
                                                        <img class="avatar-initial rounded-circle bg-label-dark foto-mahasiswa"
                                                            src="{{ asset('Foto Mahasiswa/' . $skripsi->mahasiswa->foto) }}" />
                                                    @else
                                                        <!-- Jika tidak ada foto, tampilkan inisial -->
                                                        <span class="avatar-initial rounded-circle bg-label-dark">
                                                            {{ generateInitials($skripsi->mahasiswa->nama) }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column" data-bs-toggle="modal"
                                                data-bs-target="#{{ $skripsi->mahasiswa->npm }}" style="cursor: pointer;">
                                                <strong class="mb-0 pointer-cursor">{{ $skripsi->mahasiswa->npm }}</strong>
                                                <span class="emp_name text-truncate pointer-cursor">{{ $skripsi->mahasiswa->nama }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-nowrap">{{ $skripsi->judul }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress" style="height: 8px; min-width: 75px">
                                                <div class="progress-bar" role="progressbar"
                                                    style="width:{{ $skripsi->progres }}%;
                                                    @if ($skripsi->progres == 0) background-color: #8592a3;
                                                    @elseif($skripsi->progres >= 1 && $skripsi->progres <= 50)
                                                        background-color: #ffab00;
                                                    @elseif($skripsi->progres >= 51 && $skripsi->progres <= 99)
                                                        background-color: #007bff;
                                                    @else
                                                        background-color: #71dd37; @endif"
                                                    aria-valuenow="{{ $skripsi->progres }}" aria-valuemin="0"
                                                    aria-valuemax="100">
                                                </div>
                                            </div>
                                            <div class="text-body ms-3">{{ $skripsi->progres }}%</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function printTable() {
        // Sebelum mencetak, sembunyikan foto mahasiswa
        var fotos = document.querySelectorAll('.foto-mahasiswa');
        fotos.forEach(function(foto) {
            foto.style.display = 'none'; // Sembunyikan foto
        });

        var printContent = document.getElementById('skripsiTable').outerHTML;
        var originalContent = document.body.innerHTML;

        // Ambil tahun sekarang
        var tahunCetak = new Date().getFullYear();

        // Informasi dosen langsung dari variabel $dosen
        var namaDosen = '{{ $dosen->nama }}';
        var nipDosen = '{{ $dosen->nip }}';

        // Buka window baru
        var newWindow = window.open('', '', 'height=700,width=900');
        if (!newWindow) {
            alert("Pop-up tidak diizinkan oleh browser.");
            return;
        }

        // Menulis HTML untuk jendela baru
        newWindow.document.write('<html><head><title>Print Table</title>');
        newWindow.document.write('<style>table { width: 100%; border-collapse: collapse; } th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }</style>');
        newWindow.document.write('</head><body>');
        newWindow.document.write('<h1>Rekapitulasi Dosen Pembimbing</h1>');

        // Menambahkan informasi tambahan (tahun, nama, dan NIP dosen)
        newWindow.document.write('<p><strong>Tahun Cetak:</strong> ' + tahunCetak + '</p>');
        newWindow.document.write('<p><strong>Nama Dosen Pembimbing:</strong> ' + namaDosen + '</p>');
        newWindow.document.write('<p><strong>NIP:</strong> ' + nipDosen + '</p>');
        
        // Tambahkan rata-rata progres ke halaman print
        newWindow.document.write('<p><strong>Rata-rata Progres Skripsi Secara Keseluruhan: {{ $dosen->hitungRataRataProgres() }} %');
        
        newWindow.document.write(printContent);
        newWindow.document.write('</body></html>');

        // Menutup dokumen dan memulai pencetakan
        newWindow.document.close();
        newWindow.print();

        // Kembalikan foto setelah pencetakan
        fotos.forEach(function(foto) {
            foto.style.display = 'inline'; // Menampilkan foto kembali setelah print
        });
    }
</script>

@endpush
