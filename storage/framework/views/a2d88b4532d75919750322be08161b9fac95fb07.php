<div class="grid grid-cols-1 **lg:grid-cols-2** gap-10 p-0">
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div onclick="window.location.href='<?php echo e(route('publikasi.event.detail',$item->slug)); ?>'"
            class="bg-[#E7EEF8] cursor-pointer rounded-xl overflow-hidden p-4 flex flex-col lg:flex-row items-start relative transition-all duration-300">

            
            <div
                class="w-full lg:w-2/5 flex-shrink-0 
                aspect-video sm:aspect-[4/3]
                lg:h-80 xl:h-90 **lg:h-32 xl:h-40** rounded-lg overflow-hidden mb-4 lg:mb-0 lg:mr-6">

                <img src="<?php echo e(asset('uploads/event/' . $item->thumbnail)); ?>" alt="<?php echo e($item->judul); ?>"
                    class="object-cover w-full h-full">
            </div>

            
            <div class="flex-grow flex flex-col justify-between w-full lg:w-3/5 relative h-full">

                
                <div class="flex flex-col items-start">
                    
                    <span
                        class="inline-block bg-white capitalize px-3 py-1 text-sm font-medium text-gray-900 border border-gray-900 rounded-full mb-3 self-start">
                        Event
                    </span>

                    
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">
                        <a href="<?php echo e(route('publikasi.event.detail', $item->slug)); ?>"
                            class="hover:text-gray-600"><?php echo e($item->judul); ?></a>
                    </h3>

                    
                    <p class="text-sm text-gray-500">
                        <?php echo e(dateIndo($item->tanggal_acara)); ?>

                    </p>
                    <div class="w-full py-4 text-justify pr-4">
                        <?php echo limitDescription($item->deskripsi); ?>

                    </div>
                </div>

                
                <a href="<?php echo e(route('publikasi.event.detail', $item->slug)); ?>"
                    class="w-8 h-8 flex items-center justify-center bg-white border-2 border-black rounded-full text-black hover:bg-black hover:text-white transition-colors mt-4 self-end 
                    lg:absolute lg:bottom-4 lg:right-4 lg:mt-0 lg:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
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
<?php /**PATH /var/www/resources/views/fe/pages/publikasi/event_data.blade.php ENDPATH**/ ?>