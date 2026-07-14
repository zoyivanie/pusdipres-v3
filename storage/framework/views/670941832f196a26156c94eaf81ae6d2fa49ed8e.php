

<?php $__env->startSection('custom-css'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('title', 'Tambah Slider'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">CMS</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Slider</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="breadcrumb-item active" class="fw-bold"
            aria-current="page">Edit Slider</a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body ">
                        <!-- form -->
                        <form class="validate-form mt-2 form-horizontal" method="post" id="formadd"
                            action="<?php echo e(route('cms-management.slider.update',Crypt::encrypt($slider->id))); ?>" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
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
                                    <label class="form-label">Judul</label>
                                    <input type="text" class="form-control" name="judul" placeholder="Judul"
                                        value="<?php echo e($slider->judul); ?>">
                                </div>




                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea class="form-control" name="deskripsi" placeholder="Deskripsi.."><?php echo e($slider->deskripsi); ?></textarea>
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Jenis</label>
                                    <select class="form-select" name="jenis">
                                        <option value="">Pilih Jenis</option>
                                        <option value="image" <?php echo e($slider->jenis == 'image' ? 'selected' : ''); ?>>Gambar</option>
                                        <option value="video" <?php echo e($slider->jenis == 'video' ? 'selected' : ''); ?>>Video</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6 mb-1" id="box-image">
                                    <label class="form-label">Gambar</label>
                                    <input type="file" class="form-control" name="gambar" placeholder="Gambar"
                                        accept="image/jpeg,image/png" value="">
                                    <br>
                                    <small>

                                        Ukuran file maksimal 2MB <br>
                                        Format file harus berupa gambar dengan format jpg atau png
                                    </small>
                                </div>
                                <div class="col-12 col-sm-6 mb-1" id="box-video">
                                    <label class="form-label">ID Video Youtube</label>
                                    <input type="text" class="form-control" name="video" placeholder="ID Video Youtube"
                                        value="<?php echo e($slider->id_youtube); ?>">
                                </div>

                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="">Pilih Status</option>
                                        <option value="1" <?php echo e($slider->is_active == 1 ? 'selected' : ''); ?>>Aktif</option>
                                        <option value="0" <?php echo e($slider->is_active == 0 ? 'selected' : ''); ?>>Tidak Aktif</option>
                                    </select>
                                </div>
                                <div class="col-12 d-flex justify-content-end">
                                    <a href="<?php echo e(route('cms-management.slider.index')); ?>"
                                        class="btn btn-outline-secondary me-1 mt-1 waves-effect">Batal</a>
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
            let jenis = '<?php echo e($slider->jenis); ?>';
            if(jenis == 'image') {
                $('#box-video').hide();
            } else {
                $('#box-image').hide();
            }

            $('select[name="jenis"]').on('change', function() {
                let value = $(this).val();
                if (value === 'image') {
                    $('#box-video').hide();
                    $('#box-image').show();
                } else {
                    $('#box-image').hide();
                    $('#box-video').show();
                }

                addFormValidation(value);
            });
        });

        function addFormValidation(type) {
            let rules = {
                judul: {
                    required: true,
                },
                deskripsi: {
                    required: true
                },
                jenis: {
                    required: true
                },
                status: {
                    required: true
                }
            };

            if (type === 'video') {
                rules.gambar = {
                    required: false
                };
                // rules.video = {
                //     required: true,
                // };
            } else {
                rules.gambar = {
                    extension: "jpg|png",
                    filesize: 4194304 // 2MB in bytes
                };
                rules.video = {
                    required: false
                };
            }

            let addForm = $('#formadd');
            addForm.validate({
                rules: rules,
                messages: {
                    judul: {
                        required: "Judul harus diisi",
                    },
                    gambar: {
                        required: "Gambar harus diisi",
                        extension: "File harus berupa gambar dengan format jpg atau png",
                        filesize: "Ukuran file tidak boleh lebih dari 2MB"
                    },
                    video: {
                        required: "ID Youtube harus diisi",
                        
                    },
                    deskripsi: {
                        required: "Deskripsi harus diisi"
                    },
                    status: {
                        required: "Status harus diisi"
                    }
                }
            });
        }

        $(document).ready(function() {

            addFormValidation($('select[name="jenis"]').val());
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/cms/slider/edit.blade.php ENDPATH**/ ?>