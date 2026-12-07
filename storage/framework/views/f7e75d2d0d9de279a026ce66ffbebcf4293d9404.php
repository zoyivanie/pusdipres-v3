<nav
    class="header-navbar navbar navbar-expand-lg align-items-center floating-nav navbar-light navbar-shadow container-xxl">
    <div class="navbar-container d-flex content">
        <div class="bookmark-wrapper d-flex align-items-center">
            <ul class="nav navbar-nav d-xl-none">
                <li class="nav-item"><a class="nav-link menu-toggle" href="#"><i class="ficon"
                            data-feather="menu"></i></a></li>
            </ul>
            <nav aria-label="breadcrumb" class="d-xs-none">
                <ol class="breadcrumb ms-1">
                   
                    <?php echo $__env->yieldContent('breadcrumb'); ?>
                    <?php if(!empty(menuActive())): ?>
                        <?php if(menuActive()->parent != null): ?>
                            <li class="breadcrumb-item"><a href="javascript:void(0)"
                                    class="fw-bold"><?php echo e(menuActive()->parent->name); ?></a></li>
                        <?php endif; ?>
                        <li class="breadcrumb-item active" class="fw-bold" aria-current="page">
                            <?php echo e(menuActive() != null ? menuActive()->name : '-'); ?></li>
                    <?php endif; ?>

                </ol>
            </nav>
        </div>
        <ul class="nav navbar-nav align-items-center ms-auto">
            
            <?php echo $__env->make('include.partial._user_menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </ul>
    </div>
</nav>
<?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/include/navbar.blade.php ENDPATH**/ ?>