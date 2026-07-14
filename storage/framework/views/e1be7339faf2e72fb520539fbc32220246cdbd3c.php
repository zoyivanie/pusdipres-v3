

<?php $__env->startSection('custom-css'); ?>
<?php $__env->stopSection(); ?>



<?php $__env->startSection('content'); ?>
    <section id="ajax-datatable">
        <div class="row">
            <div class="col-12">
                <?php if(session('success')): ?>
                    <div class="alert alert-success" role="alert">
                        <div class="alert-body d-flex align-items-center">
                            <?php echo getSvgBold('icon-check'); ?>

                            <span> <?php echo e(session('success')); ?> </span>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="card">
                    <div class="card-header border-bottom">
                        <h4 class="card-title"><?php echo e(menuActive()->name); ?></h4>
                        <div class="dt-action-buttons text-end">
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('Tombol Tambah Menu')): ?>
                                <div class="dt-buttons d-inline-flex">
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalTambah"
                                        class="btn btn-primary btn-sm" tabindex="0"><span> <?php echo getSvgBold('icon-add'); ?> Tambah
                                            Menu</span></a>
                                </div>
                            <?php endif; ?>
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
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger" role="alert">
                        <div class="alert-body
                            d-flex align-items-center">
                            <?php echo getSvgBold('icon-alert-circle'); ?>

                            <span>
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo e($error); ?> <br>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </span>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('role-management.list-menu.store-menu')); ?>" method="POST" id="addForm">
                    <?php echo csrf_field(); ?>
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
                            <input type="text" class="form-control" value="<?php echo e(old('name')); ?>" name="name"
                                placeholder="Nama" />
                        </div>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('Inputan Developer')): ?>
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
                                <input type="text" class="form-control" value="<?php echo e(old('route_name')); ?>" name="route_name"
                                    placeholder="Route" />
                            </div>
                            <div class="mb-1 url_box">
                                <label class="form-label">Url</label>
                                <input type="text" class="form-control" value="<?php echo e(old('url')); ?>" name="url"
                                    placeholder="Url" />
                            </div>
                            <div class="mb-1 parent_menu_box">
                                <label class="form-label">Parent Menu</label>
                                <select name="parent_id" id="parent_menu" class="form-select">
                                    <option value="">Pilih Parent Menu</option>
                                    <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($menu->id); ?>"
                                            <?php echo e(old('parent_id') == $menu->id ? 'selected' : ''); ?>><?php echo e($menu->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class="mb-1">
                            <label class="form-label">Status</label>
                            <select name="is_active" class="form-select" id="jenis_menu">
                                <option value="1" <?php echo e(old('is_active') == 1 ? 'selected' : ''); ?>>Aktif</option>
                                <option value="0" <?php echo e(old('is_active') == 0 ? 'selected' : ''); ?>>Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="mb-1 box_icon">
                            <label class="form-label">Icon <small class="text-muted">Referensi Icon : <a target="_blank"
                                        href="https://feathericons.com/">https://feathericons.com/</a></small></label>
                            <input type="text" class="form-control" value="<?php echo e(old('icon')); ?>" name="icon"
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom-js'); ?>
    <script>
        const getAllUrl = '<?php echo e(route('role-management.list-menu.get-all')); ?>';
        const tableMenu = $('#datatable-menu');

        $(document).ready(function() {
            renderTableMenu();
            addFormValidation();
            $('.parent_menu_box').hide();

            <?php if($errors->any()): ?>
                $('#modalTambah').modal('show');
            <?php endif; ?>
        });

        function sortMenu(obj){
            pageBlocking();
            let id = $(obj).attr('id');
            let type = $(obj).attr('data-type');

            $.ajax({
                type : 'get',
                url : '<?php echo e(route('role-management.list-menu.sort-menu')); ?>',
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
                        url: '<?php echo e(route('role-management.list-menu.delete-menu')); ?>',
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
                url: '<?php echo e(route('role-management.list-menu.edit-menu')); ?>',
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
                url: '<?php echo e(route('role-management.list-menu.mapping-permission')); ?>',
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
                url: '<?php echo e(route('role-management.list-menu.mapping-permission-update')); ?>',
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/menu-management/list-menu.blade.php ENDPATH**/ ?>