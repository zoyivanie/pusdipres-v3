<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
    <meta name="author" content="AGRO BI-CORP">
    <title>Login - <?php echo e(env('APP_NAME')); ?></title>
    
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('assets-fe')); ?>/images/anri/logo-anri-2.png">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600"
        rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/vendors.min.css">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/css/colors.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/css/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/css/themes/bordered-layout.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/css/themes/semi-dark-layout.css">

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('assets')); ?>/app-assets/css/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('assets')); ?>/app-assets/css/plugins/forms/form-validation.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/css/pages/authentication.css">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/assets/css/style.css">
    <?php echo RecaptchaV3::initJs(); ?>


    <!-- END: Custom CSS-->

</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern blank-page navbar-floating footer-static  " data-open="click"
    data-menu="vertical-menu-modern" data-col="blank-page">
    <!-- BEGIN: Content-->
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <div class="auth-wrapper auth-cover">
                    <div class="auth-inner row m-0">
                        <!-- /Brand logo-->
                        <!-- Left Text-->
                        <div class="d-none d-lg-flex col-lg-8 align-items-center p-5"
                            style="background: linear-gradient(rgba(0, 0, 0, 0.137), rgba(0, 0, 0, 0.137)), url('<?php echo e(asset('assets-fe')); ?>/images/auth-2.jpg'); background-size: cover;">
                            <div class="row">
                                <div class="col-12 w-100 d-lg-flex align-items-center justify-content-center px-5">

                                    
                                </div>
                                
                            </div>
                        </div>
                        <!-- /Left Text-->
                        <!-- Login-->
                        <div class="d-flex col-lg-4 align-items-center auth-bg px-2 p-lg-5">
                            <div class="col-12 col-sm-8 col-md-6 col-lg-12 px-xl-2 mx-auto">
                                <center>
                                    <img class="img-fluid mb-5"
                                        src="<?php echo e(asset('assets-fe')); ?>/images/anri/logo-anri.png" style="height: 100px"
                                        alt="Login V2" />
                                </center>
                                <h2 class="card-title fw-bold mb-1">Selamat Datang! 👋</h2>
                                <p class="card-text mb-2">Silakan masuk ke akun Anda </p>

                                <form class="auth-login-form mt-2" action="<?php echo e(route('login.post.admin')); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php if(session('error')): ?>
                                        <div class="demo-spacing-0 mb-2">
                                            <div class="alert alert-danger mt-1 alert-validation-msg" role="alert">
                                                <div class="alert-body d-flex align-items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14"
                                                        height="14" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" class="feather feather-info me-50">
                                                        <circle cx="12" cy="12" r="10">
                                                        </circle>
                                                        <line x1="12" y1="16" x2="12"
                                                            y2="12"></line>
                                                        <line x1="12" y1="8" x2="12.01"
                                                            y2="8"></line>
                                                    </svg>
                                                    <span> <strong>Login Gagal</strong>. <?php echo e(session('error')); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <div class="mb-1">
                                        <label class="form-label" for="login-email">Email</label>
                                        <input class="form-control" id="login-email" type="text" name="email"
                                            placeholder="john@example.com" aria-describedby="login-email"
                                            autofocus="" tabindex="1" />
                                    </div>
                                    <div class="mb-1">
                                        <div class="d-flex justify-content-between">
                                            <label class="form-label" for="login-password">Password</label><a
                                                href="auth-forgot-password-cover.html">
                                                
                                            </a>
                                        </div>
                                        <div class="input-group input-group-merge form-password-toggle">
                                            <input class="form-control form-control-merge" id="login-password"
                                                type="password" name="password" placeholder="············"
                                                aria-describedby="login-password" tabindex="2" /><span
                                                class="input-group-text cursor-pointer"><i
                                                    data-feather="eye"></i></span>
                                        </div>
                                    </div>
                                    
                                    <?php echo RecaptchaV3::field('register'); ?>

                                    <button class=" btn btn-primary w-100">Masuk</button>

                                </form>
                                
                                <div class="divider my-2">
                                    <div class="divider-text">-</div>
                                </div>
                                
                            </div>
                        </div>
                        <!-- /Login-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Content-->




    <!-- BEGIN: Vendor JS-->
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
    <!-- END: Page Vendor JS-->
    <!-- BEGIN: Theme JS-->
    <script src="<?php echo e(asset('assets')); ?>/app-assets/js/core/app-menu.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/js/core/app.js"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <script src="<?php echo e(asset('assets')); ?>/app-assets/js/scripts/pages/auth-login.js"></script>
    <script></script>
    <!-- END: Page JS-->


    <script>
        $(window).on('load', function() {
            if (feather) {
                feather.replace({
                    width: 14,
                    height: 14
                });
            }


        })
    </script>
</body>
<!-- END: Body-->

</html>
<?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/pages/auth/login.blade.php ENDPATH**/ ?>