@extends('master')

@section('custom-css')

@endsection

@section('title', 'Edit Layanan Unggulan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">CMS</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Layanan Unggulan</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="breadcrumb-item active" class="fw-bold"
            aria-current="page">Edit</a></li>
@endsection

@section('content')
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body ">
                        <!-- form -->
                        <form class="validate-form mt-2 form-horizontal" method="post" id="formadd"
                            action="{{ route('cms-management.konten-layanan.update',Crypt::encrypt($layanan->id)) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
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

                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Judul</label>
                                    <input type="text" class="form-control" name="judul" placeholder="Judul" 
                                        value="{{ $layanan->judul }}">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Link</label>
                                    <input type="url" class="form-control" name="link" placeholder="Link"
                                        value="{{ $layanan->link }}">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Keterangan</label>
                                    <textarea class="form-control" name="keterangan" placeholder="Keterangan..">{{ $layanan->keterangan }}</textarea>
                                </div>

                                <div class="col-12 col-sm-6 mb-1" id="box-image">
                                    <label class="form-label">Gambar</label> <br>
                                    <img src="{{ asset('uploads/cms/layanan-unggulan/'.$layanan->gambar) }}" alt="" class="img-fluid mb-1" style="max-width: 100px" id="image-preview">
                                    <input type="file" class="form-control" name="gambar" placeholder="Gambar" id="gambar"
                                        accept="image/png" value=""> 
                                    <br>
                                    <small>
                                        Ukuran file maksimal 1MB <br>
                                        Format file harus berupa gambar dengan format png
                                    </small>
                                </div>

                                <div class="col-12 d-flex justify-content-end">
                                    <a href="{{ route('cms-management.konten-layanan.index') }}"
                                        class="btn btn-outline-secondary me-1 mt-1 waves-effect">Batal</a>
                                    <button type="submit"
                                        class="btn btn-primary mt-1 waves-effect waves-float waves-light">Simpan
                                    </button>


                                </div>
                            </div>
                        </form>
                        <!--/ form -->
                    </div>
                </div>

                <!--/ security -->
            </div>
        </div>

    </div>
@endsection

@section('custom-js')
    <script>
        $(document).ready(function() {
            addFormValidation()

            $('#gambar').change(function() {
                let file = $(this)[0].files[0];
                let reader = new FileReader();
                reader.onload = (e) => {
                    $('#image-preview').attr('src', e.target.result);
                }
                reader.readAsDataURL(file);
            });
        });

        function addFormValidation() {

            let addForm = $('#formadd');
            addForm.validate({
                rules: {
                    judul: {
                        required: true,
                    },
                    keterangan: {
                        required: true,
                    },
                    gambar: {
                        extension: "png",
                    },
                    link: {
                        required: true,
                        url: true,
                    },
                },
                messages: {
                    judul: {
                        required: "Judul harus diisi",
                    },
                    keterangan: {
                        required: "Keterangan harus diisi",
                    },
                    gambar: {
                        extension: "Format file harus berupa gambar dengan format png",
                    },
                    link: {
                        required: "Link harus diisi",
                        url: "Link harus berupa URL",
                    },
                }
            });
        }
    </script>
@endsection
