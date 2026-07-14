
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

        <div class="w-full space-y-8">
            <div x-data="{ openModal: false, modalImageSrc: '', modalTitle: '' }">

                
                <div class="flex justify-center max-w-4xl mx-auto mb-8">
                    <img src="<?php echo e(asset($data->thumbnail)); ?>" alt="<?php echo e($data->judul); ?>"
                        class="w-full h-auto object-cover">
                </div>

                
                <div class="max-w-7xl mx-auto border-t pt-4">
                    <h3 class="text-lg font-bold mb-3">Lampiran Dokumen</h3>
                    <?php
                        $fileName = basename($data->dokumen);
                        $displayFileName = \Illuminate\Support\Str::limit($fileName, 60);
                    ?>

                    <div
                        class="flex flex-col sm:flex-row sm:justify-between sm:items-center p-4 bg-gray-50 rounded-lg shadow-sm">

                        
                        <div class="flex flex-col items-start text-sm mb-3 sm:mb-0">
                            <p class="font-medium text-gray-800 break-all mb-1">
                                <?php echo e($displayFileName); ?>

                            </p>
                        </div>

                        
                        <a href="<?php echo e(asset($data->dokumen)); ?>" target="_blank"
                            class="bg-black hover:bg-gray-700 text-white py-2 px-4 rounded-full text-sm text-center font-semibold shadow-md flex items-center justify-center transition duration-200">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Unduh Pdf
                        </a>
                    </div>
                </div>

                
                <?php if(isset($data->foto) && count($data->foto) > 0): ?>
                    <div class="max-w-7xl mx-auto pt-4 border-t mt-8">
                        <h3 class="text-lg font-bold mb-3">Lampiran Foto</h3>
                        <div id="owl-example" class="owl-carousel owl-theme relative">
                            <?php $__currentLoopData = $data->foto; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="item p-1">
                                    
                                    <div x-data="{ isHovering: false }" @mouseenter="isHovering = true"
                                        @mouseleave="isHovering = false"
                                        @click="openModal = true; modalImageSrc = '<?php echo e(asset($item->filename)); ?>'; modalTitle = 'Lampiran Foto: <?php echo e($item->filename); ?>';"
                                        class="relative cursor-pointer rounded-lg overflow-hidden shadow-md transition duration-300 transform hover:scale-[1.02]">

                                        
                                        <img src="<?php echo e(asset($item->filename)); ?>" alt="Lampiran Foto"
                                            class="h-60 sm:h-48 w-full object-cover">

                                        
                                        <div x-show="isHovering" x-transition:enter="transition ease-out duration-300"
                                            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                            x-transition:leave="transition ease-in duration-300"
                                            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                            class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">

                                            
                                            <svg class="w-12 h-12 text-white opacity-80" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m-3 0h3">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>

                
                <div class="max-w-7xl mx-auto pt-4 border-t mt-8">
                    <div class="prose max-w-full mx-auto overflow-hidden text-justify">
                        <?php echo $data->deskripsi; ?>

                    </div>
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
                                class="absolute top-2 right-2 text-white hover:text-gray-300 text-4xl z-10 p-2 leading-none">
                                &times;
                            </button>

                            
                            <div class="flex-grow max-h-full overflow-y-auto">
                                <img :src="modalImageSrc" :alt="modalTitle" class="w-full h-auto rounded-lg">
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        
        <div class="w-full lg:px-36 mt-12">
            <iframe class="w-full" src="<?php echo e(url('page-flipbook') . '?file_path=' . $data->dokumen); ?>" height="850px"
                title="Dokumen Flipbook"></iframe>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('custome-scripts'); ?>
    <script src="<?php echo e(asset('dflip/js/libs/jquery.min.js')); ?>" type="text/javascript"></script>
    <!-- Flipbook main Js file -->
    <script src="<?php echo e(asset('dflip/js/dflip.min.js')); ?>" type="text/javascript"></script>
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

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/arsipkepres/detail_arsip.blade.php ENDPATH**/ ?>