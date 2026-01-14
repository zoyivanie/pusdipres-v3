@extends('fe.home')
@section('content')
<section class="page-title page-title-mini">
    <div class="container">
        <div class="page-title-row">

            <div class="page-title-content">
                <h1>Meknisme Layanan</h1>
                {{-- <span>Everything you need to know about our Company</span> --}}
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="#">Layanan Publik</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Mekanisme Layanan</li>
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
                    {!! $data->content !!}
                </div><!-- .entry end -->

            </div>

        </div>
    </div>
</section><!-- #content end -->

@endsection
@section('custom-js')
<script src="{{ asset('assets') }}/app-assets/vendors/js/vendors.min.js"></script>
@endsection
