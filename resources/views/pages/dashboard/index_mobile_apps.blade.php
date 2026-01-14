@extends('master')

@section('custom-css')
@endsection


@section('content')
    <section id="ajax-datatable">
        <div class="row">
            <div class="col-md-6">
               <div class="card">
                <div class="card-body text-center">
                    <h1>Aplikasi Android</h1>
                    <img src="{{ asset('Agro-bi.corp.svg') }}" class="mb-3" alt="">
                </div>
               </div>
            </div>
            <div class="col-md-6">
               <img src="{{ asset('qr-ios.svg') }}" class="mb-3" alt="">
            </div>
        </div>
        <br>
    </section>
@endsection

@section('custom-js')
    <script>
        
    </script>
@endsection
