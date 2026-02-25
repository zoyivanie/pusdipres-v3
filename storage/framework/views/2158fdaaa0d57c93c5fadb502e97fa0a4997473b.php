
<?php $__env->startSection('custom-css'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <section id="main-section" class="main-section">
        <div class="flex items-center mb-8">
            <div class="border-l-4 border-[#FF2400] h-4 mr-2"></div>
            <h2 class="text-xl font-semibold">Tentang Pusdipres</h2>
        </div>
        <div class="w-full md:w-[90%] mb-[300px] text-justify text-[16px]">
            <p>
                <?php echo $about->content; ?>

            </p>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('custom-js'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/profil/about.blade.php ENDPATH**/ ?>