

<?php $__env->startSection('content'); ?>
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <!-- Not authorized-->
                <div class="misc-wrapper"><a class="brand-logo" href="index.html">

                        <h2 class="brand-text text-primary ms-1"></h2>
                    </a>
                    <div class="misc-inner p-2 p-sm-3">
                        <div class="w-100 text-center">
                            <h2 class="mb-1">Anda tidak memiliki akses Halaman ini! 🔐</h2>
                            <p class="mb-2">
                                Silahkan hubungi Administrator untuk mendapatkan akses Halaman ini.
                            </p>
                            <a class="btn btn-primary mb-1 btn-sm-block" href="<?php echo e(URL::previous()); ?>">Kembali ke Halaman
                                Sebelumnya</a><img class="img-fluid"
                                src="<?php echo e(asset('assets')); ?>/app-assets/images/pages/not-authorized.svg"
                                alt="Not authorized page" />
                        </div>
                    </div>
                </div>
                <!-- / Not authorized-->
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/errors/403.blade.php ENDPATH**/ ?>