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
        #datatable-kontribusi_wrapper .dataTables_info,
        #datatable-kontribusi_wrapper .dataTables_paginate {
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
                <h1 class="ml-8 text-xl font-semibold text-gray-800">Riwayat Kontribusi</h1>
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
                        <table class="min-w-full divide-y divide-blue-200" id="datatable-kontribusi" style="width: 100%">

                            {{-- Table Header --}}
                            <thead>
                                <tr>
                                    <th class="px-3 py-3 text-left font-medium text-gray-700 tracking-wider w-[5%]">
                                        No</th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-700 tracking-wider w-[40%]">
                                        Judul Artikel</th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-700 tracking-wider w-[15%]">
                                        Tanggal Diajukan</th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-700 tracking-wider w-[12%]">
                                        Di Verifikasi Oleh</th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-700 tracking-wider w-[10%]">
                                        Status</th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-700 tracking-wider w-1/12">
                                        Thumbnail</th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-700 tracking-wider w-2/12">
                                        Aksi</th>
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
        var tableRiwayatKontribusi = $('#datatable-kontribusi');
        var getAllUrl = "{{ route('kontribusi-masyarakat.get-data') }}";

        function detailKontribusi(id) {
            // pageBlocking();
            $.ajax({
                url: '{{ route('kontribusi-masyarakat.artikel.detail.fe') }}' + '/' + id,
                type: 'GET',
                data: {
                    id: id
                },
                success: function(res) {
                    $('#tableRiwayat').addClass('hidden');
                    $('#detailKonten').html(res);
                    $('#detailKonten').removeClass('hidden');
                }
            })
        }

        function tutupDetail() {
            $('#tableRiwayat').removeClass('hidden');
            $('#detailKonten').html('');
            $('#detailKonten').addClass('hidden');
        }

        function renderTableRiwayatKontribusi() {
            if (tableRiwayatKontribusi.length) {
                // Inisialisasi DataTables
                const dataTable = tableRiwayatKontribusi.DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: getAllUrl,
                    // Menonaktifkan fitur DOM bawaan DataTables
                    // 'r' = processing, 't' = table, 'i' = info, 'p' = pagination
                    // 'l' (Length/Show Entries) dan 'f' (Filtering/Search) dihilangkan
                    dom: 'rtip',

                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            className: 'px-3 py-3 whitespace-nowrap text-sm text-gray-900'
                        },
                        {
                            data: 'judul',
                            name: 'judul',
                            className: 'px-3 py-3 whitespace-nowrap text-sm text-gray-900'
                        },
                        {
                            // Data 'tanggal_diajukan' sudah diformat dan di-render di PHP
                            data: 'tanggal_diajukan',
                            name: 'tanggal_diajukan',
                            className: 'px-3 py-3 whitespace-nowrap text-sm text-gray-500'
                        },
                        {
                            // Data 'approved_by' sudah di-render di PHP
                            data: 'approved_by',
                            name: 'approved_by',
                            className: 'px-3 py-3 whitespace-nowrap text-sm text-gray-900'
                        },
                        {
                            // Data 'status' sudah di-render HTML dengan Tailwind di PHP
                            data: 'status',
                            name: 'status',
                            // Hapus fungsi render kustom di sini
                            className: 'px-3 py-3 whitespace-nowrap text-sm font-medium'
                        },
                        {
                            // Data 'thumbnail' sudah di-render HTML dengan Tailwind di PHP
                            data: 'thumbnail',
                            name: 'thumbnail',
                            orderable: false,
                            searchable: false,
                            // Hapus fungsi render kustom di sini
                            className: 'px-3 py-3'
                        },
                        {
                            // Data 'aksi' sudah di-render HTML dengan Tailwind di PHP
                            data: 'aksi',
                            name: 'aksi',
                            orderable: false,
                            searchable: false,
                            // Hapus fungsi render kustom di sini
                            className: 'px-3 py-3 whitespace-nowrap text-sm font-medium w-24',
                        },
                    ],
                    // *FUNGSI DRAW CALLBACK DAN INIT COMPLETE UNTUK MENGATUR CUSTOM FOOTER*
                    initComplete: function() {
                        // Memindahkan elemen DataTables ke div kustom
                        const wrapper = $(this).closest('.dataTables_wrapper');
                        const info = wrapper.find('.dataTables_info');
                        const paginate = wrapper.find('.dataTables_paginate');

                        // Pastikan elemen Info dan Paginate dipindahkan ke wrapper kustom
                        $('#datatable-footer-custom').append(info).append(paginate);
                    },
                    drawCallback: function(settings) {
                        // Mendapatkan custom footer
                        const customFooter = $('#datatable-footer-custom');
                        const infoElement = customFooter.find('.dataTables_info');
                        const paginateElement = customFooter.find('.dataTables_paginate');

                        // Menambahkan kelas flexbox pada custom footer (sebagai redundansi/antisipasi)
                        customFooter.addClass('flex justify-between items-center');

                        // Menyesuaikan tampilan pagination Bootstrap 5 agar tombol Previous/Next sejajar
                        paginateElement.find('.pagination').addClass('justify-end');

                        // Menghapus kelas kolom Bootstrap yang mungkin mengganggu tata letak flex
                        infoElement.parent().removeClass('col-sm-12 col-md-5');
                        paginateElement.parent().removeClass('col-sm-12 col-md-7');
                    }
                });

                // Menghubungkan Search Input Kustom ke DataTables
                $('#search-input').on('keyup', function() {
                    dataTable.search(this.value).draw();
                });

                // Menghubungkan Show Entries Kustom ke DataTables
                $('#show-entries').on('change', function() {
                    dataTable.page.len($(this).val()).draw();
                });
            }
        }

        $(document).ready(function() {
            renderTableRiwayatKontribusi();
        });
    </script>
@endpush
