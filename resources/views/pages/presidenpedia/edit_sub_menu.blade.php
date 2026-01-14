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

@endsection

@section('title', 'Tambah Khazanah Arsip Kepresidenan Anri')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Presidenpedia</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">{{ $presiden->nama_presiden }}</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Kelola Sub Menu</a></li>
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
                            action="{{ route('presidenpedia.update-sub-menu', Crypt::encrypt($data->id)) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('put')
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
                                <input type="hidden" name="presidenpedia_id" value="{{ Crypt::encrypt($data->id) }}">
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Nama Sub Menu</label>
                                    <input type="text" class="form-control" name="nama_sub_menu"
                                        placeholder="Nama Sub Menu" value="{{ $data->nama_menu }}">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Dokumen Untuk Flipbook (Opsional)</label>

                                    @if ($data->dokumen != null)
                                        <br>
                                        <a href="{{ asset($data->dokumen) }}" class="btn btn-sm btn-secondary mb-2"
                                            target="_blank"> Lihat
                                            Dokumen </a>
                                        </a>
                                    @endif

                                    <input type="file" class="form-control" name="dokumen" placeholder="Logo Header"
                                        accept="application/pdf">
                                    <br>
                                    <small>
                                        Ukuran file maksimal 2MB <br>
                                        Format file harus berupa dokumen dengan format pdf
                                    </small>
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
                                    <label class="form-label">Tag</label>
                                    <select class="form-select" id="tags" name="tag[]" multiple="multiple">
                                        @foreach ($data->tags as $item)
                                            <option value="{{ $item->tag }}" selected>{{ $item->tag }}</option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="col-12 col-sm-12 mb-1">
                                    <label class="form-label">Konten</label>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <textarea name="content" id="content" class="editor">{!! $data->konten !!}</textarea>

                                        </div>
                                    </div>
                                </div>


                                <div class="col-12 d-flex justify-content-end">
                                    <a href="{{ route('presidenpedia.kelola-sub-menu', Crypt::encrypt($presiden->id)) }}"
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
    <script src="https://cdn.tiny.cloud/1/p6a27vowsu0hj5uzxt57z5afejh3unkjf19a6hyghudvg1pl/tinymce/7/tinymce.min.js" referrerpolicy="origin">
    </script>


    <script>
        const useDarkMode = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const isSmallScreen = window.matchMedia('(max-width: 1023.5px)').matches;
        tinymce.init({
            selector: '.editor',
            plugins: 'preview importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media codesample table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons accordion',
            editimage_cors_hosts: ['picsum.photos'],
            menubar: 'file edit view insert format tools table help',
            toolbar: "undo redo | accordion accordionremove | blocks fontfamily fontsize | bold italic underline strikethrough | align numlist bullist | link image | table media | lineheight outdent indent| forecolor backcolor removeformat | charmap emoticons | code fullscreen preview | save print | pagebreak anchor codesample | ltr rtl",
            autosave_ask_before_unload: true,
            autosave_interval: '30s',
            autosave_prefix: '{path}{query}-{id}-',
            autosave_restore_when_empty: false,
            autosave_retention: '2m',
            image_advtab: true,
            importcss_append: true,
            height: 600,
            image_caption: true,
            quickbars_selection_toolbar: 'bold italic | quicklink h2 h3 blockquote quickimage quicktable',
            noneditable_class: 'mceNonEditable',
            toolbar_mode: 'sliding',
            contextmenu: 'link image table',
            skin: 'oxide',
            content_css: 'default',
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
        });
    </script>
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
                    nama_presiden: {
                        required: true
                    },
                    dokumen: {
                        // required: true,
                        extension: "pdf"
                    },
                    status: {
                        required: true
                    }

                },
                messages: {
                    nama_presiden: {
                        required: 'Nama Presiden harus diisi'
                    },
                    dokumen: {
                        // required: 'Dokumen harus diisi',
                        extension: 'Format file harus berupa pdf'
                    },
                    status: {
                        required: 'Status harus diisi'
                    }
                },
            });
        }

        $(document).ready(function() {

            addFormValidation();
        });
    </script>
@endsection
