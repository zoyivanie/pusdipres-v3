
<?php $__env->startSection('content'); ?>
    <section id="ajax-datatable">
        <div class="row">
            <div class="col-12">
                <button class="btn btn-primary" id="btn-pending" onclick="filterStatus('pending')">Menunggu Verifikasi</button>
                <button class="btn btn-primary" id="btn-approved" onclick="filterStatus('approved')">Disetujui</button>
                <button class="btn btn-primary" id="btn-rejected" onclick="filterStatus('rejected')">Ditolak</button>
                <button class="btn btn-primary" id="btn-publish" onclick="filterStatus('publish')">Dipublikasikan</button>
                <button class="btn btn-primary" id="btn-unpublish" onclick="filterStatus('unpublish')">Draft</button>
            </div>
        </div>
    </section>

    <div class="mt-2"></div>

    <section id="ajax-datatable mt-5">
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
                                    <th style="width: 15%">Judul Artikel</th>
                                    <th style="width: 10%">Nama</th>
                                    <th style="width: 15%">Tanggal Diajukan</th>
                                    <th style="width: 15%">Di Verifikasi Oleh</th>
                                    <th style="width: 10%">Status</th>
                                    <th style="width: 10%">Thumbnail</th>
                                    <th style="width: 15%">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade text-start" id="modalShow" tabindex="-1" aria-labelledby="myModalLabeledt"
        aria-hidden="true">
       

    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom-js'); ?>
    <script>
        const getAllUrl = '<?php echo e(route('kontribusi-masyarakat.artikel.get-data')); ?>';
        const tableBlock = $('#datatable-sub-block');
        const method = '<?php echo e(session('method')); ?>'
        const id = '<?php echo e(session('id')); ?>'
        let statusSelected = 'pending';
        $('#btn-pending').addClass('active');

        $(document).ready(function() {
            renderTableBlocks();
            addFormValidation();

            editFormValidation();
        });

        function filterStatus(status) {
            $('#btn-pending').removeClass('active');
            $('#btn-approved').removeClass('active');
            $('#btn-rejected').removeClass('active');
            $('#btn-publish').removeClass('active');
            $('#btn-unpublish').removeClass('active');

            $('#' + 'btn-' + status).addClass('active');
            statusSelected = status;
            tableBlock.DataTable().ajax.reload();
        }


        function approve(id) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda akan menyetujui artikel ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    postStatus(id, 'approved');
                }
            })
        }

        function postStatus(id,status,catatan = null){
            pageBlocking();
            $.ajax({
                url: '<?php echo e(route('kontribusi-masyarakat.artikel.post-status')); ?>',
                type: 'POST',
                data: {
                    id: id,
                    status: status,
                    _token: '<?php echo e(csrf_token()); ?>',
                    catatan: catatan
                },
                success: function(res) {
                    Swal.fire(
                        'Berhasil!',
                        'Status berhasil diubah.',
                        'success'
                    )
                    tableBlock.DataTable().ajax.reload();
                    $.unblockUI();
                }
            })
        }

        function reject(id) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda akan menolak artikel ini!",
                icon: 'warning',
                input: 'textarea',
                inputLabel: 'Alasan Penolakan..',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya!',
                cancelButtonText: 'Batal',
                preConfirm: (alasan) => {
                    if (!alasan) {
                        Swal.showValidationMessage(
                            `Alasan penolakan tidak boleh kosong`
                        )
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    postStatus(id, 'rejected', result.value);
                }
            })
        }

        function publish(id) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda akan mempublikasikan artikel ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    postStatus(id, 'publish');
                }
            })
        }

        function unpublish(id) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda akan mengubah status artikel ini menjadi draft!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    postStatus(id, 'unpublish');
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

        function detail(id) {
            pageBlocking();
            $.ajax({
                url: '<?php echo e(route('kontribusi-masyarakat.artikel.detail')); ?>' + '/' + id,
                type: 'GET',
                data: {
                    id: id
                },
                success: function(res) {
                    $('#modalShow').html(res);
                    $('#modalShow').modal('show');

                    $.unblockUI();
                }
            })
        }

        function renderTableBlocks() {
            if (tableBlock.length) {
                tableBlock.DataTable({
                    processing: true,
                    dom: '<"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                    ajax: {
                        url: getAllUrl,
                        type: 'GET',
                        data: function(d) {
                            d.status = statusSelected;
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex'
                        },
                        {
                            data: 'judul'
                        },
                        {
                            data: 'created_by'
                        },

                        {
                            data: 'tanggal_diajukan'
                        },
                        {
                            data: 'approved_by'
                        },
                        {
                            data: 'status'
                        },
                        {
                            data: 'thumbnail'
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

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/kontribusi-masyarakat/index.blade.php ENDPATH**/ ?>