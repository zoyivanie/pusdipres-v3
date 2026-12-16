@extends('master')
@section('content')
    <section id="filters" class="d-flex flex-wrap gap-1" aria-label="Status kunjungan">
        @foreach (['pending' => 'Menunggu Verifikasi', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $key => $label)
            <button type="button" id="btn-{{ $key }}" onclick="filterStatus('{{ $key }}')"
                class="btn btn-primary {{ $key === 'pending' ? 'active' : '' }}"
                aria-pressed="{{ $key === 'pending' ? 'true' : 'false' }}">
                {{ $label }} (<span id="count-{{ $key }}">…</span>)
            </button>
        @endforeach
    </section>

    <div class="mt-2"></div>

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
                                <button type="submit" form="visit-filters" class="btn btn-success btn-sm me-1">Ekspor Excel</button>
                                <a href="{{ route('layanan-publik.kunjungan.add') }}" class="btn btn-primary btn-sm"
                                    tabindex="0"><span> {!! getSvgBold('icon-add') !!} Tambah
                                    </span></a>
                            </div>
                        </div>
                    </div>
                    <form id="visit-filters" class="row g-1 p-2" action="{{ route('layanan-publik.kunjungan.export') }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="pending">
                        <div class="col-12 col-lg-4">
                            <label for="visit-query">Cari kunjungan</label>
                            <input class="form-control" id="visit-query" name="kata" type="search" maxlength="150" placeholder="Nama, institusi, ID atau nomor keputusan">
                        </div>
                        <div class="col-6 col-lg-2">
                            <label for="visit-from">Kunjungan mulai</label>
                            <input class="form-control" type="date" id="visit-from" name="tanggal_mulai">
                        </div>
                        <div class="col-6 col-lg-2">
                            <label for="visit-to">Sampai</label>
                            <input class="form-control" type="date" id="visit-to" name="tanggal_selesai">
                        </div>
                        <div class="col-9 col-lg-3">
                            <label for="visit-sort">Urutkan berdasarkan</label>
                            <select class="form-select" id="visit-sort" name="urutan">
                                <option value="default">Jadwal terdekat</option>
                                <option value="agenda" hidden>Jadwal terdekat</option>
                                <option value="oldest">Pengajuan terlama</option>
                            </select>
                        </div>
                        <div class="col-3 col-lg-1 align-self-end">
                            <button type="button" class="btn btn-outline-primary px-1" id="visit-reset">Reset</button>
                        </div>
                    </form>
                    <p id="visit-note" class="px-2 small" aria-live="polite">Jadwal hari ini dan berikutnya didahulukan. Jadwal yang lewat berada di akhir.</p>
                    <div class="card-datatable">
                        <table class="datatables-ajax table" id="datatable-sub-block" style="width:100%">
                            <thead>
                                <tr>
                                    <th id="visit-number">ID Pengajuan</th>
                                    <th>Institusi / Pemohon</th>
                                    <th>Tanggal Kunjungan</th>
                                    <th>Sesi / Jumlah</th>
                                    <th>Tujuan / Kegiatan</th>
                                    <th>Status / Verifikasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('custom-js')
    <script>
        const getAllUrl = '{{ route('layanan-publik.kunjungan.get-data') }}';
        const tableBlock = $('#datatable-sub-block');
        let statusSelected = 'pending';
        const visitFilters = document.getElementById('visit-filters');
        const fields = visitFilters.elements;
        const visitNotes = {
            pending: 'Jadwal hari ini dan berikutnya didahulukan. Jadwal yang lewat berada di akhir.',
            approved: 'Persetujuan terbaru di atas. Nomor tetap sama saat dicari.',
            rejected: 'Penolakan terbaru di atas. Nomor tetap sama saat dicari.'
        };
        let debounce;
        let latestVisitDraw = 0;
        function reloadVisits() {
            clearTimeout(debounce);
            fields.tanggal_selesai.min = fields.tanggal_mulai.value;
            fields.tanggal_mulai.max = fields.tanggal_selesai.value;
            if (visitFilters.reportValidity()) tableBlock.DataTable().ajax.reload(null, true);
        }

        function filterStatus(status) {
            statusSelected = status;
            fields.status.value = status;
            $('#filters button').removeClass('active').attr('aria-pressed', 'false');
            $('#btn-' + status).addClass('active').attr('aria-pressed', 'true');
            $('#visit-number').text({pending:'ID Pengajuan', approved:'No. Persetujuan', rejected:'No. Penolakan'}[status]);
            fields.urutan.options[0].text = {pending:'Jadwal terdekat', approved:'Persetujuan terbaru', rejected:'Penolakan terbaru'}[status];
            fields.urutan.options[1].hidden = status === 'pending';
            fields.urutan.value = 'default';
            $('#visit-note').text(visitNotes[status]);
            reloadVisits();
        }

        $(function () {
            renderTableBlocks();
            fields.kata.addEventListener('input', () => {
                clearTimeout(debounce);
                debounce = setTimeout(reloadVisits, 250);
            });
            fields.kata.addEventListener('keydown', event => {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    reloadVisits();
                }
            });
            $(visitFilters).find('select,input[type=date]').on('change', function () {
                $('#visit-note').text(fields.urutan.value === 'default' ? visitNotes[statusSelected] :
                    'Urutan khusus aktif. Pilih Reset untuk kembali ke urutan awal.');
                reloadVisits();
            });
            $('#visit-reset').on('click', () => {
                fields.kata.value = fields.tanggal_mulai.value = fields.tanggal_selesai.value = '';
                filterStatus(statusSelected);
            });
        });

        function decisionFailed(xhr) {
            $.unblockUI();
            const message = xhr.status === 409 ? xhr.responseJSON?.message :
                xhr.status === 403 ? 'Akun tidak memiliki izin untuk memproses kunjungan.' :
                xhr.status === 422 ? 'Periksa data dan alasan penolakan.' :
                'Muat ulang daftar dan periksa status sebelum mencoba lagi.';
            Swal.fire('Keputusan belum dapat dikonfirmasi', message, 'error');
            reloadVisits();
        }

        function approveKunjungan(id) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda akan menyetujui kunjungan ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    pageBlocking();
                    $.ajax({
                        type: 'POST',
                        url: '{{ route('layanan-publik.kunjungan.post-status') }}',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            id: id,
                            status: 'approved'
                        },
                        dataType: 'json',
                        error: decisionFailed,
                        success: function(res) {
                            Swal.fire(
                                'Data Berhasil Disetujui!',
                                res.message,
                                'success'
                            )
                            tableBlock.DataTable().ajax.reload();
                            $.unblockUI();
                        }
                    })
                }
            })
        }

        function rejectKunjungan(id) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda akan menolak kunjungan ini!",
                icon: 'warning',
                input: 'textarea',
                inputLabel: 'Alasan Penolakan',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya!',
                cancelButtonText: 'Batal',
                preConfirm: (catatan) => {
                    if (!catatan) {
                        Swal.showValidationMessage(
                            `Alasan Penolakan tidak boleh kosong`
                        )
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    pageBlocking();
                    $.ajax({
                        type: 'POST',
                        url: '{{ route('layanan-publik.kunjungan.post-status') }}',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            id: id,
                            status: 'rejected',
                            catatan: result.value
                        },
                        dataType: 'json',
                        error: decisionFailed,
                        success: function(res) {
                            Swal.fire(
                                'Data Berhasil Ditolak!',
                                res.message,
                                'success'
                            )
                            tableBlock.DataTable().ajax.reload();
                            $.unblockUI();
                        }
                    })
                }
            })
        }

        function renderTableBlocks() {
            tableBlock.DataTable({
                processing: true,
                serverSide: true,
                ordering: false,
                searching: false,
                language: {
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    emptyTable: 'Tidak ada kunjungan yang sesuai.',
                    zeroRecords: 'Tidak ada kunjungan yang sesuai.',
                    processing: 'Memuat…',
                    paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                },
                ajax: {
                    url: getAllUrl,
                    data: function (d) {
                        for (const key of ['status','kata','tanggal_mulai','tanggal_selesai','urutan']) {
                            d[key] = fields[key].value;
                        }
                    },
                    dataSrc: function (json) {
                        if (Number(json.draw) >= latestVisitDraw) {
                            latestVisitDraw = Number(json.draw);
                            for (const key of ['pending','approved','rejected']) {
                                $('#count-' + key).text(json.counts?.[key] ?? 0);
                            }
                        }
                        return json.data;
                    }
                },
                columns: [
                    { data:'referensi', render: (id, type, row) => row.nomor_keputusan == null ? id :
                        '<strong>' + row.nomor_keputusan + '</strong><small class="d-block text-nowrap">' + id + '</small>' },
                    { data:'nama_institusi', render: (name, type, row) =>
                        (name || '–') + '<small class="d-block">' + (row.user_id || '–') + '</small>' },
                    { data:'tanggal_kunjungan' },
                    { data:'waktu_kunjungan', render: (time, type, row) =>
                        (time || '–') + ' / ' + row.jumlah_pengunjung + ' orang' },
                    { data:'tempat_id', render: (place, type, row) => {
                        const activity = (row.kegiatan || '').toLowerCase() === 'lainnya' ?
                            row.tujuan_lainnya || 'Lainnya' : row.kegiatan || row.tujuan_lainnya;
                        return place + '<small class="d-block">' + (activity || '–') + '</small>';
                    }},
                    { data:'status', render: (badge, type, row) => !row.keputusan ? badge :
                        badge + '<small class="d-block">' + row.keputusan + '</small><small>' + row.petugas + '</small>' },
                    { data:'aksi' }
                ]
            });
        }

        function detailKunjungan(id) {
            $.ajax({
                url: '{{ route('layanan-publik.kunjungan.detail') }}' + '/' + id,

                type: 'GET',
                success: function(res) {
                    $('#modalShow').html(res);
                    $('#modalShow').modal('show');
                }
            })
        }

        function deleteKunjungan(id) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda tidak akan dapat mengembalikan data ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    pageBlocking();
                    $.ajax({
                        type: 'POST',
                        url: '{{ route('layanan-publik.kunjungan.delete') }}',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            id: id
                        },
                        success: function(res) {
                            Swal.fire(
                                'Terhapus!',
                                res.message,
                                'success'
                            )
                            tableBlock.DataTable().ajax.reload();
                            $.unblockUI();
                        }
                    })
                }
            })
        }
    </script>
@endsection
