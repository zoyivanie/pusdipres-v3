<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        body {
            overflow: hidden;
        }

        #container2 {
            width: 100%;
            height: 800px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 2px solid #ccc;
            padding: 20px;
            box-sizing: border-box;
            position: relative;
            transition: transform 0.3s ease;
            transform-origin: center center;
            background-color: #0000001b;
            border-radius: 10px;
        }

        .flipbook {
            position: relative;
            width: 600px;
            height: 700px;
            perspective: 1000px;
        }

        .flipbook.fullscreen {
            width: 100vw;
            height: 100vh;
        }

        .page {
            position: absolute;
            width: 100%;
            height: 100%;
            background: white;
            border: 1px solid #ccc;
            backface-visibility: hidden;
            transform-origin: left;
            transition: transform 1s;
            overflow: hidden;
        }

        .page img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            padding: 10px 15px;
            /* Disesuaikan */
            border: none;
            cursor: pointer;
            background-color: #333;
            color: white;
            font-size: 16px;
            opacity: 0.8;
            transition: opacity 0.3s;
            z-index: 20;
            /* Penting: Pastikan tombol di atas halaman flipbook */
            border-radius: 5px;
        }

        #prevBtn {
            left: -60px;
        }

        #nextBtn {
            right: -60px;
        }

        .fullscreen-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
            background: #000;
            color: #fff;
            padding: 5px 10px;
            cursor: pointer;
        }

        .page-info {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.5);
            color: #fff;
            padding: 5px 10px;
            border-radius: 5px;
        }

        @media (max-width: 768px) {

            /* Atur ulang container agar tidak ada padding berlebihan yang mendorong tombol keluar */
            #container2 {
                width: 100%;
                padding: 10px;
                /* Padding lebih kecil */
                /* Hapus margin auto jika ingin benar-benar full width */
                margin: 0;
            }

            /* Posisikan Tombol di Dalam Container (Mobile/Tablet) */
            #prevBtn {
                left: 5px;
                /* Posisikan tombol 'Previous' di dalam container, 5px dari kiri */
                padding: 8px;
                /* Ukuran tombol lebih kecil agar tidak terlalu besar di mobile */
            }

            #nextBtn {
                right: 5px;
                /* Posisikan tombol 'Next' di dalam container, 5px dari kanan */
                padding: 8px;
                /* Ukuran tombol lebih kecil */
            }
        }
    </style>
</head>

<body>
    <div class="row">
        <div class="col-12">
            
        </div>
        <div class="col-12">
            <div id="container2">
                <span id="pageInfo">Loading...</span>
            </div>
        </div>
        <div class="col-12" style="display: none">
            <div class="zoom-controls">
                <input type="range" id="zoomSlider" min="0.5" max="2" step="0.1" value="1">
                <div>Zoom Level: <span id="zoomCounter">1</span></div>
            </div>
        </div>
    </div>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/vendors.min.js"></script>
    <script>
        let currentPage = 1;
        let totalPages = 0;
        let zoomLevel = 1;

        const pageTurnSound = new Audio('<?php echo e(asset('flipbook')); ?>/sound/page-flip-1.mp3');

        $(document).ready(function() {
            getFlipbookImages();
        });

        function getFlipbookImages() {
            $.ajax({
                url: '<?php echo e(route('render-flipbook')); ?>',
                type: 'GET',
                data: {
                    file_path: '<?php echo e($dokumen); ?>'
                },
                success: function(response) {
                    $('#container2').html(response.html);
                    totalPages = response.flipbook.totalPages;


                    const zoomSlider = document.getElementById('zoomSlider');
                    const zoomCounter = document.getElementById('zoomCounter');
                    const container2 = document.querySelector('.page-image');

                    zoomSlider.addEventListener('input', function() {
                        zoomLevel = parseFloat(zoomSlider.value);
                        container2.style.transform = `scale(${zoomLevel})`;
                        zoomCounter.innerText = zoomLevel.toFixed(1);
                    });

                    function updatePageStyles() {
                        for (let i = 1; i <= totalPages; i++) {
                            const page = document.getElementById(`page${i}`);
                            if (i < currentPage) {
                                page.style.transform = 'rotateY(-180deg)';
                                page.style.zIndex = totalPages - i;
                            } else if (i === currentPage) {
                                page.style.transform = 'rotateY(0deg)';
                                page.style.zIndex = totalPages;
                            } else {
                                page.style.transform = 'rotateY(-180deg)';
                                page.style.zIndex = totalPages - i;
                            }
                        }
                        document.getElementById('pageInfo').innerText = `Page ${currentPage} of ${totalPages}`;
                    }

                    document.getElementById('nextBtn').addEventListener('click', () => {
                        if (currentPage < totalPages) {
                            currentPage++;
                            updatePageStyles();
                            pageTurnSound.play();
                        }
                    });

                    document.getElementById('prevBtn').addEventListener('click', () => {
                        if (currentPage > 1) {
                            currentPage--;
                            updatePageStyles();
                            pageTurnSound.play();
                        }
                    });

                    updatePageStyles();
                }
            });
        }

        function zoomIn() {
            zoomLevel += 0.1;
            document.querySelector('.page-image').style.transform = `scale(${zoomLevel})`;
        }

        function zoomOut() {
            zoomLevel -= 0.1;
            document.querySelector('.page-image').style.transform = `scale(${zoomLevel})`;
        }
    </script>
</body>

</html>
<?php /**PATH /var/www/resources/views/fe/page_flipbook.blade.php ENDPATH**/ ?>