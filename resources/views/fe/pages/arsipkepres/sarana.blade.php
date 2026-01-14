@extends('fe.home')

@section('content')
    <section class="page-title page-title-mini">
        <div class="container">
            <div class="page-title-row">

                <div class="page-title-content">
                    <h1>Sarana Bantu Temu Arsip Presiden</h1>
                    {{-- <span>Everything you need to know about our Company</span> --}}
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="#">Arsip Kepresidenan</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Sarana Bantu Temu Arsip Presiden</li>
                    </ol>
                </nav>

            </div>
        </div>
    </section><!-- .page-title end -->
    <section id="content" style="padding: 0px !important">
        <div class="content-wrap bg-light">
            <div class="container">
                <div class="row col-mb-80">
                    <main class="postcontent col-lg-12">

                        <div class="row g-2 g-sm-4 mb-5">
                            <div class="col-sm-3 col-md-5 col-lg-6">
                                <h4 class="my-0">Data Terbaru</h4>
                            </div>
                            <div class="col d-flex justify-content-between">
                                <input class="form-control me-2" type="text" placeholder="Pencarian...">
                                <button id="btn-cari" class="btn btn-secondary" style="width:100px"><i class="bi-search"></i> Cari</button>
                            </div>
                        </div>
                        <div class="row g-4 mb-5" id="data">
                            <div class="text-center">Sedang Mengambil data...</div>
                        </div>


                        <div class="box-paging"></div>
                    

                    </main>

                </div>

            </div>
        </div>
    </section><!-- #content end -->
@endsection
@section('custom-js')
    <script>
        var keyword = '';
        function loading() {
            $('#data').html('<div class="text-center">Sedang Mengambil data...</div>');
        }

        $(document).ready(function() {
            loading();
            $.ajax({
                url: "{{ route('arsip.saranabantu.data') }}",
                type: "GET",
                data: {
                    keyword: keyword
                },
                success: function(data) {
                    $('#data').html(data.view_list);
                    $('.box-paging').html(data.pagination);
                }
            });
        });

        $(document).on('click', '.ajax-pagination-link', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            loading();
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    keyword: keyword
                },
                success: function(response) {
                    $('#data').html(response.view_list);
                    $('.box-paging').html(response.pagination);
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        });

        $(document).on('click', '#btn-cari', function(e) {
            e.preventDefault();
            keyword = $('input[type="text"]').val();
            loading();
            $.ajax({
                url: "{{ route('arsip.saranabantu.data') }}",
                type: "GET",
                data: {
                    keyword: keyword
                },
                success: function(data) {
                    $('#data').html(data.view_list);
                    $('.box-paging').html(data.pagination);
                }
            });
        });
    </script>
@endsection
