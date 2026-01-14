@extends('fe.home2')
@section('custom-css')
@endsection
@section('content')
    <section id="main-section" class="main-section">
        <div class="flex items-center mb-8">
            <div class="border-l-4 border-[#FF2400] h-4 mr-2"></div>
            <h1 class="text-lg md:text-lg font-semibold uppercase">
                Jasa Presiden
            </h1>
        </div>
        <div class="w-full mx-auto space-y-2 mb-2">
            @foreach ($data as $item)
                <h3 class="mb-4">
                    <span class="inline-block rounded-[20px] bg-black px-3 py-1 text-lg font-semibold text-white">
                        {{ $item->judul }}
                    </span>
                </h3>
                <div class="w-full mx-auto mb-2">
                    <iframe src="{{ url('page-jasa-presiden') }}?id={{ $item->id }}" id="iframe-{{ $item->id }}"
                        class="w-full border-0" scrolling="no"></iframe>
                </div>
            @endforeach
        </div>
        <div class="w-full mx-auto mt-[50px] flex justify-end py-4 mb-[100px]">
            {!! $link_paginate !!}
        </div>
    </section>
    <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="modalZoomImage" aria-labelledby="modalZoomImageLabel"
        aria-hidden="true">
        {{-- Overlay / Latar Belakang Gelap (modal-backdrop) --}}
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        {{-- Modal Dialog Container --}}
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            {{-- Modal Content (modal-dialog modal-lg) --}}
            <div
                class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-4xl">
                {{-- Modal Body --}}
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    {{-- Konten Body (d-flex justify-content-center align-items-center) --}}
                    <div class="flex justify-center items-center">
                        {{-- Img (width: 100%; height: auto;) --}}
                        <img src="" id="zoomImage" class="w-full h-auto" alt="">
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@push('custome-scripts')
    <script src="{{ asset('assets') }}/app-assets/vendors/js/vendors.min.js"></script>

    <script>
        //FUNGSI UNTUK MENGATUR TINGGI IFRAME
        window.addEventListener('message', function(event) {
            const data = event.data;

            // Pastikan data yang diterima memiliki properti frameHeight dan iframeId
            if (data.frameHeight && data.iframeId) {
                const iframe = document.getElementById(data.iframeId);
                if (iframe) {
                    // Atur tinggi iframe, tambahkan sedikit margin (misalnya 20px) 
                    // untuk menghindari scroll bar muncul karena margin/padding tersembunyi.
                    iframe.style.height = (data.frameHeight + 20) + 'px';
                    console.log(`Tinggi iframe ${data.iframeId} diatur ke: ${data.frameHeight + 20}px`);
                }
            }
        }, false);

        // 1. Fungsi untuk menampilkan modal
        function openZoomModal(imgSrc) {
            document.getElementById('zoomImage').src = imgSrc;
            // Tampilkan modal dengan menghapus kelas 'hidden'
            document.getElementById('modalZoomImage').classList.remove('hidden');
        }

        // 2. Fungsi untuk menyembunyikan modal (Opsional, tapi bagus untuk cleanup)
        function closeZoomModal() {
            document.getElementById('modalZoomImage').classList.add('hidden');
        }

        // 3. Tambahkan listener untuk menutup modal saat overlay diklik (UX yang baik)
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('modalZoomImage');
            modal.addEventListener('click', function(e) {
                closeZoomModal();
            });
        });
    </script>
@endpush
