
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
                <?php if(session('error')): ?>
                    <div class="alert alert-danger" role="alert">
                        <div class="alert-body d-flex align-items-center">
                            <?php echo getSvgBold('icon-trash'); ?>

                            <span> <?php echo e(session('error')); ?> </span>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="card">
                    <div class="card-header border-bottom">
                        <h4 class="card-title"><?php echo e(menuActive()->name); ?></h4>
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

                <div id="panel-resetPassword"></div>
            </div>
        </div>

    </div>

    <div class="modal fade text-start" id="modalShow" tabindex="-1" aria-labelledby="myModalLabeledt"
        aria-hidden="true">
       

    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom-js'); ?>
    <script>
        const getAllUrl = '<?php echo e(route('master.account-request.get-all')); ?>';
        const tableBlock = $('#datatable-sub-block');
        const method = '<?php echo e(session('method')); ?>'
        const resetPasswordError = '<?php echo e(session('resetPassword')); ?>'
        const id = '<?php echo e(session('id')); ?>'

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
                <?php if($errors->any()): ?>
                    resetPassword(id)
                <?php endif; ?>
            } else {
                if (method != 'patch') {
                    <?php if($errors->any()): ?>
                        $('#modalTambah').modal('show');
                    <?php endif; ?>
                } else {
                    <?php if($errors->any()): ?>
                        edit(id)
                    <?php endif; ?>
                }
            }

        });


        function showDetail(id) {
            $.ajax({
                url: '<?php echo e(route('master.account-request.show')); ?>' + '/' + id,
                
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
                        url: '<?php echo e(route('master.account-request.verifikasi')); ?>' + '/' + id,
                        data: {
                            _token: '<?php echo e(csrf_token()); ?>'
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
                url: '<?php echo e(route('master.list-users.resetPassword')); ?>',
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/user-umum/index.blade.php ENDPATH**/ ?>