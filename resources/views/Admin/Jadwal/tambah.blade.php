@extends('layout.layout-admin')

@section('title', 'Tambah Jadwal Sidang')

@section('main')
    <div class="col-xl mx-auto" style="max-width: 700px">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Formulir Pengisian Jadwal Sidang Skripsi</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('jadwal-sidang.simpan') }}" enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    
                    <!-- Status Dropdown -->
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="jenis" id="status" onchange="filterMahasiswa(this.value)">
                            <option value="Seminar Proposal" @if(request('jenis') == 'Seminar Proposal') selected @endif>Seminar Proposal</option>
                            <option value="Seminar Hasil" @if(request('jenis') == 'Seminar Hasil') selected @endif>Seminar Hasil</option>
                            <option value="Sidang Skripsi" @if(request('jenis') == 'Sidang Skripsi') selected @endif>Sidang Skripsi</option>
                            <option value="Uji Kompetensi" @if(request('jenis') == 'Uji Kompetensi') selected @endif>Uji Kompetensi</option>
                        </select>
                    </div>
                    
                    <!-- Mahasiswa Dropdown -->
                    <div class="mb-3">
                        <label class="form-label">Mahasiswa</label>
                        <select name="skripsi_id" class="form-select" aria-label="Pilih Mahasiswa" id="mahasiswa-select">
                            <option selected>Pilih Mahasiswa</option>
                        </select>
                    </div>
                    
                    <!-- Penguji 1 -->
                    <div class="form-group">
                        <label for="penguji_id">Penguji 1</label>
                        <select name="penguji_id" id="penguji_id" class="form-control" required>
                            <option value="">Pilih Penguji 1</option>
                            @foreach($dosens as $dosen)
                                <option value="{{ $dosen->id }}">{{ $dosen->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Penguji 2 -->
                    <div class="form-group">
                        <label for="penguji2_id">Penguji 2</label>
                        <select name="penguji2_id" id="penguji2_id" class="form-control" required>
                            <option value="">Pilih Penguji 2</option>
                            @foreach($dosens as $dosen)
                                <option value="{{ $dosen->id }}">{{ $dosen->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Penguji 3 -->
                    <div class="form-group">
                        <label for="penguji3_id">Penguji 3</label>
                        <select name="penguji3_id" id="penguji3_id" class="form-control" required>
                            <option value="">Pilih Penguji 3</option>
                            @foreach($dosens as $dosen)
                                <option value="{{ $dosen->id }}">{{ $dosen->nama }}</option>
                            @endforeach
                        </select>
                    </div>                   

                    <!-- Jadwal Sidang -->
                    <div class="mb-3">
                        <label class="col-form-label">Jadwal Sidang</label>
                        <input name="tanggal" id="tanggal" class="form-control" type="datetime-local" value="{{ old('tanggal') }}" />
                        <p class="text-warning m-1" id="error-message" style="font-size: 0.9em"></p>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script>
        // Mendapatkan tanggal saat ini
        var currentDate = new Date();
        var currentDateString = currentDate.toISOString().slice(0, 16);
        document.getElementById('tanggal').value = currentDateString;

        function validateDate() {
            var selectedDate = new Date(document.getElementById('tanggal').value);
            var currentDate = new Date();

            if (selectedDate < currentDate) {
                document.getElementById('error-message').innerHTML = 'Tanggal tidak boleh kurang dari tanggal saat ini.';
                document.getElementById('tanggal').value = currentDate.toISOString().slice(0, 16);
            } else {
                document.getElementById('error-message').innerHTML = '';
            }
        }

        document.getElementById('tanggal').addEventListener('change', validateDate);

      // Fungsi untuk filter mahasiswa saat status berubah

    $(document).ready(function () {
        // Panggil fungsi saat halaman dimuat pertama kali
        filterMahasiswa($('#status').val());
    });

    function filterMahasiswa(jenis) {
        console.log("Jenis yang dipilih:", jenis); // Debugging
        $.ajax({
            url: "{{ route('jadwal-sidang.get-mahasiswa') }}", // Route backend
            type: 'GET',
            data: { jenis: jenis }, // Kirim jenis seminar sebagai parameter
            success: function(response) {
                console.log("Respons dari backend:", response); // Debugging

                // Kosongkan dropdown mahasiswa dan daftar mahasiswa
                $('#mahasiswa-select').empty();
                $('#nama-mahasiswa').empty();

                // Tambahkan opsi default ke dropdown
                $('#mahasiswa-select').append('<option selected>Pilih Mahasiswa</option>');

                if (response.length > 0) {
                    response.forEach(function(mahasiswa) {
                        // Tambahkan ke dropdown mahasiswa
                        $('#mahasiswa-select').append(
                            `<option value="${mahasiswa.id}">${mahasiswa.npm} - ${mahasiswa.nama}</option>`
                        );

                        // Tambahkan ke daftar mahasiswa yang ditampilkan
                        $('#nama-mahasiswa').append(
                            `<li class="list-group-item">${mahasiswa.npm} - ${mahasiswa.nama}</li>`
                        );
                    });
                } else {
                    $('#nama-mahasiswa').append(
                        `<li class="list-group-item text-danger">Tidak ada mahasiswa yang sesuai</li>`
                    );
                }
            },
            error: function() {
                console.log("Gagal memuat data mahasiswa.");
                $('#nama-mahasiswa').append(
                    `<li class="list-group-item text-danger">Terjadi kesalahan dalam memuat data.</li>`
                );
            }
        });
    }




    </script>
@endsection
