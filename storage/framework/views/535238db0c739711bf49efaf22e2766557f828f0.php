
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
                                    <th style="width: 10%">Nama Menu</th>
                                    <th style="width: 10%">Status</th>
                                    <th style="width: 10%" class="text-center">Urutan</th>
                                    <th style="width: 15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="menu"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade text-start" id="modalEdit" tabindex="-1" aria-labelledby="myModalLabelReset"
        aria-hidden="true">
        

    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom-js'); ?>
    <script>
        const getAllUrl = '<?php echo e(route('cms-management.slider.data')); ?>';
        const tableBlock = $('#datatable-sub-block');
        const method = '<?php echo e(session('method')); ?>'
        const id = '<?php echo e(session('id')); ?>'

        $(document).ready(function() {
            renderTableBlocks();

        });

        function sortMenu(id, type) {
            pageBlocking();
            $.ajax({
                url: '<?php echo e(route('menu-fe.sort')); ?>',
                type: 'POST',
                data: {
                    id: id,
                    type: type,
                    "_token": "<?php echo e(csrf_token()); ?>"
                },
                success: function(res) {
                    $.unblockUI();
                    renderTableBlocks();
                }
            })
        }

        function sortMenuSub(id, type) {
            pageBlocking();
            $.ajax({
                url: '<?php echo e(route('menu-fe.sort.sub')); ?>',
                type: 'POST',
                data: {
                    id: id,
                    type: type,
                    "_token": "<?php echo e(csrf_token()); ?>"
                },
                success: function(res) {
                    $.unblockUI();
                    renderTableBlocks();
                }
            })
        }


        function renderTableBlocks() {
            pageBlocking();
            $.ajax({
                url: '<?php echo e(route('menu-fe.get-data')); ?>',
                type: 'GET',
                success: function(res) {
                    $.unblockUI();
                    $('#menu').html(res.view)
                }
            })
            if (tableBlock.length) {
                // tableBlock.DataTable({
                //     // processing: true,
                //     // dom: '<"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                //     // ajax: getAllUrl,
                //     // columns: [{
                //     //         data: 'DT_RowIndex'
                //     //     },
                //     //     {
                //     //         data: 'judul'
                //     //     },
                //     //     {
                //     //         data: 'deskripsi'
                //     //     },
                //     //     {
                //     //         data: 'is_active'
                //     //     },
                //     //     {
                //     //         data: 'gambar'
                //     //     },
                //     //     {
                //     //         data: 'aksi'
                //     //     },
                //     // ]
                // });
            }
        }

        function edit(o) {
            let id = $(o).attr('id')
            $.ajax({
                url: '<?php echo e(route('menu-fe.edit')); ?>' + '/' + id,
                type: 'GET',
                success: function(res) {
                    $('#modalEdit').html(res.view)
                    $('#modalEdit').modal('show')
                }
            })
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/cms/menu/index.blade.php ENDPATH**/ ?>