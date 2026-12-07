<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item me-auto">
                    <span class="brand-logo">
                        <img src="<?php echo e(asset('assets-fe')); ?>/images/anri/logo-anri.png" style="max-width: 120px !important" alt="">
                    </span>
                    
                </a>
            </li>
            <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pe-0" data-bs-toggle="collapse"><i
                        class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i><i
                        class="d-none d-xl-block collapse-toggle-icon font-medium-4  text-primary" data-feather="disc"
                        data-ticon="disc"></i></a></li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <?php $__currentLoopData = appMenu(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(count($item->children) > 0): ?>
                    <li class="nav-item has-sub <?php echo e(Request::is($item->url . '*') ? 'sidebar-group-active open' : ''); ?>">
                        <a class="d-flex align-items-center" href="#"><i
                                data-feather="<?php echo e($item->icon); ?>"></i><span class="menu-title text-truncate"
                                data-i18n="Dashboards"><?php echo e($item->name); ?></span></a>
                        <ul class="menu-content">
                            <?php $__currentLoopData = $item->childrenWithMenuRole; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php try { ?>
                                <li class="<?php echo e(Request::is($child->url . '*') ? 'active' : ''); ?>"><a
                                        class="d-flex align-items-center" href="<?php echo e(route($child->route_name)); ?>"><i
                                            data-feather="circle"></i><span class="menu-item text-truncate"
                                            data-i18n="Analytics"><?php echo e($child->name); ?></span></a>
                                </li>
                                <?php } catch (\Exception $e) { ?>
                                <li class="<?php echo e(Request::is($child->url . '*') ? 'active' : ''); ?>"><a
                                        class="d-flex align-items-center" href=""><i
                                            data-feather="circle"></i><span class="menu-item text-truncate"
                                            data-i18n="Analytics"><?php echo e($child->name); ?></span></a>
                                </li>
                                <?php } ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </li>
                <?php else: ?>
                    <?php if(!empty($item->route_name)): ?>
                        <li class="nav-item <?php echo e(Request::is($item->url . '*') ? 'active' : ''); ?>"><a
                                href="<?php echo e(route($item->route_name)); ?>" class="d-flex align-items-center"><i
                                    data-feather="<?php echo e($item->icon); ?>"></i><span
                                    class="menu-title text-truncate"><?php echo e($item->name); ?></span></a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item <?php echo e(Request::is($item->url . '*') ? 'active' : ''); ?>"><a
                                href="<?php echo e(url($item->url)); ?>" class="d-flex align-items-center"><i
                                    data-feather="<?php echo e($item->icon); ?>"></i><span
                                    class="menu-title text-truncate"><?php echo e($item->name); ?></span></a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>

    </div>
</div>


</div>
<?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/include/sidebar.blade.php ENDPATH**/ ?>