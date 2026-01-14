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
                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalTambah"
                                    class="btn btn-primary btn-sm" tabindex="0"><span> {!! getSvgBold('icon-add') !!} Tambah
                                        Pengguna</span></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-datatable">
                        <table class="datatables-ajax table table-responsive" id="datatable-sub-block" style="width: 100%">
                            <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 10%">Profile</th>
                                    <th style="width: 25%">Nama</th>
                                    <th style="width: 25%">Email</th>
                                    <th style="width: 20%">Posisi</th>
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
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel18">Tambah Pengguna</h4>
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

                <form action="{{ route('master.list-users.store') }}" method="POST" id="addForm"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <div class="alert-body
                            d-flex align-items-center">
                                <span>
                                    <strong> Info!</strong> <br>
                                    <span> Default password adalah email pengguna!!!</span>
                                </span>
                            </div>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Nama Pengguna</label>
                            <input type="text" class="form-control" value="{{ old('name') }}" name="name"
                                placeholder="Nama" />
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Email</label>
                            <input type="text" class="form-control" value="{{ old('email') }}" name="email"
                                placeholder="Email" />
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Posisi</label>
                            <select name="role" class="form-select" id="block">
                                <option value="">Pilih</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                        {{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                       
                        <div class="mb-1">
                            <label class="form-label">Status</label>
                            <select name="is_active" class="form-select" id="jenis_menu">
                                <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Profile</label>
                            <input class="form-control" type="file" name="profile" id="input-profile">
                            <small>Ukuran File Maks 2 Mb</small> <br>
                            <small>Format yang di dukung : png, jpg, jpeg</small>
                        </div>
                        <div class="mb-1">
                            <img class="img-fluid rounded mb-75 w-100" src="{{ url('no-image.png') }} "
                                id="preview_image" alt="avatar img">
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

    <div class="modal fade text-start" id="modalEdit" tabindex="-1" aria-labelledby="myModalLabeledt"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabeledt">Edit Pengguna</h4>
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

                <div id="panel-edit"></div>
            </div>
        </div>

    </div>


    <div class="modal fade text-start" id="modalResetPassword" tabindex="-1" aria-labelledby="myModalLabelReset"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabelReset">Reset Password Pengguna</h4>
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

                <div id="panel-resetPassword"></div>
            </div>
        </div>

    </div>
@endsection

@section('custom-js')
    <script>
        const getAllUrl = '{{ route('master.list-users.get-all') }}';
        const tableBlock = $('#datatable-sub-block');
        const method = '{{ session('method') }}'
        const resetPasswordError = '{{ session('resetPassword') }}'
        const id = '{{ session('id') }}'

        $(document).ready(function() {
            $('#input-profile').change(function() {
                const file = this.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function(event) {
                        $('#preview_image').attr('src', event.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            })
            $('#panel-edit').on('change', '#input-profile_edit', function() {
                const file = this.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function(event) {
                        $('#preview_image_edit').attr('src', event.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            })
            renderTableBlocks();
            addFormValidation();

            editFormValidation();
            resetPasswordFormValidation();

            if (resetPasswordError == 'error') {
                @if ($errors->any())
                    resetPassword(id)
                @endif
            } else {
                if (method != 'patch') {
                    @if ($errors->any())
                        $('#modalTambah').modal('show');
                    @endif
                } else {
                    @if ($errors->any())
                        edit(id)
                    @endif
                }
            }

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
                        type: 'get',
                        url: '{{ route('master.list-users.delete') }}',
                        data: {
                            id: id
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
            jQuery.validator.addMethod("noSpace", function(value, element) {
                return value == '' || value.trim().length != 0;
            }, "Route tidak boleh ada spasi");
            let addForm = $('#addForm');
            addForm.validate({
                rules: {
                    name: {
                        required: true
                    },
                    email: {
                        required: true
                    },
                    role: {
                        required: true
                    },
                    no_wa: {
                        required: true
                    },
                    departemen_id: {
                        required: true
                    },
                    is_active: {
                        required: true
                    }
                },
            });
        }

        function editFormValidation() {
            jQuery.validator.addMethod("noSpace", function(value, element) {
                return value == '' || value.trim().length != 0;
            }, "Route tidak boleh ada spasi");
            let addForm = $('#editForm');
            addForm.validate({
                rules: {
                    name: {
                        required: true,
                    },
                    email: {
                        required: true
                    },
                    role: {
                        required: true
                    },
                    no_wa: {
                        required: true
                    },
                    departemen_id: {
                        required: true
                    },
                    is_active: {
                        required: true
                    }
                },
            });
        }

        function resetPasswordFormValidation() {
            let addForm = $('#resetPasswordForm');
            addForm.validate({
                rules: {
                    password: {
                        required: true
                    },
                    password_confirmation: {
                        required: true,
                        equalTo: '#password'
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
                            data: 'profile'
                        },
                        {
                            data: 'name'
                        },
                        {
                            data: 'email'
                        },
                        {
                            data: 'role_name'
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
                url: '{{ route('master.list-users.edit') }}',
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

        function resetPassword(id) {
            $.ajax({
                url: '{{ route('master.list-users.resetPassword') }}',
                data: {
                    id: id
                },
                type: 'GET',
                success: function(res) {
                    $('#panel-resetPassword').html(res)
                    $('#modalResetPassword').modal('show')
                    resetPasswordFormValidation()
                }
            })
        }
    </script>
@endsection
