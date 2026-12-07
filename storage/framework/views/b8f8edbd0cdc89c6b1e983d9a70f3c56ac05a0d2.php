
<?php $__env->startSection('custom-css'); ?>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('assets-fe')); ?>/css/custom.css">
    <style>

    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <section id="main-section" class="main-section">
        <div class="w-full mx-auto">
            <!-- 1. SELECT BOX / DROPDOWN -->
            
            <?php
                $activePresiden = $listPresiden->firstWhere('slug', $activeSlug);
            ?>
            <div class="w-full text-center mb-12">
                <h1
                    class="text-3xl md:text-4xl font-bold uppercase tracking-widest text-gray-800 border-b-4 border-[#008BD2] inline-block pb-2">
                    <?php echo e($activePresiden ? $activePresiden->nama_presiden : 'Data Presiden'); ?>

                </h1>
            </div>
        </div>


        <div id="main-tabs-container" class="w-full max-w-7xl mx-auto px-4 mb-8">
    <!-- CONTAINER GRID 4 KOLOM (Rata Tengah) -->
    <div id="main-tabs-header" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 justify-center mx-auto mb-8">
        <?php $__currentLoopData = $data->submenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div data-tab-id="<?php echo e($item->slug); ?>" 
                 class="main-tab-btn <?php echo e($key == 0 ? 'active' : ''); ?> flex items-center justify-center text-center px-3 py-2.5 min-h-[68px] text-xs sm:text-sm font-medium border border-[#008BD2] rounded-xl cursor-pointer transition-all duration-200 hover:bg-[#d9eff8]"
                 role="tab" 
                 tabindex="<?php echo e($key == 0 ? '0' : '-1'); ?>"
                 onclick="changeTab(this)">
                <?php echo e($item->nama_menu); ?>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>


            <!-- CONTENT AREA (Level 1) -->
            <div id="main-tabs-content" class="w-full mt-8">

                <?php $__currentLoopData = $data->submenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
                    <div data-tab-content-id="<?php echo e($item->slug); ?>"
                        class="tab-content p-4 rounded-lg <?php echo e($key == 0 ? '' : 'hidden'); ?>">

                        <?php if(count($item->submenu) != 0): ?>
                            
                            <div class="flex space-x-3 border-b border-gray-300 mb-8"
                                id="nested-tab-header-<?php echo e($item->slug); ?>">
                                <?php $__currentLoopData = $item->submenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div data-sub-tab-id="<?php echo e($v->slug); ?>"
                                        class="sub-tab-btn <?php echo e($k == 0 ? 'active' : ''); ?>" onclick="changeNestedTab(this)">
                                        <?php echo e($v->nama_menu); ?>

                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            
                            <div class="nested-tab-content-wrapper">
                                <?php $__currentLoopData = $item->submenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    
                                    <div data-sub-tab-content-id="<?php echo e($v->slug); ?>"
                                        class="sub-tab-content <?php echo e($k == 0 ? '' : 'hidden'); ?>">

                                        
                                        <?php if($v->dokumen != null): ?>
                                            <iframe src="<?php echo e(url('page-flipbook') . '?file_path=' . $v->dokumen); ?>"
                                                height="850px" title="description" class="w-full h-[850px]"></iframe>
                                        <?php endif; ?>

                                        <?php if(count($v->timeline)): ?>
                                            <iframe
                                                src="<?php echo e(url('page-timeline') . '?menu_id=' . $v->id . '&jenis=submenu_sub'); ?>"
                                                title="description" class="w-full h-[500px] rounded-xl bg-white"></iframe>
                                        <?php endif; ?>

                                        <?php echo $v->konten; ?>

                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>

                        
                        <?php if(count($item->submenu) == 0 || $item->dokumen != null || count($item->timeline) || $item->konten): ?>
                            <?php if($item->dokumen != null): ?>
                                <iframe src="<?php echo e(url('page-flipbook') . '?file_path=' . $item->dokumen); ?>" height="850px"
                                    title="description" class="w-full h-[850px]"></iframe>
                            <?php endif; ?>

                            <?php if(count($item->timeline)): ?>
                                <iframe src="<?php echo e(url('page-timeline') . '?menu_id=' . $item->id . '&jenis=submenu'); ?>"
                                    height="850px" title="description" class="w-full h-[850px] rounded-xl"></iframe>
                            <?php endif; ?>

                            <?php echo $item->konten; ?>

                        <?php endif; ?>


                        
                        <?php if(count($item->tags) != 0): ?>
                            <div class="mt-5 flex flex-wrap gap-2">
                                <?php $__currentLoopData = $item->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('search')); ?>?tag=<?php echo e($tag->tag); ?>"
                                        class="px-3 py-1 bg-blue-500 text-white text-sm font-semibold rounded hover:bg-blue-600 transition">
                                        #<?php echo e($tag->tag); ?>

                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('custome-scripts'); ?>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/vendors.min.js"></script>
    <script>
        // 1. FUNGSI UNTUK MENGGANTI TEKS HEADER SESUAI PILIHAN
        function selectItem(element) {
            const selectedText = document.getElementById('selected-text');
            const presidenForm = document.getElementById('presiden-form');
            const slugInput = document.getElementById('presiden-slug-input');

            const newValue = element.getAttribute('data-value');
            const newSlug = element.getAttribute('data-slug');

            // Ganti teks di header
            selectedText.textContent = newValue;
            slugInput.value = newSlug;

            // Tutup dropdown setelah memilih
            toggleDropdown();

            // KIRIM FORM (melakukan request ke controller)
            presidenForm.submit();
        }

        // 2. FUNGSI UNTUK MEMBUKA/MENUTUP DROP DOWN (Sama seperti sebelumnya, disesuaikan dengan header baru)
        function toggleDropdown() {
            const header = document.getElementById('dropdown-header');
            const content = document.getElementById('dropdown-content');
            const icon = document.getElementById('dropdown-icon');

            // Toggle (sembunyikan/tampilkan) konten
            content.classList.toggle('hidden');

            // Mengubah tampilan header saat terbuka/tertutup
            if (content.classList.contains('hidden')) {
                // Dropdown tertutup
                header.classList.add('rounded-full', 'shadow-lg', 'bg-white');
                header.classList.remove('rounded-t-xl', 'shadow-none', 'border-b',
                    'border-gray-200', 'bg-[#d9eff8]'); // Hapus kelas saat terbuka
                icon.classList.remove('rotate-180'); // Panah ke bawah
            } else {
                // Dropdown terbuka
                // Ubah header agar menyatu dengan konten (rounded bawah hilang, bayangan lebih fokus ke atas)
                header.classList.add('rounded-t-xl', 'shadow-none', 'bg-[#d9eff8]');
                header.classList.remove('rounded-full', 'shadow-lg', 'bg-white');
                icon.classList.add('rotate-180'); // Panah ke atas
            }
        }
    </script>
    <script>
        // =========================================================
        // 1. FUNGSI UNTUK MENGONTROL TAB UTAMA (LEVEL 1)
        // =========================================================
        function changeTab(clickedElement) {
            // Dapatkan ID tab yang diklik (misal: 'biografi', 'struktur', dst.)
            const tabId = clickedElement.getAttribute('data-tab-id');
            const contentSelector = `[data-tab-content-id="${tabId}"]`;

            // 1. NON-AKTIFKAN SEMUA HEADER TAB UTAMA
            const allTabs = document.querySelectorAll('.main-tab-btn');
            allTabs.forEach(tab => {
                tab.classList.remove('active');
                // Mengatur tabindex agar hanya tab aktif yang bisa diakses keyboard (aksesibilitas)
                tab.setAttribute('tabindex', '-1');
            });

            // 2. AKTIFKAN HEADER TAB YANG DIKLIK
            clickedElement.classList.add('active');
            clickedElement.setAttribute('tabindex', '0');

            // 3. SEMBUNYIKAN SEMUA KONTEN TAB UTAMA
            const allContents = document.querySelectorAll('.tab-content');
            allContents.forEach(content => {
                content.classList.add('hidden');
            });

            // 4. TAMPILKAN KONTEN YANG SESUAI
            const activeContent = document.querySelector(contentSelector);
            if (activeContent) {
                activeContent.classList.remove('hidden');
            }
        }

        // =========================================================
        // 2. FUNGSI UNTUK MENGONTROL TAB BERSARANG (NESTED TABS - LEVEL 2)
        // =========================================================
        function changeNestedTab(clickedElement) {
            // Dapatkan ID tab bersarang yang diklik (misal: slug sub-menu)
            const nestedTabId = clickedElement.getAttribute('data-sub-tab-id');
            const contentSelector = `[data-sub-tab-content-id="${nestedTabId}"]`;

            // 1. Dapatkan kontainer header nested tab (parent dari tab yang diklik)
            // Ini penting agar kita hanya memproses tab di dalam grup yang sama
            const nestedHeaderContainer = clickedElement.closest('.flex');

            // 2. NON-AKTIFKAN SEMUA HEADER TAB BERSARANG di dalam kontainer yang sama
            const allNestedTabs = nestedHeaderContainer.querySelectorAll('.sub-tab-btn');
            allNestedTabs.forEach(tab => {
                tab.classList.remove('active');
            });

            // 3. AKTIFKAN HEADER TAB BERSARANG YANG DIKLIK
            clickedElement.classList.add('active');

            // 4. Dapatkan kontainer konten bersarang (sibling/tetangga dari header kontainer)
            // Pergi ke parent (.tab-content Level 1) lalu cari .nested-tab-content-wrapper
            const mainContentContainer = clickedElement.closest('.tab-content');
            const nestedContentWrapper = mainContentContainer.querySelector('.nested-tab-content-wrapper');

            // 5. SEMBUNYIKAN SEMUA KONTEN TAB BERSARANG
            const allNestedContents = nestedContentWrapper.querySelectorAll('.sub-tab-content');
            allNestedContents.forEach(content => {
                content.classList.add('hidden');
            });

            // 6. TAMPILKAN KONTEN BERSARANG YANG SESUAI
            const activeNestedContent = nestedContentWrapper.querySelector(contentSelector);
            if (activeNestedContent) {
                activeNestedContent.classList.remove('hidden');
            }
        }

        // =========================================================
        // 3. INISIALISASI (Agar tab utama aktif saat load)
        // =========================================================
        document.addEventListener('DOMContentLoaded', function() {
            // Panggil changeTab untuk tab pertama (indeks 0) jika ada
            const initialActiveTab = document.querySelector('.main-tab-btn.active');
            if (initialActiveTab) {
                // changeTab(initialActiveTab);
                // NOTE: Karena Anda sudah mengatur kelas 'active' dan 'hidden' di Blade
                // berdasarkan $key == 0, pemanggilan fungsi di sini mungkin tidak diperlukan
                // kecuali ada logika yang harus dijalankan saat tab dimuat.
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\presidenpedia-v2\resources\views/fe/pages/presidenpedia/index.blade.php ENDPATH**/ ?>