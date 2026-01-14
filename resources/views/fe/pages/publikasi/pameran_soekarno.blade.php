@extends('fe.home')
@section('content')
<section class="page-title page-title-mini">
    <div class="container">
        <div class="page-title-row">

            <div class="page-title-content">
                <h1>Pameran Virtual Arsip Presiden Soekarno</h1>
                {{-- <span>Everything you need to know about our Company</span> --}}
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="#">Pameran Arsip</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pameran Virtual Arsip Presiden Soekarno</li>
                </ol>
            </nav>

        </div>
    </div>
</section><!-- .page-title end -->
<section id="content">
    <div class="content-wrap">
        <div class="container">

            <div class="single-post mb-0">

                <!-- Single Post
                ============================================= -->
                <div class="entry">

                    <!-- Entry Title
                    ============================================= -->
                    <div class="entry-title">
                        <h2>{{ $data->judul }}</h2>
                    </div><!-- .entry-title end -->

                    <!-- Entry Meta
                    ============================================= -->
                    <div class="entry-meta">
                        <ul>
                            <li><i class="uil uil-schedule"></i> {{ dateTimeIndo($data->created_at) }}</li>
                            {{-- <li><a href="#"><i class="uil uil-eye"></i> {{ $data->visit }}</a></li> --}}
                            {{-- <li><i class="uil uil-folder-open"></i> <a href="#">General</a>, <a href="#">Media</a></li>
                            <li><a href="#"><i class="uil uil-comments-alt"></i> 43 Comments</a></li>
                            <li><a href="#"><i class="uil uil-camera"></i></a></li> --}}
                        </ul>
                    </div><!-- .entry-meta end -->

                    <!-- Entry Image
                    ============================================= -->
                    {{-- <div class="entry-image mb-5"> --}}
                        {{-- <a href="#"><img src="{{ asset('uploads/topsecret/'.$data->thumbnail) }}" alt="Blog Single"></a> --}}

                        {!!  $data->iframe !!}
                    {{-- </div><!-- .entry-image end --> --}}

                    <!-- Entry Content
                    ============================================= -->
                    <div class="entry-content mt-0">

                       {!! $data->deskripsi !!}

                       <div class="card border-default my-4">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <h6 class="fs-6 fw-semibold mb-0">Bagikan:</h6>
                                <div class="d-flex">
                                    <a href="#" class="social-icon si-small text-white border-transparent rounded-circle bg-facebook" title="Facebook">
                                        <i class="bi-facebook"></i>
                                        <i class="bi-facebook"></i>
                                    </a>

                                    <a href="#" class="social-icon si-small text-white border-transparent rounded-circle bg-x-twitter" title="Twitter">
                                        <i class="bi-twitter-x"></i>
                                        <i class="bi-twitter-x"></i>
                                    </a>

                                  

                                    <a href="#" class="social-icon si-small text-white border-transparent rounded-circle bg-whatsapp" title="Whatsapp">
                                        <i class="bi-whatsapp"></i>
                                        <i class="bi-whatsapp"></i>
                                    </a>

                                   

                                    <a href="#" class="social-icon si-small text-white border-transparent rounded-circle bg-email3 me-0" title="Mail">
                                        <i class="bi-envelope"></i>
                                        <i class="bi-envelope"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div><!-- Post Single - Share End -->

                    </div>
                </div><!-- .entry end -->

            </div>

        </div>
    </div>
</section><!-- #content end -->

@endsection
@section('custom-js')
<script src="{{ asset('assets') }}/app-assets/vendors/js/vendors.min.js"></script>
@endsection
