@extends('master')

@section('custom-css')
@endsection

{{-- @section('breadcrumb')
    @if (menuActive()->parent != null)
        <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">{{ menuActive()->parent->name }}</a></li>
    @endif
    <li class="breadcrumb-item active" class="fw-bold" aria-current="page">
        {{ menuActive() != null ? menuActive()->name : '-' }}</li>
@endsection --}}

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

                <div class="card">
                    <div class="card-header border-bottom">
                        <h4 class="card-title">{{ menuActive()->name }}</h4>
                        <div class="dt-action-buttons text-end">
                            <div class="dt-buttons d-inline-flex">
                                <a href="{{ route('role-management.list-permissions.sync-permission') }}"
                                    class="btn btn-success btn-sm" tabindex="0"><span> {!! getSvgBold('icon-sync') !!} Update
                                        Permission</span></a>
                            </div>
                            <div class="dt-buttons d-inline-flex">
                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalTambah"
                                    class="btn btn-primary btn-sm" tabindex="0"><span> {!! getSvgBold('icon-add') !!}
                                        Tambah</span></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-datatable">
                        <table class="datatables-ajax table table-responsive" id="datatable-menu">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Guard</th>
                                    <th>Keterangan</th>
                                    <th>Jenis</th>
                                    <th>Perubahan Terakhir</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <div class="modal fade text-start" id="modalTambah" tabindex="-1" aria-labelledby="myModalLabel18" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel18">Tambah Permission</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <div class="alert-body
                            d-flex align-items-center">
                            {!! getSvgBold('icon-alert-circle') !!}
                            <span>
                                @foreach ($errors->all() as $error)
                                    {{ $error }}
                                @endforeach
                            </span>
                        </div>
                    </div>
                @endif

                <form action="{{ route('role-management.list-permissions.store-permission') }}" method="POST"
                    id="addForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-1">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" value="{{ old('name') }}" name="name"
                                placeholder="Nama" />
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Jenis Permission</label>
                            <input type="text" class="form-control" readonly value="Permission Aksi" />
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Keterangan</label>
                            <textarea name="alias" class="form-control" cols="30" rows="5"
                                placeholder="Contoh : Aksi Untuk Lihat Detail Data">{{ old('alias') }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <span class="d-none d-sm-block">Tutup</span></button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <div class="modal fade text-start" id="modalEdit" tabindex="-1" aria-labelledby="myModalLabel18" aria-hidden="true">

    </div>
@endsection

@section('custom-js')
    <script>
        const getAllUrl = '{{ route('role-management.list-permissions.get-all') }}';
        const tableMenu = $('#datatable-menu');

        $(document).ready(function() {
            renderTableMenu();
            addFormValidation();

            @if ($errors->any())
                $('#modalTambah').modal('show');
            @endif
        });

        function editPermission(obj) {
            let id = $(obj).attr('id');
            pageBlocking();
            $.ajax({
                type: 'get',
                url: '{{ route('role-management.list-permissions.edit-permission') }}',
                data: {
                    id: id
                },
                success: function(res) {
                    $('#modalEdit').html(res.modal_view);
                    $('#modalEdit').modal('show');
                    $.unblockUI();
                    editFormValidation()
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
                    alias: {
                        minlength: 3,
                        maxlength: 255,
                        required: true
                    },
                }
            });
        }

        function editFormValidation() {
            let editForm = $('#editForm');
            // console.log(editForm.length)
            editForm.validate({
                rules: {
                    name: {
                        required: true
                    },
                    alias: {
                        minlength: 3,
                        maxlength: 255,
                        required: true
                    },
                }
            });
        }

        function deletePermission(obj) {
            let id = $(obj).attr('id');
            // confirm sweet alert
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
                        type: 'get',
                        url: '{{ route('role-management.list-permissions.delete-permission') }}',
                        data: {
                            id: id
                        },
                        success: function(res) {
                            Swal.fire(
                                'Terhapus!',
                                'Data berhasil dihapus.',
                                'success'
                            )
                            tableMenu.DataTable().ajax.reload();
                            $.unblockUI();
                        }
                    })
                }
            })
        }

        function renderTableMenu() {
            if (tableMenu.length) {
                tableMenu.DataTable({
                    processing: true,
                    dom: '<"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                    ajax: getAllUrl,
                    columns: [{
                            data: 'DT_RowIndex',
                        },
                        {
                            data: 'name',
                        },
                        {
                            data: 'guard_name',

                        },
                        {
                            data: 'alias',
                        },
                        {
                            data: 'type',
                        },
                        {
                            data: 'updated_at',
                        },
                        {
                            data: 'aksi',
                        },
                    ]
                });
            }
        }
    </script>
@endsection
