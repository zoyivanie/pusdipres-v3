<?php $__env->startSection('title', 'List Role'); ?>

<?php $__env->startSection('custom-css'); ?>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>

    <!-- Role cards -->
    <div class="row">
        <div class="col-12">
            <?php if(session('success')): ?>
                <div class="alert alert-success" role="alert">
                    <div class="alert-body
                    d-flex align-items-center">
                        <?php echo getSvgBold('icon-check'); ?>

                        <span>
                            <?php echo e(session('success')); ?>

                        </span>
                    </div>
                </div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="alert alert-danger" role="alert">
                    <div class="alert-body
                    d-flex align-items-center">
                        <?php echo getSvgBold('icon-alert-circle'); ?>

                        <span>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo e($error); ?>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </span>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
    <div class="row">
        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <span>Total <?php echo e(count($role->users)); ?> pengguna</span>

                            <?php if($role->name === 'Superadmin'): ?>
                                <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                                    <?php $__currentLoopData = $role->users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                            title="<?php echo e($user->name); ?>" class="avatar avatar-sm pull-up">
                                            <div class="avatar-content"><?php echo e(getInitialName($user->name)); ?></div>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-1 pt-25">
                            <div class="role-heading">
                                <h4 class="fw-bolder"><?php echo e($role->name); ?></h4>
                                <a href="javascript:void(0)" onclick="editRole(this)"
                                    data-id="<?php echo e(Crypt::encrypt($role->id)); ?>">
                                    <small class="fw-bolder text-warning">Edit Role</small>
                                </a>
                                <?php if(count($role->users) == 0): ?>
                                    <a href="javascript:void(0)" onclick="deleteRole(this)"
                                        data-url="<?php echo e(route('role-management.list-role.destroy', Crypt::encrypt($role->id))); ?>"
                                        data-id="<?php echo e(Crypt::encrypt($role->id)); ?>">
                                        <small class="fw-bolder text-danger">Hapus Role</small>
                                    </a>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card">
                <div class="row">
                    <div class="col-sm-5">
                        <div class="d-flex align-items-end justify-content-center h-100">
                            <img src="<?php echo e(asset('assets')); ?>/app-assets/images/illustration/faq-illustrations.svg"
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
                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($role->id); ?>"><?php echo e($role->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger" role="alert">
                        <div class="alert-body
                            d-flex align-items-center">
                            <?php echo getSvgBold('icon-alert-circle'); ?>

                            <span>
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo e($error); ?>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </span>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('role-management.list-role.store')); ?>" method="POST" id="addForm">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="mb-1">
                            <label class="form-label">Nama Role</label>
                            <input type="text" required class="form-control" value="<?php echo e(old('name')); ?>" name="name"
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom-js'); ?>
    <script>
        const getAllUrl = '<?php echo e(route('role-management.list-role.user-data')); ?>';
        const tableMenu = $('#dataTables');
        var roleId = '';

        $(document).ready(function() {
            renderTable();
            <?php if($errors->any()): ?>
                $('#addRoleModal').modal('show');
            <?php endif; ?>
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
                url: "<?php echo e(route('role-management.list-role.edit')); ?>",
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
    
    <script src="<?php echo e(asset('assets')); ?>/app-assets/js/scripts/pages/app-access-roles.js"></script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/role-management/role-index.blade.php ENDPATH**/ ?>