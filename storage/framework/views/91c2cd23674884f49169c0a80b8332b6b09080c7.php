
<?php $__env->startSection('custom-og'); ?>
    <meta property="og:title" content="<?php echo e($data->judul); ?>" />
    <meta property="og:url" content="<?php echo e(url()->current()); ?>" />
    <meta property="og:image" content="<?php echo e(asset('uploads/kontribusi-masyarakat/thumbnail/' . $data->thumbnail)); ?>" />
<?php $__env->stopSection(); ?>
<?php $__env->startSection('custom-css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('social-share')); ?>/css/socialSharing.css">
    <!-- Flipbook StyleSheet -->
    <link href="<?php echo e(asset('dflip/css/dflip.min.css')); ?>" rel="stylesheet" type="text/css">
    <!-- Icons Stylesheet -->
    <link href="<?php echo e(asset('dflip/css/themify-icons.min.css')); ?>" rel="stylesheet" type="text/css">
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
                    <?php echo e(dateTimeIndo($data->created_at)); ?>

                </p>
            </div>

        </div>
        <div class="w-full space-y-8 lg:px-[150px] pt-8 mb-[100px] sm:mb-[300px]">
            <div class="w-full flex flex-col items-end">
                <div class="w-fit flex flex-row items-center space-x-1 px-3 py-2 bg-black text-white rounded-full mb-2">
                    
                    <span>Lampiran Dokumen</span>
                </div>
                <div class="flex flex-row items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    <a href="<?php echo e(asset('uploads/kontribusi_masyarakat/dokumen/' . $data->dokumen)); ?>" target="_blank"
                        class="text-[#008BD2] hover:text-blue-300">
                        Unduh Pdf
                    </a>
                </div>
            </div>
            <div class="w-full">
                <img src="<?php echo e(asset('uploads/kontribusi_masyarakat/thumbnail/' . $data->thumbnail)); ?>"
                    alt="<?php echo e($data->judul); ?>" class="w-full max-w-lg md:max-w-none h-auto object-cover">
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
        
        <div id="flipbookModal"
            class="fixed inset-0 bg-black bg-opacity-70 hidden flex justify-center items-center z-50 p-4"
            onclick="closeModal('flipbookModal')">

            <div class="bg-white rounded-lg shadow-2xl p-6 w-full max-w-2xl md:max-w-4xl h-full overflow-y-auto"
                onclick="event.stopPropagation()">

                <div class="flex justify-between items-center border-b pb-3 mb-4">
                    <h3 class="text-xl font-semibold text-gray-800"><?php echo e($data->judul); ?></h3>
                    <button onclick="closeModal('flipbookModal')"
                        class="text-gray-500 hover:text-gray-900 text-2xl font-bold leading-none">
                        &times;
                    </button>
                </div>

                <div class="modal-body" style="height: 80vh;">
                    <div class="prose w-full h-full mx-auto mt-10 overflow-hidden text-justify" id="flipbookContainer">
                        <div id="modalFlipbook" class="_df_book" webgl="true" backgroundcolor="#f3f4f6"
                            style="height: 100%; width: 100%; overflow: hidden; border-radius:10px;"
                            source="<?php echo e(asset('uploads/kontribusi_masyarakat/dokumen/' . $data->dokumen)); ?>">
                        </div>
                    </div>
                </div>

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
            const modal = document.getElementById(modalId);

            // 1. Tampilkan modal (Wajib agar element terlihat)
            modal.classList.remove('hidden');

            // Dapatkan elemen Flipbook yang baru ditargetkan
            const flipbookElement = document.getElementById('modalFlipbook');

            // 2. Timeout untuk memastikan DOM telah diupdate
            setTimeout(() => {
                // dFlip untuk me-resize
                window.dispatchEvent(new Event('resize'));

                // Permintaan Fullscreen
                if (flipbookElement.requestFullscreen) {
                    flipbookElement.requestFullscreen().catch(err => {
                        console.error(
                            `Error attempting to enable full-screen mode: ${err.message} (${err.name})`);
                    });
                }
                // Catatan: requestFullscreen() harus dipanggil pada elemen di dalam modal, 
                // bukan pada dokumen utuh, agar konten Flipbook yang menjadi fokus utama.

            }, 100); // Naikkan delay sedikit (100ms) untuk keandalan
        }

        // Fungsi untuk menutup modal
        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.add('hidden');
        }

        // Opsional: Tutup modal menggunakan tombol ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape") {
                closeModal('flipbookModal');
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/kontribusi-masyarakat/pameran/detail.blade.php ENDPATH**/ ?>