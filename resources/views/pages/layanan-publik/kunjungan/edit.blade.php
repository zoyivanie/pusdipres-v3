@extends('master')

@section('custom-css')

@endsection

@section('title', 'Tambah Slider')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Layanan Publik</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Kunjungan</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="breadcrumb-item active" class="fw-bold"
            aria-current="page">Edit</a></li>
@endsection

@section('content')
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body ">
                        <!-- form -->
                        <form class="validate-form mt-2 form-horizontal" method="post" id="formadd"
                            action="{{ route('layanan-publik.kunjungan.update',$data->id) }}" enctype="multipart/form-data">
                            @csrf
                            @if (session('success'))
                                <div class="alert alert-success" role="alert">
                                    <div class="alert-body d-flex align-items-center">
                                        {!! getSvgBold('icon-check') !!}
                                        <span> {{ session('success') }} </span>
                                    </div>
                                </div>
                            @endif
                            @if (session('error'))
                                <div class="alert alert-danger" role="alert">
                                    <div class="alert-body d-flex align-items-center">
                                        {!! getSvgBold('icon-trash') !!}
                                        <span> {{ session('error') }} </span>
                                    </div>
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    <div class="alert-body
                                d-flex align-items-center">
                                        {!! getSvgBold('icon-alert-circle') !!}
                                        <span>
                                            @foreach ($errors->all() as $error)
                                                {{ $error }} <br>
                                            @endforeach
                                        </span>
                                    </div>
                                </div>
                            @endif

                            <div class="row">

                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Nama Institusi</label>
                                    <input type="text" class="form-control" name="nama_institusi"
                                        placeholder="Nama Institusi..." value="{{ $data->nama_institusi }}">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Tanggal Kunjungan</label>
                                    <input type="date" class="form-control" name="tanggal_kunjungan"
                                        id="tanggal_kunjungan" placeholder="Tanggal Kunjungan" min="{{ date('Y-m-d') }}"
                                        value="{{ $data->tanggal_kunjungan }}">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Waktu Kunjungan</label>
                                    <select class="form-select" name="waktu_kunjungan" id="waktu_kunjungan">
                                        <option value="Pagi" {{ $data->waktu_kunjungan == 'pagi' ? 'selected' : '' }}>Pagi
                                            (09.00 - 12.00)</option>
                                        <option value="Siang" {{ $data->waktu_kunjungan == 'siang' ? 'selected' : '' }}>
                                            Siang (14.00 - 16.00)</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Jumlah Pengunjung</label>
                                    <input type="number" class="form-control" name="jumlah_pengunjung"
                                        placeholder="Jumlah Pengunjung" value="{{ $data->jumlah_pengunjung }}">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Tujuan Kunjungan</label>
                                    <select class="form-select" name="tujuan_kunjungan" id="tujuan_kunjungan">
                                        <option value="1" {{ $data->tempat_id == 1 ? 'selected' : '' }}>Gedung Cagar
                                            Budaya Arsip Nasional RI</option>
                                        <option value="2" {{ $data->tempat_id == 2 ? 'selected' : '' }}>Gedung Pameran
                                            Arsip Sukarno</option>
                                        <option value="3" {{ $data->tempat_id == 3 ? 'selected' : '' }}>Ruang Terbuka
                                            Gedung Arsip Nasional RI</option>
                                    </select>
                                </div>


                                {{-- <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Surat Permohonan </label>
                                    <input type="file" class="form-control" name="dokumen" accept="application/pdf"
                                        value="">
                                    <br>
                                    <small>

                                        Ukuran file maksimal 2MB <br>
                                        Format file harus berupa pdf
                                    </small>
                                </div> --}}


                                <div class="col-12 d-flex justify-content-end">

                                    <button type="submit"
                                        class="btn btn-primary mt-1 waves-effect waves-float waves-light">Simpan
                                    </button>

                                </div>
                            </div>

                        </form>
                        <!--/ form -->
                    </div>
                </div>

                <!--/ security -->
            </div>
        </div>

    </div>
@endsection

@section('custom-js')
    <script src="{{ asset('assets') }}/app-assets/vendors/js/forms/cleave/cleave.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#box-video').hide();
            $('select[name="jenis"]').change(function() {
                if ($(this).val() == 'video') {
                    $('#box-image').hide();
                    $('#box-video').show();
                    addFormValidation('video');
                } else {
                    $('#box-image').show();
                    $('#box-video').hide();
                    addFormValidation('image');
                }
            });
        });

        function addFormValidation(type) {

            let addForm = $('#formadd');
            addForm.validate({
                rules: {
                    nama_institusi: {
                        required: true
                    },
                    tanggal_kunjungan: {
                        required: true
                    },
                    waktu_kunjungan: {
                        required: true
                    },
                    jumlah_pengunjung: {
                        required: true
                    },
                    tujuan_kunjungan: {
                        required: true
                    },
                    // dokumen: {
                    //     required: type == 'image' ? true : false,
                    //     extension: type == 'image' ? 'jpg|jpeg|png' : 'pdf'
                    // }
                },
                messages: {
                    dokumen: {
                        extension: 'Format file harus berupa pdf'
                    },
                    nama_institusi: {
                        required: 'Nama Institusi harus diisi'
                    },
                    tanggal_kunjungan: {
                        required: 'Tanggal Kunjungan harus diisi'
                    },
                    waktu_kunjungan: {
                        required: 'Waktu Kunjungan harus diisi'
                    },
                    jumlah_pengunjung: {
                        required: 'Jumlah Pengunjung harus diisi'
                    },
                    tujuan_kunjungan: {
                        required: 'Tujuan Kunjungan harus diisi'
                    },

                }
            });
        }

        $(document).ready(function() {

            addFormValidation($('select[name="jenis"]').val());
        });
    </script>
@endsection
