<?php $__env->startSection('custom-css'); ?>
    <?php echo RecaptchaV3::initJs(); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('include.partial.modal_notif', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <section id="main-section" class="main-section">
        <div class="bg-white mb-[100px]">

            <div class="flex items-center p-4">
                <a href="/">
                    <svg class="w-6 h-6 text-gray-800 cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <h1 class="ml-4 text-xl font-semibold text-gray-800">Permintaan Studi</h1>
            </div>

            <div class="flex flex-col items-center justify-center p-6 text-center">
                <?php if(!Auth::check()): ?>
                    <div class="p-2 mb-8 bg-red-500 rounded-full">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </div>
                    <p class="mb-10 text-xl font-medium text-gray-600">
                        Mohon daftar/masuk ke akunmu terlebih dahulu <br>sebelum mengajukan permintaan studi
                    </p>
                    <div class="flex space-x-4">
                        <a href="<?php echo e(route('register')); ?>"
                            class="w-full sm:w-auto px-6 py-3 bg-black text-white text-base rounded-xl
                                            border !border-black hover:bg-white hover:!text-black hover:border-black
                                            transition duration-200 focus:outline-none mr-2">
                            Daftar
                        </a>
                        <a href="<?php echo e(route('login')); ?>"
                            class="w-full sm:w-auto px-6 py-3 bg-black text-white text-base rounded-xl
                                            border !border-black hover:bg-white hover:!text-black hover:border-black
                                            transition duration-200 focus:outline-none">
                            Login
                        </a>
                    </div>
                <?php else: ?>
                    <?php if(!auth()->user()->is_active): ?>
                        
                        <div class="p-2 mb-8 bg-yellow-400 rounded-full">
                            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z">
                                </path>
                            </svg>
                        </div>
                        <p class="mb-6 text-xl font-medium text-gray-600">
                            Akun Anda sedang menunggu verifikasi dari admin. <br>
                            Anda belum dapat mengajukan permintaan studi.
                        </p>
                        <p class="text-sm text-gray-400">Silakan hubungi admin jika proses verifikasi terlalu lama.</p>
                    <?php else: ?>
                        
                        <div class="relative w-full px-8">
                            <h2 class="text-lg font-semibold text-gray-800 mb-4 text-left">Keperluan Studi</h2>

                            <form action="<?php echo e(route('layanan.publik.permintaan-studi.store')); ?>" method="POST"
                                id="form_permintaan_studi" class="flex flex-col md:flex-row items-start md:items-end gap-4">
                                <?php echo csrf_field(); ?>
                                <?php echo view('honeypot::honeypotFormFields'); ?>

                                <div class="w-full lg:max-w-xs flex flex-col">

                                    <?php if(session('success')): ?>
                                        <div class="p-3 mb-4 text-sm text-green-700 bg-green-100 rounded-lg border border-green-200"
                                            role="alert">
                                            <strong>Sukses!</strong> Permintaan telah terkirim.
                                            <div>Kami akan segera menghubungi Anda. Pastikan kontak Anda aktif.</div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if(session('error') || $errors->any()): ?>
                                        <div class="p-3 mb-4 text-sm text-red-700 bg-red-100 rounded-lg border border-red-200"
                                            role="alert">
                                            <strong>Gagal!</strong>
                                            <?php echo e(session('error') ?? 'Mohon pilih keperluan studi terlebih dahulu.'); ?>

                                        </div>
                                    <?php endif; ?>

                                    <div class="relative">
                                        <select
                                            class="w-full text-sm px-4 py-3 border <?php $__errorArgs = ['keperluan_studi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php else: ?> border-gray-300 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black"
                                            name="keperluan_studi" id="keperluan_studi">
                                            <option value="">Pilih</option>
                                            <option value="essay">Essay</option>
                                            <option value="jurnal">Jurnal</option>
                                            <option value="skripsi">Skripsi</option>
                                            <option value="tesis">Tesis</option>
                                            <option value="disertasi">Disertasi</option>
                                        </select>
                                    </div>
                                </div>

                                <button type="submit"
                                    class="w-full sm:w-auto px-6 py-3 bg-black text-white text-base rounded-xl border border-black hover:bg-white hover:text-black transition duration-200 focus:outline-none mb-[2px]">
                                    Kirim
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('custome-scripts'); ?>
    <script>
        // --- FUNGSI MODAL NOTIF (DIBIARKAN) ---
        function openNotifModal(message) {
            const modal = document.getElementById('notifModal');
            const modalMessageElement = document.getElementById('modal-message');

            const displayMessage = message || 'Maaf, Daftarkan akunmu dahulu ya sebelum membuat jadwal kunjungan.';

            if (modalMessageElement) {
                modalMessageElement.innerHTML = displayMessage;
            }

            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeNotifModal() {
            const modal = document.getElementById('notifModal');

            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/fe/pages/layanan-publik/permintaan-studi/index.blade.php ENDPATH**/ ?>