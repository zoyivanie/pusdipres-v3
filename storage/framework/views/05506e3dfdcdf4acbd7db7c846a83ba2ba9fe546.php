<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Core Style Using Tailwind -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body>
    <div id="iframe-content-wrapper">
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
            <?php $__currentLoopData = $foto; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="rounded-lg shadow-lg bg-gray-100 aspect-square overflow-hidden">
                    <img class="w-full h-full object-cover cursor-pointer" src="<?php echo e(asset($item->filename)); ?>"
                        alt="Card image cap" loading="lazy" onclick="sendClickToParent(this.src)">
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="flex justify-center mt-4">
            <?php echo $link_paginate; ?>

        </div>
        <div class="w-full text-justify space-y-4 mt-4 mb-8 h-auto">
            <?php echo $data->deskripsi; ?>

        </div>
    </div>

    <script>
        //Fungsi Send Height Frame
        function sendHeightToParent() {
            const contentWrapper = document.getElementById('iframe-content-wrapper');
            if (contentWrapper) {
                // Menggunakan scrollHeight dari wrapper untuk mendapatkan tinggi konten
                const contentHeight = contentWrapper.offsetHeight;

                // Mengirim pesan ke halaman induk
                window.parent.postMessage({
                    frameHeight: contentHeight,
                    // Pastikan Anda masih mengirimkan ID untuk identifikasi di parent
                    iframeId: 'iframe-<?php echo e(Request::get('id')); ?>'
                }, '*');
            }
        }

        // Panggil saat dimuat
        window.onload = function() {
            sendHeightToParent();
            // Kirim ulang setelah penundaan singkat (misalnya 100ms) 
            // untuk menangkap tinggi akhir setelah gambar di-render penuh
            setTimeout(sendHeightToParent, 3000);
        };
        // Panggil saat ukuran jendela berubah
        window.onresize = sendHeightToParent;
        // Observer jika konten berubah
        const observer = new MutationObserver(sendHeightToParent);

        const wrapperElement = document.getElementById('iframe-content-wrapper'); 
        if (wrapperElement) {
            observer.observe(wrapperElement, { childList: true, subtree: true, attributes: true });
        }


        //Fungsi Klik Modal
        function sendClickToParent(imgSrc) {
            // Panggil fungsi 'openZoomModal' yang ada di induk (parent)
            // 'window.parent' mengacu pada jendela halaman yang memuat iframe.
            if (window.parent && window.parent.openZoomModal) {
                window.parent.openZoomModal(imgSrc);
            }
        }
    </script>
</body>

</html>
<?php /**PATH /var/www/resources/views/fe/page_jasa_presiden.blade.php ENDPATH**/ ?>