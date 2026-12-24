@extends('layout.layout-mahasiswa')

@section('title', 'Skripsi')

@section('main')
    <div class="row">
        @foreach ($babs as $bab)
            <div class="col-12">
                <div class="card mb-2">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="text-bold mb-0" style="color: {{ $babColors[$bab->id]['babColor'] ?? '' }}">
                                <strong>{{ $bab->nama }}</strong>
                            </h5>
                        </div>
                        <div>
                            @if ($accs->where('bab_id', $bab->id)->isNotEmpty())
                                <a class="btn btn-sm btn-success me-1" data-bs-toggle="collapse"
                                    href="#{{ str_replace(' ', '_', $bab->nama) }}" role="button" aria-expanded="false"
                                    aria-controls="{{ str_replace(' ', '_', $bab->nama) }}">
                                    Detail
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="card-body collapse px-0 pt-0 pb-4" id="{{ str_replace(' ', '_', $bab->nama) }}">
                        <ul class="mb-1">
                            @php
                                $babFoundInAccs = false;
                            @endphp

                            @foreach ($accs as $acc)
                                @if ($acc->bab_id === $bab->id)
                                    @php
                                        $babFoundInAccs = true;
                                    @endphp
                                    <li>
                                        <small class="mb-1">
                                            Dosen {{ $acc->dosen->nama }}
                                            <span class="text-success">{{ $acc->status }}</span>
                                            <span class="">{{ $acc->bab->nama }}</span>
                                            pada
                                            {{ \Carbon\Carbon::parse($acc->updated_at)->locale('id_ID')->isoFormat('dddd, D MMMM YYYY') }}
                                        </small>
                                    </li>
                                @endif
                            @endforeach

                            @if (!$babFoundInAccs)
                                <li>
                                    <small class="mb-1">
                                        Bab belum di acc
                                    </small>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
