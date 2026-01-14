@extends('master')

@section('title', 'Edit Permintaan Studi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Layanan Publik</a></li>
    <li class="breadcrumb-item"><a href="{{ route('layanan-publik.permintaan-studi.index') }}" class="fw-bold">Permintaan Studi</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('content')
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Form Edit Permintaan Studi</h4>
                    </div>
                    <div class="card-body">
                        {{-- Perhatikan route dan parameter ID yang dikirim --}}
                        <form class="validate-form mt-2 form-horizontal" method="post" id="formedit"
                            action="{{ route('layanan-publik.permintaan-studi.update', $permintaanStudi->id) }}">
                            @csrf
                            {{-- Karena di web.php route update menggunakan POST, kita tidak perlu @method('PUT') --}}

                            {{-- Global Error Message --}}
                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    <div class="alert-body d-flex align-items-center">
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
                                <div class="col-12 mb-1">
                                    <label class="form-label" for="user_id">Nama Pemohon</label>
                                    <select class="form-select select2" name="user_id" id="user_id">
                                        <option value="">-- Pilih Pemohon --</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ $permintaanStudi->user_id == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12 mb-1">
                                    <label class="form-label" for="keperluan_studi">Keperluan Studi</label>
                                    <textarea class="form-control" name="keperluan_studi" id="keperluan_studi" rows="3" placeholder="Jelaskan keperluan studi...">{{ old('keperluan_studi', $permintaanStudi->keperluan_studi) }}</textarea>
                                </div>

                                <div class="col-12 d-flex justify-content-end mt-2">
                                    <a href="{{ route('layanan-publik.permintaan-studi.index') }}" class="btn btn-outline-secondary me-1">Batal</a>
                                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">Simpan Perubahan</button>
                                </div>
                            </div>
                        </form>
                        </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-js')
    <script src="{{ asset('assets') }}/app-assets/vendors/js/forms/cleave/cleave.min.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi Select2 jika tersedia
            if ($('.select2').length) {
                $('.select2').select2();
            }

            editFormValidation();
        });

        function editFormValidation() {
            let editForm = $('#formedit');
            if (editForm.length) {
                editForm.validate({
                    rules: {
                        user_id: {
                            required: true
                        },
                        keperluan_studi: {
                            required: true,
                            maxlength: 255
                        }
                    },
                    messages: {
                        user_id: {
                            required: 'Silakan pilih nama pemohon'
                        },
                        keperluan_studi: {
                            required: 'Keperluan studi harus diisi',
                            maxlength: 'Maksimal 255 karakter'
                        }
                    },
                    errorElement: 'span',
                    errorPlacement: function (error, element) {
                        error.addClass('invalid-feedback');
                        element.closest('.mb-1').append(error);
                    },
                    highlight: function (element, errorClass, validClass) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function (element, errorClass, validClass) {
                        $(element).removeClass('is-invalid');
                    }
                });
            }
        }
    </script>
@endsection
