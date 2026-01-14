@if (count($list_reservasi) > 0)
    @foreach ($list_reservasi as $item)
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <span>{{ $item->rig->rig_name }}</span>
                        <span>{{ dateTimeIndo($item->tanggal_reservasi) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-end mt-1 pt-25">
                        <div class="d-flex align-items-end mt-1 pt-25">
                            <div class="row">
                                <div class="col-4">
                                    @php
                                        $poto =
                                            $item->rig->photo == null
                                                ? url('no-image.png')
                                                : url('rig/' . $item->rig->photo);

                                    @endphp
                                    <img class="img-fluid rounded mb-75 w-100"
                                        style="max-height: 150px;object-fit: cover" src="{{ $poto }}"
                                        alt="avatar img">
                                </div>
                                <div class="col-8">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5 class="fw-bolder">{{ $item->sumur->well_name }}</h5>
                                        </div>
                                        
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="col-md-6 fw-bold">
                                                    Di Booking Oleh
                                                </div>
                                                <div class="col-md-6">
                                                    <strong class="fw-bolder">{{ $item->user->name }}</strong>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 fw-bold">
                                                    Jarak
                                                </div>
                                                <div class="col-md-6">
                                                    {{ $item->jarak->distance }}
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 fw-bold">
                                                    Estimasi
                                                </div>
                                                <div class="col-md-6">
                                                    {{ $item->jarak->duration }}
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-md-12">
                                            <span
                                                class="badge mt-2 badge-glow bg-{{ getStatusReservasi($item->status)['color'] }}">{{ getStatusReservasi($item->status)['name'] }}</span>

                                        </div>
                                        <div class="col-md-12">

                                            <a href="{{ route('reservasi.detail', Crypt::encrypt($item->id)) }}"
                                                class="btn btn-secondary float-end mt-1 btn-sm">Detail</a>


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
@else
    <div class="text-center">
        Data tidak ditemukan
    </div>
@endif