<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabeledt">Edit Menu</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('menu-fe.update', $menu->id) }}" method="post">
            @csrf
            @method('put')

            <div class="modal-body">

                <div class="mb-1">
                    <label class="form-label">Nama Menu</label>
                    <input type="text" class="form-control" required value="{{ $menu->nama_menu }}" name="nama_menu"
                         placeholder="Nama" />
                </div>
                <div class="mb-1">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="is_active" required>
                        <option value="1" {{ $menu->is_active == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ $menu->is_active == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <span class="d-none d-sm-block">Tutup</span></button>
                <button type="submit" class="btn btn-success">
                    <span class="d-none d-sm-block">Simpan</span></button>
            </div>
        </form>

    </div>
</div>
