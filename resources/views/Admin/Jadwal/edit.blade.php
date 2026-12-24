@extends('layout.layout-admin')

@section('title', 'Edit Jadwal Sidang')
@section('main')
    <div class="col-xl mx-auto" style="max-width: 700px">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Formulir Ubah Jadwal Sidang</h5>
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('jadwal-sidang.update', ['jadwal' => $jadwal->id]) }}">
                    @csrf
                    @method('put')
                    <div class="form-group">
                        <label for="jenis">Jenis Seminar</label>
                        <select name="jenis" id="jenis" class="form-control">
                            @foreach($jenisSeminar as $jenis)
                                <option value="{{ $jenis }}" {{ $jadwal->jenis == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlSelect1" class="form-label">Mahasiswa</label>
                        <select name="skripsi_id" class="form-select" id="exampleFormControlSelect1"
                            aria-label="Default select example">
                            <option selected disabled>-- Pilih Mahasiswa --</option>

                            {{-- Option untuk mahasiswa yang dipilih (edit) --}}
                            <option value="{{ $jadwal->skripsi->mahasiswa->npm }}" selected>
                                {{ $jadwal->skripsi->mahasiswa->npm }} - {{ $jadwal->skripsi->mahasiswa->nama }}
                            </option>

                            {{-- Option untuk mahasiswa yang belum memiliki jadwal --}}
                            @foreach ($mahasiswasBelumJadwal as $mahasiswa)
                                <option value="{{ $mahasiswa->npm }}">
                                    {{ $mahasiswa->npm }} - {{ $mahasiswa->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="penguji_id" class="form-label">Penguji 1</label>
                        <select name="penguji_id" class="form-select" id="penguji_id">
                            <option selected disabled>-- Pilih Penguji 1--</option>
                            @foreach ($dosens as $dosen)
                                <option value="{{ $dosen->id }}" {{ $jadwal->penguji_id == $dosen->id ? 'selected' : '' }}>
                                    {{ $dosen->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="penguji2_id" class="form-label">Penguji 2</label>
                        <select name="penguji2_id" class="form-select" id="penguji2_id">
                            <option selected disabled>-- Pilih Penguji 2--</option>
                            @foreach ($dosens as $dosen)
                                <option value="{{ $dosen->id }}" {{ $jadwal->penguji_id == $dosen->id ? 'selected' : '' }}>
                                    {{ $dosen->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="penguji3_id" class="form-label">Penguji 3</label>
                        <select name="penguji3_id" class="form-select" id="penguji3_id">
                            <option selected disabled>-- Pilih Penguji 3--</option>
                            @foreach ($dosens as $dosen)
                                <option value="{{ $dosen->id }}" {{ $jadwal->penguji_id == $dosen->id ? 'selected' : '' }}>
                                    {{ $dosen->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="col-form-label">Jadwal Sidang</label>
                        <input name="tanggal" id="tanggal" class="form-control" type="datetime-local"
                            value="{{ $jadwal->tanggal }}" />
                        <p class="text-warning m-1" id="error-message" style="font-size: 0.9em"></p>
                    </div>
                    <button type="submit" class="btn btn-primary">Perbarui Data</button>
                </form>
            </div>
        </div>
    </div>
@endsection
