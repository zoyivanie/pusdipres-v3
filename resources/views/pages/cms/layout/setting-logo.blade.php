@extends('master')

@section('custom-css')

@endsection

@section('title', 'Tentang Pusdipres')

@section('breadcrumb')
    {{-- <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Cms Beranda</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Pengaturan Logo</a></li> --}}

@endsection

@section('content')
    <div class="content-body">
        <section class="full-editor">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Pengaturan Logo</h4>
                        </div>

                        <form action="{{ route('cms-management.setting-logo.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                @if (session('success'))
                                    <div class="alert alert-success" role="alert">
                                        <div class="alert-body d-flex align-items-center">
                                            {!! getSvgBold('icon-check') !!}
                                            <span> {{ session('success') }} </span>
                                        </div>
                                    </div>
                                @endif
                                @if (session('error'))
                                    <div class="alert alert-danger" role="alert">
                                        <div class="alert-body d-flex align-items-center">
                                            {!! getSvgBold('icon-trash') !!}
                                            <span> {{ session('error') }} </span>
                                        </div>
                                    </div>
                                @endif
                                @if ($errors->any())
                                    <div class="alert alert-danger" role="alert">
                                        <div class="alert-body
                        d-flex align-items-center">
                                            {!! getSvgBold('icon-alert-circle') !!}
                                            <span>
                                                @foreach ($errors->all() as $error)
                                                    {{ $error }} <br>
                                                @endforeach
                                            </span>
                                        </div>
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-sm-12">
                                        <img src="{{ asset($content->logo) }}" alt="logo" id="img-logo"
                                            class="img-fluid" style="width: 200px;">

                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group mt-1">
                                            <label for="customFile">Pilih Logo</label>
                                            <input type="file" name="logo" class="form-control" id="customFile">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="col-12 d-flex justify-content-end">

                                            <button type="submit" id="btn-save"
                                                class="btn btn-primary mt-1 waves-effect waves-float waves-light">Simpan
                                                Perubahan
                                            </button>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('custom-js')
    <script>
        $(document).ready(function() {
            $('#customFile').change(function() {
                var file = $(this)[0].files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img-logo').attr('src', e.target.result);
                }
                reader.readAsDataURL(file);
            });

        });
    </script>
@endsection
