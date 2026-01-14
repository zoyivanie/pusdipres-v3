<div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabeledt">Detail Kunjungan</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="row">

                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label fw-bold">Nama Institusi</label>
                                <input type="text" class="form-control" value="{{ $data->nama_institusi }}"
                                    name="judul" disabled placeholder="Judul Artikel" />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label fw-bold">Nama</label>
                                <input type="text" class="form-control" value="{{ $data->user != null ? $data->user->name : '-' }}"
                                    name="judul" disabled placeholder="Judul Artikel" />
                            </div>
                        </div>
                        @if ($data->user_id != null)
                            < <div class="col-md-12">
                                <div class="mb-1">
                                    <a href="{{ url($data->dokumen) }}" target="_blank" class="btn btn-secondary btn-sm"> <i
                                            class="fa fa-download"></i>
                                        Lihat Surat Permohonan</a>
                                </div>
                            </div>

                        @endif

                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label fw-bold">Tanggal Kunjungan</label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control"
                                            value="{{ dateIndo($data->tanggal_kunjungan) }}" name="judul" disabled
                                            placeholder="Judul Artikel" />
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control"
                                            value="{{ $data->waktu_kunjungan == 'pagi' ? 'Pagi (09.00-12.00)' : 'Sore (14.00-16.00)' }}"
                                            name="judul" disabled placeholder="Judul Artikel" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label fw-bold">Tujuan Kunjungan</label>
                                <input type="text" class="form-control" value="{{ $data->tempat->nama }}"
                                    name="judul" disabled placeholder="Judul Artikel" />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label fw-bold">Status</label> <br>
                                @if ($data->status == 'pending')
                                    <span class="badge bg-warning">Menunggu Verifikasi</span>
                                @elseif ($data->status == 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif ($data->status == 'rejected')
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </div>
                        </div>
                        @if ($data->status == 'rejected')
                            <div class="col-md-12">
                                <div class="mb-1">
                                    <label class="form-label fw-bold">Catatan Penolakan</label>
                                    <textarea class="form-control" name="catatan_penolakan" disabled placeholder="Catatan Penolakan">{{ $data->catatan_penolakan }}</textarea>
                                </div>
                            </div>
                        @endif
                        @if ($data->approved_by != null)
                            <div class="col-md-12">
                                <div class="mb-1">
                                    <label class="form-label fw-bold">Di Verifikasi Oleh</label>
                                    <input type="text" class="form-control"
                                        value="{{ $data->user_verifikasi->name }}" name="judul" disabled
                                        placeholder="Judul Artikel" />
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                <span class="d-none d-sm-block">Tutup</span></button>
        </div>

    </div>
</div>
