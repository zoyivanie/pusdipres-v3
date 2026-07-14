

<?php $__env->startSection('custom-css'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('title', 'Tentang Pusdipres'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="content-body">
        <section class="full-editor">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Pengaturan Logo</h4>
                        </div>

                        <form action="<?php echo e(route('cms-management.setting-logo.update')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <div class="card-body">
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
                                    <div class="col-sm-12">
                                        <img src="<?php echo e(asset($content->logo)); ?>" alt="logo" id="img-logo"
                                            class="img-fluid" style="width: 200px;">

                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group mt-1">
                                            <label for="customFile">Pilih Logo</label>
                                            <input type="file" name="logo" class="form-control" id="customFile">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="col-12 d-flex justify-content-end">

                                            <button type="submit" id="btn-save"
                                                class="btn btn-primary mt-1 waves-effect waves-float waves-light">Simpan
                                                Perubahan
                                            </button>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom-js'); ?>
    <script>
        $(document).ready(function() {
            $('#customFile').change(function() {
                var file = $(this)[0].files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img-logo').attr('src', e.target.result);
                }
                reader.readAsDataURL(file);
            });

        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/cms/layout/setting-logo.blade.php ENDPATH**/ ?>