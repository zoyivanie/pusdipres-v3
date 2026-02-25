
<?php $__env->startSection('custom-css'); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
    <style>
        .aspect-ratio-wrapper {
            position: relative;
            width: 100%;
            /* 56.25% = 9 / 16 (rasio 16:9) */
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }

        .aspect-ratio-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <section id="main-section" class="main-section">
        <div class="flex items-center mb-8">
            <div class="border-l-4 border-[#FF2400] h-4 mr-2"></div>
            <h1 class="text-lg md:text-lg font-semibold uppercase">
                Memory of the World - To Build the World a New
            </h1>
        </div>
        
        <div x-data="{ openModal: false, modalImageSrc: '', modalTitle: '' }">
            <div id="owl-example" class="owl-carousel owl-theme relative">
                <?php $__currentLoopData = $foto; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="item p-1">

                        
                        <div x-data="{ isHovering: false }" @mouseenter="isHovering = true" @mouseleave="isHovering = false"
                            @click="openModal = true; modalImageSrc = '<?php echo e(asset($item->filename)); ?>'; modalTitle = 'Salinan Dokumen Arsip';"
                            class="relative cursor-pointer h-[500px] rounded-lg overflow-hidden shadow-md transition duration-300 transform hover:scale-[1.02]">

                            
                            <img src="<?php echo e(asset($item->filename)); ?>" alt="Lampiran Foto" class="h-full w-full object-cover">

                            
                            <div x-show="isHovering" x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">

                                
                                <svg class="w-12 h-12 text-white opacity-80" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m-3 0h3">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <template x-if="openModal">
                <div x-cloak class="fixed inset-0 z-[100] bg-black bg-opacity-80 flex items-center justify-center p-4"
                    @click.self="openModal = false">

                    
                    <div x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                        class="bg-white rounded-lg shadow-xl max-w-5xl w-full relative 
                        max-h-[90vh] overflow-hidden flex flex-col">

                        
                        <button @click="openModal = false"
                            class="absolute top-2 right-2 text-white hover:text-gray-300 text-4xl z-20 p-2 leading-none">
                            &times;
                        </button>

                        
                        <div class="flex-grow max-h-full overflow-y-auto">
                            <img :src="modalImageSrc" :alt="modalTitle" class="w-full h-auto rounded-t-lg">
                        </div>

                    </div>
                </div>
            </template>
        </div>
        <?php
        // 1. Ambil konten yang mengandung iframe.
        $rawContent = $data->content;
        
        // Inisiasi variabel pemrosesan
        $processedContent = $rawContent;
        
        // 2a. REGEX: Hapus atribut width dan height yang kaku.
        //    Menghilangkan dimensi tetap.
        $processedContent = preg_replace('/(width|height)\s*=\s*["\']\d+["\']/i', '', $processedContent);
        
        // 2b. REGEX: Hapus atribut STYLE INLINE
        //    Menghilangkan style="width:XXpx; height:YYpx;" yang mungkin tersisa.
        $processedContent = preg_replace('/style\s*=\s*["\'][^"\']*["\']/i', '', $processedContent);
        
        // 3. REGEX: Bungkus setiap tag <iframe> dengan wrapper aspect-ratio
        // dan tambahkan class w-full h-full ke iframe itu sendiri.
        $finalContent = preg_replace(
            '/<iframe(.*?)<\/iframe>/i',
            // Gunakan wrapper aspect-video Tailwind
            '<div class="aspect-ratio-wrapper w-full my-4 shadow-lg overflow-hidden text-center"><iframe $1 class="w-full h-full rounded-lg"></iframe></div>',
            $processedContent, // Menggunakan konten yang sudah bersih
        );
        ?>

        <!-- Tampilkan konten yang sudah diproses. Gunakan DIV ini untuk menata teks/video. -->
        <div class="prose max-w-none w-full text-justify mt-10 mb-[100px]">
            <?php echo $finalContent; ?>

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
                        items: 4
                    }
                }
            })
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/pameran_arsip/arsip_tetap.blade.php ENDPATH**/ ?>