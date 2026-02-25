<?php $__env->startSection('custom-og'); ?>
    <meta property="og:title" content="<?php echo e($data->judul); ?>" />
    <meta property="og:url" content="<?php echo e(url()->current()); ?>" />
    <meta property="og:image" content="<?php echo e(asset('uploads/topsecret/' . $data->thumbnail)); ?>" />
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
            
            <div class="relative w-full overflow-hidden aspect-video rounded-lg">
                

                <iframe class="absolute top-0 left-0 w-full h-full" src="https://www.youtube.com/embed/<?php echo e($data->id_youtube); ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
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
                'whatsapp','instagram', 'email'
            ]
        })
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/publikasi/diskusi_detail.blade.php ENDPATH**/ ?>