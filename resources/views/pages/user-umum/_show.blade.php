<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabeledt">Detail Pengguna</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            @if ($user->jenis_akun == 'umum' || $user->jenis_akun == 'pelajar' || $user->jenis_akun == 'institusi')
            @endif
            <div class="mb-1">
                <img class="img-fluid rounded mb-75 w-100"
                    src="{{ $user->profile == null ? url('no-image.png') : url('profiles/' . $user->profile) }} "
                    id="preview_image_edit" alt="avatar img">
            </div>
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
                <label class="form-label">Username</label>
                <input type="text" class="form-control" value="{{ $user->username }}" name="email" disabled
                    placeholder="Email" />
            </div>
            <div class="mb-1">
                <label class="form-label">Jenis Kelamin</label>
                <input type="text" class="form-control"
                    value="{{ $user->jenis_kelamin == 'P' ? 'Perempuan' : 'Laki - Laki' }}" name="email" disabled
                    placeholder="Email" />
            </div>
            <div class="mb-1">
                <label class="form-label">Tempat, Tanggal Lahir</label>
                <input type="text" class="form-control"
                    value="{{ $user->tempat_lahir }}, {{ dateIndo($user->tanggal_lahir) }}" name="email" disabled
                    placeholder="Email" />
            </div>
            <div class="mb-1">
                <label class="form-label">Alamat</label>
                <textarea class="form-control" name="alamat" disabled>{{ $user->alamat }}</textarea>
            </div>
            <div class="mb-1">
                <label class="form-label">No Wa</label>
                <input type="text" class="form-control" value="{{ $user->no_wa }}" name="email" disabled
                    placeholder="Email" />
            </div>
            @if ($user->jenis_akun == 'pelajar')
                <div class="mb-1">
                    <label class="form-label">Nama Sekolah</label>
                    <input type="text" class="form-control" value="{{ $user->nama_sekolah }}" name="email" disabled
                        placeholder="Email" />
                </div>
            @endif
            @if ($user->jenis_akun == 'institusi')
                <div class="mb-1">
                    <label class="form-label">Nama Institusi</label>
                    <input type="text" class="form-control" value="{{ $user->nama_institusi }}" name="email"
                        disabled placeholder="Email" />
                </div>
            @endif
            <div class="mb-1">
                <label class="form-label">Jenis Akun</label>
                <input type="text" class="form-control" value="{{ ucfirst($user->jenis_akun) }}" name="email"
                    disabled placeholder="Email" />
            </div>
            <div class="mb-1">
                <label class="form-label">Keperluan Akun</label>
                <input type="text" class="form-control" value="{{ ucfirst($user->judul_kebutuhan) }}" name="email"
                    disabled placeholder="Email" />
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                <span class="d-none d-sm-block">Tutup</span></button>
        </div>

    </div>
</div>
