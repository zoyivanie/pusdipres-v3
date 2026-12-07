
<?php $__env->startSection('custom-og'); ?>
    <meta property="og:title" content="<?php echo e($data->judul); ?>" />
    <meta property="og:url" content="<?php echo e(url()->current()); ?>" />
    <meta property="og:image" content="<?php echo e(asset('uploads/wawancara/' . $data->thumbnail)); ?>" />
<?php $__env->stopSection(); ?>
<?php $__env->startSection('custom-css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('social-share')); ?>/css/socialSharing.css">
    <style>
        #Demo2 a {
            display: block;
            font-size: 24px;
            padding: 0 1rem;

        }

        #Demo2 a {
            padding: 0.55rem;
            font-size: 16px;
            width: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #Demo2 a i {
            color: #000 !important;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <section id="main-section" class="main-section">
        <h2 class="text-xl font-semibold"><?php echo e($data->judul); ?></h2>
        <div class="flex items-center space-x-2 mb-8">
            
            <div class="flex items-center space-x-2">
                <svg class="h-5 w-5 text-gray-500 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15z" />
                </svg>
                <p class="text-sm text-gray-500">
                    <?php echo e(dateIndo($data->tanggal_berita)); ?>

                </p>
            </div>
            <span class="text-sm text-gray-500">|</span>
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                    fill="currentColor" class="text-gray-500">

                    
                    <path
                        d="M12 4.5c-5.78 0-10.5 5.5-10.5 7.5S6.22 19.5 12 19.5s10.5-5.5 10.5-7.5S17.78 4.5 12 4.5zM12 17a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-3a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />

                </svg>
                <span class="text-sm ml-1 text-gray-500"><?php echo e($data->visit); ?>x dilihat</span>
            </div>

        </div>
        <div class="w-full space-y-8 lg:px-[150px] pt-8 mb-[100px] sm:mb-[300px]">

            <div class="w-full">
                <img src="<?php echo e(asset('uploads/berita/' . $data->thumbnail)); ?>" alt="<?php echo e($data->judul); ?>"
                    class="w-full max-w-lg md:max-w-none h-auto object-cover">
            </div>
            
            <div class="prose mx-auto mb-16 overflow-hidden text-justify">
                <?php echo $data->deskripsi; ?>

            </div>
            
            <div class="w-fit">
                <span class="text-sm">Bagikan</span>
                <div class="w-fit mx-auto overflow-hidden text-justify border border-black rounded-md">
                    <div id="Demo2" class="flex items-center justify-center"></div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('custome-scripts'); ?>
    <script src="https://code.jquery.com/jquery-3.6.1.min.js"
        integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.6.0/highlight.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
    </script>
    <script src="<?php echo e(asset('social-share')); ?>/js/socialSharing.js"></script>
    <script>
        $('#Demo2').socialSharingPlugin({
            url: window.location.href,
            img: $('meta[property="og:image"]').attr('content'),
            responsive: false,
            mobilePosition: 'left',
            enable: ['copy', 'facebook', 'twitter',
                'whatsapp', 'instagram', 'email'
            ]
        })
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/fe/pages/publikasi/detail_berita.blade.php ENDPATH**/ ?>