<div class="grid grid-cols-1 lg:grid-cols-2 gap-10 p-0">
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div
            class="bg-[#E7EEF8] rounded-xl overflow-hidden p-4 flex flex-col lg:flex-row items-start relative transition-all duration-300">
            
            <div class="w-full lg:w-2/5 flex-shrink-0 rounded-lg overflow-hidden mb-4 lg:mb-0 lg:mr-6">
                <?php
                    // Ambil record foto pertama
                    $fotoRecord = $item->fotos->first();
                    // Gunakan path dari kolom 'filename', jika kosong gunakan placeholder
                    $pathFoto = $fotoRecord ? $fotoRecord->filename : 'assets/images/no-image.png';
                ?>

                <img src="<?php echo e(asset($pathFoto)); ?>" alt="<?php echo e($item->judul); ?>"
                    class="object-cover w-full h-48 lg:h-40 xl:h-48 shadow-sm">
            </div>

            
            <div class="flex-grow flex flex-col justify-between w-full lg:w-3/5 relative h-full">
                <div class="flex flex-col items-start">
                    <span
                        class="inline-block bg-white capitalize px-3 py-1 text-sm font-medium text-gray-900 border border-gray-900 rounded-full mb-3">
                        Jasa Presiden
                    </span>

                    <h3 class="text-lg font-semibold text-gray-900 mb-1">
                        <a href="<?php echo e(route('publikasi.jaspres.detail', $item->id)); ?>" class="hover:text-gray-600">
                            <?php echo e($item->judul); ?>

                        </a>
                    </h3>

                    
                    <div class="text-sm text-gray-600 line-clamp-2">
                        <?php echo Str::limit(strip_tags($item->deskripsi), 100); ?>

                    </div>
                </div>

                
                <a href="<?php echo e(route('publikasi.jaspres.detail', $item->id)); ?>"
                    class="w-8 h-8 flex items-center justify-center bg-white border-2 border-black rounded-full text-black hover:bg-black hover:text-white transition-colors mt-4 self-end lg:absolute lg:bottom-0 lg:right-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
        <div class="text-sm text-gray-400">Data tidak ditemukan</div>
    </div>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/fe/pages/publikasi/jasa_presiden_data.blade.php ENDPATH**/ ?>