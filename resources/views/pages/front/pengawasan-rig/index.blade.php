@extends('front')

@section('content')
    <div class="content-body">
        <div class="card" id="cardRig">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title mb-0">Rig</h4>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="" method="POST" id="formRig">
                @csrf
                    <select class="form-select" name="rig" id="rig">
                        <option value=""></option>
                        @foreach ($rig as $r)
                            <option value="{{ $r->id }}">{{ $r->rig_name }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
        <div class="row" id="listReservasi">
        </div>
    </div>
@endsection

@section('custom-js')
    <script>
        $(document).ready(function() {
            $('#rig').select2({
                placeholder: "Pilih"
            });

            $('#rig').change(function() {
                getReservasi();
            });
        })

        function blockCard(el_name) {
            var cardSection = $('#' + el_name);
            cardSection.block({
                message: '<div class="d-flex justify-content-center align-items-center"><p class="me-50 mb-0">Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                css: {
                    backgroundColor: 'transparent',
                    color: '#fff',
                    border: '0'
                },
                overlayCSS: {
                    opacity: 0.5
                }
            });
        }

        function getReservasi() {
            var rig = $("#rig").val();
            var form = $('#formRig');

            $.ajax({
                url: "{{ route('pengawasan-rig.search-reservasi') }}",
                type: 'POST',
                data: form.serialize(),
                beforeSend: function() {
                    pageBlocking();
                },
                success: function(response) {
                    $('#listReservasi').html(response);
                },
                error: function(xhr) {
                    console.log(xhr);
                    toastr.error('Terjadi kesalahan, silahkan coba lagi');
                },
                complete: function() {
                    $.unblockUI();
                }
            });
        }
    </script>
@endsection