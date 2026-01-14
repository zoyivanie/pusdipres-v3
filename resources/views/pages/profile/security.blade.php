@extends('master')
@section('content')
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                @include('pages.profile.navbar')

                <div class="card">
                    <div class="card-header border-bottom">
                        <h4 class="card-title">Change Password</h4>
                    </div>
                    <div class="card-body ">
                        <!-- form -->
                        <form class="validate-form mt-2 form-horizontal" method="post" id="formadd"
                            action="{{ route('profile.update-password') }}">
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
                                <div class="col-12">
                                    <div class="mb-1 row">
                                        <div class="col-sm-2">
                                            <label class="col-form-label" for="old_password">Password Lama</label>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="input-group input-group-merge">
                                                <span class="input-group-text"><i data-feather="lock"></i></span>
                                                <input type="password" id="old_password" class="form-control"
                                                    name="old_password" placeholder="***********" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-1 row">
                                        <div class="col-sm-2">
                                            <label class="col-form-label" for="password">Password</label>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="input-group input-group-merge">
                                                <span class="input-group-text"><i data-feather="lock"></i></span>
                                                <input type="password" id="password" class="form-control" name="password"
                                                    placeholder="***********" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-1 row">
                                        <div class="col-sm-2">
                                            <label class="col-form-label" for="password_confirmation">Repassword</label>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="input-group input-group-merge">
                                                <span class="input-group-text"><i data-feather="lock"></i></span>
                                                <input type="password" id="password_confirmation" class="form-control"
                                                    name="password_confirmation" placeholder="***********" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit"
                                        class="btn btn-primary mt-1 me-1 waves-effect waves-float waves-light">Ubah
                                        Password</button>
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
        });

        function addFormValidation() {
            let addForm = $('#formadd');
            addForm.validate({
                rules: {
                    old_password: {
                        required: true
                    },
                    password: {
                        required: true
                    },
                    password_confirmation: {
                        required: true,
                        equalTo: '#password'
                    }
                },
            });
        }
    </script>
@endsection
