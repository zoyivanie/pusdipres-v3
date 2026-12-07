<?php $__env->startSection('custom-css'); ?>
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    <?php echo RecaptchaV3::initJs(); ?>

    <style>
        /* Mengubah kursor untuk elemen tanggal dan acara */
        .fc-daygrid-day,
        .fc-event {
            cursor: pointer;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('include.partial.modal_notif', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <section id="main-section" class="main-section">
        <div class="flex items-center mb-8">
            <div class="border-l-4 border-[#FF2400] h-4 mr-2"></div>
            <h1 class="text-lg md:text-lg font-semibold uppercase">
                Pengajuan Kunjungan
            </h1>
        </div>
        <div class="w-full mb-[200px]">

            
            <div class="mb-10 w-full">
                <p class="text-gray-700 mb-1">
                    Selamat Datang di Kunjungan Kelembagaan Pusat Studi Arsip Statis Kepresidenan. Waktu Kunjungan dapat
                    dilakukan pada pukul:
                </p>
                <div class="mb-10 space-y-4">
                    
                    <div>
                        <p class="font-bold">Senin - Kamis</p>
                        <div class="flex">
                            <span class="w-12 flex-shrink-0">Pagi</span>
                            <span>: 09.00 - 12.00 WIB</span>
                        </div>
                        <div class="flex">
                            <span class="w-12 flex-shrink-0">Siang</span>
                            <span>: 13.00 - 15.00 WIB</span>
                        </div>
                    </div>

                    
                    <div>
                        <p class="font-bold">Jumat</p>
                        <div class="flex">
                            <span class="w-12 flex-shrink-0">Pagi</span>
                            <span>: 09.00 - 11.00 WIB</span>
                        </div>
                        <div class="flex">
                            <span class="w-12 flex-shrink-0">Siang</span>
                            <span>: 13.30 - 15.00 WIB</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-700 mb-10">
                    Mohon mengisi informasi rencana kunjungan Anda sesuai dengan jadwal yang tersedia.
                </p>
                <p class="text-[#008BD2] font-semibold mb-10">
                    Tentukan Tanggal Kedatangan Anda
                </p>
            </div>

            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 md:gap-24">

                
                <div class="p-4 sm:p-6 rounded-xl bg-white border border-black">

                    
                    <div id='calendar' class="fullcalendar-container">

                    </div>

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

                    
                    <input type="hidden" name="selected_date" id="selected_date_input">
                </div>

                
                <div class="md:w-2/3 space-y-6 pt-10">
                    <h2 class="text-xl font-bold text-gray-900 leading-tight">
                        Buat Jadwal Kunjungan <br> Anda, Sekarang !
                    </h2>

                    <form action="<?php echo e(route('layanan.publik.kunjungan.store')); ?>" method="POST" id="formadd"
                        class="space-y-6">
                        <?php echo csrf_field(); ?>
                        <?php echo view('honeypot::honeypotFormFields'); ?>

                        
                        <?php if(session('success')): ?>
                            <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg shadow-md" role="alert">

                                
                                
                                <div class="flex items-center mb-2 justify-center">

                                    
                                    <svg class="flex-shrink-0 w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"></path>
                                    </svg>

                                    
                                    <strong class="text-base">Sukses!</strong>
                                </div>

                                
                                
                                <div class="text-sm">
                                    <?php echo e(session('success')); ?>

                                </div>


                            </div>
                        <?php endif; ?>
                        <?php if($errors->any()): ?>
                            <div class="p-4 mb-4 text-red-700 bg-red-100 border-l-4 border-red-500 rounded-lg shadow-lg"
                                role="alert">
                                <div class="flex items-center">
                                    
                                    <svg class="flex-shrink-0 w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <div class="font-bold text-lg">Gagal menyimpan data :</div>
                                </div>
                                <div class="mt-2 ml-8 text-sm">
                                    <ul class="list-disc list-inside space-y-1">
                                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li><?php echo e($error); ?></li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div id="form-errors"></div>
                        
                        <div class="hidden">
                            <label for="sesi" class="block text-base font-bold text-gray-700 mb-1">
                                Tanggal Kunjungan
                            </label>
                            <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" value="<?php echo e(old('tanggal_kunjungan')); ?>"
                                class="w-full p-3 border border-gray-400 rounded-lg text-sm text-gray-700 placeholder:text-gray-500 transition duration-150 focus:outline-none focus:ring-1 focus:ring-black"
                                placeholder="Tanggal Kunjungan">
                        </div>
                        
                        <div>
                            <label for="sesi" class="block text-base font-bold text-gray-700 mb-1">
                                Sesi Kunjungan
                            </label>
                            <select name="waktu_kunjungan" id="waktu_kunjungan"
                                class="mt-1 block w-full pl-3 pr-10 py-3 text-base border-gray-400 focus:outline-none focus:ring-1 focus:ring-black sm:text-sm rounded-md shadow-sm border">
                                <option value="">Sesi Kunjungan</option>
                                <option value="pagi" <?php echo e(old('waktu_kunjungan') == 'pagi' ? 'selected' : ''); ?>>Pagi
                                </option>
                                <option value="siang" <?php echo e(old('waktu_kunjungan') == 'siang' ? 'selected' : ''); ?>>Siang
                                </option>
                            </select>
                        </div>

                        
                        <div>
                            <label for="informasi" class="block text-base font-bold text-gray-700 mb-1">
                                Tujuan Kegiatan
                            </label>
                            <select name="tujuan_kunjungan" id="tujuan_kunjungan"
                                class="mt-1 block w-full pl-3 pr-10 py-3 text-base border-gray-400 focus:outline-none focus:ring-1 focus:ring-black sm:text-sm rounded-md shadow-sm border">
                                <option value="">Tujuan Kegiatan</option>
                                <?php $__currentLoopData = $tempatKunjungan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($item->id); ?>"
                                        <?php echo e(old('tujuan_kunjungan') == $item->id ? 'selected' : ''); ?>>
                                        <?php echo e($item->nama); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        
                        <div>
                            <label for="kegiatan_kunjungan" class="block text-base font-bold text-gray-700 mb-1">
                                Kegiatan Kunjungan
                            </label>
                            <select id="kegiatan_kunjungan" name="kegiatan_kunjungan"
                                class="mt-1 block w-full pl-3 pr-10 py-3 text-base border-gray-400 focus:outline-none focus:ring-1 focus:ring-black sm:text-sm rounded-md shadow-sm border">
                                <option value="">Kegiatan Kunjungan</option>
                                <option value="kunjungan wisata"
                                    <?php echo e(old('kegiatan_kunjungan') == 'kunjungan wisata' ? 'selected' : ''); ?>>Kunjungan Wisata
                                </option>
                                <option value="peliputan" <?php echo e(old('kegiatan_kunjungan') == 'peliputan' ? 'selected' : ''); ?>>
                                    Peliputan</option>
                                <option value="kegiatan fotografi (Nonkomersial)"
                                    <?php echo e(old('kegiatan_kunjungan') == 'kegiatan fotografi (Nonkomersial)' ? 'selected' : ''); ?>>Kegiatan
                                    Fotografi (Nonkomersial)</option>
                                <option value="lainnya" <?php echo e(old('kegiatan_kunjungan') == 'lainnya' ? 'selected' : ''); ?>>
                                    Lainnya</option>
                            </select>
                        </div>
                        
                        <div id="lainnya" class="hidden">
                            <label for="tujuan_lainnya" class="block text-base font-bold text-gray-700 mb-1">
                                Masukkan Tujuan lain Anda
                            </label>
                            <input type="text" id="tujuan_lainnya" name="tujuan_lainnya" value="<?php echo e(old('tujuan_lainnya')); ?>"
                                class="w-full p-3 border border-gray-400 rounded-lg text-sm text-gray-700 placeholder:text-gray-500 transition duration-150 focus:outline-none focus:ring-1 focus:ring-black"
                                placeholder="Tujuan Lainnya">
                        </div>

                        <div>
                            <label for="jumlah_pengunjung" class="block text-base font-bold text-gray-700 mb-1">
                                Jumlah Pengunjung
                            </label>
                            <input type="number" id="jumlah_pengunjung" name="jumlah_pengunjung" value="<?php echo e(old('jumlah_pengunjung')); ?>"
                                class="w-full p-3 border border-gray-400 rounded-lg text-sm text-gray-700 placeholder:text-gray-500 transition duration-150 focus:outline-none focus:ring-1 focus:ring-black"
                                placeholder="Jumlah Pengunjung">
                        </div>

                        <div>
                            <label for="nama_institusi" class="block text-base font-bold text-gray-700 mb-1">
                                Nama Instansi/Komunitas/Perorangan
                            </label>
                            <input type="text" id="nama_institusi" name="nama_institusi" value="<?php echo e(old('nama_institusi')); ?>"
                                class="w-full p-3 border border-gray-400 rounded-lg text-sm text-gray-700 placeholder:text-gray-500 transition duration-150 focus:outline-none focus:ring-1 focus:ring-black"
                                placeholder="Nama Instansi/Komunitas/Perorangan">
                        </div>


                        
                        <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 pt-2">
    <?php echo RecaptchaV3::field('register'); ?>


    <?php if(!Auth::check()): ?>
        
        <a href="<?php echo e(route('register')); ?>"
            class="w-full sm:w-auto px-6 py-3 bg-black text-white text-base text-center rounded-xl
            border !border-black hover:bg-white hover:!text-black hover:border-black
            transition duration-200 focus:outline-none">
            Daftar
        </a>

    <?php elseif(!auth()->user()->is_active): ?>
        
        <div class="w-full p-4 bg-yellow-50 border border-yellow-300 rounded-xl text-sm text-yellow-800">
            <div class="flex items-start gap-2">
                <svg class="w-5 h-5 mt-0.5 flex-shrink-0 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
                <div>
                    <p class="font-semibold">Akun Anda belum diverifikasi</p>
                    <p class="mt-1 text-yellow-700">Silakan tunggu verifikasi dari admin sebelum mengajukan jadwal kunjungan.</p>
                </div>
            </div>
        </div>

    <?php else: ?>
        
        <button type="submit"
            class="w-full sm:w-auto px-6 py-3 bg-black text-white text-base rounded-xl
            border !border-black hover:bg-white hover:!text-black hover:border-black
            transition duration-200 focus:outline-none mr-4">
            Buat Jadwal
        </button>
    <?php endif; ?>
</div>
                    </form>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('custome-scripts'); ?>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/vendors.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/additional-methods.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/extensions/sweetalert2.all.min.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/id.js'></script>


    <script>
        function addFormValidation() {
            let addForm = $('#formadd');
            addForm.validate({
                ignore: "",
                rules: {
                    tanggal_kunjungan: {
                        required: true
                    },
                    waktu_kunjungan: {
                        required: function(element) {
                            return $(element).val() == "";
                        }
                    },
                    tujuan_kunjungan: {
                        required: function(element) {
                            return $(element).val() == "";
                        }
                    },
                    kegiatan_kunjungan: {
                        required: function(element) {
                            return $(element).val() == "";
                        }
                    },
                    // Pastikan name dari input 'Lainnya' adalah tujuan_lainnya
                    tujuan_lainnya: {
                        required: {
                            depends: function(element) {
                                // Cek jika nilai dari dropdown 'kegiatan_kunjungan' adalah 'lainnya'
                                // Menggunakan ID #tujuan dari elemen select
                                return $('#kegiatan_kunjungan').val() == 'lainnya';
                            }
                        }
                    },
                    jumlah_pengunjung: {
                        required: true,
                        numeric: true,
                        min: 1
                    },
                    nama_institusi: {
                        required: true
                    }
                },
                messages: {
                    tanggal_kunjungan: {
                        required: 'Tanggal Kunjungan belum dipilih'
                    },
                    waktu_kunjungan: {
                        required: 'Sesi Kunjungan harus diisi'
                    },
                    tujuan_kunjungan: {
                        required: 'Tujuan Kegiatan harus diisi'
                    },
                    kegiatan_kunjungan: {
                        required: 'Kegiatan Kunjungan harus diisi'
                    },
                    tujuan_lainnya: {
                        required: 'Mohon isi detail Tujuan Lainnya'
                    },
                    jumlah_pengunjung: {
                        required: 'Jumlah Pengunjung tidak boleh kosong',
                    },
                    nama_institusi: {
                        required: 'Nama Instansi/Komunitas tidak boleh kosong',
                    }

                },
                errorPlacement: function(error, element) {
                    // Do not display individual error messages
                },
                invalidHandler: function(event, validator) {
                    let errors = validator.numberOfInvalids();
                    if (errors) {
                        let firstError = validator.errorList[0].message;
                        let message =
                            // Menggunakan kelas Tailwind untuk alert-danger
                            '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">' +
                            '<span class="block sm:inline">' + firstError + '</span>' +
                            '</div>';
                        $('#form-errors').html(message);
                    } else {
                        // Jika validasi lolos, hapus pesan error sebelumnya
                        $('#form-errors').html('');
                    }
                },
                highlight: function(element, errorClass, validClass) {
                    $(element)
                        // Hapus kelas border sukses (jika ada)
                        .removeClass(
                            'border-green-500 focus:ring-1 focus:ring-green-500 focus:border-green-500')
                        // Tambahkan kelas border error
                        .addClass('border border-red-500 focus:ring-1 focus:ring-red-500 focus:border-red-500');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element)
                        // Hapus kelas border error
                        .removeClass('border-red-500 focus:ring-1 focus:ring-red-500 focus:border-red-500')
                        // Tambahkan kelas border sukses (atau border normal)
                        .addClass(
                            'border border-green-500 focus:ring-1 focus:ring-green-500 focus:border-green-500');
                }
            });
        }

        // --- Inisialisasi Utama (mengganti DOMContentLoaded) ---
        $(document).ready(function() {
            let calendar;
            let selectedDate = null;
            let selectedTime = null;
            let lastSelectedEl = null;
            let event = [];

            // 1. Inisialisasi Validasi Form (Harus dipanggil setelah formadd ada di DOM)
            addFormValidation();

            // 2. Inisialisasi Kalender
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
                            dateClick: function(info) {
                                // 1. Cek apakah tanggal yang dipilih adalah hari kerja
                                const date = new Date(info.dateStr);
                                const day = date.getDay(); // 0=Minggu, 6=Sabtu
                                const clickedEl = info
                                    .dayEl; // Element sel tanggal yang dipilih
                                const clickedDate = info.dateStr;

                                // --- Validasi Hari Kerja dan Tanggal yang Sudah Lewat ---

                                // Sabtu (6) dan Minggu (0) tidak bisa dipilih
                                if (day === 0 || day === 6) {
                                    let message =
                                        'Maaf, Kunjungan hanya tersedia pada hari Senin hingga Jumat';
                                    openNotifModal(message);
                                    return;
                                }

                                // Cek apakah tanggal sudah lewat
                                const today = new Date();
                                today.setHours(0, 0, 0, 0);

                                if (date < today) {
                                    let message =
                                        'Maaf, Anda tidak dapat memilih tanggal yang sudah lewat';
                                    openNotifModal(message);
                                    return;
                                }

                                // --- PENAMBAHAN VALIDASI PILIH TANGGAL HARI INI ---
                                // Cek jika tanggal yang dipilih hari ini (setelah normalisasi, tanggalnya harus sama)
                                // Kita gunakan getTime() untuk membandingkan nilai numerik dari tanggal yang sudah dinormalisasi
                                if (date.getDate() === today.getDate()) {
                                    let message =
                                        'Maaf, Anda tidak dapat memilih tanggal kunjungan hari ini. Mohon pilih tanggal besok atau hari kerja berikutnya';
                                    openNotifModal(message);
                                    return;
                                }

                                // --- Logika Toggle Selection (Pemilihan/Pembatalan) ---

                                // Kelas Tailwind untuk menandai tanggal terpilih
                                const selectedClass = 'bg-orange-300 text-white';

                                if (selectedDate === clickedDate) {
                                    // Klik tanggal yang sama (Membatalkan pilihan/Deselect)

                                    // 1. Hapus warna latar belakang
                                    $(clickedEl).removeClass(selectedClass);

                                    // 2. Reset variabel
                                    selectedDate = null;
                                    lastSelectedEl = null;

                                    // 3. Reset input
                                    $('#tanggal_kunjungan').val('');

                                } else {
                                    // Klik tanggal baru (Memilih tanggal baru)

                                    // 1. Hapus warna dari elemen yang terakhir dipilih (jika ada)
                                    if (lastSelectedEl) {
                                        $(lastSelectedEl).removeClass(selectedClass);
                                    }

                                    // 2. Terapkan warna ke elemen yang baru diklik
                                    $(clickedEl).addClass(selectedClass);

                                    // 3. Perbarui variabel
                                    selectedDate = clickedDate;
                                    lastSelectedEl = clickedEl;

                                    // 4. Perbarui input
                                    $('#tanggal_kunjungan').val(selectedDate);
                                }
                            },
                            events: data,
                        });

                        calendar.render();

                    }
                });
            }
            initCalendar(); // Panggil fungsi inisialisasi kalender

            // 3. Event listeners untuk navigasi kalender
            document.querySelector('.prev-month').addEventListener('click', function() {
                calendar.prev();
            });

            document.querySelector('.today-btn').addEventListener('click', function() {
                calendar.today();
            });

            document.querySelector('.next-month').addEventListener('click', function() {
                calendar.next();
            });


            // 4. Kegiatan Kunjungan Pilih Lainnya Event Listener
            const selectTujuan = document.getElementById('kegiatan_kunjungan');
            const divLainnya = document.getElementById('lainnya');

            selectTujuan.addEventListener('change', function() {
                if (selectTujuan.value === 'lainnya') {
                    divLainnya.classList.remove('hidden');
                    // PENTING: Panggil .valid() pada elemen terkait untuk memicu validasi bersyarat
                    $('#tujuan_lainnya').valid();
                } else {
                    divLainnya.classList.add('hidden');
                    // Reset validasi field 'tujuan_lainnya' saat disembunyikan
                    $('#tujuan_lainnya').removeClass(
                        'border border-red-500 focus:ring-1 focus:ring-red-500 focus:border-red-500');
                    $('#form-errors').html(''); // Hapus pesan error umum jika ada
                }
            });

            // 5. Fungsi Untuk Memanggil Pop Up Notifikasi
            <?php if(session()->has('error')): ?>
                const errorMessage = <?php echo json_encode(session('error'), 15, 512) ?>;
                openNotifModal(errorMessage, "kunjungan");
            <?php endif; ?>

        });

        /**
         * Fungsi untuk menampilkan modal notif.
         * @param {string} message - Pesan yang akan ditampilkan di modal.
         */
        function openNotifModal(message, type = "auth") {
            const modal = document.getElementById('notifModal');
            const modalMessageElement = document.getElementById('modal-message');
            const btnDaftar = document.getElementById('btnDaftar');
            const displayMessage = message || 'Maaf, Daftarkan akunmu dahulu ya sebelum membuat jadwal kunjungan.';
            // 2. Set pesan ke elemen HTML modal
            if (modalMessageElement) {
                modalMessageElement.innerHTML = displayMessage;
            }

            if (btnDaftar) {
                if (type === "kunjungan") {
                    btnDaftar.classList.add('hidden'); // Sembunyikan tombol daftar
                } else {
                    btnDaftar.classList.remove('hidden'); // Munculkan tombol daftar
                }
            }

            // 3. Tampilkan modal
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; // Nonaktifkan scrolling body
            }
        }

        /**
         * Fungsi untuk menyembunyikan modal pendaftaran.
         */
        function closeNotifModal() {
            const modal = document.getElementById('notifModal');

            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto'; // Aktifkan scrolling body
            }
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/fe/pages/layanan-publik/kunjungan/index.blade.php ENDPATH**/ ?>