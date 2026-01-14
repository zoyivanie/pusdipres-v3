@extends('master')

@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/katex.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/monokai-sublime.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/quill.snow.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/quill.bubble.css">
    
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/css/core/menu/menu-types/horizontal-menu.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/css/plugins/forms/form-quill-editor.css">

@endsection

@section('title', 'Tambah Khazanah Arsip Kepresidenan Anri')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Cms Beranda</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Link Terkait</a></li>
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
                            action="{{ route('cms-management.link-terkait.update',Crypt::encrypt($data->id)) }}" enctype="multipart/form-data">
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
                                        value="{{ $data->judul }}">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Link</label>
                                    <input type="url" class="form-control" name="link" placeholder="Link"
                                        value="{{ $data->link }}">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Gambar</label>
                                    <br>
                                    <a href="{{ asset($data->gambar) }}" class="btn btn-sm btn-secondary mb-1" target="_blank"> Lihat
                                        Gambar </a>
                                    </a>
                                    
                                    <input type="file" class="form-control" name="gambar" placeholder="Gambar"
                                        accept="image/png" value="">
                                    <br>
                                    <small>

                                        Ukuran file maksimal 1MB <br>
                                        Format file harus berupa gambar dengan format png
                                    </small>
                                </div>
                                
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="">Pilih Status</option>
                                        <option value="1" {{ $data->is_active == 1 ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ $data->is_active == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                                    </select>
                                </div>
                                <div class="col-12 d-flex justify-content-end">
                                    <a href="{{ route('cms-management.link-terkait.index') }}"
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
    <script src="{{ asset('assets') }}/app-assets/vendors/js/ui/jquery.sticky.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/editors/quill/katex.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/editors/quill/highlight.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/editors/quill/quill.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/forms/cleave/cleave.min.js"></script>
    <script>
        

        function addFormValidation() {
            jQuery.validator.addMethod("minSelected", function(value, element, min) {
                let selected = $(element).val();
                return selected && selected.length >= min;
            }, "Silakan pilih minimal {0} opsi.");
            jQuery.validator.addMethod("noSpace", function(value, element) {
                return value == '' || value.trim().length != 0;
            }, "Route tidak boleh ada spasi");
            let addForm = $('#formadd');
            addForm.validate({
                rules: {
                    judul: {
                        required: true,
                    },
                    link: {
                        required: true,
                    },
                    gambar: {
                        extension: "png",
                    },
                    status: {
                        required: true,
                    },
                },
                messages: {
                    judul: {
                        required: "Judul harus diisi",
                    },
                    link: {
                        required: "Link harus diisi",
                    },
                    gambar: {
                        extension: "Format file harus berupa gambar dengan format png",
                    },
                    status: {
                        required: "Status harus diisi",
                    },
                },
            });
        }

        $(document).ready(function() {

            addFormValidation();
        });
    </script>
@endsection
