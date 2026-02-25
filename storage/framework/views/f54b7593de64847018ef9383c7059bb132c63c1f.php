
<?php $__env->startSection('custom-css'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <section id="main-section" class="main-section">
        <div class="flex items-center mb-8">
            <div class="border-l-4 border-[#FF2400] h-4 mr-2"></div>
            <h1 class="text-lg md:text-lg font-semibold uppercase">
                Artikel Dari Masyarakat
            </h1>
        </div>
        <div class="mb-3 w-full px-10 flex justify-end">
            <div
                class="relative flex items-center border border-gray-400 rounded-full py-3 px-3 w-full lg:w-1/2 sm:mx-0
                focus-within:ring-2 focus-within:ring-black focus-within:border-transparent transition duration-300 ease-in-out">
                <svg class="w-5 h-5 text-gray-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" id="pencarian_kontribusi" placeholder="Cari..."
                    class="w-full text-sm placeholder-gray-500 focus:outline-none bg-transparent">
            </div>
        </div>
        <section id="data" class="space-y-8 p-10">
            
            
        </section>
        <div class="w-full mx-auto mt-0  sm:mt-[30px] flex justify-end py-4 sm:px-10 mb-[200px]">
            <div class="box-paging">
                
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('custome-scripts'); ?>
    <script>
        var keyword = '';

        function loading() {
            $('#data').html(`
                <div class="flex flex-col items-center justify-center h-80"> 
                    <div class="w-8 h-8 border-4 border-[#2596be] border-t-transparent rounded-full animate-spin"></div> 
                    <div class="mt-4 text-sm text-gray-700">Sedang mengambil data</div>
                </div>
            `);
        }

        $(document).ready(function() {
            loading();
            $.ajax({
                url: "<?php echo e(route('kontribusi-masyarakat.pameran-arsip.data')); ?>",
                type: "GET",
                data: {
                    keyword: keyword
                },
                success: function(data) {
                    $('#data').html(data.view_list);
                    $('.box-paging').html(data.pagination);
                }
            });
        });

        $(document).on('click', '.ajax-pagination-link', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            loading();
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    keyword: keyword
                },
                success: function(response) {
                    $('#data').html(response.view_list);
                    $('.box-paging').html(response.pagination);

                    // Scroll ke elemen '#data' (area konten berita)
                    $('html, body').animate({
                        // .offset().top mendapatkan posisi vertikal elemen #data
                        // Dikurangi 100px (atau sesuai kebutuhan) agar ada sedikit margin di atas
                        scrollTop: $('#data').offset().top - 300
                    }, 1000); // Durasi animasi 500 milidetik (0.5 detik)
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        });

        $(document).on('keyup', '#pencarian_kontribusi', function(e) {
            // Pencarian menggunakan ke enter
            if (e.keyCode === 13) {
                e.preventDefault();

                // Pilihan yang lebih baik: menggunakan $(this) karena event terjadi pada elemen itu sendiri
                keyword = $(this).val();

                loading();

                $.ajax({
                    url: "<?php echo e(route('kontribusi-masyarakat.pameran-arsip.data')); ?>",
                    type: "GET",
                    data: {
                        keyword: keyword
                    },
                    success: function(data) {
                        $('#data').html(data.view_list);
                        $('.box-paging').html(data.pagination);

                        // Setelah pencarian, scroll juga bisa diterapkan jika hasil muncul di bawah
                        $('html, body').animate({
                            scrollTop: $('#data').offset().top - 100
                        }, 1000);
                    }
                });
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/kontribusi-masyarakat/pameran/index.blade.php ENDPATH**/ ?>