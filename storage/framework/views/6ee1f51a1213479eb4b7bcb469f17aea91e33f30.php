
<?php $__env->startSection('custom-og'); ?>
    <meta property="og:title" content="<?php echo e($data->judul); ?>" />
    <meta property="og:url" content="<?php echo e(url()->current()); ?>" />
    <meta property="og:image" content="<?php echo e(asset('uploads/wawancara/' . $data->media)); ?>" />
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

            <div class="w-full">
                <img src="<?php echo e(asset('uploads/wawancara/' . $data->thumbnail)); ?>" alt="<?php echo e($data->judul); ?>"
                    class="w-full max-w-lg md:max-w-none h-auto object-cover">
            </div>
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b pb-4 mb-6">

                <div class="flex items-center space-x-2 cursor-pointer" onclick="openModal('mediaModal')">
                    <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/play-button.png" alt="YouTube"
                        class="w-6 h-6">
                    <p class="text-sm font-medium text-black tracking-wider">
                        <?php echo e($data->jenis_media == 'audio'? 'Putar Rekaman Suara':'Putar Rekaman Video'); ?>

                        
                    </p>
                </div>

                <div class="flex items-center mt-2 md:mt-0">
                    <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/youtube.svg" alt="YouTube" class="">
                    <a href="https://www.youtube.com/watch?v=<?php echo e($data->id_youtube); ?>" target="blank"
                        class="text-sm font-medium ml-1 text-red-500 hover:text-red-600">Link Youtube</a>
                </div>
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
        
        <div id="mediaModal" class="fixed inset-0 bg-black bg-opacity-70 hidden flex justify-center items-center z-50 p-4"
            onclick="closeModal('mediaModal')">

            <div class="bg-white rounded-lg shadow-2xl p-6 w-full max-w-2xl md:max-w-4xl max-h-[90vh] overflow-y-auto"
                onclick="event.stopPropagation()">

                <div class="flex justify-between items-center border-b pb-3 mb-4">
                    <h3 class="text-xl font-semibold text-gray-800"><?php echo e($data->judul); ?></h3>
                    <button onclick="closeModal('mediaModal')"
                        class="text-gray-500 hover:text-gray-900 text-2xl font-bold leading-none">
                        &times;
                    </button>
                </div>

                <div class="modal-body">
                    <?php if($data->jenis_media == 'audio'): ?>
                        <div class="flex justify-center p-4">
                            <audio controls style="width: 100%" class="max-w-xl">
                                <source src="<?php echo e(asset('uploads/wawancara/' . $data->media)); ?>" type="audio/mpeg">
                                Your browser does not support the audio element.
                            </audio>
                        </div>
                    <?php elseif($data->jenis_media == 'video'): ?>
                        <div class="flex justify-center">
                            <video width="100%" controls style="max-height: 70vh;">
                                <source src="<?php echo e(asset('uploads/wawancara/' . $data->media)); ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    <?php else: ?>
                        <p class="text-red-500">Tipe media tidak didukung.</p>
                    <?php endif; ?>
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
    
    <script>
        // Fungsi untuk membuka modal
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
        }

        // Fungsi untuk menutup modal
        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            // Hentikan pemutaran media saat modal ditutup (UX yang baik)
            const mediaElements = modal.querySelectorAll('audio, video');
            mediaElements.forEach(media => {
                if (media.pause) {
                    media.pause();
                    media.currentTime = 0; // Opsi: kembali ke awal
                }
            });

            modal.classList.add('hidden');
        }

        // Opsional: Tutup modal menggunakan tombol ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape") {
                closeModal('mediaModal');
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/publikasi/wawancara_detail.blade.php ENDPATH**/ ?>