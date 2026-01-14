@foreach ($data as $item)
    <div class="row" id="box_rig_{{ $item['rig']->id }}">
        <div class="col-sm-12">
            <div id="accordionWrapa1" role="tablist" aria-multiselectable="true">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="card-title">{{ $item['rig']->rig_name }}</h4>
                            </div>

                        </div>

                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                @php
                                    $poto =
                                        $item['rig']->photo == null
                                            ? url('no-image.png')
                                            : url('rig/' . $item['rig']->photo);

                                @endphp
                                <img class="img-fluid rounded mb-75 w-100" style="max-height: 280px;object-fit: cover"
                                    src="{{ $poto }}" alt="avatar img">
                            </div>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-4 fw-bold">
                                        Jarak (Km)
                                    </div>
                                    <div class="col-md-8">
                                        {{ $item['distance'] }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 fw-bold">
                                        Estimasi Waktu Perjalanan
                                    </div>
                                    <div class="col-md-8">
                                        {{ $item['duration'] }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 fw-bold">
                                        Waktu Perjalanan aktual
                                    </div>
                                    <div class="col-md-8">
                                        {{ $item['waktu_tempuh_aktual'] }} Jam
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 fw-bold">
                                        Nama Rig
                                    </div>
                                    <div class="col-md-8">
                                        {{ $item['rig']->rig_name }}
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 fw-bold">
                                        PLO
                                    </div>
                                    <div class="col-md-8">
                                        {{-- {{ $item['rig']->plo }} --}}
                                        {{ dateIndo($item['rig']->plo) }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 fw-bold">
                                        Daya Rig (HP)
                                    </div>
                                    <div class="col-md-8">
                                        {{ $item['rig']->hp }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 fw-bold">
                                        THO
                                    </div>
                                    <div class="col-md-8">
                                        {{ number_format($item['rig']->tho) }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 fw-bold">
                                        Biaya Rig Perhari
                                    </div>
                                    <div class="col-md-8">
                                        {{ number_format($item['rig']->biaya_rig) }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 fw-bold">
                                        Konsumsi Soar Liter/hari
                                    </div>
                                    <div class="col-md-8">
                                        {{ number_format($item['rig']->konsumsi_solar) }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 fw-bold">
                                        Biaya Solar (Rp)
                                    </div>
                                    <div class="col-md-8">
                                        {{ number_format($item['biaya_solar']) }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 fw-bold">
                                        Total Biaya Operasional (Rp)
                                    </div>
                                    <div class="col-md-8">
                                        {{ number_format($item['biaya_operasional_total']) }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 fw-bold">
                                        Jenis Pekerjaan
                                    </div>
                                    <div class="col-md-8">
                                        {{ $item['rig']->specs?->pluck('specification')->implode(', ') ?? '-' }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 fw-bold">
                                        Status Rig
                                    </div>
                                    <div class="col-md-8">
                                        <span
                                            class="badge bg-{{ $item['status_color'] }}">{{ $item['status'] }}</span>
                                    </div>
                                </div>
                                @if ($item['status'] == 'Sedang Beroperasi' || $item['status'] == 'Rig Move' || $item['status'] == 'Rig Up' || $item['status'] == 'Rig Down')
                                    <div class="row">
                                        <div class="col-md-4 fw-bold">
                                            Ketersediaan Waktu
                                        </div>
                                        <div class="col-md-8">
                                            {{ $item['sisa_hari'] }} Hari
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 fw-bold">
                                            Sedang Beroperasi di
                                        </div>
                                        <div class="col-md-8">
                                            {{ $item['sumur_operasi'] }}
                                        </div>
                                    </div>
                                @endif
                                <div class="row">
                                    <div class="col-md-12 mt-1">
                                        <a href="javascript:void(0)" onclick="previewRute(this)"
                                            id="{{ $item['rig']->id }}" class="btn btn-danger float-end"> <i
                                                class="fa-solid fa-route"></i> Preview
                                            Rute</a>
                                        <a href="javascript:void(0)" onclick="showJadwal(this)"
                                            data-id="{{ $item['rig']->id }}" class="btn btn-info float-end mx-1"> <i
                                                class="fa-solid fa-calendar"></i> Jadwal Rig</a>
                                        <a href="javascript:void(0)" onclick="reservasiRig(this)"
                                            id="{{ $item['rig']->id }}" class="btn btn-warning float-end"> <i
                                                class="fa-solid fa-calendar-days"></i> Reservasi</a>
                                    </div>

                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
@if (count($data) == 0)
    <div class="row">
        <div class="col-sm-12">
            <div class="alert alert-danger" role="alert">
                No data found!
            </div>
        </div>
    </div>
@endif
