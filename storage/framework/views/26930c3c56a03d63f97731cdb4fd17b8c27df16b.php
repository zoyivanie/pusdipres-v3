
<?php $__env->startSection('custom-css'); ?>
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
        <div class="w-full space-y-8 lg:px-[150px] pt-8 mb-[300px]">
            
            <div class="relative w-full overflow-hidden">
                <img src="<?php echo e(asset($data->thumbnail)); ?>" alt="<?php echo e(asset($data->judul)); ?>" class="w-full object-cover">
            </div>

            
            <div class="flex justify-end">
                <a href="<?php echo e(asset($data->dokumen)); ?>"
                    class="flex items-center text-base font-semibold text-gray-700 hover:text-blue-600 transition-colors">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Unduh Pdf
                </a>
            </div>

            
            <div class="prose mx-auto mb-8 overflow-hidden text-justify">
                <?php echo $data->deskripsi; ?>

            </div>

            <div class="w-full lg:px-36 mt-12">
                <iframe class="w-full" src="<?php echo e(url('page-flipbook') . '?file_path=' . $data->dokumen); ?>" height="850px"
                    title="Dokumen Flipbook"></iframe>
            </div>

        </div>


    </section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('custome-scripts'); ?>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
                        items: 2
                    },
                    1000: {
                        items: 3
                    }
                }
            })
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/arsipkepres/detail_katalog.blade.php ENDPATH**/ ?>