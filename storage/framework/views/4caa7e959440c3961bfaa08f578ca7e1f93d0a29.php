<?php $__env->startSection('content'); ?>
<section id="filters">
        <div class="row">
            <div class="col-12">
                <button class="btn btn-primary" id="btn-pending" onclick="filterStatus('pending')">Menunggu Verifikasi</button>
                <button class="btn btn-primary" id="btn-approved" onclick="filterStatus('approved')">Disetujui</button>
                <button class="btn btn-primary" id="btn-rejected" onclick="filterStatus('rejected')">Ditolak</button>
            </div>
        </div>
    </section>

    <div class="mt-2"></div>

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
                                <button class="btn btn-success btn-sm me-1" type="button" data-bs-toggle="modal" data-bs-target="#exportModal"
                                    tabindex="0"><span> Export Excel
                                    </span></button>
                                <a href="<?php echo e(route('layanan-publik.kunjungan.add')); ?>" class="btn btn-primary btn-sm"
                                    tabindex="0"><span> <?php echo getSvgBold('icon-add'); ?> Tambah
                                    </span></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-datatable">
                        
                        <table class="datatables-ajax table table-responsive" id="datatable-sub-block" style="width: 100%">
                            <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 10%">Nama Institusi</th>
                                    <th style="width: 10%">Nama Pemohon</th>
                                    <th style="width: 10%">Tanggal Kunjungan</th>
                                    <th style="width: 10%">Waktu Kunjungan</th>
                                    <th style="width: 10%">Jumlah Pengunjung</th>
                                    <th style="width: 20%">Tujuan Kunjungan</th>
                                    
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

    <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?php echo e(route('layanan-publik.kunjungan.export')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="exportModalLabel">Export Excel</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                            <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Export</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom-js'); ?>
    <script>
        const getAllUrl = '<?php echo e(route('layanan-publik.kunjungan.get-data')); ?>';
        const tableBlock = $('#datatable-sub-block');
        let statusSelected = 'pending';
        const method = '<?php echo e(session('method')); ?>'
        const id = '<?php echo e(session('id')); ?>'

        $(document).ready(function() {
            renderTableBlocks();
            addFormValidation();

            editFormValidation();
        });

        function filterStatus(status) {
            // Reset active class
            $('#btn-pending, #btn-approved, #btn-rejected').removeClass('active');
            // Set active class to clicked button
            $('#btn-' + status).addClass('active');

            statusSelected = status;
            tableBlock.DataTable().ajax.reload();
        }

        function approveKunjungan(id) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda akan menyetujui kunjungan ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    pageBlocking();
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo e(route('layanan-publik.kunjungan.post-status')); ?>',
                        data: {
                            "_token": "<?php echo e(csrf_token()); ?>",
                            id: id,
                            status: 'approved'
                        },
                        success: function(res) {
                            Swal.fire(
                                'Data Berhasil Disetujui!',
                                res.message,
                                'success'
                            )
                            tableBlock.DataTable().ajax.reload();
                            $.unblockUI();
                        }
                    })
                }
            })
        }

        function rejectKunjungan(id) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda akan menolak kunjungan ini!",
                icon: 'warning',
                input: 'textarea',
                inputLabel: 'Alasan Penolakan',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya!',
                cancelButtonText: 'Batal',
                preConfirm: (catatan) => {
                    if (!catatan) {
                        Swal.showValidationMessage(
                            `Alasan Penolakan tidak boleh kosong`
                        )
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    pageBlocking();
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo e(route('layanan-publik.kunjungan.post-status')); ?>',
                        data: {
                            "_token": "<?php echo e(csrf_token()); ?>",
                            id: id,
                            status: 'rejected',
                            catatan: result.value
                        },
                        success: function(res) {
                            Swal.fire(
                                'Data Berhasil Ditolak!',
                                res.message,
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

        function renderTableBlocks() {
            if (tableBlock.length) {
                tableBlock.DataTable({
                    processing: true,
                    serverSide: true, // Pastikan serverSide aktif untuk efisiensi
                    dom: '<"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                    ajax: {
                        url: getAllUrl,
                        type: 'GET',
                        data: function(d) {
                            d.status = statusSelected; // Mengirim status ke Controller
                        }
                    },
                    columns: [
                        { data: 'DT_RowIndex' },
                        { data: 'nama_institusi' },
                        { data: 'user_id' },
                        { data: 'tanggal_kunjungan' },
                        { data: 'waktu_kunjungan' },
                        { data: 'jumlah_pengunjung' },
                        { data: 'tempat_id' },
                        { data: 'status' },
                        { data: 'aksi' }
                    ]
                });
            }
        }

        function detailKunjungan(id) {
            $.ajax({
                url: '<?php echo e(route('layanan-publik.kunjungan.detail')); ?>' + '/' + id,

                type: 'GET',
                success: function(res) {
                    $('#modalShow').html(res);
                    $('#modalShow').modal('show');
                }
            })
        }

        function deleteKunjungan(id) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda tidak akan dapat mengembalikan data ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    pageBlocking();
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo e(route('layanan-publik.kunjungan.delete')); ?>',
                        data: {
                            "_token": "<?php echo e(csrf_token()); ?>",
                            id: id
                        },
                        success: function(res) {
                            Swal.fire(
                                'Terhapus!',
                                res.message,
                                'success'
                            )
                            tableBlock.DataTable().ajax.reload();
                            $.unblockUI();
                        }
                    })
                }
            })
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/layanan-publik/kunjungan/index.blade.php ENDPATH**/ ?>