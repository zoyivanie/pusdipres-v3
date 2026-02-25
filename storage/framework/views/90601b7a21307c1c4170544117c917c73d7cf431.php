<?php if($paginator->hasPages()): ?>
    
    <div class="flex items-center space-x-2 flex-wrap gap-y-2">

        
        <?php if($paginator->onFirstPage()): ?>
            
            <span
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-400 bg-gray-100 rounded-full shadow-sm cursor-not-allowed">
                <span aria-hidden="true">«</span>
            </span>
        <?php else: ?>
            
            <a href="<?php echo e($paginator->appends(request()->query())->previousPageUrl()); ?>" aria-label="Previous"
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-full shadow-sm hover:bg-black hover:text-white">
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
                            class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-white bg-black border border-black rounded-full shadow-sm">
                            <?php echo e($page); ?>

                        </span>
                    <?php else: ?>
                        
                        <a class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-full shadow-sm hover:bg-black hover:text-white ajax-pagination-link"
                            href="<?php echo e(secure_url($paginator->appends(request()->query())->url($page))); ?>">
                            <?php echo e($page); ?>

                        </a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        
        <?php if($paginator->hasMorePages()): ?>
            
            <a class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-full shadow-sm hover:bg-black hover:text-white ajax-pagination-link"
                href="<?php echo e(secure_url($paginator->appends(request()->query())->nextPageUrl())); ?>" aria-label="Next">
                <span aria-hidden="true">»</span>
            </a>
        <?php else: ?>
            
            <span
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-400 bg-gray-100 rounded-full shadow-sm cursor-not-allowed">
                <span aria-hidden="true">»</span>
            </span>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/fe/pages/custom_paging_2.blade.php ENDPATH**/ ?>