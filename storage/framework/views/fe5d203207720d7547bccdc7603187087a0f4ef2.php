
<?php $__env->startSection('content'); ?>
<section class="page-title page-title-mini">
    <div class="container">
        <div class="page-title-row">

            <div class="page-title-content">
                <h1>Meknisme Layanan</h1>
                
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="#">Layanan Publik</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Mekanisme Layanan</li>
                </ol>
            </nav>

        </div>
    </div>
</section><!-- .page-title end -->
<section id="content">
    <div class="content-wrap">
        <div class="container">

            <div class="single-post mb-0">

                <!-- Single Post
                ============================================= -->
                <div class="entry">
                    <?php echo $data->content; ?>

                </div><!-- .entry end -->

            </div>

        </div>
    </div>
</section><!-- #content end -->

<?php $__env->stopSection(); ?>
<?php $__env->startSection('custom-js'); ?>
<script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/vendors.min.js"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('fe.home', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/layanan-publik/mekanisme/index.blade.php ENDPATH**/ ?>