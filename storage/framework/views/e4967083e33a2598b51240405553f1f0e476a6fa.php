
<?php $__env->startSection('content'); ?>
<section class="page-title page-title-mini">
    <div class="container">
        <div class="page-title-row">

            <div class="page-title-content">
                <h1>Pameran Virtual Arsip Presiden Soekarno</h1>
                
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="#">Pameran Arsip</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pameran Virtual Arsip Presiden Soekarno</li>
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

                    <!-- Entry Title
                    ============================================= -->
                    <div class="entry-title">
                        <h2><?php echo e($data->judul); ?></h2>
                    </div><!-- .entry-title end -->

                    <!-- Entry Meta
                    ============================================= -->
                    <div class="entry-meta">
                        <ul>
                            <li><i class="uil uil-schedule"></i> <?php echo e(dateTimeIndo($data->created_at)); ?></li>
                            
                            
                        </ul>
                    </div><!-- .entry-meta end -->

                    <!-- Entry Image
                    ============================================= -->
                    
                        

                        <?php echo $data->iframe; ?>

                    

                    <!-- Entry Content
                    ============================================= -->
                    <div class="entry-content mt-0">

                       <?php echo $data->deskripsi; ?>


                       <div class="card border-default my-4">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <h6 class="fs-6 fw-semibold mb-0">Bagikan:</h6>
                                <div class="d-flex">
                                    <a href="#" class="social-icon si-small text-white border-transparent rounded-circle bg-facebook" title="Facebook">
                                        <i class="bi-facebook"></i>
                                        <i class="bi-facebook"></i>
                                    </a>

                                    <a href="#" class="social-icon si-small text-white border-transparent rounded-circle bg-x-twitter" title="Twitter">
                                        <i class="bi-twitter-x"></i>
                                        <i class="bi-twitter-x"></i>
                                    </a>

                                  

                                    <a href="#" class="social-icon si-small text-white border-transparent rounded-circle bg-whatsapp" title="Whatsapp">
                                        <i class="bi-whatsapp"></i>
                                        <i class="bi-whatsapp"></i>
                                    </a>

                                   

                                    <a href="#" class="social-icon si-small text-white border-transparent rounded-circle bg-email3 me-0" title="Mail">
                                        <i class="bi-envelope"></i>
                                        <i class="bi-envelope"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div><!-- Post Single - Share End -->

                    </div>
                </div><!-- .entry end -->

            </div>

        </div>
    </div>
</section><!-- #content end -->

<?php $__env->stopSection(); ?>
<?php $__env->startSection('custom-js'); ?>
<script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/vendors.min.js"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('fe.home', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/publikasi/pameran_soekarno.blade.php ENDPATH**/ ?>