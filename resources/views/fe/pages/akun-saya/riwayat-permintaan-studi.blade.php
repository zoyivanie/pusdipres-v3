@extends('fe.home-without-header')

@section('custom-css')
    {{-- Mempertahankan CSS Vendor yang Anda miliki --}}
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/katex.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/monokai-sublime.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/quill.snow.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/quill.bubble.css">

    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/css/core/menu/menu-types/horizontal-menu.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/css/plugins/forms/form-quill-editor.css">

    {{-- DataTables Bootstrap 5 CSS --}}
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/tables/datatable/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/tables/datatable/responsive.bootstrap5.min.css">
    {!! RecaptchaV3::initJs() !!}

    {{-- CSS KUSTOM --}}
    <style>
        /* Memastikan elemen info dan pagination DataTables tidak memiliki padding default Bootstrap */
        #datatable-kunjungan_wrapper .dataTables_info,
        #datatable-kunjungan_wrapper .dataTables_paginate {
            padding: 0;
        }

        /* Styling kustom untuk DataTables pagination (tombol previous/next) agar sejajar */
        .dataTables_wrapper .dataTables_paginate .pagination {
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Kustom Flexbox untuk Footer DataTables yang sudah dipindahkan (Mencegah masalah saat JS gagal menambahkan class) */
        #datatable-footer-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
@endsection

@section('content')
    {{-- Kontainer utama dengan padding/margin --}}
    <div class="w-full pt-8 px-6 sm:px-8 lg:px-14 mb-[300px]">

        {{-- Header dengan tombol kembali --}}
        <div class="flex items-center justify-between mb-8">
            <a href="/" class="flex items-center">
                <svg class="w-6 h-6 text-gray-800 cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                <h1 class="ml-8 text-xl font-semibold text-gray-800">Riwayat Permintaan Studi</h1>
            </a>
        </div>

        <div id="tableRiwayat" class="w-full px-14 mx-auto">

            <div class="bg-[#d9eff8] border border-black rounded-lg">

                {{-- Logic Verifikasi Akun --}}
                @if (Auth::user()->is_active == 0)
                    {{-- Alert Peringatan Tailwind --}}
                    <div class="p-4 mb-4 text-sm text-yellow-800 bg-yellow-100 rounded-lg border border-yellow-300"
                        role="alert">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <span class="font-bold mr-1">Perhatian!</span>Fitur ini hanya bisa diakses jika akun
                                anda sudah di verifikasi oleh admin.
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Control Bar Kustom (Search dan Show Entries) --}}
                    <div
                        class="flex flex-col md:flex-row md:justify-between md:items-center mb-4 space-y-4 md:space-y-0 p-4 sm:p-6">

                        {{-- Search Input Kustom --}}
                        <div class="flex items-center space-x-2">
                            <label for="search-input" class="text-sm font-medium text-gray-700">Search</label>
                            <input type="text" id="search-input" placeholder=""
                                class="border border-gray-300 rounded-md p-2 text-sm w-full md:w-64 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        {{-- Show Entries Dropdown Kustom --}}
                        <div class="flex items-center space-x-2">
                            <label for="show-entries" class="text-sm font-medium text-gray-700">Show</label>
                            <div class="relative">
                                <select id="show-entries"
                                    class="appearance-none border border-gray-300 rounded-md p-2 text-sm pr-8 bg-white focus:ring-blue-500 focus:border-blue-500">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path
                                            d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                    </svg>
                                </div>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Entries</span>
                        </div>
                    </div>

                    {{-- Table Container --}}
                    <div class="overflow-x-auto mt-4">
                        <table class="min-w-full divide-y divide-blue-200" id="datatable-permintaan-studi" style="width: 100%">

                            {{-- Table Header --}}
                            <thead>
                                <tr>
                                    <th class="px-3 py-3 text-left font-medium text-gray-700 tracking-wider ">
                                        No</th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-700 tracking-wider ">
                                        Nama Pemohon</th>

                                    <th class="px-3 py-3 text-left font-medium text-gray-700 tracking-wider ">
                                        Keperluan Studi</th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-700 tracking-wider ">
                                        Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-blue-200">
                                {{-- Data rows will be injected by DataTables --}}
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination Footer Kustom --}}
                    {{-- DataTables Info dan Pagination akan dipindahkan ke div ini oleh JavaScript --}}
                    <div id="datatable-footer-custom" class="px-4 sm:px-6 py-4">
                    </div>
                @endif
            </div>
        </div>

        <div id="detailKonten" class="w-full px-14 mx-auto hidden">

        </div>

    </div>
@endsection

@push('custome-scripts')
    <script src="{{ asset('assets') }}/app-assets/vendors/js/vendors.min.js"></script>

    {{-- DataTables JS --}}
    <script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/jquery.dataTables.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/dataTables.responsive.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/responsive.bootstrap5.js"></script>

    <script>
        var tablePermintaanStudi = $('#datatable-permintaan-studi');
        var getAllUrl = "{{ route('layanan.publik.permintaan-studi.data') }}";

        function renderTablePermintaanStudi() {
            if (tablePermintaanStudi.length) {
                const dataTable = tablePermintaanStudi.DataTable({
                    processing: true,
                    serverSide: true, // Pastikan ini true jika data banyak
                    ajax: {
                        url: getAllUrl,
                        type: 'GET'
                    },
                    dom: 'rtip',
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            className: 'px-3 py-3 text-sm text-gray-900'
                        },
                        {
                            data: 'nama_pemohon',
                            name: 'nama_pemohon', // samakan dengan key di editColumn controller
                            className: 'px-3 py-3 text-sm text-gray-900'
                        },
                        {
                            data: 'permintaan_studi',
                            name: 'permintaan_studi', // samakan dengan key di editColumn controller
                            className: 'px-3 py-3 text-sm text-gray-500'
                        },
                        {
                            data: 'status',
                            name: 'status',
                            className: 'px-3 py-3 text-sm font-medium',
                            orderable: true,
                            searchable: false
                        }
                    ],
                    // Perbaikan agar pagination Tailwind tetap terlihat bagus
                    language: {
                        paginate: {
                            previous: "&laquo;",
                            next: "&raquo;"
                        }
                    },
                    initComplete: function() {
                        const wrapper = $(this).closest('.dataTables_wrapper');
                        const info = wrapper.find('.dataTables_info');
                        const paginate = wrapper.find('.dataTables_paginate');
                        $('#datatable-footer-custom').append(info).append(paginate);
                    },
                    drawCallback: function(settings) {
                        const customFooter = $('#datatable-footer-custom');
                        customFooter.addClass('flex justify-between items-center mt-4');
                    }
                });

                // Search kustom
                $('#search-input').on('keyup', function() {
                    dataTable.search(this.value).draw();
                });

                // Entries kustom
                $('#show-entries').on('change', function() {
                    dataTable.page.len($(this).val()).draw();
                });
            }
        }

        $(document).ready(function() {
            renderTablePermintaanStudi();
        });
    </script>
@endpush
