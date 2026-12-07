<li class="nav-item dropdown dropdown-user"><a class="nav-link dropdown-toggle dropdown-user-link" id="dropdown-user"
        href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <div class="user-nav d-sm-flex d-none"><span class="user-name fw-bolder"><?php echo e(auth()->user()->name); ?></span><span
                class="user-status"><?php echo e(auth()->user()->roles[0]->name); ?></span></div><span class="avatar"><img
                class="round"
                src="<?php echo e(auth()->user()->profile == null ? url('no-image.png') : url('profiles/' . auth()->user()->profile)); ?>"
                alt="avatar" height="40" width="40"><span class="avatar-status-online"></span></span>
    </a>
    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-user">
        <a class="dropdown-item" href="<?php echo e(route('profile.index')); ?>"><i class="me-50" data-feather="user"></i>
            Profile</a>
        <a class="dropdown-item" href="<?php echo e(route('logout')); ?>"><i class="me-50" data-feather="power"></i> Logout</a>
    </div>
</li>
<?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/include/partial/_user_menu.blade.php ENDPATH**/ ?>