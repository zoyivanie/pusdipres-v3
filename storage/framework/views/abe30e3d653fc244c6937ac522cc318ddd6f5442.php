<?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div
        class="bg-[#E7EEF8] rounded-xl overflow-hidden p-4 flex flex-col lg:flex-row items-start relative transition-all duration-300">

        
        <div
            class="w-full lg:w-2/5 flex-shrink-0
                aspect-video sm:aspect-[4/3]
                lg:h-80 xl:h-90 **lg:h-32 xl:h-40** rounded-lg overflow-hidden mb-4 lg:mb-0 lg:mr-6">

            <img src="<?php echo e($result['thumbnail']); ?>" alt="<?php echo e($result['judul']); ?>" class="object-cover w-full h-full">
        </div>

        
        <div class="flex-grow flex flex-col justify-between w-full lg:w-3/5 relative h-full">

            
            <div class="flex flex-col items-start">
                
                <span
                    class="inline-block bg-white capitalize px-3 py-1 text-sm font-medium text-gray-900 border border-gray-900 rounded-full mb-3 self-start">
                    <?php echo e($result['badges']); ?>

                </span>

                
                <h3 class="text-lg font-semibold text-gray-900 mb-1">
                    <a href="<?php echo e($result['link_detail']); ?>" class="hover:text-gray-600"><?php echo e($result['judul']); ?></a>
                </h3>

                
                <p class="text-sm text-gray-500">
                    <?php echo e($result['tanggal']); ?>

                </p>
                <div class="w-full py-4 text-justify pr-4">
                    <?php echo limitDescription($result['desc']); ?>

                </div>
            </div>

            
            <a href="<?php echo e($result['link_detail']); ?>"
                class="w-8 h-8 flex items-center justify-center bg-white border-2 border-black rounded-full text-black hover:bg-black hover:text-white transition-colors mt-4 self-end
                    lg:absolute lg:bottom-4 lg:right-4 lg:mt-0 lg:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3">
                    </path>
                </svg>
            </a>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php if(count($result) == 0): ?>
    <div class="flex flex-col items-center justify-center h-80">
        <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/not_found.png" alt="">

        <div class="text-sm text-gray-400">Data tidak ditemukan</div>
    </div>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/fe/search_data.blade.php ENDPATH**/ ?>