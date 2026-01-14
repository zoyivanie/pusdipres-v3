@extends('master')

@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/katex.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/monokai-sublime.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/quill.snow.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/quill.bubble.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css2?family=Inconsolata&amp;family=Roboto+Slab&amp;family=Slabo+27px&amp;family=Sofia&amp;family=Ubuntu+Mono&amp;display=swap">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/css/core/menu/menu-types/horizontal-menu.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/css/plugins/forms/form-quill-editor.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/file-uploaders/dropzone.min.css">
        <style>
            .cover-image {
                object-fit: cover;
                width: 100%;
                height: 100%;
            }
        </style>

@endsection

@section('title', 'Tambah Khazanah Arsip Kepresidenan Anri')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Pameran Arsip</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Arsip Hari Ini (Jasa Presiden)</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="breadcrumb-item active" class="fw-bold"
            aria-current="page">Edit</a></li>
@endsection

@section('content')
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <!-- form -->
                        <form class="validate-form mt-2 form-horizontal" method="post" id="formadd"
                            action="{{ route('pameran-arsip.arsip-hariini.update',Crypt::encrypt($data->id)) }}" enctype="multipart/form-data">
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
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="">Pilih Status</option>
                                        <option value="1" {{ $data->is_active == 1 ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ $data->is_active == 0 ? 'selected' : '' }}>Tidak Aktif
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </form>


                        <div class="mb-1">
                            <label class="form-label">Lampiran Foto</label>
                            <form action="{{ route('pameran-arsip.arsip-hariini.upload-image',$data->id) }}"
                                enctype="multipart/form-data" method="POST" class="dropzone dropzone-area"
                                id="dpz-btn-select-files-1">
                                @csrf
                                <div class="dz-message">Klik untuk mengupload foto</div>
                            </form>
                            <small class="text-grey fw-bold">Format yang didukung : jpg,jpeg,png</small><br>
                            <small class="text-grey fw-bold">Ukuran maksimal : 2MB</small> <br>

                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <a href="{{ route('pameran-arsip.arsip-hariini.index') }}"
                                class="btn btn-outline-secondary me-1 mt-1 waves-effect">Batal</a>
                            <button type="button" onclick="$('#formadd').submit()"
                                class="btn btn-primary mt-1 waves-effect waves-float waves-light">Simpan
                            </button>

                        </div>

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
    <script src="{{ asset('assets') }}/app-assets/vendors/js/file-uploaders/dropzone.min.js"></script>
    <script>
        $('#dpz-btn-select-files-1').dropzone({
            paramName: 'file', // The name that will be used to transfer the file
            maxFilesize: 5, // MB
            clickable: true,
            maxFiles: 100,
            addRemoveLinks: true,
            dictRemoveFile: 'Hapus',
            dictCancelUpload: 'Batal',
            dictDefaultMessage: 'Klik untuk mengupload foto',
            acceptedFiles: 'image/*',
            init: function() {
                var myDropzone = this;
                // Fetch existing files from the server
                $.ajax({
                    url: '{{ route('pameran-arsip.arsip-hariini.get-image') }}', // Adjust the route to your needs
                    type: 'GET',
                    data: {
                        id: '{{ $data->id }}'
                    },
                    dataType: 'json',
                    success: function(data) {
                        $.each(data, function(key, value) {
                            var mockFile = {
                                name: value.name,
                                size: value.size
                            };
                            myDropzone.emit("addedfile", mockFile);
                            myDropzone.emit("thumbnail", mockFile,
                                value.url
                            );
                            myDropzone.emit("complete", mockFile);
                            $(mockFile.previewElement).find(".dz-image img").addClass(
                                "cover-image");
                        });
                    },
                    error: function(e) {
                        console.log(e);
                    }
                });
            },
            removedfile: function(file) {
                console.log(file);
                var name = file.name;
                $.ajax({
                    type: 'POST',
                    url: '{{ route('pameran-arsip.arsip-hariini.delete-image') }}',
                    data: {
                        name: name,
                        _token: '{{ csrf_token() }}',
                        id: '{{ $data->id }}'
                    },
                    success: function(data) {
                        console.log('success: ' + data);
                    },
                    error: function(e) {
                        console.log(e);
                    }
                });
                var fileRef;
                return (fileRef = file.previewElement) != null ?
                    fileRef.parentNode.removeChild(file.previewElement) :
                    void 0;
            },

        });

        function addFormValidation() {
            jQuery.validator.addMethod("filesize", function(value, element, param) {
                return this.optional(element) || (element.files[0].size <= param)
            });
            let addForm = $('#formadd');
            addForm.validate({
                rules: {
                    judul: {
                        required: true
                    },
                    status: {
                        required: true
                    },
                    content: {
                        required: true,
                        minlength: 10
                    },
                },
                messages: {
                    judul: {
                        required: 'Judul harus diisi'
                    },
                    status: {
                        required: 'Status harus diisi'
                    },
                    content: {
                        required: 'Deskripsi harus diisi',
                        minlength: 'Deskripsi minimal 10 karakter'
                    },
                },
            });
        }

        $(document).ready(function() {

            addFormValidation();
        });
    </script>
@endsection
