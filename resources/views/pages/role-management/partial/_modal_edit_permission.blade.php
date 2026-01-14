<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel18">Edit Permission</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('role-management.list-permissions.update-permission',$permission->id) }}" method="POST" id="editForm">
            @csrf
            <div class="modal-body">
                <div class="mb-1">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" value="{{ $permission->name }}" {{ empty($permission->type) ? 'readonly' : '' }} name="name" placeholder="Nama" />
                </div>
                <div class="mb-1">
                    <label class="form-label">Jenis Permission</label>
                    <input type="text" class="form-control" readonly value="{{ empty($permission->type) ? 'Route Permission' : 'Permission Aksi' }}" />
                </div>
                <div class="mb-1">
                    <label class="form-label">Keterangan</label>
                    <textarea name="alias" class="form-control" cols="30" rows="5" placeholder="Contoh : Aksi Untuk Lihat Detail Data">{{ $permission->alias }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <span class="d-none d-sm-block">Tutup</span></button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
