@extends('master')
@section('title', 'Presidenpedia')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Presidenpedia</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">{{ $presiden->nama_presiden }}</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">{{ $data->nama_menu }}</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="breadcrumb-item active" class="fw-bold"
            aria-current="page">Kelola Sub Menu</a></li>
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
                <div class="card">
                    <div class="card-header border-bottom">
                        <h4 class="card-title">Presidenpedia - {{ $presiden->nama_presiden }} - {{ $data->nama_menu }}</h4>
                        <div class="dt-action-buttons text-end">
                            <div class="dt-buttons d-inline-flex">
                                <a href="{{ route('presidenpedia.kelola-sub-menu',Crypt::encrypt($presiden->id)) }}" 
                                    class="btn btn-secondary btn-sm mx-1" tabindex="0"><i class="fas fa-arrow-left"></i> Kembali </a>
                                <a href="{{ route('presidenpedia.add-sub-menu-sub',Crypt::encrypt($data->id)) }}" 
                                    class="btn btn-primary btn-sm" tabindex="0"><span> {!! getSvgBold('icon-add') !!} Tambah Sub Menu
                                        </span></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-datatable">
                        <table class="datatables-ajax table table-responsive" id="datatable-sub-block" style="width: 100%">
                            <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 10%">Nama Menu</th>
                                    <th style="width: 10%">Status</th>
                                    <th style="width: 10%">Urutan</th>
                                    <th style="width: 15%">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

 
@endsection

@section('custom-js')
    <script>
        const getAllUrl = '{{ route('presidenpedia.get-sub-menu-sub') }}' + '/' + '{{ $data->id }}';
        const tableBlock = $('#datatable-sub-block');
        const method = '{{ session('method') }}'
        const id = '{{ session('id') }}'

        $(document).ready(function() {
            renderTableBlocks();
            addFormValidation();
            editFormValidation();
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
                        url: '{{ route('presidenpedia.destroy-sub-menu-sub') }}' + '/' + id,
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
                    name: {
                        required: true
                    },
                    email: {
                        required: true
                    },
                    is_active: {
                        required: true
                    }
                },
            });
        }

        function editFormValidation() {
            let addForm = $('#editForm');
            addForm.validate({
                rules: {
                    name: {
                        required: true,
                    },
                    email: {
                        required: true
                    },
                    is_active: {
                        required: true
                    }
                },
            });
        }

        
        function sortUp(id) {
            // ajax request to update the order
            pageBlocking();
            $.ajax({
                url: '{{ route('presidenpedia.update-sorting-sub-menu-sub') }}',
                type: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    sort: 'up',
                },
                success: function(response) {
                    if (response.status == 'success') {
                        tableBlock.DataTable().ajax.reload();
                        $.unblockUI();
                    }
                }
            });
        }

        function sortDown(id) {
            // ajax request to update the order
            pageBlocking();
            $.ajax({
                url: '{{ route('presidenpedia.update-sorting-sub-menu-sub') }}',
                type: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    sort: 'down',
                },
                success: function(response) {
                    if (response.status == 'success') {
                        tableBlock.DataTable().ajax.reload();
                        $.unblockUI();
                    }
                }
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
                            data: 'nama_menu'
                        },
                      
                        {
                            data: 'is_active'
                        },
                        {
                            data: 'sort'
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
