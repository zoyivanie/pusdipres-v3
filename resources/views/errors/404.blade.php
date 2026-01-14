@extends('errors.master')

@section('content')
    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <!-- Error page-->
                <div class="misc-wrapper">
                    <a class="brand-logo" href="{{ route('login') }}">
                        <img src="{{ asset('assets-fe') }}/images/anri/logo-anri.png" style="width: 300px" alt="">
                    </a>
                    <div class="misc-inner p-2 p-sm-3">
                        <div class="w-100 text-center">
                            <h2 class="mb-1">Halaman tidak ditemukan! 🕵🏻‍♀️</h2>
                            <p class="mb-2">Ups! 😖 Url tidak ditemukan di server.</p><a
                                class="btn btn-primary mb-2 btn-sm-block" href="{{ URL::previous() }}">Kembali ke Halaman Sebelumnya</a><img
                                class="img-fluid" src="{{ asset('assets') }}/app-assets/images/pages/error.svg" alt="Error page" />
                        </div>
                    </div>
                </div>
                <!-- / Error page-->
            </div>
        </div>
    </div>
@endsection
