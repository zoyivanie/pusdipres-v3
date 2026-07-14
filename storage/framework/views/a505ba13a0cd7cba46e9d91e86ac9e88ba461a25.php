<div class="flipbook" id="flipbook">
    <?php $__currentLoopData = $flipbook['images']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="page page-image" id="page<?php echo e($loop->iteration); ?>">
            <img src="<?php echo e(asset($item)); ?>" alt="Page <?php echo e($loop->iteration); ?>">
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <button id="prevBtn"><i class="bi bi-arrow-left"></i></button>
    <button id="nextBtn"><i class="bi bi-arrow-right"></i></button>
    
    
</div>
<div class="page-info mt-10" id="pageInfo">Page 1 of <?php echo e($flipbook['totalPages']); ?></div>

<?php /**PATH /var/www/resources/views/fe/pages/arsipkepres/_flippage.blade.php ENDPATH**/ ?>