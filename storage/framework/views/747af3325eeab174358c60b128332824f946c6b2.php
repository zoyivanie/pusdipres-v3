<?php if($paginator->hasPages()): ?>
    <div class="flex items-center space-x-2 flex-wrap gap-y-2">

        
        <?php if($paginator->onFirstPage()): ?>
            <span
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-400 bg-gray-100 rounded-[10px] shadow-sm cursor-not-allowed">
                <span aria-hidden="true">«</span>
            </span>
        <?php else: ?>
            <a href="<?php echo e($paginator->previousPageUrl()); ?>" aria-label="Previous"
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-700 bg-white border border-gray-300 shadow-sm rounded-[10px] hover:bg-black hover:text-white ajax-pagination-link">
                <span aria-hidden="true">«</span>
            </a>
        <?php endif; ?>

        
        <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            
            <?php if(is_string($element)): ?>
                <span class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-500">
                    <?php echo e($element); ?>

                </span>
            <?php endif; ?>

            
            <?php if(is_array($element)): ?>
                <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $paginator->currentPage()): ?>
                        <span aria-current="page"
                            class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-white bg-black border border-black rounded-[10px] shadow-sm">
                            <?php echo e($page); ?>

                        </span>
                    <?php else: ?>
                        <a href="<?php echo e($url); ?>"
                            class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-[10px] shadow-sm hover:bg-black hover:text-white ajax-pagination-link">
                            <?php echo e($page); ?>

                        </a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        
        <?php if($paginator->hasMorePages()): ?>
            <a href="<?php echo e($paginator->nextPageUrl()); ?>" aria-label="Next"
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-[10px] shadow-sm hover:bg-black hover:text-white ajax-pagination-link">
                <span aria-hidden="true">»</span>
            </a>
        <?php else: ?>
            <span
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-400 bg-gray-100 rounded-[10px] shadow-sm cursor-not-allowed">
                <span aria-hidden="true">»</span>
            </span>
        <?php endif; ?>
    </div>
<?php endif; ?><?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/fe/pages/custom_paging.blade.php ENDPATH**/ ?>