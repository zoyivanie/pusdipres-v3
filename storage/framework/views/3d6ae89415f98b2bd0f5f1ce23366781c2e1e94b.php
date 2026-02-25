
<?php $__env->startSection('custom-css'); ?>
    <!-- Flipbook StyleSheet -->
    <link href="<?php echo e(asset('dflip/css/dflip.min.css')); ?>" rel="stylesheet" type="text/css">
    <!-- Icons Stylesheet -->
    <link href="<?php echo e(asset('dflip/css/themify-icons.min.css')); ?>" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <section id="main-section" class="main-section">
        <h2 class="text-xl font-semibold"><?php echo e($data->judul); ?></h2>
        <div class="flex items-center space-x-2 text-gray-700 mb-8">
            <svg class="h-5 w-5 text-gray-500 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15z" />
            </svg>
            <p class="text-sm text-gray-700">
                <?php echo e(dateTimeIndo($data->created_at)); ?>

            </p>
        </div>
        <div class="w-full space-y-8 lg:px-[150px] pt-8 mb-[100px] sm:mb-[300px]">

            <div class="w-full lg:w-2/3 mx-auto">
                <div id="owl-example" class="owl-carousel owl-theme relative">
                    <div class="item p-1">
                        <img src="<?php echo e(asset($data->thumbnail)); ?>" alt=""
                            class="w-full max-w-lg md:max-w-none h-auto object-cover">
                    </div>
                    <?php $__currentLoopData = $data->foto; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="item p-1">
                            <img src="<?php echo e(asset($data->filename)); ?>" alt=""
                                class="w-full max-w-lg md:max-w-none h-auto object-cover">
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center pb-2">
                <?php $__currentLoopData = $data->dok; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $fileName = $item->original_name;
                        $displayFileName = \Illuminate\Support\Str::limit($fileName, 60);

                        $fileUrl = asset($item->filename);
                    ?>

                    
                    <a href="<?php echo e(asset($item->filename)); ?>" target="_blank"
                        class="bg-black flex flex-row cursor-pointer items-center space-x-1 text-white py-2 px-4 rounded-full text-sm text-center font-semibold shadow-md mb-3">
                        <span>Lampiran Dokumen</span>
                    </a>

                    
                    <div class="flex flex-col items-start sm:items-end text-sm">
                        <p class="mb-1">
                            <a href="<?php echo e(asset($item->filename)); ?>" target="_blank" class="underline hover:text-blue-600">
                                <?php echo e($displayFileName); ?>

                            </a>
                        </p>
                        <a href="<?php echo e(asset($item->filename)); ?>" target="_blank"
                            class="text-blue-500 hover:text-blue-700 flex items-center font-medium">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Unduh Pdf
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <div class="w-full prose mx-auto mb-16 overflow-hidden text-justify">
                <?php echo $data->deskripsi; ?>

            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('custome-scripts'); ?>
    <!-- Flipbook main Js file -->
    <script src="<?php echo e(asset('dflip/js/libs/jquery.min.js')); ?>" type="text/javascript"></script>
    <script src="<?php echo e(asset('dflip/js/dflip.min.js')); ?>" type="text/javascript"></script>
    <script src="https://code.jquery.com/jquery-3.6.1.min.js"
        integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
                nav: false,
                autoplay: true, // Mengaktifkan auto slide
                autoplayTimeout: 5000, // Durasi slide (5000ms = 5 detik)
                autoplayHoverPause: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 1
                    },
                    1000: {
                        items: 1
                    }
                }
            })
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/arsipkepres/detail_khazanah.blade.php ENDPATH**/ ?>