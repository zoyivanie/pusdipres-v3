
<?php $__env->startSection('custom-css'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <section id="main-section" class="main-section">
        <div class="flex items-center mb-8">
            <div class="border-l-4 border-[#FF2400] h-4 mr-2"></div>
            <h2 class="text-xl font-semibold">Lokasi Kami</h2>
        </div>
        <div class="flex flex-col md:flex-row gap-8 mb-[300px]">

            <!-- Kolom Peta (W-3/5) -->
            <div class="w-full h-[350px] md:w-3/5 bg-gray-200 flex items-center justify-center border border-gray-200 rounded-xl"
                style="aspect-ratio: 4 / 3;">
                <!-- Menggunakan style inline kustom untuk aspect ratio di v4 -->
                <iframe class="w-full h-full border-0 rounded-xl" src="<?php echo $maps->content; ?>" allowfullscreen=""
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <!-- Kolom Informasi Kontak (W-2/5) -->
            <div class="w-full md:w-2/5 flex flex-col space-y-6 text-gray-700">

                <!-- Telepon -->
                <div class="flex items-start space-x-3 text-gray-700">
                    <!-- Warna SVG diubah ke text-gray-900 (black yang lebih aman) -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 flex-shrink-0 text-gray-900" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-7.5-7.5A19.79 19.79 0 0 1 1.03 4.18 2 2 0 0 1 3.05 2h3c.6 0 1.15.34 1.39.88l1.84 4.14a1.99 1.99 0 0 1-.98 2.37l-2.6 1.3a15.82 15.82 0 0 0 7.37 7.37l1.3-2.6a1.99 1.99 0 0 1 2.37-.98l4.14 1.84c.54.24.88.79.88 1.39v3z" />
                    </svg>
                    <span class="text-sm leading-relaxed mt-0.5"><?php echo $telp->content; ?></span>
                </div>

                <!-- Email -->
                <div class="flex items-start space-x-3 text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 flex-shrink-0 text-gray-900" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <!-- Mengubah pt-0.5 dan text-sm ke text-base yang lebih standar -->
                    <span class="text-sm leading-relaxed mt-0.5"><?php echo e($email->content); ?></span>
                </div>

                <!-- Jam Kerja -->
                <div class="flex items-start space-x-3 text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 flex-shrink-0 text-gray-900" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span class="text-sm leading-relaxed mt-0.5"><?php echo e($jam_kerja->content); ?></span>
                </div>

                <!-- Alamat -->
                <div class="flex items-start space-x-3 text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 flex-shrink-0 text-gray-900" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <p class="text-sm leading-relaxed mt-0.5">
                        <?php echo $alamat->content; ?>

                    </p>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('custom-js'); ?>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/vendors.min.js"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/profil/kontak.blade.php ENDPATH**/ ?>