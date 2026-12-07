@extends('fe.home2')
@section('custom-css')
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets-fe') }}/css/custom.css">
    <style>

    </style>
@endsection
@section('content')
    <section id="main-section" class="main-section">
        <div class="w-full mx-auto">
            <!-- 1. SELECT BOX / DROPDOWN -->
            {{-- <div class="relative w-full lg:w-1/4 mb-12 font-sans">
                <label for="pilih-presiden" class="block font-semibold text-gray-700 mb-2">Pilih Presiden</label>
                @php
                    // 1. Cari objek presiden yang slug-nya sama dengan $activeSlug
                    // $activePresiden akan berisi objek model yang sesuai.
                    $activePresiden = $listPresiden->firstWhere('slug', $activeSlug);

                    // 2. Tentukan nama yang akan ditampilkan di header
                    // Jika ditemukan, gunakan nama presiden tersebut. Jika tidak (atau kosong), gunakan teks default.
                    $defaultName = $activePresiden ? $activePresiden->nama_presiden : 'Pilih Presiden...';
                @endphp
                <div class="relative w-100">
                    <form id="presiden-form" method="POST" action="{{ route('fe.presidenpedia.select') }}">
                        @csrf
                        @honeypot
                        <input type="hidden" name="slug" id="presiden-slug-input" value="{{ $activeSlug }}">
                        <div id="dropdown-header"
                            class="flex items-center justify-between px-4 py-3 bg-white border-1 border-black shadow-lg rounded-full cursor-pointer hover:bg-[#d9eff8] transition duration-150"
                            onclick="toggleDropdown()">

                            <span id="selected-text" class="text-sm uppercase text-gray-800">
                                {{ $defaultName }}
                            </span>

                            <svg id="dropdown-icon"
                                class="w-5 h-5 text-gray-600 transition-transform duration-300 transform rotate-0"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </div>

                        <div id="dropdown-content" class="absolute hidden w-full mt-0 bg-white shadow-xl z-10 rounded-b-xl">
                            <div class="py-2">
                                @foreach ($listPresiden as $item)
                                    <a href="#"
                                        class="dropdown-item block px-4 py-3 text-sm uppercase text-gray-700 hover:bg-gray-100 cursor-pointer"
                                        data-value="{{ $item->nama_presiden }}" data-slug="{{ $item->slug }}"
                                        onclick="selectItem(this)">
                                        {{ $item->nama_presiden }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </form>
                </div>
            </div> --}}
            @php
                $activePresiden = $listPresiden->firstWhere('slug', $activeSlug);
            @endphp
            <div class="w-full text-center mb-12">
                <h1
                    class="text-3xl md:text-4xl font-bold uppercase tracking-widest text-gray-800 border-b-4 border-[#008BD2] inline-block pb-2">
                    {{ $activePresiden ? $activePresiden->nama_presiden : 'Data Presiden' }}
                </h1>
            </div>
        </div>


        <div id="main-tabs-container" class="w-full max-w-7xl mx-auto px-4 mb-8">
    <!-- CONTAINER GRID 4 KOLOM (Rata Tengah) -->
    <div id="main-tabs-header" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 justify-center mx-auto mb-8">
        @foreach ($data->submenu as $key => $item)
            <div data-tab-id="{{ $item->slug }}" 
                 class="main-tab-btn {{ $key == 0 ? 'active' : '' }} flex items-center justify-center text-center px-3 py-2.5 min-h-[68px] text-xs sm:text-sm font-medium border border-[#008BD2] rounded-xl cursor-pointer transition-all duration-200 hover:bg-[#d9eff8]"
                 role="tab" 
                 tabindex="{{ $key == 0 ? '0' : '-1' }}"
                 onclick="changeTab(this)">
                {{ $item->nama_menu }}
            </div>
        @endforeach
    </div>


            <!-- CONTENT AREA (Level 1) -->
            <div id="main-tabs-content" class="w-full mt-8">

                @foreach ($data->submenu as $key => $item)
                    {{-- Menggunakan data-tab-content-id yang sesuai dengan data-tab-id di header --}}
                    <div data-tab-content-id="{{ $item->slug }}"
                        class="tab-content p-4 rounded-lg {{ $key == 0 ? '' : 'hidden' }}">

                        @if (count($item->submenu) != 0)
                            {{-- NAVIGASI TAB BERSARANG (NESTED TABS - LEVEL 2 HEADER) --}}
                            <div class="flex space-x-3 border-b border-gray-300 mb-8"
                                id="nested-tab-header-{{ $item->slug }}">
                                @foreach ($item->submenu as $k => $v)
                                    <div data-sub-tab-id="{{ $v->slug }}"
                                        class="sub-tab-btn {{ $k == 0 ? 'active' : '' }}" onclick="changeNestedTab(this)">
                                        {{ $v->nama_menu }}
                                    </div>
                                @endforeach
                            </div>

                            {{-- KONTEN TAB BERSARANG (NESTED TABS - LEVEL 2 CONTENT) --}}
                            <div class="nested-tab-content-wrapper">
                                @foreach ($item->submenu as $k => $v)
                                    {{-- Kontainer Konten Level 2: Menggantikan <div class="tab-pane fade ..."> --}}
                                    <div data-sub-tab-content-id="{{ $v->slug }}"
                                        class="sub-tab-content {{ $k == 0 ? '' : 'hidden' }}">

                                        {{-- LOGIKA KONTEN LEVEL 2 --}}
                                        @if ($v->dokumen != null)
                                            <iframe src="{{ url('page-flipbook') . '?file_path=' . $v->dokumen }}"
                                                height="850px" title="description" class="w-full h-[850px]"></iframe>
                                        @endif

                                        @if (count($v->timeline))
                                            <iframe
                                                src="{{ url('page-timeline') . '?menu_id=' . $v->id . '&jenis=submenu_sub' }}"
                                                title="description" class="w-full h-[500px] rounded-xl bg-white"></iframe>
                                        @endif

                                        {!! $v->konten !!}
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- KONTEN UTAMA LEVEL 1 (Jika tidak ada submenu) --}}
                        @if (count($item->submenu) == 0 || $item->dokumen != null || count($item->timeline) || $item->konten)
                            @if ($item->dokumen != null)
                                <iframe src="{{ url('page-flipbook') . '?file_path=' . $item->dokumen }}" height="850px"
                                    title="description" class="w-full h-[850px]"></iframe>
                            @endif

                            @if (count($item->timeline))
                                <iframe src="{{ url('page-timeline') . '?menu_id=' . $item->id . '&jenis=submenu' }}"
                                    height="850px" title="description" class="w-full h-[850px] rounded-xl"></iframe>
                            @endif

                            {!! $item->konten !!}
                        @endif


                        {{-- TAGS --}}
                        @if (count($item->tags) != 0)
                            <div class="mt-5 flex flex-wrap gap-2">
                                @foreach ($item->tags as $tag)
                                    <a href="{{ route('search') }}?tag={{ $tag->tag }}"
                                        class="px-3 py-1 bg-blue-500 text-white text-sm font-semibold rounded hover:bg-blue-600 transition">
                                        #{{ $tag->tag }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
@push('custome-scripts')
    <script src="{{ asset('assets') }}/app-assets/vendors/js/vendors.min.js"></script>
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
@endpush
