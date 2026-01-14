@extends('master')

@section('custom-css')
    <style>
        #map {
            position: relative;
            z-index: 1;
        }

        .custom-marker {
            width: 20px;
            height: 20px;
            background-color: red;
            border-radius: 50%;
            transition: transform 0.5s ease;
        }

        .custom-marker.animate {
            transform: scale(1.5);
        }

        .content-rig {
            max-height: 30vh;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .content-rig::-webkit-scrollbar {
            width: 8px;
        }

        .content-rig::-webkit-scrollbar-thumb {
            background-color: #888;
            border-radius: 4px;
        }

        .content-rig::-webkit-scrollbar-thumb:hover {
            background-color: #555;
        }

        .content-rig::-webkit-scrollbar-track {
            background-color: #f1f1f1;
            border-radius: 4px;
        }

        .sidebar-rig,
        .sidebar-sumur {
            z-index: 999;
            width: 250px;
            position: relative !important;
            margin-left: 20px;
            top: 20px;
            bottom: auto !important;
        }

        @media (max-width: 600px) {

            .sidebar-rig,
            .sidebar-sumur {
                width: 200px;
            }
        }
    </style>
@endsection


@section('content')
    <div class="content-body">
        <div class="row">
        <div class="col-lg-4 col-sm-4 col-12">
            <div class="card">
                <div class="card-header flex-column align-items-start">
                    <div class="avatar bg-light-secondary p-50 m-0">
                        <div class="avatar-content">
                            <i class="fa fa-users text-secondary font-medium-5"></i>
                        </div>
                    </div>
                    <h2 class="fw-bolder mt-1">{{ $data['total_pengguna_umum'] }}</h2>
                    <p class="card-text">Total Pengguna</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-sm-4 col-12">
            <div class="card">
                <div class="card-header flex-column align-items-start">
                    <div class="avatar bg-light-secondary p-50 m-0">
                        <div class="avatar-content">
                            <i class="fa fa-users text-success font-medium-5"></i>
                        </div>
                    </div>
                    <h2 class="fw-bolder mt-1">{{ $data['total_pengguna_umum_active'] }}</h2>
                    <p class="card-text">Total Pengguna Terverifikasi</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-sm-4 col-12">
            <div class="card">
                <div class="card-header flex-column align-items-start">
                    <div class="avatar bg-light-secondary p-50 m-0">
                        <div class="avatar-content">
                            <i class="fa fa-users text-warning font-medium-5"></i>
                        </div>
                    </div>
                    <h2 class="fw-bolder mt-1">{{ $data['total_pengguna_umum_inactive'] }}</h2>
                    <p class="card-text">Total Pengguna Menunggu Verifikasi</p>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-sm-6 col-12">
            <div class="card">
                <div class="card-header flex-column align-items-start">
                    <div class="avatar bg-light-secondary p-50 m-0">
                        <div class="avatar-content">
                            <i class="fa fa-file-alt text-warning font-medium-5"></i>
                        </div>
                    </div>
                    <h2 class="fw-bolder mt-1">{{ $data['artikel_kontribusi_masyarakat_pending'] }}</h2>
                    <p class="card-text">Kontribusi Masyarakat Menunggu Verifikasi</p>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-sm-6 col-12">
            <div class="card">
                <div class="card-header flex-column align-items-start">
                    <div class="avatar bg-light-secondary p-50 m-0">
                        <div class="avatar-content">
                            <i class="fa fa-file-alt text-success font-medium-5"></i>
                        </div>
                    </div>
                    <h2 class="fw-bolder mt-1">{{ $data['artikel_kontribusi_masyarakat_approved'] }}</h2>
                    <p class="card-text">Kontribusi Masyarakat Disetujui</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-sm-4 col-12">
            <div class="card">
                <div class="card-header flex-column align-items-start">
                    <div class="avatar bg-light-secondary p-50 m-0">
                        <div class="avatar-content">
                            <i class="fa fa-calendar-alt text-secondary font-medium-5"></i>
                        </div>
                    </div>
                    <h2 class="fw-bolder mt-1">{{ $data['total_permohonan_kunjungan'] }}</h2>
                    <p class="card-text">Total Permohonan Kunjungan</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-sm-4 col-12">
            <div class="card">
                <div class="card-header flex-column align-items-start">
                    <div class="avatar bg-light-secondary p-50 m-0">
                        <div class="avatar-content">
                            <i class="fa fa-calendar-alt text-warning font-medium-5"></i>
                        </div>
                    </div>
                    <h2 class="fw-bolder mt-1">{{ $data['total_permohonan_kunjungan_pending'] }}</h2>
                    <p class="card-text">Permohonan Kunjungan Menunggu Verifikasi</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-sm-4 col-12">
            <div class="card">
                <div class="card-header flex-column align-items-start">
                    <div class="avatar bg-light-secondary p-50 m-0">
                        <div class="avatar-content">
                            <i class="fa fa-calendar-alt text-success font-medium-5"></i>
                        </div>
                    </div>
                    <h2 class="fw-bolder mt-1">{{ $data['total_permohonan_kunjungan_approved'] }}</h2>
                    <p class="card-text">Permohonan Kunjungan Disetujui</p>
                </div>
            </div>
        </div>
    </div>

    </div>
@endsection

@section('custom-js')
@endsection
