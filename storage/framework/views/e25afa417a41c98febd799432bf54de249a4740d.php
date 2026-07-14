

<?php $__env->startSection('custom-css'); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/editors/quill/katex.min.css">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/editors/quill/monokai-sublime.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/editors/quill/quill.snow.css">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/editors/quill/quill.bubble.css">

    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('assets')); ?>/app-assets/css/core/menu/menu-types/horizontal-menu.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/css/plugins/forms/form-quill-editor.css">

<?php $__env->stopSection(); ?>

<?php $__env->startSection('title', 'Tambah Khazanah Arsip Kepresidenan Anri'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Cms Beranda</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Faq</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="breadcrumb-item active" class="fw-bold"
            aria-current="page">Tambah</a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body ">
                        <!-- form -->
                        <form class="validate-form mt-2 form-horizontal" method="post" id="formadd"
                            action="<?php echo e(route('cms-management.faq.store')); ?>" enctype="multipart/form-data">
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
                                    <label class="form-label">Pertanyaan</label>
                                    <input type="text" class="form-control" name="pertanyaan" placeholder="Pertanyaan"
                                        value="">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Jawaban</label>
                                    <textarea class="form-control" name="jawaban" placeholder="Jawaban"></textarea>
                                </div>


                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="">Pilih Status</option>
                                        <option value="1">Aktif</option>
                                        <option value="0">Tidak Aktif</option>
                                    </select>
                                </div>
                                <div class="col-12 d-flex justify-content-end">
                                    <a href="<?php echo e(route('cms-management.link-terkait.index')); ?>"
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
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/ui/jquery.sticky.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/editors/quill/katex.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/editors/quill/highlight.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/editors/quill/quill.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/forms/cleave/cleave.min.js"></script>
    <script>
        function addFormValidation() {

            let addForm = $('#formadd');
            addForm.validate({
                rules: {
                    judul: {
                        required: true,

                    },
                    jawaban: {
                        required: true,

                    },
                    status: {
                        required: true
                    }
                },
                messages: {
                    judul: {
                        required: "Judul tidak boleh kosong",
                    },
                    jawaban: {
                        required: "Jawaban tidak boleh kosong",
                    },
                    status: {
                        required: "Status tidak boleh kosong",
                    }
                },
            });
        }

        $(document).ready(function() {

            addFormValidation();
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/cms/faq/add.blade.php ENDPATH**/ ?>