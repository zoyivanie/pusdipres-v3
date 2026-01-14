@extends('fe.home2')

@section('content')
    <section id="main-section" class="main-section">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="mb-10">
                    @if ($jenis_pencarian == 'tag')
                        <h4 class="text-xl font-bold text-gray-800">Hasil Pencarian Tag <span
                                class="text-blue-500">"{{ $tag }}"</span></h4>
                    @else
                        <h4 class="text-xl font-bold text-gray-800">Hasil Pencarian <span
                                class="text-blue-500">"{{ $keyword }}"</span></h4>
                    @endif
                </div>

                <div class="grid grid-cols-1 **lg:grid-cols-2** gap-10 p-0" id="data">
                    @include('fe.search_data')
                </div>

                <div class="box-paging mt-12 flex justify-center">
                    {!! $link_paginate !!}
                </div>

            </div>
        </div>
    </section>
@endsection

@section('custom-js')
    <script>
        // Ambil nilai keyword/tag dari server-side untuk digunakan di AJAX
        var keyword = "{{ $keyword }}";
        var tag = "{{ $tag }}";

        function loading() {
            $('#data').html(
                '<div class="col-span-full flex justify-center py-20"><div class="animate-pulse text-gray-400 font-medium text-lg">Sedang mengambil data...</div></div>'
            );
        }

        $(document).on('click', '.ajax-pagination-link', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');

            loading();

            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    keyword: keyword,
                    tag: tag
                },
                success: function(response) {
                    // Jika response sukses, ganti konten data dan paging
                    // Catatan: Controller Anda harus mengembalikan JSON dengan key 'view_list' dan 'pagination'
                    $('#data').html(response.view_list);
                    $('.box-paging').html(response.pagination);

                    // Scroll smooth ke atas main section
                    $('html, body').animate({
                        scrollTop: $("#main-section").offset().top - 50
                    }, 500);
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert('Terjadi kesalahan saat mengambil data.');
                }
            });
        });
    </script>
@endsection
