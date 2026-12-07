
<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo $__env->make('fe.parts.css2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->yieldContent('custom-css'); ?>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar/index.global.min.js'></script>

</head>

<body>
    <!-- ============================================== -->
    <!-- 1. CONTAINER HEADER (FIXED) -->
    <!-- ============================================== -->
    

    <!-- ============================================== -->
    <!-- CONTAINER UTAMA KONTEN -->
    <!-- ============================================== -->
    <main class="main-content-2"> 
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    
    

    <?php echo $__env->yieldPushContent('custome-scripts'); ?>


</body>

</html><?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/fe/home-without-header-footer.blade.php ENDPATH**/ ?>