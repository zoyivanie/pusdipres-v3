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
                            <h4 class="card-title">Pengaturan Footer</h4>
                        </div>

                        <form action="{{ route('cms-management.setting-footer.update') }}" method="POST" id="addForm"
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
                                        <img src="{{ asset($logo->content) }}" alt="logo" id="img-logo"
                                            class="img-fluid" style="width: 200px;">

                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group mt-1 mb-1">
                                            <label for="customFile">Pilih Logo</label>
                                            <input type="file" name="logo" class="form-control" id="customFile">
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label">Judul</label>
                                        <input type="text" class="form-control" name="judul" placeholder="Judul"
                                            value="{{ $judul->content }}">
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label">Alamat</label>
                                        <textarea class="form-control" name="alamat" placeholder="Alamat" rows="3">{{ $alamat->content }}</textarea>
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" placeholder="Email"
                                            value="{{ $email->content }}">
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label">No Telpon</label>
                                        <input type="text" class="form-control" name="no_telpon" placeholder="No Telpon"
                                            value="{{ $no_telpon->content }}">
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label">Copyright</label>
                                        <input type="text" class="form-control" name="copyright" placeholder="Copyright"
                                            value="{{ $copy_right->content }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-sm-12">
                                        <label class="form-label mt-1 fs-5 fw-bold">Link Sosial Media</label>
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label mt-1">Facebook</label>
                                        <input type="url" class="form-control" name="facebook" placeholder="Facebook"
                                            value="{{ $link_facebook->content }}">
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label mt-1">X / Twitter</label>
                                        <input type="url" class="form-control" name="twitter" placeholder="Twitter"
                                            value="{{ $link_twitter->content }}">
                                    </div>
                                    
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label mt-1">Instagram</label>
                                        <input type="url" class="form-control" name="instagram" placeholder="Instagram"
                                            value="{{ $link_instagram->content }}">
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label mt-1">Youtube</label>
                                        <input type="url" class="form-control" name="youtube" placeholder="Youtube"
                                            value="{{ $link_youtube->content }}">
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

            formValidation();


        });

        function formValidation() {
            let addForm = $('#addForm');
            addForm.validate({
                rules: {
                    judul: {
                        required: true,
                    },
                    alamat: {
                        required: true,
                    },
                    email: {
                        required: true,
                        email: true,
                    },
                    no_telpon: {
                        required: true,
                    },
                    logo: {
                        extension: "jpg|jpeg|png",
                    },
                    copyright:{
                        required: true,
                    },
                    facebook:{
                        required: true,
                        url: true,
                    },
                    twitter:{
                        required: true,
                        url: true,
                    },
                    instagram:{
                        required: true,
                        url: true,
                    },
                    youtube:{
                        required: true,
                        url: true,
                    }
                },
                messages: {
                    judul: {
                        required: "Judul tidak boleh kosong",
                    },
                    alamat: {
                        required: "Alamat tidak boleh kosong",
                    },
                    email: {
                        required: "Email tidak boleh kosong",
                        email: "Email tidak valid",
                    },
                    no_telpon: {
                        required: "No Telpon tidak boleh kosong",
                    },
                    logo: {
                        extension: "File harus berupa gambar",
                    },
                    copyright:{
                        required: "Copyright tidak boleh kosong",
                    },
                    facebook:{
                        required: "Facebook tidak boleh kosong",
                        url: "Facebook tidak valid",
                    },
                    twitter:{
                        required: "Twitter tidak boleh kosong",
                        url: "Twitter tidak valid",
                    },
                    instagram:{
                        required: "Instagram tidak boleh kosong",
                        url: "Instagram tidak valid",
                    },
                    youtube:{
                        required: "Youtube tidak boleh kosong",
                        url: "Youtube tidak valid",
                    }

                },
            });
        }
    </script>
@endsection
