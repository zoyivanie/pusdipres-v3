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

                                <a href="{{ route('layanan-publik.permintaan-studi.create') }}"
                                    class="btn btn-primary btn-sm" tabindex="0"><span> {!! getSvgBold('icon-add') !!} Tambah
                                    </span></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-datatable">
                        <table class="datatables-ajax table table-responsive" id="datatable-sub-block" style="width: 100%">
                            <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 20%">Nama Pemohon</th>
                                    <th style="width: 20%">Email Pemohon</th>
                                    <th style="width: 20%">No WhatsApp Pemohon</th>
                                    <th>Keperluan Studi</th>
                                    <th>Status</th>
                                    <th style="width: 15%">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('layanan-publik.permintaan-studi.export') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exportModalLabel">Export Excel</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                            <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Export</button>
                    </div>
                </form>
            </div>
        </div>
    </div> --}}
@endsection

@section('custom-js')
    <script>
        const getAllUrl = '{{ route('layanan-publik.permintaan-studi.index') }}';
        const tableBlock = $('#datatable-sub-block');

        $(document).ready(function() {
            renderTableBlocks();
        });

        function renderTableBlocks() {
            if (tableBlock.length) {
                tableBlock.DataTable({
                    processing: true,
                    serverSide: false,
                    dom: '<"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                    ajax: getAllUrl,
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'user.name',
                            name: 'user.name',
                            defaultContent: '-'
                        },
                        {
                            data: 'user.email',
                            name: 'user.email',
                            defaultContent: '-'
                        },
                        {
                            data: 'user.no_wa',
                            name: 'user.no_wa',
                            defaultContent: '-'
                        },
                        {
                            data: 'keperluan_studi',
                            name: 'keperluan_studi'
                        },
                        {
                            data: 'status',
                            name: 'status'
                        },
                        {
                            data: 'aksi',
                            name: 'aksi',
                            orderable: false,
                            searchable: false
                        },
                    ]
                });
            }
        }

        function destroyPermintaanStudi(id) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda tidak akan dapat mengembalikan data ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    pageBlocking();
                    $.ajax({
                        type: 'POST',
                        url: '{{ route('layanan-publik.permintaan-studi.destroy') }}',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            id: id
                        },
                        success: function(res) {
                            $.unblockUI();
                            Swal.fire(
                                'Terhapus!',
                                res.message || 'Data berhasil dihapus',
                                'success'
                            );
                            tableBlock.DataTable().ajax.reload();
                        },
                        error: function(err) {
                            $.unblockUI();
                            Swal.fire(
                                'Error!',
                                'Terjadi kesalahan saat menghapus data.',
                                'error'
                            );
                        }
                    })
                }
            })
        }

        function approveStudi(id) {
            Swal.fire({
                title: 'Setujui Permintaan?',
                text: "Permintaan studi ini akan ditandai sebagai disetujui. Pastikan anda telah menghubungi pemohon sebelumnya.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28c76f',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Setujui!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    updateStatusAjax(id, 'approved');
                }
            })
        }

        // --- FUNGSI REJECT ---
        function rejectStudi(id) {
            Swal.fire({
                title: 'Tolak Permintaan?',
                text: "Berikan alasan penolakan:",
                input: 'textarea',
                inputPlaceholder: 'Tulis alasan di sini...',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ea5455',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    if (!value || !value.trim()) {
                        return 'Alasan penolakan wajib diisi!'
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    updateStatusAjax(id, 'rejected', result.value.trim());
                }
            })
        }

        // Keep failures distinguishable: permissions, expired session, validation and save errors.
        let studiStatusPending = false;
        function updateStatusAjax(id, status, catatan = '') {
            if (studiStatusPending) return;
            studiStatusPending = true;
            pageBlocking();
            $.ajax({
                type: 'POST',
                url: '{{ route('layanan-publik.permintaan-studi.update-status') }}',
                dataType: 'json',
                headers: { Accept: 'application/json' },
                data: {
                    "_token": "{{ csrf_token() }}",
                    id: id,
                    status: status,
                    catatan: catatan
                },
                success: function(res) {
                    if (res && res.status === 'success') {
                        Swal.fire('Berhasil!', res.message, 'success');
                        tableBlock.DataTable().ajax.reload(null, false);
                    } else {
                        Swal.fire('Gagal!', res && res.message ? res.message : 'Status belum tersimpan. Muat ulang halaman lalu coba lagi.', 'error');
                    }
                },
                error: function(xhr) {
                    let message;
                    if (xhr.status === 401) {
                        message = 'Sesi login berakhir. Silakan masuk kembali.';
                    } else if (xhr.status === 403) {
                        message = 'Akun Anda belum memiliki izin menyetujui/menolak Permintaan Studi. Minta pengelola akses memeriksa izin layanan-publik.permintaan-studi.update-status.';
                    } else if (xhr.status === 419) {
                        message = 'Sesi halaman kedaluwarsa. Muat ulang halaman dan coba lagi.';
                    } else if (xhr.status === 422) {
                        const errors = xhr.responseJSON && xhr.responseJSON.errors;
                        message = errors ? Object.values(errors).flat().join(' ') : 'Data belum valid. Periksa alasan penolakan.';
                    } else if (xhr.status === 404) {
                        message = 'Permintaan atau alamat layanan tidak ditemukan. Muat ulang halaman.';
                    } else if (xhr.responseJSON && xhr.responseJSON.code === 'STUDI_STATUS_SAVE_FAILED') {
                        message = xhr.responseJSON.message;
                    } else if (xhr.status === 0) {
                        message = 'Koneksi ke server gagal. Periksa koneksi lalu coba lagi.';
                    } else {
                        message = 'Status belum tersimpan (HTTP ' + xhr.status + '). Muat ulang halaman; jika tetap gagal, periksa log server.';
                    }
                    Swal.fire('Gagal memperbarui status', message, 'error');
                },
                complete: function() {
                    studiStatusPending = false;
                    $.unblockUI();
                }
            });
        }
    </script>
@endsection
