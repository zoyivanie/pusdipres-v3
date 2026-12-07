

<?php $__env->startSection('content'); ?>
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <!-- Error page-->
                <div class="misc-wrapper">
                    <a class="brand-logo" href="<?php echo e(route('login')); ?>">
                        <img src="<?php echo e(asset('assets-fe')); ?>/images/anri/logo-anri.png" style="width: 300px" alt="">
                    </a>
                    <div class="misc-inner p-2 p-sm-3">
                        <div class="w-100 text-center">
                            <h2 class="mb-1">Halaman tidak ditemukan! 🕵🏻‍♀️</h2>
                            <p class="mb-2">Ups! 😖 Url tidak ditemukan di server.</p><a
                                class="btn btn-primary mb-2 btn-sm-block" href="<?php echo e(URL::previous()); ?>">Kembali ke Halaman Sebelumnya</a><img
                                class="img-fluid" src="<?php echo e(asset('assets')); ?>/app-assets/images/pages/error.svg" alt="Error page" />
                        </div>
                    </div>
                </div>
                <!-- / Error page-->
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/errors/404.blade.php ENDPATH**/ ?>