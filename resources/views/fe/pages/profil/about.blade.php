@extends('fe.home2')
@section('custom-css')
@endsection
@section('content')
    <section id="main-section" class="main-section">
        <div class="flex items-center mb-8">
            <div class="border-l-4 border-[#FF2400] h-4 mr-2"></div>
            <h2 class="text-xl font-semibold">Tentang Pusdipres</h2>
        </div>
        <div class="w-full md:w-[90%] mb-[300px] text-justify text-[16px]">
            <p>
                {!! $about->content !!}
            </p>
        </div>
    </section>
@endsection
@section('custom-js')
@endsection
