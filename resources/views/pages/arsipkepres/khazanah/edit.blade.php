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
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Arsip Kepresidenan</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Khazanah Arsip Kepresidenan Anri</a></li>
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
                            action="{{ route('arsip-kepresidenan.khazanah.update', Crypt::encrypt($data->id)) }}"
                            enctype="multipart/form-data">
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
                                    <label class="form-label">Thumbnail</label>
                                    <br>
                                    <a href="{{ asset($data->thumbnail) }}" class="btn btn-sm btn-secondary mb-2"
                                        target="_blank"> Lihat
                                        Thumbnail </a>
                                    </a>
                                    <input type="file" class="form-control" name="thumbnail" placeholder="Thumbnail"
                                        accept="image/jpeg,image/png" value="">
                                    <br>
                                    <small>
                                        Ukuran file maksimal 50MB <br>
                                        Format file harus berupa gambar dengan format jpg atau png
                                    </small>
                                </div>
                                <input type="hidden" name="content" id="content" value="{{ $data->deskripsi }}">



                                <div class="col-12 col-sm-12 mb-1">
                                    <label class="form-label">Deskripsi</label>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div id="full-wrapper">
                                                <div id="full-container">
                                                    <div class="editor">
                                                        {!! $data->deskripsi !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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

                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Kategori</label>
                                    <select class="form-select" name="kategori">
                                        <option value="">Pilih Kategori</option>
                                        <option value="guide" {{ $data->kategori == 'guide' ? 'selected' : '' }}>Guide</option>
                                        <option value="daftar" {{ $data->kategori == 'daftar' ? 'selected' : '' }}>Daftar</option>
                                        <option value="inventaris" {{ $data->kategori == 'inventaris' ? 'selected' : '' }}>Inventaris</option>
                                    </select>
                                </div>

                            </div>
                        </form>

                        <div class="mb-1">
                            <label class="form-label">Lampiran Dokumen</label>
                            <form action="{{ route('arsip-kepresidenan.khazanah.upload-dokumen', $data->id) }}"
                                enctype="multipart/form-data" method="POST" class="dropzone dropzone-area"
                                id="dpz-btn-select-files-2">
                                @csrf
                                <div class="dz-message">Klik untuk mengupload Dokumen</div>
                            </form>
                            <small class="text-grey fw-bold">Format yang didukung : pdf</small><br>
                            <small class="text-grey fw-bold">Ukuran maksimal : 50MB</small> <br>

                        </div>
                        <div class="mb-1">
                            <label class="form-label">Lampiran Foto</label>
                            <form action="{{ route('arsip-kepresidenan.khazanah.upload-image', $data->id) }}"
                                enctype="multipart/form-data" method="POST" class="dropzone dropzone-area"
                                id="dpz-btn-select-files">
                                @csrf
                                <div class="dz-message">Klik untuk mengupload foto</div>
                            </form>
                            <small class="text-grey fw-bold">Format yang didukung : jpg,jpeg,png</small><br>
                            <small class="text-grey fw-bold">Ukuran maksimal : 50MB</small> <br>

                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <a href="{{ route('arsip-kepresidenan.khazanah.index') }}"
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
        var Font = Quill.import('formats/font');
        Font.whitelist = ['sofia', 'slabo', 'roboto', 'inconsolata', 'ubuntu'];
        Quill.register(Font, true);

        var fullEditor = new Quill('#full-container .editor', {
            bounds: '#full-container .editor',
            modules: {
                formula: true,
                syntax: true,
                toolbar: [
                    [{
                            font: []
                        },
                        {
                            size: []
                        }
                    ],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{
                            color: []
                        },
                        {
                            background: []
                        }
                    ],
                    [{
                            script: 'super'
                        },
                        {
                            script: 'sub'
                        }
                    ],
                    [{
                            header: '1'
                        },
                        {
                            header: '2'
                        },
                        'blockquote',
                        'code-block'
                    ],
                    [{
                            list: 'ordered'
                        },
                        {
                            list: 'bullet'
                        },
                        {
                            indent: '-1'
                        },
                        {
                            indent: '+1'
                        }
                    ],
                    [
                        'direction',
                        {
                            align: []
                        }
                    ],
                    ['link', 'image', 'video', 'formula'],
                    ['clean']
                ]
            },
            theme: 'snow'
        });

        // listen for full editor content change
        fullEditor.on('text-change', function(delta, oldDelta, source) {
            var html = fullEditor.root.innerHTML;
            $('#content').val(html);
        });

        $('#dpz-btn-select-files').dropzone({
            paramName: 'file', // The name that will be used to transfer the file
            maxFilesize: 5, // MB
            clickable: true,
            maxFiles: 5,
            addRemoveLinks: true,
            dictRemoveFile: 'Hapus',
            dictCancelUpload: 'Batal',
            dictDefaultMessage: 'Klik untuk mengupload foto',
            acceptedFiles: 'image/*',
            init: function() {
                var myDropzone = this;
                // Fetch existing files from the server
                $.ajax({
                    url: '{{ route('arsip-kepresidenan.khazanah.get-images') }}', // Adjust the route to your needs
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
                            myDropzone.emit("thumbnail", mockFile, value.url);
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
                    url: '{{ route('arsip-kepresidenan.khazanah.delete-image') }}',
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


        $('#dpz-btn-select-files-2').dropzone({
            paramName: 'file', // The name that will be used to transfer the file
            maxFilesize: 5, // MB
            clickable: true,
            maxFiles: 5,
            addRemoveLinks: true,
            dictRemoveFile: 'Hapus',
            dictCancelUpload: 'Batal',
            dictDefaultMessage: 'Klik untuk mengupload Dokumen',
            acceptedFiles: 'application/pdf',
            init: function() {
                var myDropzone = this;
                // Fetch existing files from the server
                $.ajax({
                    url: '{{ route('arsip-kepresidenan.khazanah.get-dokumen') }}', // Adjust the route to your needs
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
                                '{{ asset('assets') }}/app-assets/images/icons/pdf.png'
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
                    url: '{{ route('arsip-kepresidenan.khazanah.delete-dokumen') }}',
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
                    thumbnail: {
                        extension: "jpg|png",
                        filesize: 2097152
                    },
                    status: {
                        required: true
                    },
                    kategori: {
                        required: true
                    },
                    content: {
                        required: true,
                        minlength: 10
                    },
                },
                messages: {
                    judul: {
                        required: "Judul harus diisi"
                    },
                    thumbnail: {
                        required: "Thumbnail harus diisi",
                        extension: "File harus berupa gambar dengan format jpg atau png",
                        filesize: "Ukuran file tidak boleh lebih dari 50MB"
                    },
                    status: {
                        required: "Status harus diisi"
                    },
                    kategori: {
                        required: "Kategori harus diisi"
                    },
                    content: {
                        required: "Deskripsi harus diisi",
                        minlength: "Deskripsi minimal 10 karakter"
                    }
                },
            });
        }

        $(document).ready(function() {

            addFormValidation();
        });
    </script>
@endsection
