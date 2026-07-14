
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
                            <div class="dt-buttons d-inline-flex">
                                <a href="<?php echo e(route('presidenpedia.add')); ?>" 
                                    class="btn btn-primary btn-sm" tabindex="0"><span> <?php echo getSvgBold('icon-add'); ?> Tambah
                                        </span></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-datatable">
                        <table class="datatables-ajax table table-responsive" id="datatable-sub-block" style="width: 100%">
                            <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 10%">Nama Presiden</th>
                                    <th style="width: 10%">Presiden kE</th>
                                    <th style="width: 10%">Urutan</th>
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

 
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom-js'); ?>
    <script>
        const getAllUrl = '<?php echo e(route('presidenpedia.get-data')); ?>';
        const tableBlock = $('#datatable-sub-block');
        const method = '<?php echo e(session('method')); ?>'
        const id = '<?php echo e(session('id')); ?>'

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
                            _token: '<?php echo e(csrf_token()); ?>'
                        },
                        url: '<?php echo e(route('presidenpedia.destroy')); ?>' + '/' + id,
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
                url: '<?php echo e(route('presidenpedia.update-sorting')); ?>',
                type: 'PUT',
                data: {
                    _token: '<?php echo e(csrf_token()); ?>',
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
                url: '<?php echo e(route('presidenpedia.update-sorting')); ?>',
                type: 'PUT',
                data: {
                    _token: '<?php echo e(csrf_token()); ?>',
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
                            data: 'nama_presiden'
                        },
                        {
                            data: 'presiden_ke'
                        },
                        {
                            data: 'sort',
                            // add class to the td
                            // createdCell: function(td, cellData, rowData, row, col) {
                            //     $(td).addClass('text-center');
                            // }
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

       
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/presidenpedia/index.blade.php ENDPATH**/ ?>