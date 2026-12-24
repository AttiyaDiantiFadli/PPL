@extends('layout.layout-admin')

@section('title', 'Edit Data Mahasiswa')

@section('main')
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Data Mahasiswa/</span> Ubah Data Mahasiswa</h4>
    <!-- Basic Layout -->

    <div class="col-xl mx-auto" style="max-width: 700px">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Formulir Ubah Data Mahasiswa</h5>
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('data-mahasiswa.update', ['mahasiswa' => $mahasiswa]) }}" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <div class="form-floating">
                            <input name="npm" value="{{ $mahasiswa->npm }}" type="text" class="form-control"
                                id="floatingInput" placeholder="G1A021034" aria-describedby="floatingInputHelp"
                                style="text-transform: uppercase;" maxlength="9" />
                            <label for="floatingInput">NPM</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-floating">
                            <input name="nama" value="{{ $mahasiswa->nama }}" type="text" class="form-control"
                                id="floatingInput" placeholder="John Doe" aria-describedby="floatingInputHelp" />
                            <label for="floatingInput">Nama</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-floating">
                            <input name="email" value="{{ $mahasiswa->email }}" type="email" class="form-control"
                                id="floatingInput" placeholder="email@example.com" aria-describedby="floatingInputHelp" />
                            <label for="floatingInput">Email</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-floating">
                            <input name="semester" value="{{ $mahasiswa->semester }}" type="text" class="form-control"
                                id="floatingInput" placeholder="08123456789" aria-describedby="floatingInputHelp"  />
                            <label for="floatingInput">Nomor Hp</label>
                            <div id="floatingInputHelp" class="form-text">
                                * Nomor Hp harus valid
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 ">
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <label for="formFile" class="form-label">Foto Mahasiswa</label>
                            @if ($mahasiswa->foto)
                                <label class="form-check-label">
                                    <input type="checkbox" name="hapus_foto"> Hapus Foto
                                </label>
                            @endif
                        </div>
                        <div class="mb-3 d-flex align-items-center">
                            @if ($mahasiswa->foto)
                                <div class="avatar me-2">
                                    <img class="img rounded" src="{{ url('Foto Mahasiswa') . '/' . $mahasiswa->foto }}">
                                </div>
                            @endif
                            <input name="foto" value="" class="form-control" type="file" id="formFile"
                                accept=".jpg, .jpeg, .png" />
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Perbarui Data</button>
                </form>
            </div>
        </div>
    </div>
@endsection
