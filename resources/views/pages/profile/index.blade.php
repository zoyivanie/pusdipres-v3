@extends('master')
@section('content')
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                @include('pages.profile.navbar')

                <div class="card">
                    <div class="card-header border-bottom">
                        <h4 class="card-title">Profile Details</h4>
                    </div>
                    <div class="card-body ">
                        <!-- form -->
                        <form class="validate-form mt-2" method="post" id="formadd" action="{{ route('profile.update') }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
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
                                    <label class="form-label">Nama</label>
                                    <input type="text" class="form-control" name="name" placeholder="John"
                                        value="{{ Auth::user()->name }}">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Email</label>
                                    <input type="text" class="form-control"name="email" placeholder="john@gmail.com"
                                        value="{{ Auth::user()->email }}">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label" for="accountLastName">Posisi</label>
                                    <input type="text" class="form-control" id="accountLastName" disabled
                                        value="{{ Auth::user()->roles->pluck('name')->first() }}">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label" for="accountLastName">Profile</label>
                                    <input class="form-control" type="file" name="profile" id="input-profile_edit">
                                    <small>Ukuran File Maks 2 Mb</small> <br>
                                    <small>Format yang di dukung : png, jpg, jpeg</small>
                                    <div class="mb-1">
                                        <img class="img-fluid rounded mb-75 w-100"
                                            src="{{ auth()->user()->profile == null ? url('no-image.png') : url('profiles/' . auth()->user()->profile) }} "
                                            id="preview_image_edit" alt="avatar img">
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-end">
                                    <button type="submit"
                                        class="btn btn-primary mt-1 me-1 waves-effect waves-float waves-light">Simpan
                                        Perubahan</button>
                                    <button type="reset"
                                        class="btn btn-outline-secondary mt-1 waves-effect">Batal</button>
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
            addFormValidation();

            $('#input-profile_edit').change(function() {
                const file = this.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function(event) {
                        $('#preview_image_edit').attr('src', event.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            })
        });

        function addFormValidation() {
            jQuery.validator.addMethod("noSpace", function(value, element) {
                return value == '' || value.trim().length != 0;
            }, "Route tidak boleh ada spasi");
            let addForm = $('#formadd');
            addForm.validate({
                rules: {
                    name: {
                        required: true
                    },
                    email: {
                        required: true
                    },
                }
            });
        }
    </script>
@endsection
