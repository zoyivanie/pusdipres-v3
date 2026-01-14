@extends('master')

@section('custom-css')

@endsection

@section('title', 'Tambah Slider')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">CMS</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Slider</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="breadcrumb-item active" class="fw-bold"
            aria-current="page">Edit Slider</a></li>
@endsection

@section('content')
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body ">
                        <!-- form -->
                        <form class="validate-form mt-2 form-horizontal" method="post" id="formadd"
                            action="{{ route('cms-management.slider.update',Crypt::encrypt($slider->id)) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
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
                                    <label class="form-label">Judul</label>
                                    <input type="text" class="form-control" name="judul" placeholder="Judul"
                                        value="{{ $slider->judul }}">
                                </div>




                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea class="form-control" name="deskripsi" placeholder="Deskripsi..">{{ $slider->deskripsi }}</textarea>
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Jenis</label>
                                    <select class="form-select" name="jenis">
                                        <option value="">Pilih Jenis</option>
                                        <option value="image" {{ $slider->jenis == 'image' ? 'selected' : '' }}>Gambar</option>
                                        <option value="video" {{ $slider->jenis == 'video' ? 'selected' : '' }}>Video</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6 mb-1" id="box-image">
                                    <label class="form-label">Gambar</label>
                                    <input type="file" class="form-control" name="gambar" placeholder="Gambar"
                                        accept="image/jpeg,image/png" value="">
                                    <br>
                                    <small>

                                        Ukuran file maksimal 2MB <br>
                                        Format file harus berupa gambar dengan format jpg atau png
                                    </small>
                                </div>
                                <div class="col-12 col-sm-6 mb-1" id="box-video">
                                    <label class="form-label">ID Video Youtube</label>
                                    <input type="text" class="form-control" name="video" placeholder="ID Video Youtube"
                                        value="{{ $slider->id_youtube }}">
                                </div>

                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="">Pilih Status</option>
                                        <option value="1" {{ $slider->is_active == 1 ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ $slider->is_active == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                                    </select>
                                </div>
                                <div class="col-12 d-flex justify-content-end">
                                    <a href="{{ route('cms-management.slider.index') }}"
                                        class="btn btn-outline-secondary me-1 mt-1 waves-effect">Batal</a>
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
            let jenis = '{{ $slider->jenis }}';
            if(jenis == 'image') {
                $('#box-video').hide();
            } else {
                $('#box-image').hide();
            }

            $('select[name="jenis"]').on('change', function() {
                let value = $(this).val();
                if (value === 'image') {
                    $('#box-video').hide();
                    $('#box-image').show();
                } else {
                    $('#box-image').hide();
                    $('#box-video').show();
                }

                addFormValidation(value);
            });
        });

        function addFormValidation(type) {
            let rules = {
                judul: {
                    required: true,
                },
                deskripsi: {
                    required: true
                },
                jenis: {
                    required: true
                },
                status: {
                    required: true
                }
            };

            if (type === 'video') {
                rules.gambar = {
                    required: false
                };
                // rules.video = {
                //     required: true,
                // };
            } else {
                rules.gambar = {
                    extension: "jpg|png",
                    filesize: 4194304 // 2MB in bytes
                };
                rules.video = {
                    required: false
                };
            }

            let addForm = $('#formadd');
            addForm.validate({
                rules: rules,
                messages: {
                    judul: {
                        required: "Judul harus diisi",
                    },
                    gambar: {
                        required: "Gambar harus diisi",
                        extension: "File harus berupa gambar dengan format jpg atau png",
                        filesize: "Ukuran file tidak boleh lebih dari 2MB"
                    },
                    video: {
                        required: "ID Youtube harus diisi",
                        
                    },
                    deskripsi: {
                        required: "Deskripsi harus diisi"
                    },
                    status: {
                        required: "Status harus diisi"
                    }
                }
            });
        }

        $(document).ready(function() {

            addFormValidation($('select[name="jenis"]').val());
        });
    </script>
@endsection
