<div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabeledt">Detail Artikel</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-1">
                        <label class="form-label fw-bold">Thumbnail</label>
                        <img class="img-fluid rounded mb-75 w-100"
                            src="{{ $data->thumbnail == null ? url('no-image.png') : url('uploads/kontribusi_masyarakat/thumbnail/' . $data->thumbnail) }} "
                            id="preview_image_edit" alt="thumbnail img">
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label fw-bold">Judul Artikel</label>
                                <input type="text" class="form-control" value="{{ $data->judul }}" name="judul"
                                    disabled placeholder="Judul Artikel" />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label fw-bold">Nama</label>
                                <input type="text" class="form-control" value="{{ $data->user->name }}"
                                    name="judul" disabled placeholder="Judul Artikel" />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-1">
                                <a href="{{ url('uploads/kontribusi_masyarakat/dokumen/' . $data->dokumen) }}"
                                    target="_blank" class="btn btn-secondary btn-sm"> <i class="fa fa-download"></i>
                                    Lihat Dokumen</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-1">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <span class="form-control" name="deskripsi" disabled>{!! $data->deskripsi !!}</span>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-1">
                        <label class="form-label fw-bold">Tanggal Diajukan</label>
                        <input type="text" class="form-control" value="{{ dateTimeIndo($data->created_at) }}"
                            name="judul" disabled placeholder="Judul Artikel" />
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-1">
                        <label class="form-label fw-bold">Status</label> <br>
                        @props(['status'])

                        @switch($data->status)
                            @case('pending')
                                <span class="badge badge-light-warning">Menunggu Di Verifikasi</span>
                            @break

                            @case('approved')
                                <span class="badge badge-light-success">Di Setujui</span>
                            @break

                            @case('rejected')
                                <span class="badge badge-light-danger">Di Tolak</span>
                            @break

                            @case('publish')
                                <span class="badge badge-light-primary">Di Publikasikan</span>
                            @break

                            @case('unpublish')
                                <span class="badge badge-light-danger">Draft</span>
                            @break

                            @default
                                <span class="badge badge-light-secondary">Unknown</span>
                        @endswitch
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-1">
                        <label class="form-label fw-bold">Riwayat Status</label> <br>
                        @foreach ($data->riwayat_status as $key => $item)
                            <span
                                class="badge badge-light-{{ $item->status == 'pending' ? 'warning' : ($item->status == 'approved' ? 'success' : ($item->status == 'rejected' ? 'danger' : ($item->status == 'publish' ? 'primary' : 'secondary'))) }}">{{ $item->status == 'pending' ? 'Menunggu Di Verifikasi' : ($item->status == 'approved' ? 'Di Setujui' : ($item->status == 'rejected' ? 'Di Tolak' : ($item->status == 'publish' ? 'Di Publikasikan' : 'Draft'))) }}
                            - {{ $item->user->name }} - {{ dateTimeIndo($item->created_at) }}</span> <br>
                            @if ($key != count($data->riwayat_status) - 1)
                                &nbsp; |
                                <br>
                            @endif
                        @endforeach
                    </div>
                </div>
                @if ($data->status == 'rejected')
                    <div class="col-md-12">
                        <div class="mb-1">
                            <label class="form-label fw-bold">Alasan Penolakan</label>
                            <span class="form-control" name="deskripsi" disabled>{!! $data->catatan_reject !!}</span>
                        </div>
                    </div>
                @endif
            </div>



        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                <span class="d-none d-sm-block">Tutup</span></button>
        </div>

    </div>
</div>
