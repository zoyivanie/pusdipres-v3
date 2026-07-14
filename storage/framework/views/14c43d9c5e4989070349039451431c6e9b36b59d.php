

<?php $__env->startSection('custom-css'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('title', 'Tambah Slider'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Layanan Publik</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Kunjungan</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="breadcrumb-item active" class="fw-bold"
            aria-current="page">Edit</a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body ">
                        <!-- form -->
                        <form class="validate-form mt-2 form-horizontal" method="post" id="formadd"
                            action="<?php echo e(route('layanan-publik.kunjungan.update',$data->id)); ?>" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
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

                            <div class="row">

                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Nama Institusi</label>
                                    <input type="text" class="form-control" name="nama_institusi"
                                        placeholder="Nama Institusi..." value="<?php echo e($data->nama_institusi); ?>">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Tanggal Kunjungan</label>
                                    <input type="date" class="form-control" name="tanggal_kunjungan"
                                        id="tanggal_kunjungan" placeholder="Tanggal Kunjungan" min="<?php echo e(date('Y-m-d')); ?>"
                                        value="<?php echo e($data->tanggal_kunjungan); ?>">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Waktu Kunjungan</label>
                                    <select class="form-select" name="waktu_kunjungan" id="waktu_kunjungan">
                                        <option value="Pagi" <?php echo e($data->waktu_kunjungan == 'pagi' ? 'selected' : ''); ?>>Pagi
                                            (09.00 - 12.00)</option>
                                        <option value="Siang" <?php echo e($data->waktu_kunjungan == 'siang' ? 'selected' : ''); ?>>
                                            Siang (14.00 - 16.00)</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Jumlah Pengunjung</label>
                                    <input type="number" class="form-control" name="jumlah_pengunjung"
                                        placeholder="Jumlah Pengunjung" value="<?php echo e($data->jumlah_pengunjung); ?>">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Tujuan Kunjungan</label>
                                    <select class="form-select" name="tujuan_kunjungan" id="tujuan_kunjungan">
                                        <option value="1" <?php echo e($data->tempat_id == 1 ? 'selected' : ''); ?>>Gedung Cagar
                                            Budaya Arsip Nasional RI</option>
                                        <option value="2" <?php echo e($data->tempat_id == 2 ? 'selected' : ''); ?>>Gedung Pameran
                                            Arsip Sukarno</option>
                                        <option value="3" <?php echo e($data->tempat_id == 3 ? 'selected' : ''); ?>>Ruang Terbuka
                                            Gedung Arsip Nasional RI</option>
                                    </select>
                                </div>


                                


                                <div class="col-12 d-flex justify-content-end">

                                    <button type="submit"
                                        class="btn btn-primary mt-1 waves-effect waves-float waves-light">Simpan
                                    </button>

                                </div>
                            </div>

                        </form>
                        <!--/ form -->
                    </div>
                </div>

                <!--/ security -->
            </div>
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom-js'); ?>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/forms/cleave/cleave.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#box-video').hide();
            $('select[name="jenis"]').change(function() {
                if ($(this).val() == 'video') {
                    $('#box-image').hide();
                    $('#box-video').show();
                    addFormValidation('video');
                } else {
                    $('#box-image').show();
                    $('#box-video').hide();
                    addFormValidation('image');
                }
            });
        });

        function addFormValidation(type) {

            let addForm = $('#formadd');
            addForm.validate({
                rules: {
                    nama_institusi: {
                        required: true
                    },
                    tanggal_kunjungan: {
                        required: true
                    },
                    waktu_kunjungan: {
                        required: true
                    },
                    jumlah_pengunjung: {
                        required: true
                    },
                    tujuan_kunjungan: {
                        required: true
                    },
                    // dokumen: {
                    //     required: type == 'image' ? true : false,
                    //     extension: type == 'image' ? 'jpg|jpeg|png' : 'pdf'
                    // }
                },
                messages: {
                    dokumen: {
                        extension: 'Format file harus berupa pdf'
                    },
                    nama_institusi: {
                        required: 'Nama Institusi harus diisi'
                    },
                    tanggal_kunjungan: {
                        required: 'Tanggal Kunjungan harus diisi'
                    },
                    waktu_kunjungan: {
                        required: 'Waktu Kunjungan harus diisi'
                    },
                    jumlah_pengunjung: {
                        required: 'Jumlah Pengunjung harus diisi'
                    },
                    tujuan_kunjungan: {
                        required: 'Tujuan Kunjungan harus diisi'
                    },

                }
            });
        }

        $(document).ready(function() {

            addFormValidation($('select[name="jenis"]').val());
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/layanan-publik/kunjungan/edit.blade.php ENDPATH**/ ?>