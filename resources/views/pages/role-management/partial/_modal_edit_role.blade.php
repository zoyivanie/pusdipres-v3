<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel18">Edit Role</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <div class="alert-body
                    d-flex align-items-center">
                    {!! getSvgBold('icon-alert-circle') !!}
                    <span>
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </span>
                </div>
            </div>
        @endif

        <form action="{{ route('role-management.list-role.update', $role->id) }}" method="POST" id="addForm">
            @csrf
            @method('PATCH')
            <div class="modal-body">
                <div class="mb-1">
                    <label class="form-label">Nama Role</label>
                    <input type="text" required class="form-control"
                        value="{{ old('name') ? old('name') : $role->name }}" name="name" placeholder="Nama" />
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
