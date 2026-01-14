@extends('master_public')

@section('content')
<div class="content-wrapper container-xxl p-0">
    <div class="content-header row">
        <div class="content-header-left col-md-9 col-12 mb-2">
            {{-- <div class="row breadcrumbs-top">
                <div class="col-12">
                    <h2 class="content-header-title float-start mb-0">Layout without menu</h2>
                    <div class="breadcrumb-wrapper">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Home</a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">Layouts</a>
                            </li>
                            <li class="breadcrumb-item active">Layout without menu
                            </li>
                        </ol>
                    </div>
                </div>
            </div> --}}
        </div>
        <div class="content-header-right text-md-end col-md-3 col-12">
            <div class="mb-1 breadcrumb-right">
                <div class="dropdown">
                    <a href="{{ url('/') }}" class="btn-icon btn btn-primary btn-round btn-sm" ><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-home" width="30" height="30" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <polyline points="5 12 3 12 12 3 21 12 19 12"></polyline>
                        <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"></path>
                        <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"></path>
                     </svg> Home </a>
                   
                </div>
            </div>
        </div>
    </div>
    <div class="content-body">
        
        <section id="ajax-datatable">
            <div class="row">
                <div class="col-12">
                    
    
                    {{-- @foreach ($commodities as $item) --}}
                        <div class="card">
                            <div class="card-header border-bottom">
                                <h5 class="card-title"><span class="fs-7"> Lahan Budidaya {{ $commodity->name }} </span></h5>
                            </div>
                            <div class="card-datatable" id="datatable" data-id="{{ $commodity->id }}">
                                
                            </div>
                        </div>
                    {{-- @endforeach --}}
    
    
                </div>
            </div>
        </section>

    </div>
</div>
@endsection

@section('custom-js')
    <script>
        
        $(document).ready(function(){
            getData();
        });

        function getData(){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });


            $.ajax({
                url : '{{ route("dashboard.getDataPublic") }}',
                type : 'POST',
                data : {
                    id : '{{ $commodity->id }}',
                },
                success : function(data){
                    // console.log(data);
                    $('#datatable').html(data.html_table);
                },
            })
        }
    </script>
    
@endsection