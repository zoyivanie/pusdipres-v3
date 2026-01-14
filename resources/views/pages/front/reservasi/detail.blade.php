@extends('front')

@section('custom-css')
    <style>
        .custom-marker {
            width: 20px;
            height: 20px;
            background-color: red;
            border-radius: 50%;
            transition: transform 0.5s ease;
        }

        .custom-marker.animate {
            transform: scale(1.5);
        }
    </style>
@endsection


@section('content')
    <div class="content-body">
        <div class="row">
            <div class="col-md-12 col-xs-12 col-sm-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="card-title mb-0">Detail Reservasi</h4>
                                @if ($reservasi->status != 'done')
                                    <h5>Status : <span
                                            class="badge mt-2 badge-glow bg-{{ getStatusReservasi($reservasi->status)['color'] }}">{{ getStatusReservasi($reservasi->status)['name'] }}</span>
                                    </h5>
                                @endif

                            </div>

                        </div>
                    </div>

                </div>

            </div>
            @if ($reservasi->status == 'operation' && $distance_int > 3000)
            <div class="col-md-12 col-xs-12 col-sm-6">
               
                    <div class="alert alert-warning p-2" role="alert">
                        <h4 class="alert-warning "><i class="fa-solid fa-circle-info"></i> Perhatian </h4>
                        <div class="alert-body">
                            <p class="mb-0">Jarak antara sumur dan rig melebihi 3 KM, mohon untuk melakukan pengecekan
                                kembali</p>
                        </div>
                    </div>
               
            </div>
            @endif



            @if ($reservasi->status == 'moving')
                <div class="col-md-12 col-xs-12 col-sm-6">

                    <div class="card">
                        <div class="card-header d-flex justify-content-between">


                            <h4 class="card-title mb-0">Realtime Tracking</h4>
                            <a href="javascript:void(0)" onclick="updateLocation()" class="btn btn-secondary">
                                <i class="fa-solid fa-repeat"></i> Update Lokasi
                            </a>

                        </div>
                        <div class="card-body" id="card-realtime">
                            <div class="row mb-2">
                                <div class="col-md-4">
                                    <strong> Jarak </strong> : <span id="display_distance"> - </span>
                                </div>
                                <div class="col-md-4">
                                    <strong> Estimasi Waktu </strong> : <span id="display_duration"> - </span>
                                </div>
                                {{-- <div class="col-md-4">
                                    <strong> Perkiraan Tiba Jam </strong> : <span id="display_arrival"> - </span>
                                </div> --}}
                            </div>
                            <div id="map_2" style="height: 400px; width: 100%;position: relative;">

                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($reservasi->status == 'operation' || $reservasi->status == 'done')
                <div class="col-md-12 col-xs-12 col-sm-6">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title mb-0">Realisasi Pekerjaan & Biaya Operasional</h4>
                                </div>

                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mt-1">
                                        <label class="form-label">Tanggal Mulai - Selesai Operasi</label>
                                        @if ($reservasi->status == 'operation' || $reservasi->status == 'done')
                                            <input type="text" class="form-control" name="tanggal" readonly
                                                value="{{ $reservasi->tanggal_mulai_operasi }} to {{ $reservasi->tanggal_selesai_operasi }}"
                                                required placeholder="YYYY-MM-DD to YYYY-MM-DD" />
                                        @else
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6 mt-1">
                                    <div class="form-group">
                                        <label class="form-label">Hari Pekerjaan Operasi</label>
                                        <input type="number" class="form-control" name="hari_pekerjaan_operasi" readonly
                                            value="{{ $reservasi->estimasi_hari_operasi }}" placeholder="Hari Pekerjaan">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mt-1">
                                        <label class="form-label fw-bold">Biaya Rig Perhari</label>
                                        <input type="text" class="form-control" name="biaya_rig" id="biaya_rig"
                                            value="{{ number_format($reservasi->rig->biaya_rig) }}" readonly
                                            placeholder="Biaya Rig Perhari">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mt-1">
                                        <label class="form-label fw-bold">Konsumsi Soar Liter/hari</label>
                                        <input type="text" class="form-control" name="konsumsi_solar"
                                            value="{{ number_format($reservasi->rig->konsumsi_solar) }}" id="konsumsi_solar"
                                            readonly placeholder="Konsumsi Soar Liter/hari">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mt-1">
                                        <label class="form-label fw-bold">Biaya Solar</label>
                                        <input type="text" class="form-control" name="biaya_solar"
                                            value="{{ number_format($reservasi->total_biaya_solar_operasi) }}"
                                            id="biaya_solar" readonly placeholder="Biaya Solar">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mt-1">
                                        <label class="form-label fw-bold">Total Biaya Operasional (Rp)</label>
                                        <input type="text" class="form-control" name="total_biaya_operasional"
                                            value="{{ number_format($reservasi->total_biaya_operasional_operasi) }}"
                                            id="total_biaya_operasional" readonly placeholder="Total Biaya Operasional">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (Auth::user()->can('Update Status Reservasi'))
                <div class="col-md-12 col-xs-12 col-sm-6">
                    <div class="card">
                        {{-- <div class="card-header">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title mb-0">Tindak Lanjut Reservasi</h4>
                                </div>

                            </div>
                        </div> --}}
                        <div class="card-body">
                            <button type="button" onclick="tindakLanjut()" class="btn btn-success"><i
                                    class="fa-solid fa-check"></i> Update Status Reservasi</button>
                            {{-- <button type="button" class="btn btn-danger"><i class="fa-solid fa-xmark"></i> Tolak Reservasi</button> --}}
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xs-12 col-sm-6" id="box-tindak-lanjut"
                    style="display:{{ $reservasi->status == 'open' ? 'none' : 'none' }}">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between">
                                <div>
                                    {{-- <h4 class="card-title mb-0">Form Tindak Lanjut</h4> --}}
                                </div>

                            </div>
                        </div>
                        <div class="card-body">
                            <form action="" method="POST" id="formUpdate">
                                @csrf
                                <input type="hidden" name="reservasi_id" value="{{ $reservasi->id }}">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Status</label>
                                            <select name="status" id="status" class="form-select">
                                                <option value="">--Pilih Status--</option>
                                                <option value="moving"
                                                    {{ $reservasi->status == 'moving' ? 'selected' : '' }}>Rig Moving
                                                </option>
                                                <option value="rig-up"
                                                    {{ $reservasi->status == 'rig-up' ? 'selected' : '' }}>Rig Up</option>
                                                <option value="rig-down"
                                                    {{ $reservasi->status == 'rig-down' ? 'selected' : '' }}>Rig Down
                                                </option>
                                                <option value="operation"
                                                    {{ $reservasi->status == 'operation' ? 'selected' : '' }}>Sedang
                                                    Beroperasi</option>
                                                <option value="done"
                                                    {{ $reservasi->status == 'done' ? 'selected' : '' }}>
                                                    Idle</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 is-operation">
                                        <div class="form-group">
                                            <label class="form-label">Tanggal Mulai - Selesai Operasi</label>
                                            @if ($reservasi->status == 'operation' || $reservasi->status == 'done')
                                                <input type="text" class="form-control flatpickr-range" name="tanggal"
                                                    id="tanggal_operasi"
                                                    value="{{ $reservasi->tanggal_mulai_operasi }} to {{ $reservasi->tanggal_selesai_operasi }}"
                                                    required placeholder="YYYY-MM-DD to YYYY-MM-DD" />
                                            @else
                                                <input type="text" class="form-control flatpickr-range" name="tanggal"
                                                    id="tanggal_operasi" value="" required
                                                    placeholder="YYYY-MM-DD to YYYY-MM-DD" />
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-6 is-operation mt-1">
                                        <div class="form-group">
                                            <label class="form-label">Hari Pekerjaan Operasi</label>
                                            <input type="number" class="form-control" name="hari_pekerjaan_operasi"
                                                id="hari_pekerjaan_operasi" required
                                                value="{{ $reservasi->estimasi_hari_operasi }}"
                                                placeholder="Hari Pekerjaan">
                                        </div>
                                    </div>
                                </div>
                                <div class="row is-operation">
                                    <div class="col-md-12">
                                        <hr>
                                    </div>
                                    <div class="col-md-12">
                                        <h4>Estimasi Biaya</h4>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mt-1">
                                            <label class="form-label fw-bold">Biaya Rig Perhari</label>
                                            <input type="text" class="form-control" name="biaya_rig" id="biaya_rig"
                                                value="{{ number_format($reservasi->rig->biaya_rig) }}" readonly
                                                placeholder="Biaya Rig Perhari">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mt-1">
                                            <label class="form-label fw-bold">Konsumsi Soar Liter/hari</label>
                                            <input type="text" class="form-control" name="konsumsi_solar"
                                                value="{{ number_format($reservasi->rig->konsumsi_solar) }}"
                                                id="konsumsi_solar" readonly placeholder="Konsumsi Soar Liter/hari">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mt-1">
                                            <label class="form-label fw-bold">Biaya Solar</label>
                                            <input type="text" class="form-control" name="biaya_solar"
                                                value="{{ number_format($reservasi->total_biaya_solar_operasi) }}"
                                                id="biaya_solar" readonly placeholder="Biaya Solar">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mt-1">
                                            <label class="form-label fw-bold">Total Biaya Operasional (Rp)</label>
                                            <input type="text" class="form-control" name="total_biaya_operasional"
                                                value="{{ number_format($reservasi->total_biaya_operasional_operasi) }}"
                                                id="total_biaya_operasional" readonly
                                                placeholder="Total Biaya Operasional">
                                        </div>
                                    </div>


                                </div>


                                <div class="form-group mt-1">
                                    <button type="submit" id="btn-cari" class="btn btn-primary w-100">Simpan
                                        Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-md-6 col-xs-12 col-sm-6" id="box-tindak-lanjut"
                    style="display:{{ $reservasi->status == 'open' ? 'none' : '' }}">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title mb-0">Form Operasi</h4>
                                </div>

                            </div>
                        </div>
                        <div class="card-body">
                            <form action="" method="POST" id="formOpera">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Status</label>
                                            <select name="status" id="status" class="form-select">
                                                <option value="">--Pilih Status--</option>
                                                <option value="moving">Sedang Dalam Perjalanan</option>
                                                <option value="operation">Sedang Beroperasi</option>
                                                <option value="done">Selesai</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                <div class="form-group mt-1">
                                    <button type="submit" id="btn-cari" class="btn btn-primary w-100">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div> --}}
            @endif



        </div>
        <div class="row">
            <div class="col-md-4 col-xs-12 col-sm-6">
                <div class="card" id="cardSumur">
                    <div class="card-header">
                        <h4 class="card-title">Informasi Sumur</h4>

                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">Nama Sumur</label>
                            <input type="text" class="form-control" value="{{ $reservasi->sumur->well_name }}"
                                readonly placeholder="Nama Sumur">
                        </div>
                        <div class="form-group mt-1">
                            <label class="form-label">Struktur</label>
                            <input type="text" class="form-control" value="{{ $reservasi->sumur->struktur->name }}"
                                readonly placeholder="Nama Sumur">
                        </div>
                        <div class="form-group mt-1">
                            <label class="form-label">Field</label>
                            <input type="text" class="form-control" value="{{ $reservasi->sumur->field->name }}"
                                readonly placeholder="Nama Sumur">
                        </div>
                        <div class="form-group mt-1">
                            <label class="form-label">Kedalaman Sumur (M)</label>
                            <input type="number" class="form-control" name="kedalaman_sumur"
                                value="{{ $reservasi->kedalaman_sumur }}" readonly ="kedalaman_sumur"
                                placeholder="Kedalaman Sumur">
                        </div>


                    </div>
                    <div class="card-header">
                        <h4 class="card-title">Informasi Pekerjaan</h4>

                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">Nama Engineer</label>
                            <input type="text" class="form-control flatpickr-range" readonly
                                value="{{ $reservasi->user->name }}" placeholder="Nama Engineer" />
                        </div>
                        <div class="form-group mt-1">
                            <label class="form-label">Tanggal Mulai - Selesai</label>
                            <input type="text" class="form-control flatpickr-range" name="tanggal"
                                value="{{ $reservasi->tanggal_mulai_engineer }} to {{ $reservasi->tanggal_selesai_engineer }}"
                                readonly placeholder="YYYY-MM-DD to YYYY-MM-DD" />
                        </div>
                        <div class="form-group mt-1">
                            <label class="form-label">Estimasi hari Pekerjaan sumur</label>
                            <input type="number" class="form-control" id="hari_pekerjaan" name="hari_pekerjaan"
                                value="{{ $reservasi->estimasi_hari_engineer }}" readonly
                                placeholder="Estimasi hari Pekerjaan sumur">
                        </div>
                        <div class="form-group mt-1">
                            <label class="form-label">Rig Rating yang dibutuhkan (HP)</label>
                            <input type="number" class="form-control" name="rig_rating" id="rig_rating" readonly
                                value="{{ $reservasi->rig_rating_dibutuhkan }}" placeholder="Rig Rating yang dibutuhkan">

                        </div>
                        <div class="form-group mt-1">
                            <label class="form-label">Jenis Pekerjaan</label>
                            <input type="text" class="form-control" name="jenis_pekerjaan"
                                value="{{ $reservasi->jenis_pekerjaan }}" readonly placeholder="Jenis Pekerjaan">
                        </div>
                    </div>
                </div>
                <div class="card">

                    <div class="card-body">

                        <div class="form-group">
                            <button type="button" class="btn btn-danger w-100 btn-print" id="{{ $reservasi->rig->id }}"
                                onclick="generatePdf()"><i class="fas fa-file-pdf"></i> Print Informasi </button>
                        </div>
                        <div class="form-group mt-1">
                            {{-- <button type="button" class="btn btn-success w-100" id="{{ $temp->rig->id }}"
                                onclick="saveReservasi()"><i class="fas fa-check"></i> Selesaikan Reservasi </button> --}}
                        </div>

                    </div>

                </div>
            </div>
            <div class="col-md-8 col-xs-12 col-sm-6">
                <div class="row">
                    <div class="col-md-12 col-xs-12 col-sm-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                {{-- <div class=" align-items-center"> --}}
                                <h4 class="card-title mb-0">Informasi Rig</h4>
                                <button class="btn btn-primary float-end" onclick="showJadwal(this)"
                                    id="{{ $reservasi->rig_id }}">
                                    <i class="fa-solid fa-calendar"></i> Jadwal Rig</button>
                                {{-- </div> --}}
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        @php
                                            $poto =
                                                $reservasi->rig->photo == null
                                                    ? url('no-image.png')
                                                    : url('rig/' . $reservasi->rig->photo);

                                        @endphp
                                        <img class="img-fluid rounded mb-75 w-100"
                                            style="max-height: 200px;object-fit: cover" src="{{ $poto }}"
                                            alt="avatar img">
                                    </div>
                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">
                                                Jarak (Km)
                                            </div>
                                            <div class="col-md-8">
                                                {{ $reservasi->jarak->distance }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">
                                                Estimasi Waktu Perjalanan
                                            </div>
                                            <div class="col-md-8">
                                                {{ $reservasi->jarak->duration }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">
                                                Waktu Perjalanan Aktual
                                            </div>
                                            <div class="col-md-8">
                                                {{ $reservasi->jarak->waktu_tempuh_aktual }} Jam
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">
                                                Nama Rig
                                            </div>
                                            <div class="col-md-8">
                                                {{ $reservasi->rig->rig_name }}
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4 fw-bold">
                                                PLO
                                            </div>
                                            <div class="col-md-8">
                                                {{-- {{ $temp->rig->plo }} --}}
                                                {{ dateIndo($reservasi->rig->plo) }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">
                                                Daya Rig (HP)
                                            </div>
                                            <div class="col-md-8">
                                                {{ $reservasi->rig->hp }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">
                                                THO
                                            </div>
                                            <div class="col-md-8">
                                                {{ number_format($reservasi->rig->tho) }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">
                                                Biaya Rig Perhari
                                            </div>
                                            <div class="col-md-8">
                                                {{ number_format($reservasi->rig->biaya_rig) }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">
                                                Konsumsi Soar Liter/hari
                                            </div>
                                            <div class="col-md-8">
                                                {{ number_format($reservasi->rig->konsumsi_solar) }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">
                                                Biaya Solar (Rp)
                                            </div>
                                            <div class="col-md-8">
                                                @php

                                                    $biayaSolar =
                                                        $reservasi->rig->konsumsi_solar *
                                                        $reservasi->estimasi_hari_engineer *
                                                        $reservasi->rig->harga_solar;
                                                @endphp
                                                {{ number_format($biayaSolar) }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">
                                                Total Biaya Operasional (Rp)
                                            </div>
                                            <div class="col-md-8">
                                                {{ number_format($reservasi->total_biaya_operasional) }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 fw-bold">
                                                Jenis Pekerjaan Rig
                                            </div>
                                            <div class="col-md-8">
                                                {{ $reservasi->rig->specs?->pluck('specification')->implode(', ') ?? '-' }}
                                            </div>
                                        </div>

                                    </div>
                                </div>


                            </div>

                        </div>
                    </div>
                    <div class="col-md-12 col-xs-12 col-sm-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                {{-- <div class=" align-items-center"> --}}
                                <h4 class="card-title mb-0">Rute</h4>
                                <a href="{{ $reservasi->rute->google_maps_link }}" target="_blank"
                                    class="btn btn-secondary">
                                    <i class="fa-solid fa-map"></i> Lihat di Google Maps
                                </a>
                                {{-- </div> --}}
                            </div>
                            <div class="card-body">
                                <div id="map" style="height: 600px; width: 100%;position: relative;">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>

        </div>
    </div>




    <div class="modal fade" id="modalPreview" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Preview Rute</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="map" style="height: 600px; width: 100%;position: relative;">

                    </div>
                </div>
                {{-- <div class="modal-footer">
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div> --}}
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalJadwal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Jadwal Rig</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="gant-container"></div>
                </div>
                {{-- <div class="modal-footer">
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div> --}}
            </div>
        </div>
    </div>
@endsection

@section('custom-js')
    <script src="https://cdn.socket.io/4.7.5/socket.io.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/gantt/modules/gantt.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script>
        const socket = io('{{ env('SOCKET_URL') }}');
        var is_first_load = true;
        var polyline = {!! json_encode($reservasi->rute->polyline) !!};
        polyline = JSON.parse(polyline);
        // console.log(polyline);
        var rigPos = @json($rig_pos);
        var rig = @json($reservasi->rig);
        var sumurPos = @json($reservasi->sumur);
        var jarak = @json($reservasi->jarak);
        const JARAK_RIG_KE_SUMUR = '{{ $distance_int }}';

        let map, marker;
        var statusReservasi = '{{ $reservasi->status }}';

        function animateMarker(marker, newPosition) {
            const duration = 1000; // 1 second
            const frames = 60; // 60 frames per second
            const interval = duration / frames;
            const deltaLat = (newPosition.lat - marker.getPosition().lat()) / frames;
            const deltaLng = (newPosition.lng - marker.getPosition().lng()) / frames;

            let frame = 0;
            const animate = () => {
                if (frame < frames) {
                    marker.setPosition({
                        lat: marker.getPosition().lat() + deltaLat,
                        lng: marker.getPosition().lng() + deltaLng
                    });
                    frame++;
                    setTimeout(animate, interval);
                } else {
                    marker.setPosition(newPosition);
                }
            };
            animate();
        }


        function iniAllMap() {
            initMap(polyline);
            if (statusReservasi == 'moving') {
                updateLocation();
            }
        }


        function initMap(dataP) {
            // console.log(dataP);
            map = new google.maps.Map($('#map')[0], {
                center: {
                    lat: -6.200000,
                    lng: 106.816666
                },
                zoom: 10,
                // mapTypeId: google.maps.MapTypeId.SATELLITE
            });
            var pathCoordinates = dataP.map(function(point) {
                return {
                    lat: point.lat,
                    lng: point.lng
                };
            });

            // Create a polyline using the Google Maps API
            var polyline = new google.maps.Polyline({
                path: pathCoordinates,
                geodesic: true,
                strokeColor: rig.color,
                strokeOpacity: 2.0,
                strokeWeight: 5
            });

            // Add the polyline to the map
            polyline.setMap(map);

            var bounds = new google.maps.LatLngBounds();
            for (var i = 0; i < pathCoordinates.length; i++) {
                bounds.extend(pathCoordinates[i]);
            }

            map.fitBounds(bounds);


            const TextOverlay = function(position, text, map) {
                this.position = position;
                this.text = text;
                this.map = map;
                this.div = null;
                this.setMap(map);
            };

            TextOverlay.prototype = new google.maps.OverlayView();

            TextOverlay.prototype.onAdd = function() {
                const div = document.createElement('div');
                div.style.border = '1px solid black';
                div.style.backgroundColor = 'white';
                div.style.padding = '2px';
                div.style.position = 'absolute';
                div.style.transform = 'translate(-50%, -50%)';
                div.style.zIndex = '1000'; // Ensure the overlay is in front
                div.innerHTML = this.text;
                this.div = div;

                const panes = this.getPanes();
                panes.overlayLayer.appendChild(div);
            };

            TextOverlay.prototype.draw = function() {
                var overlayProjection = this.getProjection();
                var position = overlayProjection.fromLatLngToDivPixel(this.position);
                var div = this.div;
                div.style.left = position.x + "px";
                div.style.top = position.y + "px";
            };

            TextOverlay.prototype.onRemove = function() {
                this.div.parentNode.removeChild(this.div);
                this.div = null;
            };

            // Add custom marker for rig position
            // console.log(data.rigPos);
            var rigMarker = new google.maps.Marker({
                position: {
                    lat: parseFloat(rigPos.lat),
                    lng: parseFloat(rigPos.long)
                },
                map: map,
                icon: {
                    url: '{{ getIconMarker('rig-moving') }}',
                    scaledSize: new google.maps.Size(50, 50)
                },
            });

            new TextOverlay(new google.maps.LatLng(parseFloat(rigPos.lat), parseFloat(rigPos.long)), rig
                .rig_name, map);

            // Add custom marker for well position
            var wellMarker = new google.maps.Marker({
                position: {
                    lat: parseFloat(sumurPos.latitude),
                    lng: parseFloat(sumurPos.longitude)
                },
                map: map,
                icon: {
                    url: '{{ getIconMarker('well') }}',
                    scaledSize: new google.maps.Size(50, 50)
                },
            });

            new TextOverlay(new google.maps.LatLng(parseFloat(sumurPos.latitude), parseFloat(sumurPos.longitude)),
                sumurPos.well_name, map);

            // add text overlay for center of polyline
            var center = new google.maps.LatLngBounds();
            for (var i = 0; i < pathCoordinates.length; i++) {
                center.extend(pathCoordinates[i]);
            }

            var centerPoint = center.getCenter();

            new TextOverlay(centerPoint, 'Jarak : ' + jarak.distance + ' <br> Durasi Google maps : ' + jarak.duration +
                ' <br> Durasi Aktual : ' + jarak.waktu_tempuh_aktual + ' Jam', map);


            google.maps.event.addListenerOnce(map, 'idle', function() {
                $('.btn-print').removeClass('disabled');
            });


            google.maps.event.addListenerOnce(map, 'idle', function() {
                // Map has finished loading
                $('.btn-print').removeClass('disabled');
            });

        }

        function initRealtimeMap(dataP, rigPos) {
            // Initialize the map
            map = new google.maps.Map($('#map_2')[0], {
                center: {
                    lat: parseFloat(rigPos.lat),
                    lng: parseFloat(rigPos.long)
                },
                zoom: 12, // Adjust the zoom level as needed
                // mapTypeId: google.maps.MapTypeId.SATELLITE
            });

            // Convert data points to path coordinates
            var pathCoordinates = dataP.map(function(point) {
                return {
                    lat: point.lat,
                    lng: point.lng
                };
            });

            // Create a polyline using the Google Maps API
            var polyline = new google.maps.Polyline({
                path: pathCoordinates,
                geodesic: true,
                strokeColor: rig.color,
                strokeOpacity: 2.0,
                strokeWeight: 5
            });

            // Add the polyline to the map
            polyline.setMap(map);

            // Adjust the map bounds to rig position
            var bounds = new google.maps.LatLngBounds();
            for (var i = 0; i < pathCoordinates.length; i++) {
                bounds.extend(pathCoordinates[i]);
            }


            // Define the TextOverlay class
            const TextOverlay = function(position, text, map) {
                this.position = position;
                this.text = text;
                this.map = map;
                this.div = null;
                this.setMap(map);
            };

            TextOverlay.prototype = new google.maps.OverlayView();

            TextOverlay.prototype.onAdd = function() {
                const div = document.createElement('div');
                div.style.border = '1px solid black';
                div.style.backgroundColor = 'white';
                div.style.padding = '2px';
                div.style.position = 'absolute';
                div.style.transform = 'translate(-50%, -50%)';
                div.style.zIndex = '1000'; // Ensure the overlay is in front
                div.innerHTML = this.text;
                this.div = div;

                const panes = this.getPanes();
                panes.overlayLayer.appendChild(div);
            };

            TextOverlay.prototype.draw = function() {
                var overlayProjection = this.getProjection();
                var position = overlayProjection.fromLatLngToDivPixel(this.position);
                var div = this.div;
                div.style.left = position.x + "px";
                div.style.top = position.y + "px";
            };

            TextOverlay.prototype.onRemove = function() {
                this.div.parentNode.removeChild(this.div);
                this.div = null;
            };

            // Add custom marker for rig position
            var rigMarker = new google.maps.Marker({
                position: {
                    lat: parseFloat(rigPos.lat),
                    lng: parseFloat(rigPos.long)
                },
                map: map,
                icon: {
                    url: '{{ getIconMarker('rig-moving') }}',
                    scaledSize: new google.maps.Size(50, 50)
                },
            });

            new TextOverlay(new google.maps.LatLng(parseFloat(rigPos.lat), parseFloat(rigPos.long)), rig.rig_name, map);

            // Add custom marker for well position
            var wellMarker = new google.maps.Marker({
                position: {
                    lat: parseFloat(sumurPos.latitude),
                    lng: parseFloat(sumurPos.longitude)
                },
                map: map,
                icon: {
                    url: '{{ getIconMarker('well') }}',
                    scaledSize: new google.maps.Size(50, 50)
                },
            });

            new TextOverlay(new google.maps.LatLng(parseFloat(sumurPos.latitude), parseFloat(sumurPos.longitude)), sumurPos
                .well_name, map);

            // Focus the map on the rig position
            map.setCenter({
                lat: parseFloat(rigPos.lat),
                lng: parseFloat(rigPos.long)
            });
            map.setZoom(12); // Adjust the zoom level as needed

            google.maps.event.addListenerOnce(map, 'idle', function() {
                // Map has finished loading
                $('.btn-print').removeClass('disabled');
            });
        }

        function reservasiRig(obj) {
            var rig_id = $(obj).attr('id');
            var form = $('#formSumur');
            form.append('<input type="hidden" name="rig_id" value="' + rig_id + '">');

            // confirm reservasi

            Swal.fire({
                title: 'Apakah anda yakin ingin reservasi rig ini?',
                text: "Pastikan data yang anda masukkan sudah benar",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: `Ya`,
                cancelButtonText: `Tidak`,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('availability-rig.reservasi') }}',
                        type: 'POST',
                        data: form.serialize(),
                        beforeSend: function() {
                            pageBlocking();
                        },
                        success: function(response) {
                            toastr.success(response.message);
                        },
                        error: function(xhr) {
                            console.log(xhr);
                            toastr.error('Terjadi kesalahan, silahkan coba lagi');
                        },
                        complete: function() {
                            $.unblockUI();
                        }
                    });
                }
            });



        }

        function tindakLanjut() {
            if ($('#box-tindak-lanjut').is(':hidden')) {
                $('#box-tindak-lanjut').slideDown();
            } else {
                $('#box-tindak-lanjut').slideUp();
            }
        }

        $('#status').on('change', function() {
            if ($(this).val() == 'operation') {
                $('.is-operation').slideDown();
                $('#tanggal_operasi').flatpickr({
                    mode: 'range',
                    dateFormat: 'Y-m-d',
                });
            } else {
                $('.is-operation').slideUp();
            }
        });

        $('#tanggal_operasi').on('change', function() {
            var date = $(this).val().split(' to ');
            var start = new Date(date[0]);
            var end = new Date(date[1]);
            var diffTime = Math.abs(end - start);
            var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            $('#hari_pekerjaan_operasi').val(diffDays);

            hitungBiayaNew();
        });

        $("#hari_pekerjaan_operasi").on('change', function() {
            hitungBiayaNew();
        });

        $(document).ready(function() {
            if (typeof google !== 'undefined' && google.maps) {
                pageBlocking();
                setTimeout(() => {
                    iniAllMap();
                    $.unblockUI();
                }, 2000);

                if (statusReservasi != 'operation' || statusReservasi != 'done') {
                    // $('#box-tindak-lanjut').hide();
                    $('.is-operation').hide();
                }
                if (statusReservasi == 'operation' || statusReservasi == 'done') {
                    // $('#box-tindak-lanjut').hide();

                    $('#tanggal_operasi').flatpickr({
                        mode: 'range',
                        dateFormat: 'Y-m-d',
                        defaultDate: [
                            '{{ $reservasi->tanggal_mulai_operasi }}',
                            '{{ $reservasi->tanggal_selesai_operasi }}'
                        ]
                    });
                }

            }

            updateStatusValidation();
        });

        function debounce(func, wait) {
            let timeout;
            return function(...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        function blockCard(el_name) {
            var cardSection = $('#' + el_name);
            cardSection.block({
                message: '<div class="d-flex justify-content-center align-items-center"><p class="me-50 mb-0">Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                css: {
                    backgroundColor: 'transparent',
                    color: '#fff',
                    border: '0'
                },
                overlayCSS: {
                    opacity: 0.5
                }
            });
        }


        $('#filter').on('click', function() {
            getList();
        });

        function previewRute(obj) {
            var rig_id = $(obj).attr('id');
            var card_id = 'box_rig_' + $(obj).attr('data-card-id');
            var form = $('#formSumur');
            form.append('<input type="hidden" name="rig_id" value="' + rig_id + '">');

            $.ajax({
                url: '{{ route('availability-rig.preview-rute') }}',
                type: 'POST',
                data: form.serialize(),
                beforeSend: function() {
                    pageBlocking();
                },
                success: function(response) {
                    // console.log(response);
                    initMap(response);
                    $('#modalPreview').modal('show');
                },
                error: function(xhr) {
                    console.log(xhr);
                    toastr.error('Terjadi kesalahan, silahkan coba lagi');
                },
                complete: function() {
                    $.unblockUI();
                }
            });
        }

        function saveReservasi() {
            Swal.fire({
                title: 'Apakah anda yakin ingin melakukan reservasi ini?',
                text: "Pastikan data yang anda masukkan sudah benar",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: `Ya`,
                cancelButtonText: `Tidak`,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('availability-rig.save') }}',
                        type: 'POST',
                        data: {
                            '_token': '{{ csrf_token() }}',
                        },
                        beforeSend: function() {
                            pageBlocking();
                        },
                        success: function(response) {
                            // Swal.fire('Berhasil', response.message, 'success').then((result) => {
                            //     if (result.isConfirmed) {
                            //         window.location.href = '{{ route('availability-rig.index') }}';
                            //     }
                            // });
                        },
                        error: function(xhr) {

                        },
                        complete: function() {
                            $.unblockUI();
                        }
                    });
                }
            });
        }

        function getList() {
            var filter_by = $('#filter_by').val();
            var type = $('#type').val();

            var addForm = $('#formSumur');
            // add data to form
            addForm.append('<input type="hidden" name="filter_by" value="' + filter_by + '">');
            addForm.append('<input type="hidden" name="type" value="' + type + '">');


            $.ajax({
                url: '{{ route('availability-rig.search-rig') }}',
                type: 'POST',
                data: addForm.serialize(),
                beforeSend: function() {
                    blockCard('cardSumur');
                },
                success: function(response) {
                    // console.log(response);
                    $('#list-rig').html(response);


                },
                error: function(xhr) {
                    console.log(xhr);
                    toastr.error('Terjadi kesalahan, silahkan coba lagi');
                },
                complete: function() {
                    $('#cardSumur').unblock();
                }
            });
        }

        function hitungBiayaNew() {
            var biaya_rig = '{{ $reservasi->rig->biaya_rig }}';
            var konsumsi_solar = '{{ $reservasi->rig->konsumsi_solar }}';
            var biaya_rig_display = numberFormat(biaya_rig);
            var harga_solar = '{{ $reservasi->rig->harga_solar }}';
            var hari_pekerjaan_operasi = $('#hari_pekerjaan_operasi').val();

            // console.log(biaya_rig, konsumsi_solar, biaya_rig_display, harga_solar, hari_pekerjaan_operasi);
            if (hari_pekerjaan_operasi != '') {
                $('#biaya_rig').val(biaya_rig_display);
                $('#konsumsi_solar').val(konsumsi_solar);

                var biaya_solar = (parseInt(konsumsi_solar) * parseInt(hari_pekerjaan_operasi)) * parseInt(harga_solar);
                var biaya_solar_display = numberFormat(biaya_solar);
                console.log(biaya_solar, biaya_solar_display);
                $('#biaya_solar').val(biaya_solar_display);
                var total_biaya = (parseInt(biaya_rig) * hari_pekerjaan_operasi) + parseInt(biaya_solar);
                var total_biaya_display = numberFormat(total_biaya);
                $('#total_biaya_operasional').val(total_biaya_display);
            }
        }

        function numberFormat(number) {
            // Convert the number to a string and split it into integer and decimal parts
            var parts = number.toString().split('.');

            // Add commas to the integer part
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');

            // Combine the integer and decimal parts (if any)
            var formattedNumber = parts.join('.');

            return formattedNumber;
        }

        function generatePdf() {
            var element = document.getElementById("map");

            html2canvas(element, {
                useCORS: true, // CORS policy to handle cross-origin issues
                logging: true, // Enable logging for debugging
                allowTaint: true, // Allow tainted images
            }).then(function(canvas) {
                var imgData = canvas.toDataURL('image/png');

                $.ajax({
                    url: "{{ route('availability-rig.summary-print') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        imgData: imgData,
                        reservasi: '{{ $reservasi->id }}'
                    },
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function(blob) {
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'summary_reservasi_' + Date.now() + '.pdf';
                        link.click();
                    },
                    error: function(xhr, status, error) {
                        Swal.fire('Gagal', 'Terjadi kesalahan saat memuat data', 'error');
                    }
                });
            });
        }

        function updateStatusValidation() {
            jQuery.validator.addMethod("noSpace", function(value, element) {
                return value == '' || value.trim().length != 0;
            }, "Route tidak boleh ada spasi");
            let addForm = $('#formUpdate');
            addForm.validate({
                rules: {
                    status: {
                        required: true
                    }
                },
                messages: {
                    status: {
                        required: 'Status harus diisi'
                    }
                },
            });

            addForm.on('submit', function(e) {
                e.preventDefault();
                if (addForm.valid()) {
                    // swal confirm
                    var msg = 'Apakah anda yakin ingin melanjutkan?';

                    if ($('#status').val() == 'operation') {
                        if (JARAK_RIG_KE_SUMUR > 3000) {
                            msg =
                                'Jarak sumur ke rig melebihi 3 km, apakah anda yakin ingin melanjutkan? <br> jarak : ' +
                                JARAK_RIG_KE_SUMUR + ' meter';
                        }
                    }

                    Swal.fire({
                        html: msg,
                        text: "Pastikan tidak ada data yang keliru",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: `Ya`,
                        cancelButtonText: `Tidak`,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '{{ route('reservasi.update-status') }}',
                                type: 'POST',
                                data: addForm.serialize(),
                                beforeSend: function() {
                                    pageBlocking();
                                },
                                success: function(response) {
                                    if (response.status == 'success') {
                                        Swal.fire('Berhasil', response.message, 'success').then(
                                            (result) => {
                                                if (result.isConfirmed) {
                                                    window.location.reload();
                                                }
                                            });
                                    } else {
                                        Swal.fire('Gagal', response.message, 'error');
                                    }
                                },
                                error: function(xhr) {
                                    Swal.fire('Gagal', 'Terjadi kesalahan saat memproses data',
                                        'error');
                                },
                                complete: function() {
                                    $.unblockUI();
                                }
                            });
                        }
                    });
                }
            });
        }

        function updateLocation() {
            $.ajax({
                url: '{{ route('reservasi.update-location') }}',
                type: 'get',
                data: {
                    'reservasi_id': '{{ $reservasi->id }}'
                },
                beforeSend: function() {
                    pageBlocking();
                },
                success: function(response) {
                    $('#display_distance').text(response.data.distance);
                    $('#display_duration').text(response.data.waktu_tempuh_aktual.toFixed(2) + ' Jam');
                    $('#display_arrival').text(response.data.eta);
                    initRealtimeMap(response.data.polyline, response.data.rig_pos);
                    // toastr['success']('Berhasil update lokasi terkini!', 'Sukses', { showDuration: 500 });
                },
                error: function(xhr) {
                    // toastr['error']('Gagal update lokasi terkini!', 'Gagal', { showDuration: 500 });
                },
                complete: function() {
                    $.unblockUI();
                }
            });
        }

        function showJadwal(o) {
            var rig_id = $(o).attr('id');
            console.log(rig_id);
            $.ajax({
                url: '{{ route('master.rig.gantt') }}',
                type: 'get',
                data: {
                    'rig_id': rig_id
                },
                beforeSend: function() {
                    pageBlocking();
                },
                success: function(response) {
                    $('#modalJadwal').modal('show');
                    var data = response.gantData;
                    var series = [];
                    $.each(data, function(i, v) {

                        series.push({
                            name: v.name,
                            start: convertToUTC(v.start),
                            end: convertToUTC(v.end),
                        });

                    });
                    console.log(data);
                    Highcharts.ganttChart('gant-container', {
                        title: {
                            text: response.rig.rig_name
                        },

                        xAxis: [{
                            min: convertToUTC(response.startDate),
                            max: convertToUTC(response.endDate),
                            // lalabels: {
                            //     format: '{value:%Y-%m-%d}' // Change week labels to date labels
                            // },
                            // dateTimeLabelFormats: {
                            //     week: '%Y-%m-%d' // Format for week labels
                            // }
                        }],

                        series: [{
                            name: response.rig.rig_name,
                            data: series
                        }],
                        accessibility: {
                            enabled: true // Enable accessibility features
                        }
                    });

                },
                error: function(xhr) {
                    console.log(xhr);
                },
                complete: function() {
                    $.unblockUI();
                }
            });
            $('#modalJadwal').modal('show');

        }

        function convertToUTC(dateString) {
            var dateParts = dateString.split('-');
            var year = parseInt(dateParts[0], 10);
            var month = parseInt(dateParts[1], 10) - 1; // Month is zero-based in Date.UTC
            var day = parseInt(dateParts[2], 10);
            return Date.UTC(year, month, day);
        }
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=iniAllMap" async
        defer></script>
@endsection
