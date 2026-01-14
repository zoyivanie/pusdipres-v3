@extends('master')
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/vendors.min.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css2?family=Inconsolata&amp;family=Roboto+Slab&amp;family=Slabo+27px&amp;family=Sofia&amp;family=Ubuntu+Mono&amp;display=swap">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/css/core/menu/menu-types/horizontal-menu.css">
@endsection
@section('title', 'Presidenpedia')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Presidenpedia</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">{{ $data->parent->nama_presiden }}</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="breadcrumb-item active" class="fw-bold"
            aria-current="page">Kelola Konten Linimasa</a></li>
@endsection
@section('content')
    <section id="ajax-datatable">
        <div class="row">
            <div class="col-12">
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
                <div class="card">
                    <div class="card-header border-bottom">
                        <h4 class="card-title">Presidenpedia - {{ $data->nama_presiden }}</h4>
                        <div class="dt-action-buttons text-end">
                            <div class="dt-buttons d-inline-flex">
                                <a href="{{ route('presidenpedia.kelola-sub-menu', Crypt::encrypt($data->parent->id)) }}"
                                    class="btn btn-secondary btn-sm mx-1" tabindex="0"><i class="fas fa-arrow-left"></i>
                                    Kembali </a>
                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalTambah"
                                    class="btn btn-primary btn-sm" tabindex="0"><span> {!! getSvgBold('icon-add') !!} Tambah Data
                                    </span></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-datatable">
                        <table class="datatables-ajax table table-responsive" id="datatable-sub-block" style="width: 100%">
                            <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 10%">Judul</th>
                                    <th style="width: 10%">Tanggal Peristiwa</th>
                                    <th style="width: 10%">Status</th>
                                    <th style="width: 15%">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade text-start" id="modalTambah" tabindex="-1" aria-labelledby="myModalLabel18" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel18">Tambah Data</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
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

                <form action="{{ route('presidenpedia.create-konten-linimasa', Crypt::encrypt($data->id)) }}" method="POST"
                    id="addForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">

                        <div class="mb-1">
                            <label class="form-label">Format Tampilan</label>
                            <select name="format" class="form-select" name="format_tampilan" id="formatSelect">
                                <option value="HH_BB_TTTT">HH - BB - TTTT (Hari - Bulan - Tahun)</option>
                                <option value="BB_TTTT">BB - TTTT (Bulan - Tahun)</option>
                                <option value="TTTT">TTTT (Tahun)</option>
                            </select>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Tanggal Peristiwa</label>
                            <input type="" class="form-control" name="tanggal" id="tanggalInput"
                                placeholder="Tanggal" />
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Judul</label>
                            <input type="text" class="form-control" name="judul" placeholder="Judul" />
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Konten</label>
                            <textarea name="content" id="content" class="editor"></textarea>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Status</label>
                            <select name="is_active" class="form-select">
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <span class="d-none d-sm-block">Tutup</span></button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
    <div class="modal fade text-start" id="modalEdit" tabindex="-1" aria-labelledby="myModalLabel18"
        aria-hidden="true">

    </div>
@endsection

@section('custom-js')
    <script src="https://cdn.tiny.cloud/1/p6a27vowsu0hj5uzxt57z5afejh3unkjf19a6hyghudvg1pl/tinymce/7/tinymce.min.js">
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
        const getAllUrl = '{{ route('presidenpedia.get-konten-linimasa') }}' + '/' + '{{ $data->id }}';
        const tableBlock = $('#datatable-sub-block');
        const method = '{{ session('method') }}'
        const id = '{{ session('id') }}'

        $(document).ready(function() {
            renderTableBlocks();
            addFormValidation();
            editFormValidation();
        });


        document.getElementById('formatSelect').addEventListener('change', function() {
            var format = this.value;
            var tanggalInput = document.getElementById('tanggalInput');

            if (format === 'HH_BB_TTTT') {
                tanggalInput.type = 'date';
                tanggalInput.placeholder = 'Tanggal';
            } else if (format === 'BB_TTTT') {
                tanggalInput.type = 'month';
                tanggalInput.placeholder = 'Bulan - Tahun';
            } else if (format === 'TTTT') {
                tanggalInput.type = 'number';
                tanggalInput.placeholder = 'Tahun';
                tanggalInput.min = '1900';
                tanggalInput.max = new Date().getFullYear();
            }
        });


        function deleteBlock(id) {
            console.log(id);
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda tidak akan dapat mengembalikan data ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    pageBlocking();
                    $.ajax({
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        url: '{{ route('presidenpedia.destroy-konten-linimasa') }}' + '/' + id,
                        success: function(res) {
                            Swal.fire(
                                'Terhapus!',
                                'Data berhasil dihapus.',
                                'success'
                            )
                            tableBlock.DataTable().ajax.reload();
                            $.unblockUI();
                        }
                    })
                }
            })
        }

        function addFormValidation() {
            let addForm = $('#addForm');
            addForm.validate({
                rules: {
                    tanggal: {
                        required: true,
                    },
                   
                    content: {
                        required: true
                    }
                },
            });
        }

        function editKonten(id) {

            pageBlocking();
            $.ajax({
                type: 'GET',
                url: '{{ route('presidenpedia.edit-konten-linimasa') }}' + '/' + id,
                success: function(res) {
                    $('#modalEdit').html(res);
                    $('#modalEdit').modal('show');
                    editFormValidation();
                    const useDarkMode = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    const isSmallScreen = window.matchMedia('(max-width: 1023.5px)').matches;
                    tinymce.init({
                        selector: '#content-edit',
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

                    document.getElementById('formatSelectEdit').addEventListener('change', function() {
                        var format = this.value;
                        var tanggalInput = document.getElementById('tanggalInputEdit');

                        if (format === 'HH_BB_TTTT') {
                            tanggalInput.type = 'date';
                            tanggalInput.placeholder = 'Tanggal';
                        } else if (format === 'BB_TTTT') {
                            tanggalInput.type = 'month';
                            tanggalInput.placeholder = 'Bulan - Tahun';
                        } else if (format === 'TTTT') {
                            tanggalInput.type = 'number';
                            tanggalInput.placeholder = 'Tahun';
                            tanggalInput.min = '1900';
                            tanggalInput.max = new Date().getFullYear();
                        }
                    });
                    $.unblockUI();
                }
            })
        }

        function editFormValidation() {
            let addForm = $('#editForm');
            addForm.validate({
                rules: {
                    tanggal: {
                        required: true,
                    },
                   
                    content: {
                        required: true
                    }
                },
            });
        }

        function renderTableBlocks() {
            if (tableBlock.length) {
                tableBlock.DataTable({
                    processing: true,
                    dom: '<"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                    ajax: getAllUrl,
                    columns: [{
                            data: 'DT_RowIndex'
                        },
                        {
                            data: 'judul'
                        },
                        {
                            data: 'tanggal'
                        },

                        {
                            data: 'is_active'
                        },

                        {
                            data: 'aksi'
                        },
                    ]
                });
            }
        }
    </script>
@endsection
