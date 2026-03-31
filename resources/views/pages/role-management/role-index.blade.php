@extends('master')

@section('title', 'List Role')

@section('custom-css')
@endsection


@section('content')

    <!-- Role cards -->
    <div class="row">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <div class="alert-body
                    d-flex align-items-center">
                        {!! getSvgBold('icon-check') !!}
                        <span>
                            {{ session('success') }}
                        </span>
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
                                {{ $error }}
                            @endforeach
                        </span>
                    </div>
                </div>
            @endif

        </div>
    </div>
    <div class="row">
        @foreach ($roles as $key => $role)
            {{-- @dump($role->users) --}}
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <span>Total {{ count($role->users) }} pengguna</span>

                            @if ($role->name === 'Superadmin')
                                <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                                    @foreach ($role->users as $user)
                                        <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                            title="{{ $user->name }}" class="avatar avatar-sm pull-up">
                                            <div class="avatar-content">{{ getInitialName($user->name) }}</div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-1 pt-25">
                            <div class="role-heading">
                                <h4 class="fw-bolder">{{ $role->name }}</h4>
                                <a href="javascript:void(0)" onclick="editRole(this)"
                                    data-id="{{ Crypt::encrypt($role->id) }}">
                                    <small class="fw-bolder text-warning">Edit Role</small>
                                </a>
                                @if (count($role->users) == 0)
                                    <a href="javascript:void(0)" onclick="deleteRole(this)"
                                        data-url="{{ route('role-management.list-role.destroy', Crypt::encrypt($role->id)) }}"
                                        data-id="{{ Crypt::encrypt($role->id) }}">
                                        <small class="fw-bolder text-danger">Hapus Role</small>
                                    </a>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach


        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card">
                <div class="row">
                    <div class="col-sm-5">
                        <div class="d-flex align-items-end justify-content-center h-100">
                            <img src="{{ asset('assets') }}/app-assets/images/illustration/faq-illustrations.svg"
                                class="img-fluid mt-2" alt="Image" width="85" />
                        </div>
                    </div>
                    <div class="col-sm-7">
                        <div class="card-body text-sm-end text-center ps-sm-0">
                            <a href="javascript:void(0)" data-bs-target="#addRoleModal" data-bs-toggle="modal"
                                class="stretched-link text-nowrap add-new-role">
                                <span class="btn btn-primary mb-1">Tambah Role</span>
                            </a>
                            <p class="mb-0">Tambahkan role, jika tidak ada</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Role cards -->

    <h3 class="mt-50">Total Pengguna dengan Role</h3>
    <p class="mb-2">Temukan semua akun administrator perusahaan Anda dan Role nya.</p>
    <!-- table -->
    <div class="card">
        <div class="card-header border-bottom">
            <h4 class="card-title">Data Pengguna</h4>
            <div class="text-end" style="width: 300px">
                <select name="role_id" id="role_id" class="form-select" style="width: 100%">
                    <option value="">-- Semua Role --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="card-datatable">
            <table class="datatables-ajax table table-responsive" id="dataTables" style="width: 100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat Tanggal</th>
                        {{-- <th>Aksi</th> --}}
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <!-- table -->
    <!-- Add Role Modal -->
    <div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel18">Tambah Role</h4>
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

                <form action="{{ route('role-management.list-role.store') }}" method="POST" id="addForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-1">
                            <label class="form-label">Nama Role</label>
                            <input type="text" required class="form-control" value="{{ old('name') }}" name="name"
                                placeholder="Nama" />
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

    <div class="modal fade" id="editRoleModal" tabindex="-1" aria-hidden="true">

    </div>
    <!--/ Add Role Modal -->
@endsection

@section('custom-js')
    <script>
        const getAllUrl = '{{ route('role-management.list-role.user-data') }}';
        const tableMenu = $('#dataTables');
        var roleId = '';

        $(document).ready(function() {
            renderTable();
            @if ($errors->any())
                $('#addRoleModal').modal('show');
            @endif
        });

        $('#role_id').on('change', function() {
            roleId = $(this).val();
            tableMenu.DataTable().ajax.reload();
        });


        function renderTable() {
            if (tableMenu.length) {
                tableMenu.DataTable({
                    processing: true,
                    dom: '<"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                    ajax: {
                        url: getAllUrl,
                        type: "GET",
                        data: function(d) {
                            d.role_id = roleId;
                        }
                    },

                    columns: [{
                            data: 'DT_RowIndex',
                        },
                        {
                            data: 'name',
                        },
                        {
                            data: 'email',
                        },
                        {
                            data: 'role',
                        },
                        {
                            data: 'created_at',
                        },

                    ]
                });
            }
        }

        function editRole(o) {
            pageBlocking();
            let id = $(o).data('id');
            $.ajax({
                url: "{{ route('role-management.list-role.edit') }}",
                type: "GET",
                data: {
                    id: id
                },
                success: function(data) {
                    $('#editRoleModal').html(data.html);
                    $('#editRoleModal').modal('show');
                    $.unblockUI();
                }
            })
        }

        function deleteRole(o) {
            let id = $(o).data('id');
            let url = $(o).data('url');
            Swal.fire({
                title: 'Apakah anda yakin?',
                text: "Anda tidak akan dapat mengembalikan data ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    pageBlocking();
                    window.location.href = url;
                }
            })
        }
    </script>
    {{-- <script src="{{ asset('assets') }}/app-assets/js/scripts/pages/modal-add-role.js"></script> --}}
    <script src="{{ asset('assets') }}/app-assets/js/scripts/pages/app-access-roles.js"></script>

@endsection
