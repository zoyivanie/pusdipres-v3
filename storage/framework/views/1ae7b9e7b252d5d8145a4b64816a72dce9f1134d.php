<form action="<?php echo e(route('master.list-users.update', Crypt::encrypt($user->id))); ?>" method="POST" id="editForm"
    enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PATCH'); ?>
    <div class="modal-body">
        <div class="mb-1">
           
            <label class="form-label">Nama Pengguna</label>
            <input type="text" class="form-control" value="<?php echo e($user->name); ?>" name="name" placeholder="Nama" />
        </div>
        <div class="mb-1">
            <label class="form-label">Email</label>
            <input type="text" class="form-control" value="<?php echo e($user->email); ?>" name="email" placeholder="Email" />
        </div>
        <div class="mb-1">
            <label class="form-label">Posisi</label>
            <select name="role" class="form-select" id="block">
                <option value="">Pilih</option>
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($role->name); ?>"
                        <?php echo e($user->modelRole->role->name == $role->name ? 'selected' : ''); ?>><?php echo e($role->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="mb-1">
            <label class="form-label">Status</label>
            <select name="is_active" class="form-select" id="jenis_menu">
                <option value="1" <?php echo e($user->is_active == 1 ? 'selected' : ''); ?>>Aktif</option>
                <option value="0" <?php echo e($user->is_active == 0 ? 'selected' : ''); ?>>Tidak Aktif</option>
            </select>
        </div>
        <div class="mb-1">
            <label class="form-label">Profile</label>
            <input class="form-control" type="file" name="profile" id="input-profile_edit">
            <small>Ukuran File Maks 2 Mb</small> <br>
            <small>Format yang di dukung : png, jpg, jpeg</small>
        </div>
        <div class="mb-1">
            <img class="img-fluid rounded mb-75 w-100"
                src="<?php echo e($user->profile == null ? url('no-image.png') : url('profiles/' . $user->profile)); ?> "
                id="preview_image_edit" alt="avatar img">
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <span class="d-none d-sm-block">Tutup</span></button>
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
</form>
<?php /**PATH /var/www/resources/views/pages/users/edit.blade.php ENDPATH**/ ?>