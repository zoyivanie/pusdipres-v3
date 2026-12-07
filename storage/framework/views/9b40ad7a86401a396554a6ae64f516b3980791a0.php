<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-20 p-0">
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div
            class="card w-full p-8 bg-[#d9eff8] rounded-xl overflow-hidden transition duration-300 ease-in-out relative flex flex-col">
            
            <a href="<?php echo e(route('arsip.khazanah.detail', $item->slug)); ?>" class="absolute inset-0 z-10"
                aria-label="Lihat detail: <?php echo e($item->judul); ?>">
            </a>
            
            <div class="relative h-full flex flex-col"> 
                
                <div
                    class="relative aspect-square mx-auto overflow-hidden flex-shrink-0">

                    <img src="<?php echo e(asset($item->thumbnail)); ?>" alt="<?php echo e($item->judul); ?>"
                        class="w-full h-full object-cover rounded-xl transition duration-300 transform hover:scale-105">
                </div>
                
                <div class="pt-10 flex flex-col text-center justify-between flex-grow">
                    
                    <div class="flex-grow">
                        <div>
                            <a href="<?php echo e(route('arsip.khazanah.detail', $item->slug)); ?>"
                                class="text-judul relative z-20 text-lg font-bold text-gray-800 leading-snug hover:text-[#008bd2] transition duration-150 ease-in-out block">
                                <?php echo e($item->judul); ?>

                            </a>
                        </div>
        
                        <div class="w-full text-justify mt-4 lg:pr-4">
                            <?php echo limitDescription($item->deskripsi, 181); ?>

                        </div>
                    </div>
                    
                    <p class="text-xs text-gray-400 mt-3 text-right flex-shrink-0">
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
<?php endif; ?><?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/fe/pages/arsipkepres/data_khazanah.blade.php ENDPATH**/ ?>