@extends('fe.home2')
@section('custom-css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
@endsection
@section('content')
    <section id="main-section" class="main-section">
        {{-- Judul dan Tanggal (TETAP DI ATAS) --}}
        <h2 class="text-xl font-semibold">{{ $data->judul }}</h2>
        <div class="flex items-center space-x-2 text-gray-700 mb-8">
            <svg class="h-5 w-5 text-gray-500 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15z" />
            </svg>
            <p class="text-sm text-gray-700">
                {{ dateTimeIndo($data->created_at) }}
            </p>
        </div>

        <div class="w-full space-y-8">
            <div x-data="{ openModal: false, modalImageSrc: '', modalTitle: '' }">

                {{-- 1. Area Gambar Thumbnail (ATAS) --}}
                <div class="flex justify-center max-w-4xl mx-auto mb-8">
                    <img src="{{ asset($data->thumbnail) }}" alt="{{ $data->judul }}"
                        class="w-full h-auto object-cover">
                </div>

                {{-- 2. Bagian Lampiran Dokumen (DI BAWAH THUMBNAIL) --}}
                <div class="max-w-7xl mx-auto border-t pt-4">
                    <h3 class="text-lg font-bold mb-3">Lampiran Dokumen</h3>
                    @php
                        $fileName = basename($data->dokumen);
                        $displayFileName = \Illuminate\Support\Str::limit($fileName, 60);
                    @endphp

                    <div
                        class="flex flex-col sm:flex-row sm:justify-between sm:items-center p-4 bg-gray-50 rounded-lg shadow-sm">

                        {{-- Nama File --}}
                        <div class="flex flex-col items-start text-sm mb-3 sm:mb-0">
                            <p class="font-medium text-gray-800 break-all mb-1">
                                {{ $displayFileName }}
                            </p>
                        </div>

                        {{-- Tautan Unduh --}}
                        <a href="{{ asset($data->dokumen) }}" target="_blank"
                            class="bg-black hover:bg-gray-700 text-white py-2 px-4 rounded-full text-sm text-center font-semibold shadow-md flex items-center justify-center transition duration-200">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Unduh Pdf
                        </a>
                    </div>
                </div>

                {{-- 3. SLIDER GAMBAR (Owl Carousel) (DI BAWAH LAMPIRAN DOKUMEN) --}}
                @if (isset($data->foto) && count($data->foto) > 0)
                    <div class="max-w-7xl mx-auto pt-4 border-t mt-8">
                        <h3 class="text-lg font-bold mb-3">Lampiran Foto</h3>
                        <div id="owl-example" class="owl-carousel owl-theme relative">
                            @foreach ($data->foto as $item)
                                <div class="item p-1">
                                    {{-- Kontainer Gambar SLIDER dengan Logika Hover dan Click --}}
                                    <div x-data="{ isHovering: false }" @mouseenter="isHovering = true"
                                        @mouseleave="isHovering = false"
                                        @click="openModal = true; modalImageSrc = '{{ asset($item->filename) }}'; modalTitle = 'Lampiran Foto: {{ $item->filename }}';"
                                        class="relative cursor-pointer rounded-lg overflow-hidden shadow-md transition duration-300 transform hover:scale-[1.02]">

                                        {{-- Gambar Slider --}}
                                        <img src="{{ asset($item->filename) }}" alt="Lampiran Foto"
                                            class="h-60 sm:h-48 w-full object-cover">

                                        {{-- Overlay dengan Ikon Zoom (Muncul saat Hover) --}}
                                        <div x-show="isHovering" x-transition:enter="transition ease-out duration-300"
                                            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                            x-transition:leave="transition ease-in duration-300"
                                            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                            class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">

                                            {{-- Ikon Zoom --}}
                                            <svg class="w-12 h-12 text-white opacity-80" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m-3 0h3">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- 4. Deskripsi (DI BAWAH SLIDER) --}}
                <div class="max-w-7xl mx-auto pt-4 border-t mt-8">
                    <div class="prose max-w-full mx-auto overflow-hidden text-justify">
                        {!! $data->deskripsi !!}
                    </div>
                </div>


                {{-- MODAL POPUP GAMBAR FULLSCREEN (Tetap di sini, karena butuh akses AlpineJS) --}}
                <template x-if="openModal">
                    <div x-cloak class="fixed inset-0 z-[100] bg-black bg-opacity-80 flex items-center justify-center p-4"
                        @click.self="openModal = false">

                        {{-- Konten Modal Gambar --}}
                        <div x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                            class="bg-white rounded-lg shadow-xl max-w-5xl w-full relative 
                                max-h-[90vh] overflow-hidden flex flex-col">

                            {{-- Tombol Close --}}
                            <button @click="openModal = false"
                                class="absolute top-2 right-2 text-white hover:text-gray-300 text-4xl z-10 p-2 leading-none">
                                &times;
                            </button>

                            {{-- Gambar Besar (menggunakan binding src dan alt) --}}
                            <div class="flex-grow max-h-full overflow-y-auto">
                                <img :src="modalImageSrc" :alt="modalTitle" class="w-full h-auto rounded-lg">
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- 5. Frame Flipbook (PALING BAWAH) --}}
        <div class="w-full lg:px-36 mt-12">
            <iframe class="w-full" src="{{ url('page-flipbook') . '?file_path=' . $data->dokumen }}" height="850px"
                title="Dokumen Flipbook"></iframe>
        </div>
    </section>
@endsection
@push('custome-scripts')
    <script src="{{ asset('dflip/js/libs/jquery.min.js') }}" type="text/javascript"></script>
    <!-- Flipbook main Js file -->
    <script src="{{ asset('dflip/js/dflip.min.js') }}" type="text/javascript"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
                nav: false,
                autoplay: true, // Mengaktifkan auto slide
                autoplayTimeout: 5000, // Durasi slide (5000ms = 5 detik)
                autoplayHoverPause: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: 3
                    }
                }
            })
        });
    </script>
@endpush
