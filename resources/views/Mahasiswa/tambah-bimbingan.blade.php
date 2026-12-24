<form method="post" action="{{ route('bimbingan-mahasiswa.simpan') }}">
    @csrf
    @method('post')
    <div class="modal fade" id="modalCenter" tabindex="-1" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <input name="nama" type="text" class="form-control modal-title-input" id="bimbinganTitle"
                        placeholder="Bimbingan" value="Bimbingan {{ $bimbingans }}">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label" for="basic-default-name">Tanggal</label>
                        <div class="col-sm-9">
                            <input name="tanggal" type="date"
                                class="form-control @error('tanggal') is-invalid @enderror" value="{{ date('Y-m-d') }}" id="tanggal" readonly />
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label" for="basic-default-name">Nama</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="basic-default-name"
                                value="{{ $mahasiswa->nama }}" readonly />
                            <input type="hidden" name="mahasiswa_id" value="{{ $mahasiswa->id }}">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label" for="basic-default-name">Nama Dosen</label>
                        <div class="col-sm-9">
                            <select name="dospem_id" class="form-select @error('dospem_id') is-invalid @enderror"
                                id="exampleFormControlSelect1" aria-label="Default select example">
                                <option value="" selected>Pilih Dosen</option>
                                <option value="{{ $dosen1->id }}">{{ $dosen1->nama }}</option>
                            </select>
                            @error('dospem_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label" for="bab">Bab</label>
                        <div class="col-sm-9">
                            <select class="form-select @error('bab_id') is-invalid @enderror" id="bab" name="bab_id"
                                aria-label="Default select example">
                                <option value="" selected>Pilih Bab</option>
                                @foreach ($babs as $bab)
                                    <option value="{{ $bab->id }}">{{ $bab->nama }}</option>
                                @endforeach
                            </select>
                            @error('bab_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    // Script untuk memastikan input tanggal otomatis terisi dengan tanggal hari ini
    document.getElementById('tanggal').value = new Date().toISOString().split('T')[0];
</script>
