@extends('layout.layout-mahasiswa')

@section('title', 'Bimbingan')

@section('main')
    <div class="row">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-md-10 col-lg-10 col-xl-11 mx-auto">
            <!-- Bimbingan Terbaru -->
            @if ($terbaruBimbingan)
                <div class="card mb-4" style="background-color: {{ getStatusColor($terbaruBimbingan->status) }};">
                    <div class="card-header text-white d-flex justify-content-between align-items-center pb-2 pt-4">
                        <h5 class="me-auto mb-0 text-white"><strong>{{ $terbaruBimbingan->nama }}</strong></h5>
                        <p class="mb-0 text-end">
                            {{ \Carbon\Carbon::parse($terbaruBimbingan->tanggal)->locale('id_ID')->isoFormat('dddd, D MMMM YYYY') }}
                        </p>
                    </div>
                    <div class="card mx-4 mb-4">
                        <div class="row p-3 d-flex justify-content-between align-items-center">
                            <div class="col-7 col-md-7 col-lg-8">
                                <h6 class="mb-1"><strong>{{ $terbaruBimbingan->bab->nama ?? 'Bab belum ditentukan' }}</strong></h6>
                                <h6 class="mb-0">Pembimbing: {{ $terbaruBimbingan->dosen->nama }}</h6>
                            </div>
                            <div class="col-5 col-md-5 col-lg-4 text-end">
                                <h6 class="m-0" style="color: {{ getStatusColor($terbaruBimbingan->status) }}">
                                    <strong>{{ ucwords($terbaruBimbingan->status) }}</strong>
                                </h6>
                            </div>
                        </div>
                        @if ($terbaruBimbingan->komentarRevisis->isNotEmpty())
                            <div class="text-end mt-3 mb-1 mx-1">
                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#revisiModal-{{ $terbaruBimbingan->id }}">
                                    Lihat Revisi
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="card" style="background-color: var(--bs-gray);">
                    <div class="mb-4 mt-3">
                        <div class="mx-3 mb-auto">
                            <p class="text-muted my-5 text-center">Belum Ada Bimbingan</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Riwayat Bimbingan -->
        <div class="col-12">
            <h3 class="mt-4">Riwayat Bimbingan</h3>
            <div class="dropdown-divider pb-2"></div>
            @if ($riwayatBimbingan->isNotEmpty())
                @foreach ($riwayatBimbingan as $index => $bimbingan)
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="mb-0"><strong>{{ $bimbingan->nama }}</strong></h5>
                            <p>{{ \Carbon\Carbon::parse($bimbingan->tanggal)->locale('id_ID')->isoFormat('dddd, D MMMM YYYY') }}</p>
                            <h6>Bab: {{ $bimbingan->bab->nama ?? 'Bab belum ditentukan' }}</h6>
                            <h6>Pembimbing: {{ $bimbingan->dosen->nama }}</h6>
                            <h6>Status: <span style="color: {{ getStatusColor($bimbingan->status) }}">{{ ucwords($bimbingan->status) }}</span></h6>

                            @if ($bimbingan->komentarRevisis->isNotEmpty())
                                <div class="text-end mt-3">
                                    <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#revisiModal-{{ $bimbingan->id }}">
                                        Lihat Revisi
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                <div class="card" style="background-color: var(--bs-gray);">
                    <div class="mb-4 mt-3">
                        <div class="mx-3 mb-auto">
                            <p class="text-muted my-5 text-center">Belum Ada Riwayat Bimbingan</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Pop-up untuk Komentar Revisi -->
    @foreach ($riwayatBimbingan as $bimbingan)
        <div class="modal fade" id="revisiModal-{{ $bimbingan->id }}" tabindex="-1" aria-labelledby="revisiModalLabel-{{ $bimbingan->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="revisiModalLabel-{{ $bimbingan->id }}">Komentar Revisi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @foreach ($bimbingan->komentarRevisis as $komentar)
                            <div class="alert alert-info">
                                <strong>Revisi:</strong> {{ $komentar->komentar }}
                            </div>
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Modal untuk Bimbingan Terbaru -->
    @if ($terbaruBimbingan)
        <div class="modal fade" id="revisiModal-{{ $terbaruBimbingan->id }}" tabindex="-1" aria-labelledby="revisiModalLabel-{{ $terbaruBimbingan->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="revisiModalLabel-{{ $terbaruBimbingan->id }}">Komentar Revisi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @foreach ($terbaruBimbingan->komentarRevisis as $komentar)
                            <div class="alert alert-info">
                                <strong>Revisi:</strong> {{ $komentar->komentar }}
                            </div>
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
