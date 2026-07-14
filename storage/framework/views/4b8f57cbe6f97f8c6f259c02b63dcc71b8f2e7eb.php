<?php if($paginator->hasPages()): ?>
    <ul class="pagination pagination-circle" style="justify-content: center;">
        
        <?php if($paginator->onFirstPage()): ?>
            <li class="page-item disabled">
                <a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0" href="#" aria-label="Previous">
                    <span aria-hidden="true">«</span>
                </a>
            </li>
        <?php else: ?>
            <li class="page-item">
                <a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0 ajax-pagination-link" href="<?php echo e($paginator->previousPageUrl()); ?>" aria-label="Previous">
                    <span aria-hidden="true">«</span>
                </a>
            </li>
        <?php endif; ?>

        
        <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            
            <?php if(is_string($element)): ?>
                <li class="page-item disabled">
                    <a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0" href="#"><?php echo e($element); ?></a>
                </li>
            <?php endif; ?>

            
            <?php if(is_array($element)): ?>
                <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $paginator->currentPage()): ?>
                        <li class="page-item active">
                            <a style="background-color: #4B4B4D;" class="page-link border-0" href="#"><?php echo e($page); ?></a>
                        </li>
                    <?php else: ?>
                        <li class="page-item">
                            <a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0 ajax-pagination-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        
        <?php if($paginator->hasMorePages()): ?>
            <li class="page-item">
                <a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0 ajax-pagination-link" href="<?php echo e($paginator->nextPageUrl()); ?>" aria-label="Next">
                    <span aria-hidden="true">»</span>
                </a>
            </li>
        <?php else: ?>
            <li class="page-item disabled">
                <a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0" href="#" aria-label="Next">
                    <span aria-hidden="true">»</span>
                </a>
            </li>
        <?php endif; ?>
    </ul>
<?php endif; ?><?php /**PATH /var/www/resources/views/fe/pages/custom_paging_home.blade.php ENDPATH**/ ?>