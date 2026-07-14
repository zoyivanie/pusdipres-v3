
<?php $__env->startSection('custom-css'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <section id="main-section" class="main-section">
        <div class="flex items-center mb-8">
            <div class="border-l-4 border-[#FF2400] h-4 mr-2"></div>
            <h2 class="text-xl font-semibold">Struktur Organisasi</h2>
        </div>
        <div class="w-full text-center">
            <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/struktur-organisasi.png" 
                class="inline-block 
                        w-full md:w-[758px] 
                        h-auto md:h-[616px] 
                        mx-auto flex-shrink-0" 
                alt="Struktur Organisasi ANRI">
        </div>
        <div class="flex flex-col md:flex-row gap-8 mt-20 mb-[200px]">         
            <div class="w-full md:w-1/5 border border-gray-200 rounded-[10px] overflow-hidden">
                <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/kapusdipres.png" 
                    class="w-full h-full object-cover" 
                    alt="Foto Kepala PUSDIPRES">
            </div>
            <div class="w-full md:w-4/5 flex flex-col space-y-4 text-gray-700">       
                <h3 class="text-xl font-semibold text-black">Kepala Pusat Studi Arsip Statis Kepresidenan</h3>  
                <p class="text-base md:text-base text-justify leading-relaxed">
                    Bapak Agus Santoso telah bergabung sebagai ASN sejak tahun 1994 ini merupakan alumni Program Sarjana Sastra Sejarah Universitas Sebelas Maret (UNS) Surakarta dan Program Magister Ilmu Sastra Sejarah Universitas Diponegoro. Sepanjang karier di ANRI, beliau pernah menjabat sebagai Kepala Subdirektorat Penyimpanan Arsip Konvensional (2012), Direktur Layanan dan Pemanfaatan (2014) Direktur Pengolahan (2020), Direktur Preservasi (2022-2024), dan pada tahun 2024 beliau ditunjuk sebagai Kepala Pusat Studi Arsip Statis Kepresidenan. Penghargaan yang pernah diterima, di antaranya memperoleh Tanda Kehormatan SATYALANCANA KARYA SATYA XX Tahun.
                </p>    
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('custom-js'); ?>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/vendors.min.js"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/profil/struktur.blade.php ENDPATH**/ ?>