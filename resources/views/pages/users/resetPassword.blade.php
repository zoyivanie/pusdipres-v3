<form action="{{ route('master.list-users.upddatePassword', Crypt::encrypt($user->id)) }}" method="POST"
    id="resetPasswordForm">
    @csrf
    <div class="modal-body">
        <div class="mb-1">
            <label class="form-label">Nama Pengguna</label>
            <input type="text" class="form-control" value="{{ $user->name }}" name="name" disabled
                placeholder="Nama" />
        </div>
        <div class="mb-1">
            <label class="form-label">Email</label>
            <input type="text" class="form-control" value="{{ $user->email }}" name="email" disabled
                placeholder="Email" />
        </div>
        <div class="mb-1">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" value="" id="password" name="password"
                placeholder="******" />
        </div>
        <div class="mb-1">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" class="form-control" value="" name="password_confirmation"
                placeholder="******" />
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <span class="d-none d-sm-block">Tutup</span></button>
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
</form>
