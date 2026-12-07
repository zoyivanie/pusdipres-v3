<?php $__env->startSection('custom-css'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <section id="main-section" class="main-section">
        <div id="main-tabs-container" class="w-full mb-8">
            
            <div id="main-tabs-header" class="flex border border-[#008BD2] rounded-xl overflow-x-auto">
                <div data-tab-id="daftar-arsip" class="main-tab-btn active" role="tab" tabindex="0"
                    onclick="changeTab(this)">
                    Daftar Arsip
                </div>
                <div data-tab-id="inventaris-arsip" class="main-tab-btn" role="tab" tabindex="0"
                    onclick="changeTab(this)">
                    Inventaris Arsip
                </div>
                <div data-tab-id="guide-arsip" class="main-tab-btn" role="tab" tabindex="0" onclick="changeTab(this)">
                    Guide Arsip
                </div>
                <div data-tab-id="wawancara-lisan" class="main-tab-btn" role="tab" tabindex="0"
                    onclick="changeTab(this)">
                    Wawancara Secara Lisan
                </div>
            </div>

            <!-- CONTENT AREA-->
            <div id="main-tabs-content" class="w-full mt-8">
                <div data-tab-content-id="daftar-arsip" class="tab-content p-4 rounded-lg">
                    <div class="w-full flex flex-col mb-12">
                        <h3 class="text-xl font-semibold mb-2">Khazanah Arsip Kepresidenan ANRI</h3>
                        <p class="mb-16 text-justify">
                            <span class="font-bold">Khazanah arsip</span> adalah kumpulan arsip atau jumlah keseluruhan
                            arsip yang berasal dari berbagai pencipta arsip dan disimpan di lembaga kearsipan.
                        </p>
                        <h3 class="text-xl font-semibold mb-3">Daftar Arsip</h3>
                        <p class="text-justify">
                            <b>Daftar arsip statis</b> adalah sarana bantu penemuan kembali arsip statis yang memuat
                            sekurang-kurangnya uraian informasi dekripsi arsip statis antara lain:
                        <ol class="list-decimal list-inside">
                            <li>nomor arsip;</li>
                            <li>bentuk redaksi;</li>
                            <li>isi ringkas;</li>
                            <li>kurun waktu penciptaan;</li>
                            <li>tingkat perkembangan;</li>
                            <li>jumlah; dan</li>
                            <li>kondisi arsip.</li>
                        </ol>
                        </p>
                    </div>
                    <div class="mb-6 w-full flex justify-end">
                        <div
                            class="relative flex items-center border border-gray-400 rounded-full py-3 px-3 w-full lg:w-[400px] sm:mx-0
                focus-within:ring-2 focus-within:ring-black focus-within:border-transparent transition duration-300 ease-in-out">
                            <svg class="w-5 h-5 text-gray-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" id="pencarian_daftar" placeholder="Cari Daftar..."
                                class="w-full text-sm placeholder-gray-500 focus:outline-none bg-transparent">
                        </div>
                    </div>
                    <div id="daftar-arsip-data"></div>
                    <div class="flex justify-end">
                        <div id="daftar-arsip-paging" class="box-paging mt-8"></div>
                    </div>
                </div>
                <div data-tab-content-id="inventaris-arsip" class="tab-content p-4 rounded-lg hidden">
                    <div class="w-full flex flex-col mb-12">
                        <h3 class="text-xl font-semibold mb-2">Khazanah Arsip Kepresidenan ANRI</h3>
                        <p class="text-justify">
                            <span class="font-bold">Inventaris arsip</span> adalah sarana bantu penemuan kembali arsip
                            statis yang memuat uraian informasi dari daftar arsip statis yang dilengkapi dengan pendahuluan
                            dan lampiran.
                        </p>
                    </div>
                    <div class="mb-6 w-full flex justify-end">
                        <div
                            class="relative flex items-center border border-gray-400 rounded-full py-3 px-3 w-full lg:w-[400px] sm:mx-0
                focus-within:ring-2 focus-within:ring-black focus-within:border-transparent transition duration-300 ease-in-out">
                            <svg class="w-5 h-5 text-gray-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" id="pencarian_inventaris" placeholder="Cari Inventaris..."
                                class="w-full text-sm placeholder-gray-500 focus:outline-none bg-transparent">
                        </div>
                    </div>
                    <div id="inventaris-arsip-data"></div>
                    <div class="flex justify-end">
                        <div id="inventaris-arsip-paging" class="box-paging mt-8"></div>
                    </div>
                </div>
                <div data-tab-content-id="guide-arsip" class="tab-content p-4 rounded-lg hidden">
                    <div class="w-full prose flex flex-col mb-12">
                        <p class="text-justify mb-4"><b>Guide arsip statis</b> adalah sarana bantu penemuan kembali arsip
                            statis yang memuat uraian informasi
                            mengenai khazanah arsip statis yang tersimpan di lembaga kearsipan dan uraian informasi yang
                            disusun secara tematis. Guide arsip statis terdiri atas 2 (dua) jenis, yakni <b>guide arsip
                                statis
                                khazanah</b> dan <b>guide arsip statis tematis.</b>
                        </p>
                        <p>
                            <b>1. Guide Arsip Statis Khazanah</b>
                        <p class="text-justify">Guide arsip statis khazanah merupakan sarana bantu penemuan kembali arsip
                            statis yang memuat
                            uraian informasi mengenai khazanah arsip statis dan/atau sebagian arsip yang dimiliki dan
                            disimpan oleh lembaga kearsipan.
                        </p>
                        </p>
                        <p class="mt-4">
                            <b>2. Guide Arsip Statis Tematis</b>
                        <p class="text-justify">Guide arsip statis tematis merupakan sarana bantu penemuan kembali arsip
                            statis, berupa uraian
                            informasi mengenai suatu tema tertentu, yang sumbernya berasal dari beberapa khazanah arsip
                            statis yang disimpan di lembaga kearsipan.
                        </p>
                        </p>
                    </div>
                    <div class="mb-6 w-full flex justify-end">
                        <div
                            class="relative flex items-center border border-gray-400 rounded-full py-3 px-3 w-full lg:w-[400px] sm:mx-0
                focus-within:ring-2 focus-within:ring-black focus-within:border-transparent transition duration-300 ease-in-out">
                            <svg class="w-5 h-5 text-gray-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" id="pencarian_guide" placeholder="Cari Guide..."
                                class="w-full text-sm placeholder-gray-500 focus:outline-none bg-transparent">
                        </div>
                    </div>
                    <div id="guide-arsip-data"></div>
                    <div class="flex justify-end">
                        <div id="guide-arsip-paging" class="box-paging mt-8"></div>
                    </div>
                </div>
                <div data-tab-content-id="wawancara-lisan" class="tab-content p-4 rounded-lg hidden">
                    <div class="w-full flex flex-col mb-12">
                        <h3 class="text-xl font-semibold mb-2">Wawancara Sejarah Lisan</h3>
                    </div>
                    <div class="mb-6 w-full flex justify-end">
                        <div
                            class="relative flex items-center border border-gray-400 rounded-full py-3 px-3 w-full lg:w-[400px] sm:mx-0
            focus-within:ring-2 focus-within:ring-black focus-within:border-transparent transition duration-300 ease-in-out">
                            <svg class="w-5 h-5 text-gray-500 mr-3" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" id="pencarian_wawancara" placeholder="Cari Wawancara..."
                                class="w-full text-sm placeholder-gray-500 focus:outline-none bg-transparent">
                        </div>
                    </div>
                    <div id="wawancara-lisan-data"></div>
                    <div class="flex justify-end">
                        <div id="wawancara-lisan-paging" class="box-paging mt-8"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('custome-scripts'); ?>
    <script>
        // Variabel global
        var keyword = '';
        var activeTab = 'daftar-arsip'; // Tab yang aktif load pertama kali

        // --- Konfigurasi Tab dan Status Data ---
        // Mapping antara data-tab-id dengan ID container data/paging dan URL
        const tabMap = {
            'daftar-arsip': {
                url: "<?php echo e(route('arsip.daftar.data')); ?>",
                loaded: false,
                dataId: '#daftar-arsip-data',
                pagingId: '#daftar-arsip-paging',
                inputId: '#pencarian_daftar'
            },
            'inventaris-arsip': {
                url: "<?php echo e(route('arsip.inventaris.data')); ?>",
                loaded: false,
                dataId: '#inventaris-arsip-data',
                pagingId: '#inventaris-arsip-paging',
                inputId: '#pencarian_inventaris'
            },
            'guide-arsip': {
                url: "<?php echo e(route('arsip.guide.data')); ?>",
                loaded: false,
                dataId: '#guide-arsip-data',
                pagingId: '#guide-arsip-paging',
                inputId: '#pencarian_guide'
            },
            'wawancara-lisan': {
                url: "<?php echo e(route('publikasi.wawancara.data')); ?>",
                loaded: false,
                dataId: '#wawancara-lisan-data',
                pagingId: '#wawancara-lisan-paging',
                inputId: '#pencarian_wawancara'
            }
        };

        // Fungsi Debounce (Disarankan untuk performa)
        const debounce = (func, delay) => {
            let timeoutId;
            return function(...args) {
                const context = this;
                clearTimeout(timeoutId);
                timeoutId = setTimeout(() => func.apply(context, args), delay);
            };
        };


        // --- Fungsi Helper ---
        // Fungsi untuk menampilkan indikator loading di kontainer yang benar
        function loading(dataContainerId) {
            $(dataContainerId).html(`
                <div class="flex flex-col items-center justify-center h-80">
                    <i class="bi bi-search text-[#2596be] text-3xl animate-bounce"></i>
                    <div class="mt-1 text-sm text-gray-700">Sedang mengambil data</div>
                </div>
            `);
        }

        // Fungsi untuk mengambil data menggunakan AJAX dan merender di tab yang benar
        function fetchData(tabId, pageUrl = null) {
            const config = tabMap[tabId];

            if (!config) return;

            const url = pageUrl || config.url;

            loading(config.dataId);

            $.ajax({
                url: url,
                type: "GET",
                data: {
                    keyword: keyword
                },
                success: function(data) {
                    $(config.dataId).html(data.view_list);
                    $(config.pagingId).html(data.pagination);
                    // Tandai tab ini sudah dimuat
                    config.loaded = true;
                },
                error: function(xhr) {
                    $(config.dataId).html(
                        '<div class="text-center text-danger">Gagal memuat data. Silakan coba lagi.</div>');
                    console.log(xhr.responseText);
                }
            });
        }


        // --- Logika Penggantian Tab (Gabungan Vanilla JS & AJAX) ---
        window.changeTab = function(clickedElement) {
            // Dapatkan ID tab yang diklik
            const tabId = clickedElement.getAttribute('data-tab-id');
            const contentSelector = `[data-tab-content-id="${tabId}"]`;
            const config = tabMap[tabId];

            // Jika tab sudah aktif, keluar.
            if (tabId === activeTab) return;

            // 1. NON-AKTIFKAN SEMUA HEADER TAB UTAMA
            const allTabs = document.querySelectorAll('.main-tab-btn');
            allTabs.forEach(tab => {
                tab.classList.remove('active');
                tab.setAttribute('tabindex', '-1');
            });

            // 2. AKTIFKAN HEADER TAB YANG DIKLIK
            clickedElement.classList.add('active');
            clickedElement.setAttribute('tabindex', '0');

            // 3. SEMBUNYIKAN SEMUA KONTEN TAB UTAMA (Gunakan jQuery untuk kecepatan)
            $('.tab-content').addClass('hidden');

            // 4. TAMPILKAN KONTEN YANG SESUAI (Gunakan jQuery untuk kecepatan)
            $(contentSelector).removeClass('hidden');

            // 5. UPDATE STATUS TAB AKTIF
            activeTab = tabId;

            // 6. LAZY LOAD DATA (Jika belum dimuat ATAU jika ada keyword)
            // Jika ada keyword di tab baru, kita harus memuat ulang data dengan keyword tersebut.
            keyword = $(config.inputId).val() || '';
            if (config && (!config.loaded || keyword !== '')) {
                fetchData(tabId);
            }
        }


        // --- Event Listener Global ---
        // Inisialisasi: Muat data untuk tab default (daftar-arsip)
        $(document).ready(function() {
            // Data untuk tab default dimuat saat halaman pertama kali load, keyword masih kosong
            fetchData(activeTab);

            // Terapkan event listener ke SEMUA input pencarian
            ['#pencarian_daftar', '#pencarian_inventaris', '#pencarian_guide', '#pencarian_wawancara'].forEach(
                inputId => {

                    // Handler yang akan dipanggil oleh debounce/change
                    const handleInput = () => {
                        const tabId = $(inputId).closest('.tab-content').data('tab-content-id');

                        // Hanya jalankan jika ini adalah tab yang aktif
                        if (tabId === activeTab) {
                            // 1. UPDATE KEYWORD GLOBAL DENGAN NILAI INPUT SAAT INI
                            keyword = $(inputId).val() || '';

                            // 2. Panggil fungsi pemuatan data
                            fetchData(tabId);
                        }
                    };

                    // Event 'keyup' dengan debounce: Memicu pencarian saat user selesai mengetik
                    $(inputId).on('keyup', debounce(handleInput, 400));

                    // Event 'change': Memicu pencarian saat user menekan Enter atau input kehilangan fokus
                    $(inputId).on('change', handleInput);
                });
        });

        // Event Listener untuk Pagination
        $(document).on('click', '.ajax-pagination-link', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            // Muat ulang data pada tab yang aktif saat ini
            fetchData(activeTab, url);
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/fe/pages/arsipkepres/khazanah.blade.php ENDPATH**/ ?>