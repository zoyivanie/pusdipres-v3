<?php $__env->startSection('custom-css'); ?>
    <?php echo RecaptchaV3::initJs(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <!--
    ======================================================================
    MAIN LAYOUT - FULL SCREEN LOGIN (min-h-screen)
    ======================================================================
    -->
    <main class="flex relative min-h-screen">
        <div class="login-wrapper relative w-full min-h-screen lg:flex">
            <div class="login-image absolute inset-0 lg:relative lg:w-1/2 lg:h-screen overflow-hidden">
                <img class="object-cover w-full h-full"
                    src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/loginnew.png"
                    alt="login-image" loading="lazy">
                <div class="absolute top-10 inset-x-0 p-4 z-4
                flex flex-col items-center space-y-2 sm:space-y-4
                lg:flex-row lg:space-x-4 lg:space-y-0 lg:left-10 lg:right-auto lg:items-center">

                    <img class="w-20 h-20 sm:w-16 sm:h-16 object-cover rounded-md"
                        src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/logo-anri.png"
                        alt="Logo ANRI"
                        onerror="this.onerror=null;this.src='https://placehold.co/100x100/ffffff/000000?text=Logo'">

                    <h1 class="text-white text-base font-bold max-w-[200px] sm:max-w-xs leading-tight drop-shadow-md text-center lg:text-left lg:leading-tight sm:text-lg sm:text-center">
                        Pusat Studi Arsip Statis Kepresidenan
                    </h1>
                </div>
            </div>

            <div class="form-container absolute inset-0 lg:relative lg:w-1/2 flex justify-center items-start lg:items-center z-5 p-6 bg-transparent lg:bg-gray-50 lg:h-screen pt-56 lg:pt-6 overflow-y-auto">
                <div class="w-full max-w-md">
                    <div class="bg-white p-8 md:p-10 rounded-xl shadow-2xl w-full">
                        
                        <?php if(session('error')): ?>
                            <!-- Alert Box -->
                            <div id="alert-login-gagal" class="max-w-sm w-full bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-md shadow-md mb-10" role="alert">
                                <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <p><strong>Login gagal!</strong> <?php echo e(session('error')); ?></p>
                                </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="flex justify-end mb-20">
                            <button onclick="window.location.href='<?php echo e(route('register')); ?>'" type="button" class="w-[100px] py-2 mt-3 bg-black text-white text-base  rounded-xl
                                border !border-black hover:bg-white hover:!text-black hover:border-black
                                transition duration-200 focus:outline-none">
                                Daftar
                            </button>
                        </div>

                        <form id="logform" name="login-form" class="space-y-6" action="<?php echo e(route('login.post')); ?>" method="post">
                            <?php echo csrf_field(); ?>
                            <?php echo view('honeypot::honeypotFormFields'); ?>
                            <div>
                                <label for="email" class="block text-base font-semibold text-gray-900 mb-1">Email</label>
                                <input type="email" id="email"  name="email"
                                    class="w-full p-3 border border-black rounded-lg text-sm text-gray-700 placeholder:text-gray-500 transition duration-150 focus:outline-none focus:ring-1 focus:ring-black"
                                    placeholder="Masukkan Email" required>
                            </div>

                            <div>
                                <label for="password" class="block text-base font-semibold text-gray-900 mb-1">Password</label>
                                <input type="password" id="password" name="password"
                                    class="w-full p-3 border border-gray-600 rounded-lg text-sm text-gray-700 placeholder:text-gray-500 transition duration-150 focus:outline-none focus:ring-1 focus:ring-black"
                                    placeholder="Masukkan Password" required>
                            </div>

                            <div class="flex flex-col items-start pt-2">
                                <p class="text-xs text-gray-600 mb-1">
                                    Jika belum memiliki akun daftar dulu ya
                                </p>
                                <a href="/forgot-password" class="text-xs text-[#008bd2] font-medium hover:none mt-1">
                                    Lupa Password ?
                                </a>
                                <?php echo RecaptchaV3::field('register'); ?>

                            </div>

                            <div class="flex justify-end mb-2">
                                <button type="submit" class="w-[80px] py-2 mt-3 bg-black text-white text-base  rounded-xl
                                    border !border-black hover:bg-white hover:!text-black hover:border-black
                                    transition duration-200 focus:outline-none">
                                    Login
                                </button>
                            </div>
                        </form>

                        <div id="statusMessage" class="mt-4 p-3 rounded-lg hidden text-sm" role="alert"></div>
                    </div>
                </div>
            </div>

        </div>
    </main>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom-js'); ?>
<script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/vendors.min.js"></script>
<script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
<script>
    $(document).ready(function () {
        loginFormValidation();
    });

    function loginFormValidation() {

        let addForm = $('#logform');
        addForm.validate({
            rules: {
                email: {
                    required: true,
                    email: true
                },
                password: {
                    required: true
                }
            },
            messages: {
                email: {
                    required: "Email tidak boleh kosong",
                    email: "Email tidak valid"
                },
                password: {
                    required: "Password tidak boleh kosong"
                }
            },
            errorPlacement: function (error, element) {
                // Do not display individual error messages
            },
            invalidHandler: function (event, validator) {
                let errors = validator.numberOfInvalids();
                if (errors) {
                    console.log(validator.errorList);
                    let firstError = validator.errorList[0].message;
                    let message = '<div class="alert alert-danger">' + firstError + '</div>';
                    $('#form-errors').html(message);
                }

                // scroll to top to show form errors
                $('html, body').animate({
                    scrollTop: $('#form-errors').offset().top - 100
                }, 500);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid').removeClass('is-valid');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid').addClass('is-valid');
            }
        });
    }
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('fe.home-without-header-footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/fe/pages/auth/login.blade.php ENDPATH**/ ?>