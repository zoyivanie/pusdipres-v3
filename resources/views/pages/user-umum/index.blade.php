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
                                    <th style="width: 20%">Jenis Akun</th>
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

    <div class="modal fade text-start" id="modalShow" tabindex="-1" aria-labelledby="myModalLabeledt"
        aria-hidden="true">
       

    </div>
@endsection

@section('custom-js')
    <script>
        const getAllUrl = '{{ route('master.account-request.get-all') }}';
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


        function showDetail(id) {
            $.ajax({
                url: '{{ route('master.account-request.show') }}' + '/' + id,
                
                type: 'GET',
                success: function(res) {
                    $('#modalShow').html(res.html)
                    $('#modalShow').modal('show')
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
                            data: 'jenis_akun'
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

        function verifikasiAkun(id) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda akan memverifikasi akun ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, verifikasi!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    pageBlocking();
                    $.ajax({
                        type: 'post',
                        url: '{{ route('master.account-request.verifikasi') }}' + '/' + id,
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(res) {
                            Swal.fire(
                                'Berhasil!',
                                'Akun berhasil diverifikasi.',
                                'success'
                            )
                            tableBlock.DataTable().ajax.reload();
                            $.unblockUI();
                        }
                    })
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
