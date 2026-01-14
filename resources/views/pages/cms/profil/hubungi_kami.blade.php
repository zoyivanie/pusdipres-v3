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

                        <form action="{{ route('cms-management.hubungi-kami.update') }}" method="POST" id="addForm"
                            enctype="multipart/form-data">
                            @csrf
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
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label">Iframe Maps</label>
                                        <textarea class="form-control" name="maps" placeholder="Iframe Maps" rows="3">{{ $maps->content }}</textarea>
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
                                        <input type="text" class="form-control" name="telp" placeholder="No Telpon"
                                            value="{{ $telp->content }}">
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label">Jam Kerja</label>
                                        <input type="text" class="form-control" name="jam_kerja" placeholder="Jam Kerja"
                                            value="{{ $jam_kerja->content }}">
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
                    maps: {
                        required: true,
                    },
                    alamat: {
                        required: true,
                    },
                    email: {
                        required: true,
                    },
                    telp: {
                        required: true,
                    },
                    jam_kerja: {
                        required: true,
                    },
                },
                messages: {
                    maps: {
                        required: "Iframe Maps tidak boleh kosong",
                    },
                    alamat: {
                        required: "Alamat tidak boleh kosong",
                    },
                    email: {
                        required: "Email tidak boleh kosong",
                    },
                    telp: {
                        required: "No Telpon tidak boleh kosong",
                    },
                    jam_kerja: {
                        required: "Jam Kerja tidak boleh kosong",
                    },
                },
            });
        }
    </script>
@endsection
