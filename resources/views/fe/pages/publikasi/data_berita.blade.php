<div class="grid grid-cols-1 **lg:grid-cols-2** gap-10 p-0">
    @foreach ($items as $item)
        <div
            class="bg-[#E7EEF8] rounded-xl overflow-hidden p-4 flex flex-col lg:flex-row items-start relative transition-all duration-300">

            {{-- Bagian Kiri: Gambar (Perbaikan: Menggunakan Rasio Aspek Tetap dan Tinggi Seragam) --}}
            <div
                class="w-full lg:w-2/5 flex-shrink-0 
                aspect-video sm:aspect-[4/3]
                lg:h-80 xl:h-90 **lg:h-32 xl:h-40** rounded-lg overflow-hidden mb-4 lg:mb-0 lg:mr-6">

                <img src="{{ asset('uploads/berita/' . $item->thumbnail) }}" alt="{{ $item->judul }}"
                    class="object-cover w-full h-full">
            </div>

            {{-- Bagian Kanan: Detail & Tombol (Sisa kode tidak diubah, namun dijamin tingginya fleksibel) --}}
            <div class="flex-grow flex flex-col justify-between w-full lg:w-3/5 relative h-full">

                {{-- Detail (Kategori, Judul, Tanggal/Waktu) --}}
                <div class="flex flex-col items-start">
                    {{-- Kategori --}}
                    <span
                        class="inline-block bg-white capitalize px-3 py-1 text-sm font-medium text-gray-900 border border-gray-900 rounded-full mb-3 self-start">
                        Berita
                    </span>

                    {{-- Judul --}}
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">
                        <a href="{{ route('publikasi.berita.detail', $item->slug) }}"
                            class="hover:text-gray-600">{{ $item->judul }}</a>
                    </h3>


                    <div class="w-full flex flex-row py-0 space-x-2 text-justify pr-4 justify-items-center">
                        {{-- Tanggal & Waktu --}}
                        <div class="flex items-center space-x-2">
                            <svg class="h-5 w-5 text-gray-500 flex-shrink-0" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15z" />
                            </svg>
                            <p class="text-sm text-gray-500">
                                {{ dateIndo($item->tanggal_berita) }}
                            </p>
                        </div>
                        <span class="text-sm text-gray-500">|</span>
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="currentColor" class="text-gray-500">

                                {{-- Jalur untuk bentuk mata dan pupil yang diisi --}}
                                <path
                                    d="M12 4.5c-5.78 0-10.5 5.5-10.5 7.5S6.22 19.5 12 19.5s10.5-5.5 10.5-7.5S17.78 4.5 12 4.5zM12 17a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-3a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />

                            </svg>
                            <span class="text-sm ml-1 text-gray-500">{{ $item->visit }}x dilihat</span>
                        </div>

                    </div>
                    <div class="w-full text-justify mt-4 lg:pr-4">
                        {!! limitDescription($item->deskripsi, 400) !!}
                    </div>
                </div>

                {{-- Tombol Lanjut (Panah Kanan) --}}
                <a href="{{ route('publikasi.berita.detail', $item->slug) }}"
                    class="w-8 h-8 flex items-center justify-center bg-white border-2 border-black rounded-full text-black hover:bg-black hover:text-white transition-colors mt-4 self-end 
                    lg:absolute lg:bottom-4 lg:right-4 lg:mt-0 lg:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    @endforeach
</div>
@if ($items->isEmpty())
    <div class="flex flex-col items-center justify-center h-80">
        <img src="{{ asset('assets-fe') }}/images-new/anri/not_found.png" alt="">

        <div class="text-sm text-gray-400">Data tidak ditemukan</div>
    </div>
@endif
