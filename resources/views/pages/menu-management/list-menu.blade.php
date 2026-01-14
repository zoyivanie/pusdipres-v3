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
                            @can('Tombol Tambah Menu')
                                <div class="dt-buttons d-inline-flex">
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalTambah"
                                        class="btn btn-primary btn-sm" tabindex="0"><span> {!! getSvgBold('icon-add') !!} Tambah
                                            Menu</span></a>
                                </div>
                            @endcan
                        </div>
                    </div>
                    <div class="card-datatable">
                        <table class="datatables-ajax table table-responsive" id="datatable-menu">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Menu</th>
                                    <th>Jenis Menu</th>
                                    <th>Route</th>
                                    <th>Url</th>
                                    <th>Urutan</th>
                                    <th>Status</th>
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

                    <h4 class="modal-title" id="myModalLabel18">Tambah Menu</h4>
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

                <form action="{{ route('role-management.list-menu.store-menu') }}" method="POST" id="addForm">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <div class="alert-body
                            d-flex align-items-center">
                                <span>
                                    <strong> Info!</strong> <br>
                                    <span> Sebelum menambah menu, silahkan tambahkan dahulu di web.php nya</span>
                                </span>
                            </div>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" value="{{ old('name') }}" name="name"
                                placeholder="Nama" />
                        </div>
                        @can('Inputan Developer')
                            <div class="mb-1">
                                <label class="form-label">Jenis Menu</label>
                                <select name="jenis_menu" class="form-select" id="jenis_menu">
                                    <option value="">Pilih Jenis Menu</option>
                                    <option value="single-menu">Single Menu</option>
                                    <option value="menu-utama">Menu Utama</option>
                                    <option value="menu-sub">Menu Sub</option>
                                </select>
                            </div>
                            <div class="mb-1 route_name_box">
                                <label class="form-label">Route</label>
                                <input type="text" class="form-control" value="{{ old('route_name') }}" name="route_name"
                                    placeholder="Route" />
                            </div>
                            <div class="mb-1 url_box">
                                <label class="form-label">Url</label>
                                <input type="text" class="form-control" value="{{ old('url') }}" name="url"
                                    placeholder="Url" />
                            </div>
                            <div class="mb-1 parent_menu_box">
                                <label class="form-label">Parent Menu</label>
                                <select name="parent_id" id="parent_menu" class="form-select">
                                    <option value="">Pilih Parent Menu</option>
                                    @foreach ($menus as $menu)
                                        <option value="{{ $menu->id }}"
                                            {{ old('parent_id') == $menu->id ? 'selected' : '' }}>{{ $menu->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endcan
                        <div class="mb-1">
                            <label class="form-label">Status</label>
                            <select name="is_active" class="form-select" id="jenis_menu">
                                <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="mb-1 box_icon">
                            <label class="form-label">Icon <small class="text-muted">Referensi Icon : <a target="_blank"
                                        href="https://feathericons.com/">https://feathericons.com/</a></small></label>
                            <input type="text" class="form-control" value="{{ old('icon') }}" name="icon"
                                placeholder="Icon" />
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

    <div class="modal fade text-start" id="modalMappingPermission" tabindex="-1" aria-labelledby="myModalLabel17"
        aria-hidden="true">

    </div>
    <div class="modal fade text-start" id="modalEdit" tabindex="-1" aria-labelledby="myModalLabel17"
        aria-hidden="true">

    </div>
@endsection

@section('custom-js')
    <script>
        const getAllUrl = '{{ route('role-management.list-menu.get-all') }}';
        const tableMenu = $('#datatable-menu');

        $(document).ready(function() {
            renderTableMenu();
            addFormValidation();
            $('.parent_menu_box').hide();

            @if ($errors->any())
                $('#modalTambah').modal('show');
            @endif
        });

        function sortMenu(obj){
            pageBlocking();
            let id = $(obj).attr('id');
            let type = $(obj).attr('data-type');

            $.ajax({
                type : 'get',
                url : '{{ route('role-management.list-menu.sort-menu') }}',
                data : {
                    id : id,
                    type : type
                },
                success : function(data){
                    $.unblockUI();
                    // reload table
                    tableMenu.DataTable().ajax.reload();
                }
            })
        }

        $('#jenis_menu').on('change', function() {
            addFormValidation();
            var jenis_menu = $(this).val();
            if (jenis_menu == 'menu-sub') {
                $('.parent_menu_box').show();
                $('.route_name_box').show();
                $('.url_box').hide();
                $('.box_icon').hide();
            } else if (jenis_menu == 'single-menu') {
                $('.parent_menu_box').hide();
                $('.route_name_box').show();
                $('.url_box').hide();
                $('.box_icon').show();
            } else {
                $('.parent_menu_box').hide();
                $('.route_name_box').hide();
                $('.url_box').show();
                $('.box_icon').show();
            }
        });

        function deleteMenu(o) {
            let id = $(o).attr('id');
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
                        url: '{{ route('role-management.list-menu.delete-menu') }}',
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

        function getFormSetting() {
            var jenis_menu = $('#h_jenis_menu').val();
            if (jenis_menu == '') {
                $('.parent_menu_box_edit').show();
                $('.route_name_box_edit').show();
                $('.url_box_edit').hide();
                $('.box_icon_edit').hide();
            } else if (jenis_menu == 'single') {
                $('.parent_menu_box_edit').hide();
                $('.route_name_box_edit').show();
                $('.url_box_edit').hide();
                $('.box_icon_edit').show();
            } else {
                $('.parent_menu_box_edit').hide();
                $('.route_name_box_edit').hide();
                $('.url_box_edit').show();
                $('.box_icon_edit').show();
            }
        }

        function getFuntionForEdit() {
            $('#jenis_menu_edit').on('change', function() {
                var jenis_menu = $(this).find(':selected').val();
                if (jenis_menu == 'menu-sub') {
                    $('.parent_menu_box_edit').show();
                    $('.route_name_box_edit').show();
                    $('.url_box_edit').hide();
                    $('.box_icon_edit').hide();
                } else if (jenis_menu == 'single-menu') {
                    $('.parent_menu_box_edit').hide();
                    $('.route_name_box_edit').show();
                    $('.url_box_edit').hide();
                    $('.box_icon_edit').show();
                } else {
                    $('.parent_menu_box_edit').hide();
                    $('.route_name_box_edit').hide();
                    $('.url_box_edit').show();
                    $('.box_icon_edit').show();
                }
            });
        }



        function editMenu(o) {
            let id = $(o).attr('id');
            pageBlocking();
            $.ajax({
                type: 'get',
                url: '{{ route('role-management.list-menu.edit-menu') }}',
                data: {
                    id: id
                },
                success: function(res) {
                    $('#modalEdit').html(res.view_html);
                    $('#modalEdit').modal('show');
                    getFormSetting();
                    getFuntionForEdit();
                    editFormValidation();
                    $.unblockUI();
                }
            })
        }

        function mappingPermission(o) {
            let id = $(o).attr('id');
            pageBlocking();
            $.ajax({
                type: 'get',
                url: '{{ route('role-management.list-menu.mapping-permission') }}',
                data: {
                    id: id
                },
                success: function(res) {
                    $('#modalMappingPermission').html(res.view_html);
                    $('#modalMappingPermission').modal('show');
                    $('#tableMappingPermission').DataTable();
                    $.unblockUI();
                }
            })

        }

        function updatePermissionMapping(o) {
            let menuId = $(o).data('menu_id');
            let permissionId = $(o).val();
            let isChecked = $(o).is(':checked');

            //  ajax setup form csrf token
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: '{{ route('role-management.list-menu.mapping-permission-update') }}',
                type: 'post',
                data: {
                    menu_id: menuId,
                    permission_id: permissionId,
                    is_checked: isChecked
                },
                success: function(res) {
                    toastr['success']('👋 Perubahan berhasil di simpan.',
                        'Success!', {
                            closeButton: true,
                            tapToDismiss: true,
                        });
                },
                error: function(err) {
                    // swal error
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong!',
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
                    jenis_menu: {
                        required: true
                    },
                    route_name: {
                        required: true,
                        noSpace: true,
                    },
                    url: {
                        required: true
                    },
                    parent_id: {
                        required: true
                    },
                    is_active: {
                        required: true
                    },
                    icon: {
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
                        required: true
                    },
                    jenis_menu: {
                        required: true
                    },
                    route_name: {
                        required: true,
                        noSpace: true,
                    },
                    url: {
                        required: true
                    },
                    parent_id: {
                        required: true
                    },
                    is_active: {
                        required: true
                    },
                    icon: {
                        required: true
                    }
                },
            });
        }

        function renderTableMenu() {
            if (tableMenu.length) {
                tableMenu.DataTable({
                    processing: true,
                    dom: '<"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                    ajax: getAllUrl,
                    // handle error and show to table
                   
                    columns: [{
                            data: 'DT_RowIndex',
                        },
                        {
                            data: 'name',
                        },
                        {
                            data: 'type',
                        },
                        {
                            data: 'route_name',
                        },
                        {
                            data: 'url',
                        },
                        {
                            data: 'sort',
                        },
                        {
                            data: 'is_active',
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
