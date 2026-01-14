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
    {{-- <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Arsip Kepresidenan</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Gedung Pameran Tetap Arsip Sukarno</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="breadcrumb-item active" class="fw-bold"
            aria-current="page">Tambah</a></li> --}}
@endsection

@section('content')
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body ">
                        <!-- form -->
                        <form class="validate-form mt-2 form-horizontal" method="post" id="formadd"
                            action="{{ route('pameran-arsip.arsip-tetap-soekarno.update') }}" enctype="multipart/form-data">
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
                                <input type="hidden" name="content" id="content" value="{{ $data->content }}">

                                <div class="col-12 col-sm-12 mb-1">
                                    <label class="form-label">Deskripsi</label>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div id="full-wrapper">
                                                <div id="full-container">
                                                    <div class="editor">
                                                        {!! $data->content !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </form>

                        <div class="mb-1">
                            <label class="form-label">Foto</label>
                            <form action="{{ route('pameran-arsip.arsip-tetap-soekarno.upload-image') }}"
                                enctype="multipart/form-data" method="POST" class="dropzone dropzone-area"
                                id="dpz-btn-select-files">
                                @csrf
                                <div class="dz-message">Klik untuk mengupload foto</div>
                            </form>
                            <small class="text-grey fw-bold">Format yang didukung : jpg,jpeg,png</small><br>
                            <small class="text-grey fw-bold">Ukuran maksimal : 50MB</small> <br>

                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            {{-- <a href="{{ route('arsip-kepresidenan.naskah.index') }}"
                                class="btn btn-outline-secondary me-1 mt-1 waves-effect">Batal</a> --}}
                            <button type="button" onclick="$('#formadd').submit()"
                                class="btn btn-primary mt-1 waves-effect waves-float waves-light">Simpan Perubahan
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
            removedfile: function(file) {
                console.log(file);
                var name = file.name;
                $.ajax({
                    type: 'POST',
                    url: '{{ route('pameran-arsip.arsip-tetap-soekarno.delete-image') }}',
                    data: {
                        name: name,
                        _token: '{{ csrf_token() }}'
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
            init: function() {
                var myDropzone = this;
                // Fetch existing files from the server
                $.ajax({
                    url: '{{ route('pameran-arsip.arsip-tetap-soekarno.get-image') }}', // Adjust the route to your needs
                    type: 'GET',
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
        });


        // listen for full editor content change
        fullEditor.on('text-change', function(delta, oldDelta, source) {
            var html = fullEditor.root.innerHTML;
            $('#content').val(html);
        });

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
                        required: true
                    },
                    gambar: {
                        required: true,
                        // extension: "jpg|png",
                        // filesize: 2097152
                    },
                    dokumen: {
                        required: true,
                    },
                    status: {
                        required: true
                    }

                },
                messages: {
                    judul: {
                        required: "Judul harus diisi"
                    },
                    gambar: {
                        required: "Gambar harus diisi",
                        // extension: "Format file harus berupa gambar dengan format jpg atau png",
                        // filesize: "Ukuran file maksimal 50MB"
                    },
                    dokumen: {
                        required: "Dokumen harus diisi",
                    },
                    status: {
                        required: "Status harus diisi"
                    }
                },
            });
        }

        $(document).ready(function() {

            addFormValidation();
        });
    </script>
@endsection
