
<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo $__env->make('fe.parts.css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->yieldContent('custom-css'); ?>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar/index.global.min.js'></script>
    <!-- Memuat Tailwind CSS untuk styling responsif -->
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body>
    <!-- ============================================== -->
    <!-- 1. CONTAINER HEADER (FIXED) -->
    <!-- ============================================== -->
    <?php echo $__env->make('fe.parts.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- ============================================== -->
    <!-- CONTAINER UTAMA KONTEN -->
    <!-- ============================================== -->
    <main class="main-content"> 
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    
    

    <?php echo $__env->yieldPushContent('custome-scripts'); ?>
    <?php echo $__env->yieldContent('custom-js'); ?>


</body>

</html><?php /**PATH /var/www/resources/views/fe/home-without-footer.blade.php ENDPATH**/ ?>