@extends('fe.home')
@section('custom-css')
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
    {!! RecaptchaV3::initJs() !!}
@endsection
@section('content')
    <!-- ============================================== -->
    <!-- CONTAINER SECTION SLIDER/HERO -->
    <!-- ============================================== -->
    <div id="myCarousel" class="carousel slide" data-interval="false">
        <div class="carousel-inner">
            @foreach ($slider as $item)
                @if ($item->jenis == 'image')
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <img class="d-block w-100 " src="{{ asset('uploads/cms/slider/' . $item->gambar) }}"
                            alt="image slide" loading="lazy">
                        @if ($loop->first)
                            <div class="custom-overlay"></div>
                            {{-- KONTEN UTAMA: Gunakan Flexbox untuk penempatan vertikal --}}
                            <div class="custom-content-wrapper d-flex align-items-center">
                                <div class="container">

                                    {{-- ROW UTAMA: Pembagi Kiri (Kosong) dan Kanan (Konten) --}}
                                    <div class="row">

                                        {{-- KOLOM KIRI (KOSONG): Ambil 6 Kolom --}}
                                        <div class="col-md-6">
                                        </div>

                                        {{-- KOLOM KANAN (KONTEN): Ambil 6 Kolom --}}
                                        <div class="col-md-6 text-white">

                                            {{-- Judul dan Deskripsi --}}
                                            <span class="judul-caption">Pusdipres</span>
                                            <p class="subjudul-caption">Pusat Studi Arsip Statis Kepresidenan</p>
                                            <hr class="w-100 mx-0 bg-white" style="height: 0.5px; opacity: 1;">
                                            <p id="deskipsi-caption" class="description-caption mb-4 text-justify">Pusat
                                                Studi Arsip Statis Kepresidenan merupakan unit pendukung di bawah Arsip
                                                Nasional Republik Indonesia (ANRI) yang berperan penting dalam menjaga
                                                warisan dokumenter kepemimpinan nasional. Selain menjalankan fungsi
                                                penelitian, publikasi, dan pameran, pusat studi ini juga mengelola Gedung
                                                Cagar Budaya dan Pameran Tetap Arsip Presiden Sukarno yang terbuka untuk
                                                kunjungan masyarakat sebagai sarana edukasi sejarah bangsa.</p>
                                            <p class="description-caption">Untuk dapat menikmati layanan kami, silahkan
                                                gunakan menu dibawah ini</p>
                                            {{-- KONTEN TOMBOL (Dua Baris, Masing-Masing Dua Tombol) --}}
                                            <div class="button-grid">
                                                {{-- BARIS 1 TOMBOL --}}
                                                <div class="row mb-3">
                                                    <div class="col-6">
                                                        <button
                                                            onclick="window.location.href='{{ route('layanan.publik.kunjungan') }}'"
                                                            class="btn btn-light w-100 d-flex justify-content-center align-items-center btn-custom-hover">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                height="24" viewBox="0 0 24 24" fill="none"
                                                                class="mr-2">
                                                                <path
                                                                    d="M7.3308 7.61447H17.4496M6.87467 2.0001V3.8317M6.87467 3.8317L17.4994 3.8315M6.87467 3.8317C5.11425 3.8317 3.68732 5.28333 3.68741 7.07419L3.6879 17.8826C3.68798 19.6734 5.11501 21.125 6.87531 21.125H17.5C19.2604 21.125 20.6875 19.6732 20.6874 17.8823L20.6869 7.07389C20.6868 5.28314 19.2597 3.8315 17.4994 3.8315M17.4994 2V3.8315M10.0629 17.342V10.8569L7.93792 12.4782M15.9064 17.342V10.8569L13.7815 12.4782"
                                                                    stroke="black" stroke-width="2" stroke-linecap="round"
                                                                    stroke-linejoin="round" />
                                                            </svg>Layanan Kunjungan
                                                        </button>
                                                    </div>
                                                    <div class="col-6">
                                                        <button onclick="window.location.href='{{route('fe.presidenpedia.index')}}'"
                                                            class="btn btn-light w-100 d-flex justify-content-center align-items-center btn-custom-hover">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="19"
                                                                height="25" viewBox="0 0 19 25" fill="none"
                                                                class="mr-2">
                                                                <path
                                                                    d="M4.4541 23.4102H14.5918V16.0186H4.4541V23.4102ZM3.78906 18.3926L2.83398 18.3496C2.29295 18.3252 2.09324 18.1598 1.98047 18.0156C1.82152 17.8124 1.69869 17.4677 1.6084 16.8877H1.60742C1.51983 16.3165 1.41148 15.7518 1.30664 15.21C1.20042 14.661 1.09832 14.1344 1.01758 13.6074C0.989665 13.4252 0.999383 13.3084 1.01367 13.2432C1.02658 13.1843 1.04291 13.1664 1.0459 13.1631C1.04963 13.1589 1.07103 13.1354 1.14062 13.1104C1.21478 13.0837 1.33899 13.0571 1.52734 13.0566C6.84408 13.043 12.1608 13.043 17.4775 13.0566H17.4805C17.6735 13.0566 17.8029 13.0825 17.8818 13.1094C17.92 13.1224 17.944 13.1345 17.957 13.1426C17.968 13.1495 17.9725 13.1541 17.9736 13.1553C17.9737 13.1554 17.9745 13.1571 17.9766 13.1611C17.9789 13.1659 17.985 13.1792 17.9902 13.2051C18.0015 13.2604 18.0093 13.3715 17.9746 13.5566L17.9707 13.5791L17.9678 13.6016C17.7693 15.014 17.4723 16.4116 17.0811 17.7842C17.0708 17.8019 17.0126 17.8933 16.7529 18.1084C16.5107 18.3091 16.0296 18.664 15.6104 19.0586L15.2959 19.3555V23.9941L3.78906 23.999V18.3926Z"
                                                                    stroke="black" stroke-width="2" />
                                                                <path
                                                                    d="M12.416 7.61621C12.5223 7.6147 12.7149 7.64236 13.0225 7.83789L13.1611 7.93262C13.5981 8.24913 13.8089 8.54045 13.9121 8.82129C13.9585 8.94755 13.9894 9.09295 14.002 9.26465H9.94238C10.3833 9.05476 10.7531 8.75955 11.041 8.5166C11.4009 8.2129 11.6309 7.99818 11.8936 7.82324C12.1309 7.66519 12.2879 7.61813 12.416 7.61621ZM6.4502 7.85547C6.75802 7.79907 6.98716 7.81099 7.11719 7.84863V7.84961C7.27564 7.89675 7.47457 8.01968 7.77441 8.28223C7.92183 8.41131 8.06346 8.54639 8.23633 8.70703C8.40075 8.85982 8.58725 9.0297 8.78711 9.18945L8.88086 9.26465H4.97754C4.97616 9.08433 4.99495 8.92993 5.03223 8.7998C5.10253 8.55477 5.2512 8.33092 5.6123 8.1416L5.61133 8.14062C5.84916 8.0161 6.15126 7.91029 6.4502 7.85547Z"
                                                                    stroke="black" stroke-width="2" />
                                                                <path
                                                                    d="M9.46094 1C10.6108 1.00016 11.5244 1.92016 11.5244 3.03223C11.5242 4.14411 10.6107 5.06332 9.46094 5.06348C8.31106 5.06348 7.39671 4.1442 7.39648 3.03223C7.39648 1.92007 8.31091 1 9.46094 1Z"
                                                                    stroke="black" stroke-width="2" />
                                                            </svg>Presidenpedia
                                                        </button>
                                                    </div>
                                                </div>

                                                {{-- BARIS 2 TOMBOL --}}
                                                <div class="row">
                                                    <div class="col-6">
                                                        <button onclick="window.location.href='{{route('arsip.khazanah')}}'"
                                                            class="btn btn-light w-100 d-flex justify-content-center align-items-center btn-custom-hover">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="21"
                                                                height="22" viewBox="0 0 21 22" fill="none"
                                                                class="mr-2">
                                                                <path
                                                                    d="M14.4525 9.6252H17.9663C18.4817 9.6252 18.8996 10.063 18.8996 10.603V16.3151V16.4252C18.8996 17.5298 18.0042 18.4252 16.8996 18.4252H4.19961M2.09961 4.55297V16.5877C2.09961 17.6025 2.92229 18.4252 3.93711 18.4252C4.95193 18.4252 5.77461 17.6025 5.77461 16.5877V10.603C5.77461 10.063 6.19248 9.6252 6.70794 9.6252H17.0329V7.31376C17.0329 6.77375 16.6151 6.33598 16.0996 6.33598H9.95059L8.52438 4.0225C8.35247 3.74363 8.05723 3.5752 7.74035 3.5752H3.03294C2.51748 3.5752 2.09961 4.01296 2.09961 4.55297Z"
                                                                    stroke="black" stroke-width="2" stroke-linecap="round"
                                                                    stroke-linejoin="round" />
                                                            </svg>Khazanah Arsip
                                                        </button>
                                                    </div>
                                                    <div class="col-6">
                                                        <button onclick="window.location.href='{{route('layanan.publik.permintaan-studi')}}'"
                                                            class="btn btn-light w-100 d-flex justify-content-center align-items-center btn-custom-hover">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="22"
                                                                height="22" viewBox="0 0 22 22" fill="none"
                                                                class="mr-2">
                                                                <path
                                                                    d="M9.4418 19.8001H5.04179C3.82676 19.8001 2.84179 18.8152 2.8418 17.6001L2.84188 4.40018C2.84189 3.18516 3.82686 2.2002 5.04188 2.2002H14.9421C16.1572 2.2002 17.1421 3.18517 17.1421 4.40019V10.4502M12.7421 16.6835L14.7588 18.7002L19.1588 14.3M6.69214 6.60019H13.2921M6.69214 9.90019H13.2921M6.69214 13.2002H9.99214"
                                                                    stroke="black" stroke-width="2" stroke-linecap="round"
                                                                    stroke-linejoin="round" />
                                                            </svg>Permintaan Studi
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div> {{-- Akhir dari ROW UTAMA --}}

                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach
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
                Kunjungan Cagar Budaya dan Pameran tetap arsip statis kepresidenan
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
                        <button onclick="window.location.href='{{ route('layanan.publik.kunjungan') }}'"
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
                @foreach ($publikasi_terbaru as $item)
                    <a href="{{ $item['link_detail'] }}" class="card-link-publikasi">
                        <div class="card-publikasi">
                            <img src="{{ asset($item['thumbnail']) }}" alt="Gambar Publikasi" class="card-image">

                            <div class="card-content-publikasi">
                                @php
                                    $formatTanggal = explode('-', $item['tanggal']);
                                    $tanggal = $formatTanggal[0];
                                    $jam = $formatTanggal[1];
                                @endphp
                                <div class="card-date"> {{ $tanggal }}</div>
                                <div class="card-time">Pukul ({{ $jam }})</div>
                                <div class="card-title">{{ $item['judul'] }}
                                </div>
                            </div>
                            <div class="card-badge">
                                {{$item['badge']}}
                            </div>
                        </div>
                    </a>
                @endforeach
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

                {{-- Ambil data link_terkait FLAT (tanpa chunk) dari controller --}}
                @php
                    // Ambil semua link flat. Asumsikan ini adalah data Anda yang sudah di-flatten.
                    $all_links = collect($link_terkait)->flatten(1);

                    // CHUNK data menjadi kelompok 12 item per slide (karena items: 8 di responsive 1200px)
                    $slides = $all_links->chunk(12);
                @endphp

                @foreach ($slides as $slide_items)
                    {{-- Setiap slide adalah satu item Owl Carousel --}}
                    <div class="item links-multi-row-container">
                        @foreach ($slide_items as $link)
                            @php
                                $url = $link['link'] ?? '#';
                                $image_path = $link['gambar'] ?? 'placeholder.png';
                            @endphp

                            {{-- Ini adalah link individual yang akan ditata di dalam slide --}}
                            <a href="{{ $url }}" class="link-terkait-card">
                                <img src="{{ asset($image_path) }}" alt="Link Terkait">
                            </a>
                        @endforeach
                    </div>
                @endforeach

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
                <form id="formSaran" method="POST" action="{{ route('post-saran') }}">
                    @csrf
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
                    {!! RecaptchaV3::field('register') !!}
                    <button type="submit" class="button-primary outline" id="btnSaran">Kirim</button>
                </form>
            </div>
        </section>

    </section>
@endsection


@push('custome-scripts')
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
                    url: "{{ route('layanan.publik.kunjungan.data-calendar') }}",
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
                                <img src="{{ asset('assets-fe') }}/images-new/anri/check.png"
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
                    <img src="{{ asset('assets-fe') }}/images-new/anri/mark.png"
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
                <img src="{{ asset('assets-fe') }}/images-new/anri/mark.png"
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
@endpush
