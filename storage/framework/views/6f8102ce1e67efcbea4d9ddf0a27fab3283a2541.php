<?php $__env->startSection('custom-css'); ?>
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
    <?php echo RecaptchaV3::initJs(); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <!-- ============================================== -->
    <!-- CONTAINER SECTION SLIDER/HERO -->
    <!-- ============================================== -->
    <div id="myCarousel" class="carousel slide" data-interval="false">
        <div class="carousel-inner">
            <?php $__currentLoopData = $slider; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($item->jenis == 'image'): ?>
                    <div class="carousel-item <?php echo e($loop->first ? 'active' : ''); ?>">
                        <img class="d-block w-100" src="<?php echo e(asset('uploads/cms/slider/' . $item->gambar)); ?>"
                            alt="image slide" loading="lazy">
                        <?php if($loop->first): ?>
                            <div class="custom-overlay"></div>

                            
                            <div class="custom-content-wrapper d-flex align-items-start pt-md-4">
                                <div class="container">
                                    <div class="row">
                                        
                                        <div class="col-md-5 d-none d-md-block"></div>

                                        
                                        <div class="col-12 col-md-7 text-white">
                                            <div class="hero-content-inner">
                                                <span class="judul-caption">Pusdipres</span>
                                                <p class="subjudul-caption">Pusat Studi Arsip Statis Kepresidenan</p>
                                                <hr class="w-100 mx-0 bg-white mb-3" style="height: 0.5px; opacity: 1;">

                                                <div class="description-box">
                                                    <p id="deskipsi-caption" class="description-caption mb-3 text-justify">
                                                        Pusat
                                                        Studi Arsip Statis Kepresidenan merupakan unit pendukung di bawah
                                                        Arsip
                                                        Nasional Republik Indonesia (ANRI) yang berperan penting dalam
                                                        menjaga
                                                        warisan dokumenter kepemimpinan nasional. Selain menjalankan fungsi
                                                        penelitian, publikasi, dan pameran, pusat studi ini juga mengelola
                                                        Gedung
                                                        Cagar Budaya dan Pameran Tetap Arsip Presiden Sukarno yang terbuka
                                                        untuk
                                                        kunjungan masyarakat sebagai sarana edukasi sejarah bangsa.
                                                    </p>
                                                    <p class="description-caption">Untuk dapat menikmati layanan kami,
                                                        silahkan
                                                        gunakan menu dibawah ini</p>
                                                </div>

                                                <div class="button-grid mt-3">
                                                    <div class="row no-gutters">
                                                        <div class="col-6 p-1">
                                                            <button
                                                                onclick="window.location.href='<?php echo e(route('layanan.publik.kunjungan')); ?>'"
                                                                class="btn btn-light w-100 btn-hero-custom">
                                                                Layanan Kunjungan
                                                            </button>
                                                        </div>
                                                        <div class="col-6 p-1">
                                                            <button
                                                                onclick="window.location.href='<?php echo e(route('fe.presidenpedia.index')); ?>'"
                                                                class="btn btn-light w-100 btn-hero-custom">
                                                                Presidenpedia
                                                            </button>
                                                        </div>
                                                        <div class="col-6 p-1">
                                                            <button
                                                                onclick="window.location.href='<?php echo e(route('arsip.khazanah')); ?>'"
                                                                class="btn btn-light w-100 btn-hero-custom">
                                                                Khazanah Arsip
                                                            </button>
                                                        </div>
                                                        <div class="col-6 p-1">
                                                            <button
                                                                onclick="window.location.href='<?php echo e(route('layanan.publik.permintaan-studi')); ?>'"
                                                                class="btn btn-light w-100 btn-hero-custom">
                                                                Permintaan Studi
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <a class="carousel-control-prev d-none d-md-flex" href="#myCarousel" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next d-none d-md-flex" href="#myCarousel" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a>
    </div>

    <!-- ============================================== -->
    <!-- CONTAINER SECTION KONTEN UTAMA -->
    <!-- ============================================== -->
    <section id="main-section" class="main-section">

        <!-- ============================================== -->
        <!-- CONTAINER SECTION KUNJUNGAN -->
        <!-- ============================================== -->
        <section class="kunjungan-calendar-section">
            <p class="section-title">
                Kunjungan Cagar Budaya dan Pameran Tetap Arsip Statis Kepresidenan
            </p>
            <div class="calendar-layout-kunjungan">
                <!-- Calendar Container -->
                <div class="calendar-container-kunjungan">
                    <div id="calendar"></div>

                    <!-- Calendar Navigation -->
                    <div class="calendar-actions">
                        <button class="calendar-btn prev-month">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                <path d="M15 6L9 12L15 18" stroke="currentColor" stroke-width="2" />
                            </svg>
                            <span>Bulan Sebelumnya</span>
                        </button>

                        <button class="calendar-btn today-btn" style="display: none;">
                            <span>Hari Ini</span>
                        </button>

                        <button class="calendar-btn next-month">
                            <span>Bulan Berikutnya</span>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Header Section -->
                <div class="calendar-header">
                    <p class="section-subtitle">
                        Ayo, Buat Jadwal <br> Kunjungan Anda Sekarang!
                    </p>
                    <div class="header-badge">
                        <button onclick="window.location.href='<?php echo e(route('layanan.publik.kunjungan')); ?>'"
                            class="button-primary outline">Buat Jadwal Kunjungan</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================== -->
        <!-- CONTAINER SECTION PUBLIKASI TERBARU -->
        <!-- ============================================== -->
        <section class="publikasi-terbaru-section">
            <p class="section-title">
                Publikasi Terbaru
            </p>
            <div class="cards-publikasi-container">
                <?php $__currentLoopData = $publikasi_terbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($item['link_detail']); ?>" class="card-link-publikasi">
                        <div class="card-publikasi">
                            <img src="<?php echo e(asset($item['thumbnail'])); ?>" alt="Gambar Publikasi" class="card-image">

                            <div class="card-content-publikasi">
                                <?php
                                    $formatTanggal = explode('-', $item['tanggal']);
                                    $tanggal = $formatTanggal[0];
                                    $jam = $formatTanggal[1];
                                ?>
                                <div class="card-date"> <?php echo e($tanggal); ?></div>
                                <div class="card-time">Pukul (<?php echo e($jam); ?>)</div>
                                <div class="card-title"><?php echo e($item['judul']); ?>

                                </div>
                            </div>
                            <div class="card-badge">
                                <?php echo e($item['badge']); ?>

                            </div>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

        <!-- ============================================== -->
        <!-- CONTAINER SECTION LINK TERKAIT -->
        <!-- ============================================== -->
        <section class="link-terkait-section">
            <p class="section-title">
                Link Terkait
            </p>
            <div class="cards-link-terkait-container owl-carousel owl-theme" id="linkTerkaitCarousel">

                
                <?php
                    // Ambil semua link flat. Asumsikan ini adalah data Anda yang sudah di-flatten.
                    $all_links = collect($link_terkait)->flatten(1);

                    // CHUNK data menjadi kelompok 12 item per slide (karena items: 8 di responsive 1200px)
                    $slides = $all_links->chunk(12);
                ?>

                <?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide_items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
                    <div class="item links-multi-row-container">
                        <?php $__currentLoopData = $slide_items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $url = $link['link'] ?? '#';
                                $image_path = $link['gambar'] ?? 'placeholder.png';
                            ?>

                            
                            <a href="<?php echo e($url); ?>" class="link-terkait-card" target="_blank">
                                <img src="<?php echo e(asset($image_path)); ?>" alt="Link Terkait">
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>
        </section>

        <!-- ============================================== -->
        <!-- CONTAINER SECTION SARAN -->
        <!-- ============================================== -->
        <section class="kritik-saran-section">
            <p class="section-title">
                Kritik Dan Saran
            </p>
            <div class="kritik-saran-container">
                <div id="alert-area"></div>
                <form id="formSaran" method="POST" action="<?php echo e(route('post-saran')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="nama" class="form-label"><b>Nama</b></label>
                        <input type="text" class="form-control" name="nama" id="nama" placeholder="Nama...">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label"><b>Email</b></label>
                        <input type="email" class="form-control" name="email" id="email"
                            placeholder="Email...">
                    </div>
                    <div class="mb-3">
                        <label for="pesan" class="form-label"><b>Pesan</b></label>
                        <textarea type="text" class="form-control" name="pesan" id="pesan" rows="6" placeholder="Pesan..."></textarea>
                    </div>
                    <?php echo RecaptchaV3::field('register'); ?>

                    <button type="submit" class="button-primary outline" id="btnSaran">Kirim</button>
                </form>
            </div>
        </section>

    </section>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('custome-scripts'); ?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
    </script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/id.js'></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let calendar;
            let selectedDate = null;
            let selectedTime = null;
            let event = [];

            function initCalendar() {
                $.ajax({
                    url: "<?php echo e(route('layanan.publik.kunjungan.data-calendar')); ?>",
                    type: "GET",
                    success: function(data) {
                        const calendarEl = document.getElementById('calendar');

                        calendar = new FullCalendar.Calendar(calendarEl, {
                            initialView: 'dayGridMonth',
                            locale: 'id',
                            firstDay: 1,
                            headerToolbar: {
                                left: 'prev,next today',
                                center: 'title',
                                right: 'dayGridMonth,listMonth'
                            },
                            buttonText: {
                                today: 'Hari Ini',
                                month: 'Bulan',
                                list: 'Lihat Kunjungan'
                            },
                            noEventsContent: {
                                html: `
                                <div style="text-align: center; padding: 20px 0; color: #777;">
                                    <p style="margin-top: 10px; font-weight: semibold; font-size: 15px;">
                                        Tidak ada jadwal kunjungan untuk bulan ini.
                                    </p>
                                </div>
                            `
                            },
                            eventColor: '#5A5A5A',
                            eventDidMount: function(info) {
                                // Hanya berjalan untuk event yang ditandai sebagai allDay di list view
                                if (info.event.allDay && info.view.type.startsWith(
                                        'list')) {

                                    // Ambil data waktu_kunjungan dari extendedProps
                                    var waktuKunjungan = info.event.extendedProps
                                        .waktu_kunjungan;

                                    var timeElement = info.el.querySelector(
                                        '.fc-list-event-time');
                                    if (timeElement) {
                                        // Cek apakah waktu kunjungan memiliki nilai (bukan undefined atau null)
                                        if (waktuKunjungan) {
                                            // Ganti teksnya dengan data dari DB/PHP
                                            timeElement.innerHTML = waktuKunjungan;
                                        } else {
                                            // Jika waktu_kunjungan kosong/tidak ada, hapus elemen waktu sama sekali
                                            // agar teks "Seharian Penuh" hilang dan diganti string kosong
                                            timeElement.innerHTML = '';
                                        }
                                    }
                                }
                            },
                            events: data,
                        });

                        calendar.render();

                    }
                });
            }

            // Event listeners untuk navigasi kalender
            document.querySelector('.prev-month').addEventListener('click', function() {
                calendar.prev();
            });

            document.querySelector('.today-btn').addEventListener('click', function() {
                calendar.today();
            });

            document.querySelector('.next-month').addEventListener('click', function() {
                calendar.next();
            });

            // Inisialisasi kalender
            initCalendar();
        });

        const myCarousel = new bootstrap.Carousel('#myCarousel', {
            interval: false, // 5 detik
            wrap: true, // loop kembali ke awal
            touch: true, // enable swipe
            ride: false
        });

        //Validasi Form Kritik dan Saran
        $('#formSaran').submit(function(e) {
            e.preventDefault();
            $('#btnSaran').attr('disabled', true);
            $('#btnSaran').html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mengirim...'
            ); // Mengganti dengan spinner Bootstrap

            var form = $(this);
            var url = form.attr('action');
            var data = form.serialize();

            // Pastikan area alert dikosongkan terlebih dahulu
            $('#alert-area').html('');

            $.ajax({
                url: url,
                type: 'POST',
                data: data,
                // Set header untuk menerima JSON, ini penting untuk Laravel
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    $('#btnSaran').attr('disabled', false);
                    $('#btnSaran').html('Kirim');

                    // --- Bagian Perbaikan Utama 1: Menggunakan .html() ---
                    if (response.status === 'success') {
                        $('#alert-area').html(`
                            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                                <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/check.png"
                                    alt="Ikon Sukses"
                                    class="mr-2"
                                    width="32"
                                    height="32">
                                <div>
                                    ${response.message}
                                </div>
                            </div>
                        `);
                        $('#formSaran')[0].reset();
                    }
                    // Catatan: Jika Anda ingin menangani "gagal" di sini,
                    // server harus mengirimkan "status: 'error'" dan pesan error yang valid.
                    else if (response.status === 'error' && response.message) {
                        $('#alert-area').html(buildErrorAlert(response.message));
                    }

                },
                error: function(xhr, status, error) {
                    $('#btnSaran').attr('disabled', false);
                    $('#btnSaran').html('Kirim');

                    // Tangani error validasi (status 422) atau error server lain
                    if (xhr.status === 422) {
                        // Laravel akan mengembalikan JSON error validasi pada status 422
                        var errors = xhr.responseJSON.errors;
                        $('#alert-area').html(buildValidationAlert(errors));
                    } else {
                        // Error server atau koneksi lainnya
                        $('#alert-area').html(buildErrorAlert(
                            'Terjadi kesalahan yang tidak terduga. Silakan coba lagi.'));
                    }
                }
            });
        });

        // --- Fungsi Pembantu untuk Membangun Alert Error ---

        // Fungsi untuk error validasi (mengambil list dari status 422)
        function buildValidationAlert(errors) {
            var errorHtml = '<p>Gagal menyimpan data karena kesalahan validasi:</p>';
            // Iterasi melalui objek error Laravel (misal: errors: { field1: ['msg1'], field2: ['msg2'] })
            $.each(errors, function(key, value) {
                $.each(value, function(index, message) {
                    errorHtml += `${message}`;
                });
            });

            return `
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/mark.png"
                        alt="Ikon Bahaya"
                        class="mr-2"
                        width="24"
                        height="24">
                    <div>
                    <div>
                        ${errorHtml}
                    </div>
                </div>
            `;
        }

        // Fungsi untuk error umum atau error yang dikirim server selain 422
        function buildErrorAlert(message) {
            return `
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                <img src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/mark.png"
                        alt="Ikon Bahaya"
                        class="mr-2"
                        width="32"
                        height="32">
                    <div>
                        ${message}
                    </div>
                </div>
            `;
        }

        //Carousel Link Terkait
        $(document).ready(function() {
            $('#linkTerkaitCarousel').owlCarousel({
                loop: true,
                margin: 10,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                responsive: {
                    0: {
                        items: 1 // Satu slide ditampilkan, slide ini berisi 4 link (2x2)
                    },
                    576: {
                        items: 1 // Satu slide ditampilkan, slide ini berisi 4 link (2x2)
                    },
                    992: {
                        items: 1 // Satu slide ditampilkan, slide ini berisi 6 link (3x2)
                    },
                    1200: {
                        items: 1 // Satu slide ditampilkan, slide ini berisi 8 link (4x2)
                    }
                }
            });
        });

        // $(document).ready(function() {
        //     $('#linkTerkaitCarousel').owlCarousel({
        //         loop: true, // Akan looping tanpa akhir
        //         margin: 10, // Jarak antar item
        //         nav: false, // Tampilkan tombol navigasi (panah)
        //         dots: true, // Sembunyikan titik navigasi
        //         autoplay: true, // Aktifkan autoplay
        //         autoplayTimeout: 3000, // Ganti slide setiap 3 detik
        //         autoplayHoverPause: true, // Berhenti saat hover
        //         responsive: {
        //             0: { // Saat layar <= 575px
        //                 items: 3
        //             },
        //             576: { // Saat layar >= 576px (Small devices)
        //                 items: 4
        //             },
        //             992: { // Saat layar >= 992px (Large devices)
        //                 items: 6
        //             },
        //             1200: { // Saat layar >= 1200px (Extra large devices)
        //                 items: 8
        //             }
        //         }
        //     });
        // });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/fe/pages/home.blade.php ENDPATH**/ ?>