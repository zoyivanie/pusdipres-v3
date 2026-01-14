<div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel18">Edit Data</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <div class="alert-body
                    d-flex align-items-center">
                    {!! getSvgBold('icon-alert-circle') !!}
                    <span>
                        @foreach ($errors->all() as $error)
                            {{ $error }} <br>
                        @endforeach
                    </span>
                </div>
            </div>
        @endif

        <form action="{{ route('presidenpedia.update-konten-linimasa', Crypt::encrypt($data->id)) }}" method="POST"
            id="editForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-body">
                @if ($is_submenusub)
                    <input type="hidden" name="is_submenu" value="ya">
                @endif
                <div class="mb-1">
                    <label class="form-label">Format Tampilan</label>
                    <select name="format" class="form-select" name="format_tampilan" id="formatSelectEdit">
                        <option value="HH_BB_TTTT" {{ $data->format_tampilan == 'HH_BB_TTTT' ? 'selected' : '' }}>HH - BB - TTTT (Hari - Bulan - Tahun)</option>
                        <option value="BB_TTTT" {{ $data->format_tampilan == 'BB_TTTT' ? 'selected' : '' }}>BB - TTTT (Bulan - Tahun)</option>
                        <option value="TTTT" {{ $data->format_tampilan == 'TTTT' ? 'selected' : '' }}>TTTT (Tahun)</option>
                    </select>
                </div>
                <div class="mb-1">
                    <label class="form-label">Tanggal Peristiwa</label>
                    <input type="{{ $jenisInput }}" class="form-control" name="tanggal" id="tanggalInputEdit" value="{{ $data->tanggal }}"
                        placeholder="Tanggal" />
                </div>
                <div class="mb-1">
                    <label class="form-label">Judul</label>
                    <input type="text" class="form-control" name="judul" placeholder="Judul"
                        value="{{ $data->judul }}" />
                </div>
                <div class="mb-1">
                    <label class="form-label">Konten</label>
                    <textarea name="content" id="content-edit" class="editor">{{ $data->content }}</textarea>
                </div>
                <div class="mb-1">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ $data->is_active == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ $data->is_active == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <span class="d-none d-sm-block">Tutup</span></button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
