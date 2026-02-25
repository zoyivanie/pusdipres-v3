    <div class="grid grid-cols-1 md:grid-cols-2 gap-20 p-0">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div
                class="card w-full p-10 bg-[#d9eff8] rounded-xl overflow-hidden transition duration-300 ease-in-out relative">
                <!-- 1. LINK ABSOLUT (Membuat seluruh kartu dapat diklik) -->
                <a href="<?php echo e(route('arsip.sumber-bantu.detail', $item->slug)); ?>" class="absolute inset-0 z-10"
                    aria-label="Lihat detail: <?php echo e($item->judul); ?>">
                </a>
                <div class="relative">
                    <!-- Gambar dengan rounded corners di atas dan cover -->
                    <div
                        class="relative 
                            w-[300px] h-[300px]         
                            sm:w-[300px] sm:h-[300px]  
                            md:w-[400px] md:h-[400px] 
                            lg:w-[500px] lg:h-[500px] 
                            mx-auto overflow-hidden
                            pt-8 lg:pt-10">
                        <!-- pt-0 adalah default, lg:pt-10 adalah override -->

                        <img src="<?php echo e(asset($item->thumbnail)); ?>" alt="<?php echo e($item->judul); ?>"
                            class="w-full h-full object-cover rounded-xl transition duration-300 transform hover:scale-105">
                    </div>
                    <!-- Konten Teks -->
                    <div class="pt-10 flex flex-col text-center justify-between h-80 lg:h-[250px]">
                        <div>
                            <!-- Judul/Caption -->
                            <a href="<?php echo e(route('arsip.sumber-bantu.detail', $item->slug)); ?>"
                                class="text-judul relative z-20 text-lg font-bold text-gray-800 leading-snug hover:text-[#008bd2] transition duration-150 ease-in-out block">
                                <?php echo e($item->judul); ?>

                            </a>
                        </div>

                        <!-- Tanggal dan Waktu (Kanan Bawah) -->
                        <p class="text-xs text-gray-400 mt-3 text-right">
                            <?php echo e(dateTimeIndo($item->created_at)); ?>

                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($items->isEmpty()): ?>
        <div class="flex flex-col items-center justify-center h-80">
            <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/not_found.png" alt="">

            <div class="text-sm text-gray-400">Data tidak ditemukan</div>
        </div>
    <?php endif; ?>
<?php /**PATH /var/www/resources/views/fe/pages/arsipkepres/data_sumber.blade.php ENDPATH**/ ?>