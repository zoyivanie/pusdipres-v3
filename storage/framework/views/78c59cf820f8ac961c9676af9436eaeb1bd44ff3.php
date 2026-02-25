<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div
            class="flex flex-col sm:flex-row items-stretch bg-[#E7EEF8] rounded-lg overflow-hidden ring-1 ring-black p-4">

            
            <div class="w-full sm:w-1/2 flex items-center justify-center aspect-video sm:aspect-[4/3]">
                <a class="w-full h-full" href="<?php echo e(route('pameran.cagar-budaya.detail', $item->slug)); ?>">
                    <img src="<?php echo e(asset($item->thumbnail)); ?>" alt="<?php echo e($item->judul); ?>"
                        class="w-full h-full object-cover rounded-lg ">
                </a>
            </div>

            
            <div class="w-full sm:w-1/2 pl-4 sm:pl-6 flex flex-col justify-between">
                <div class="w-full">
                    <p class="text-sm text-gray-500 mb-1 inline-block pb-1">
                        <?php echo e(dateTimeIndo($item->created_at)); ?>

                    </p>
                    <h2 class="text-md font-semibold leading-tight">
                        <?php echo $item->judul; ?>

                    </h2>
                </div>

                <div class="self-end mt-4 sm:mt-0">
                    <a href="<?php echo e(route('pameran.cagar-budaya.detail', $item->slug)); ?>"
                        class="inline-flex items-center justify-center w-10 h-10 bg-black text-white rounded-full hover:bg-white transition-colors group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="14" viewBox="0 0 17 14"
                            fill="none">
                            <path
                                d="M2.78747 0.53173C2.48853 0.197846 2.07972 0.00663785 1.65099 0.000169578C1.22226 -0.00629869 0.808725 0.172503 0.501356 0.49724C0.193987 0.821977 0.0179639 1.26605 0.0120093 1.73176C0.00605475 2.19748 0.170657 2.64669 0.469604 2.98057L4.18455 6.92976L0.469604 10.879C0.320803 11.0393 0.202695 11.23 0.122096 11.4402C0.0414962 11.6503 0 11.8757 0 12.1034C0 12.331 0.0414962 12.5564 0.122096 12.7666C0.202695 12.9767 0.320803 13.1675 0.469604 13.3278C0.617191 13.4894 0.792779 13.6177 0.98624 13.7053C1.1797 13.7928 1.38721 13.8379 1.59679 13.8379C1.80637 13.8379 2.01387 13.7928 2.20734 13.7053C2.4008 13.6177 2.57639 13.4894 2.72397 13.3278L7.48672 8.15418C7.63552 7.99386 7.75363 7.80313 7.83423 7.59298C7.91483 7.38283 7.95632 7.15742 7.95632 6.92976C7.95632 6.7021 7.91483 6.4767 7.83423 6.26654C7.75363 6.05639 7.63552 5.86566 7.48672 5.70534L2.78747 0.53173ZM16.2819 5.70534L11.5192 0.53173C11.2202 0.206993 10.8148 0.024558 10.392 0.024558C9.96922 0.024558 9.56376 0.206993 9.26481 0.53173C8.96586 0.856467 8.79792 1.2969 8.79792 1.75615C8.79792 2.2154 8.96586 2.65584 9.26481 2.98057L12.9163 6.92976L9.26481 10.879C9.11601 11.0393 8.9979 11.23 8.9173 11.4402C8.8367 11.6503 8.79521 11.8757 8.79521 12.1034C8.79521 12.331 8.8367 12.5564 8.9173 12.7666C8.9979 12.9767 9.11601 13.1675 9.26481 13.3278C9.4124 13.4894 9.58799 13.6177 9.78145 13.7053C9.97491 13.7928 10.1824 13.8379 10.392 13.8379C10.6016 13.8379 10.8091 13.7928 11.0025 13.7053C11.196 13.6177 11.3716 13.4894 11.5192 13.3278L16.2819 8.15418C16.435 7.99847 16.5581 7.81136 16.6442 7.60367C16.7303 7.39598 16.7776 7.17182 16.7835 6.94414C16.7894 6.71645 16.7538 6.48975 16.6786 6.27713C16.6034 6.0645 16.4902 5.87017 16.3454 5.70534H16.2819Z"
                                class="fill-white group-hover:fill-black" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</div>
<?php if($items->isEmpty()): ?>
    <div
        class="flex flex-col items-center justify-center h-80">
        <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/not_found.png" alt="">

        <div class="text-sm text-gray-400">Data tidak ditemukan</div>
    </div>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/fe/pages/pameran_arsip/pameran_arsip_cagar_budaya_data.blade.php ENDPATH**/ ?>