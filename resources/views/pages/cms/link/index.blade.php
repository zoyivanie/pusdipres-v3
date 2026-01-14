@extends('master')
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
                        <h4 class="card-title">{{ menuActive()->name }}</h4>
                        <div class="dt-action-buttons text-end">
                            <div class="dt-buttons d-inline-flex">
                                <a href="{{ route('cms-management.link-terkait.add') }}" 
                                    class="btn btn-primary btn-sm" tabindex="0"><span> {!! getSvgBold('icon-add') !!} Tambah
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
                                    <th style="width: 20%">Link</th>
                                    <th style="width: 10%">Gambar</th>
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

 
@endsection

@section('custom-js')
    <script>
        const getAllUrl = '{{ route('cms-management.link-terkait.data') }}';
        const tableBlock = $('#datatable-sub-block');
        const method = '{{ session('method') }}'
        const id = '{{ session('id') }}'

        $(document).ready(function() {
            renderTableBlocks();
            addFormValidation();

            editFormValidation();
        });


        function deleteBlock(id) {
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
                        url: '{{ route('cms-management.link-terkait.destroy') }}' + '/' + id,
                        data: {
                            "_token": "{{ csrf_token() }}"
                        },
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
                            data: 'link'
                        },
                        
                        {
                            data: 'gambar'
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

        function edit(id) {
            $.ajax({
                url: '',
                data: {
                    id: id
                },
                type: 'GET',
                success: function(res) {
                    $('#panel-edit').html(res)
                    $('#modalEdit').modal('show')
                    editFormValidation()
                }
            })
        }
    </script>
@endsection
