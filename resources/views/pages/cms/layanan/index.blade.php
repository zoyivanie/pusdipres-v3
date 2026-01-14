@extends('master')
@section('content')
    <section id="ajax-datatable">
        <div class="row">
            <div class="col-12">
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
                <div class="card">
                    <div class="card-header border-bottom">
                        <h4 class="card-title">{{ menuActive()->name }}</h4>
                        <div class="dt-action-buttons text-end">
                            <div class="dt-buttons d-inline-flex">
                                <a href="{{ route('cms-management.konten-layanan.add') }}" class="btn btn-primary btn-sm"
                                    tabindex="0"><span> {!! getSvgBold('icon-add') !!} Tambah
                                    </span></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-datatable">
                        <table class="datatables-ajax table table-responsive" style="width: 100%">
                            <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 10%">Judul Layanan</th>
                                    <th style="width: 10%">Gambar</th>
                                    <th style="width: 10%">Keterangan</th>
                                    <th style="width: 10%">Link</th>
                                    <th style="width: 15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($layanan as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->judul }}</td>
                                        <td>
                                            <img src="{{ asset('uploads/cms/layanan-unggulan/' . $item->gambar) }}"
                                                alt="{{ $item->judul }}" class="img-fluid" style="max-width: 100px">
                                        </td>
                                        <td>{{ $item->keterangan }}</td>
                                        <td>{{ $item->link }}</td>
                                        <td>
                                            <a href="{{ route('cms-management.konten-layanan.edit',Crypt::encrypt($item->id)) }}"
                                                class="btn btn-sm btn-secondary">
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </a>
                                            <a href="javascript:void(0)" onclick="hapus(this)" data-url="{{ route('cms-management.konten-layanan.destroy',Crypt::encrypt($item->id)) }}"
                                                class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                                Hapus
                                            </a>
                                           
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('custom-js')
    <script>
        $(document).ready(function() {
            $('.datatables-ajax').DataTable({
                dom: '<"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',

            });
        });

        function hapus(e) {
            var url = $(e).data('url');
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            })
        }
    </script>
@endsection
