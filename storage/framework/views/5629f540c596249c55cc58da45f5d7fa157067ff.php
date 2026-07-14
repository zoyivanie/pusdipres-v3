<ul class="nav nav-pills mb-2 navbar-profile">
    <!-- account -->
    <li class="nav-item">
        <a class="nav-link active" href="<?php echo e(route('profile.index')); ?>" data-route="profile.index">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="feather feather-user font-medium-3 me-50">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <span class="fw-bold">Account</span>
        </a>
    </li>
    <!-- security -->
    <li class="nav-item">
        <a class="nav-link" href="<?php echo e(route('profile.security')); ?>" data-route="profile.security">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="feather feather-lock font-medium-3 me-50">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
            <span class="fw-bold">Security</span>
        </a>
    </li>
</ul>
<script src="<?php echo e(asset('assets/assets/js/jquery.min.js')); ?>"></script>
<script>
    $(() => {
        var navbar = $('.navbar-profile .nav-item .nav-link')
        navbar.removeClass('active')
        navbar.each(function() {
            let currentRoute = "<?php echo e(Route::currentRouteName()); ?>"
            let thisPage = $(this).data('route')
            if (currentRoute == thisPage) {
                $(this).addClass('active')
            }

        })
    })
</script>
<?php /**PATH /var/www/resources/views/pages/profile/navbar.blade.php ENDPATH**/ ?>