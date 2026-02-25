<?php $__env->startSection('custom-css'); ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="<?php echo e(asset('social-share')); ?>/css/socialSharing.css">
    <style>
        .swiper {
            width: 100%;
            height: auto;
            border-radius: 0.5rem;
        }

        .swiper-slide img {
            width: 100%;
            height: auto;
            object-cover: cover;
        }

        .swiper-button-next,
        .swiper-button-prev {
            color: #000;
            background: rgba(255, 255, 255, 0.7);
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        .swiper-button-next:after,
        .swiper-button-prev:after {
            font-size: 18px;
            font-weight: bold;
        }

        #socialShare a {
            padding: 0.55rem;
            font-size: 16px;
            width: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #socialShare a i {
            color: #000 !important;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <section id="main-section" class="main-section">
        <h2 class="text-xl font-semibold"><?php echo e($data->judul); ?></h2>
        <div class="flex items-center space-x-2 text-gray-700 mb-8">
            <svg class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15z" />
            </svg>
            <p class="text-sm"><?php echo e(dateTimeIndo($data->created_at)); ?></p>
        </div>

        <div class="w-full space-y-8 lg:px-[150px] pt-8 mb-[100px]">
            
            <div class="relative w-full lg:px-[150px] pt-8">
                <?php if($data->fotos->count() > 0): ?>
                    <div class="swiper mySwiper">
                        <div class="swiper-wrapper">
                            <?php $__currentLoopData = $data->fotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $foto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="swiper-slide">
                                    <img src="<?php echo e(asset($foto->filename)); ?>" alt="<?php echo e($data->judul); ?>" class="rounded-lg">
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        
                        <?php if($data->fotos->count() > 1): ?>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-pagination"></div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <img src="<?php echo e(asset('assets/images/no-image.png')); ?>" class="w-full rounded-lg">
                <?php endif; ?>
            </div>

            
            <div class="prose mx-auto mb-16 text-justify">
                <?php echo $data->deskripsi; ?>

            </div>

            
            <div class="w-fit">
                <span class="text-sm">Bagikan</span>
                <div class="border border-black rounded-md">
                    <div id="socialShare" class="flex items-center"></div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('custome-scripts'); ?>
    
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="<?php echo e(asset('social-share')); ?>/js/socialSharing.js"></script>

    <script>
        // Inisialisasi Swiper
        var swiper = new Swiper(".mySwiper", {
            loop: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
        });

        // Social Share
        $('#socialShare').socialSharingPlugin({
            url: window.location.href,
            enable: ['copy', 'facebook', 'twitter', 'whatsapp']
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/publikasi/jasa_presiden_detail.blade.php ENDPATH**/ ?>