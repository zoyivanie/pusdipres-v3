@extends('master_public')
@section('custom-css')
<style>
    @media screen and (max-width: 600px) {
        .custom-margin {
            margin-top : 30px;
        }
    }
</style>
@endsection
@section('content')
<div class="content-wrapper container-xxl p-0">
    <div class="content-header row">
        {{-- <div class="content-header-left col-md-9 col-12 mb-2">
            <div class="row breadcrumbs-top">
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
            </div>
        </div> --}}
        {{-- <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
            <div class="mb-1 breadcrumb-right">
                <div class="dropdown">
                    <button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i data-feather="grid"></i></button>
                    <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item" href="app-todo.html"><i class="me-1" data-feather="check-square"></i><span class="align-middle">Todo</span></a><a class="dropdown-item" href="app-chat.html"><i class="me-1" data-feather="message-square"></i><span class="align-middle">Chat</span></a><a class="dropdown-item" href="app-email.html"><i class="me-1" data-feather="mail"></i><span class="align-middle">Email</span></a><a class="dropdown-item" href="app-calendar.html"><i class="me-1" data-feather="calendar"></i><span class="align-middle">Calendar</span></a></div>
                </div>
            </div>
        </div> --}}
    </div>
    <div class="content-body">
        
        <section id="dashboard-ecommerce">
            <div class="row match-height">
                <!-- Medal Card -->
                @foreach ($commodities as $item)
                <div class="col-xl-6 col-md-6 col-12">
                    <div class="card card-congratulation-medal">
                        <div class="card-body">
                            <h4>Lahan Budidaya {{ $item->name }}</h4>
                            {{-- <p class="card-text font-small-3">You have won gold medal</p> --}}
                            <h3 class="mb-75 mt-4 pt-50">
                    
                            </h3>
                            <a href="{{ route('dashboard.indexPublicDashboard',Crypt::encrypt($item->id)) }}" class="btn btn-primary">Lihat Dashboard Lahan</a>
                            <img src="{{ asset('assets/' . $item->image) }}" class="congratulation-medal custom-margin" style="width:35%" alt="Medal Pic" />
                        </div>
                    </div>
                </div>
                @endforeach
                
                <!--/ Medal Card -->

               
            </div>

        </section>
        <!-- Dashboard Ecommerce ends -->

    </div>
</div>
@endsection