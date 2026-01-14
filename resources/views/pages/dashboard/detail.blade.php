@extends('master_public')

@section('content')
    <div class="content-wrapper container-xxl p-0">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="d-flex justify-content-between">
                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active btn-sm" id="pills-home-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                                aria-selected="true">Detail Lahan</button>
                        </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-dokumentasi-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-dokumentasi" type="button" role="tab"
                                    aria-controls="pills-dokumentasi" aria-selected="false">Dokumentasi</button>
                            </li>
                    </ul>
                </div>
            </div>
            <div class="content-header-right text-md-end col-md-3 col-12 d-md-block">
                <div class="mb-1 breadcrumb-right">
                    <div class="dropdown">
                        <a href="{{ URL::previous() }}" class="btn-icon btn btn-secondary btn-round btn-sm"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-left" width="30" height="30" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
   <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
   <line x1="5" y1="12" x2="19" y2="12"></line>
   <line x1="5" y1="12" x2="9" y2="16"></line>
   <line x1="5" y1="12" x2="9" y2="8"></line>
</svg> Kembali </a>

                    </div>
                </div>
            </div>
        </div>
        <div class="content-body">

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8 col-xs-12">
                                    <table class="table">
                                        <tr>
                                            <td width="20%">Lokasi Lahan</td>
                                            <td width="5%"> : </td>
                                            <td>
                                                <div>
                                                    <span class="badge bg-primary">{{ $land->block->name }}</span>
                                                    <span class="badge bg-info">{{ $land->area->name }}</span>
                                                    <span class="badge bg-success">{{ $land->region->name }}</span>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>Sub Blok Lahan</td>
                                            <td> : </td>
                                            <td> {{ $land->sub_blok }}</td>
                                        </tr>
                                        <tr>
                                            <td>Komoditas</td>
                                            <td> : </td>
                                            <td>{{ $land->commodity->name }}</td>
                                        </tr>
                                        <tr>
                                            <td>Hasil Panen</td>
                                            <td> : </td>
                                            <td>{{ $land->result_harvest ?? '0' }} Ton</td>
                                        </tr>
                                        <tr>
                                            <td>Luas Lahan</td>
                                            <td> : </td>
                                            <td>{{ $land->land_area }} Hektar</td>
                                        </tr>
                                        <tr>
                                            <td>Varietas</td>
                                            <td> : </td>
                                            <td>{{ $land->varietas->name }}</td>
                                        </tr>
                                        <tr>
                                            <td>Sumber Bibit</td>
                                            <td> : </td>
                                            <td>{{ $land->seed->name }}</td>
                                        </tr>
                                        <tr>
                                            <td>Rerata Soil Test</td>
                                             <td> : </td>
                                            <td>
                                                @if (empty($land->ppm_n))
                                                    <span class="text-danger">Belum di input</span>
                                                @else
                                                    {{ $land->ppm_n . 'ppm N, ' . $land->ppm_p . 'ppm P, ' . $land->ppm_k . 'ppm K' }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Sterilisasi Tanah</td>
                                             <td> : </td>
                                            <td>
                                                @if (is_null($land->is_steril))
                                                    <span class="text-danger">Belum di input</span>
                                                @else
                                                    {{ $land->is_steril == '1' ? 'Ya' : 'Tidak' }}
                                                @endif
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>MDPL Bawah</td>
                                             <td> : </td>
                                            <td>
                                                @if (empty($land->mdpl))
                                                    <span class="text-danger">Belum di input</span>
                                                @else
                                                    {{ $land->mdpl . ' meter' }}
                                                @endif
                                            </td>

                                        </tr>
                                        @can('Aksi Lihat Pembuat Lahan')
                                            <tr>
                                                <td>Dibuat Oleh</td>
                                                <td> : </td>
                                                <td>{{ $land->user->name }}</td>
                                            </tr>
                                        @endcan
                                    </table>
                                </div>
                                <div class="col-md-4 col-xs-12">
                                    @if ($land->file_peta_lahan == null)
                                        <img class="img-fluid rounded mb-75" src="{{ url('no-image.png') }}"
                                            id="preview_image" alt="avatar img">
                                    @else
                                        <img class="img-fluid rounded mb-75"
                                            src="{{ url('files/land/' . $land->file_peta_lahan) }}" id="preview_image"
                                            alt="avatar img">
                                    @endif

                                    @if ($land->link_lahan != null)
                                        <div>Buka di google maps,<a href="{{ $land->link_lahan }}" target="blank">Klik
                                                disini</a>
                                        </div>
                                    @endif

                                    @if (!empty($land->file_kml))
                                        <div>Download File Kml,<a target="_blank" download=""
                                                href="{{ url('storage/kml', $land->file_kml) }}">Klik disini</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                    <div class="tab-pane fade" id="pills-dokumentasi" role="tabpanel" aria-labelledby="pills-dokumentasi-tab">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-2 text-center">
                                    <h4>Dokumentasi</h4>
                                </div>
                                <div class="table-responsive" id="renderTable">
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>

<div class="modal fade text-start" id="modalPreviewImage" tabindex="-1" aria-labelledby="myModalLabel18"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <img src="" id="previewImage" style="width: 100%" alt="">
        </div>
    </div>

</div>
@endsection

@section('custom-js')
    <script>
        $(document).ready(function() {
            getData();
        });

        function getData() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: '{{ route('agrobisnis.documentation-data-dashboard') }}',
                type: 'post',
                data: {
                    id: '{{ Crypt::encrypt($land->id) }}'
                },
                success: function(data) {

                    $('#renderTable').html(data.html_data);
                }
            });
        }

    function readImage(o) {
        const image_path = $(o).data('image_path');
        $('#previewImage').attr('src', image_path);
        $('#modalPreviewImage').modal('show');

    }
    </script>
@endsection
