<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel18">Edit Menu</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger" role="alert">
                <div class="alert-body
                    d-flex align-items-center">
                    <?php echo getSvgBold('icon-alert-circle'); ?>

                    <span>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e($error); ?> <br>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </span>
                </div>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('role-management.list-menu.update-menu', $menu->id)); ?>" method="POST" id="editForm">
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('Inputan Developer')): ?>
                    <div class="alert alert-info">
                        <div class="alert-body
                    d-flex align-items-center">
                            <span>
                                <strong> Info!</strong> <br>
                                <span> Sebelum mengedit menu, pastikan menu telah terdaftar di web.php nya</span>
                            </span>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="mb-1">
                    <input type="hidden" name="h_jenis_menu" id="h_jenis_menu" value="<?php echo e($menu->type); ?>">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" value="<?php echo e(old('name') ? old('name') : $menu->name); ?>"
                        name="name" placeholder="Nama" />
                </div>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('Inputan Developer')): ?>
                    <div class="mb-1">
                        <label class="form-label">Jenis Menu</label>
                        <select name="jenis_menu" class="form-select" id="jenis_menu_edit">
                            <option value="">Pilih Jenis Menu</option>
                            <option value="single-menu" <?php echo e($menu->type == 'single' ? 'selected' : ''); ?>>Single Menu</option>
                            <option value="menu-utama" <?php echo e($menu->type == 'parent' ? 'selected' : ''); ?>>Menu Utama</option>
                            <option value="menu-sub" <?php echo e($menu->type == '' ? 'selected' : ''); ?>>Menu Sub</option>
                        </select>
                    </div>
                    <div class="mb-1 route_name_box_edit">
                        <label class="form-label">Route</label>
                        <input type="text" class="form-control"
                            value="<?php echo e(old('route_name') ? old('route_name') : $menu->route_name); ?>" name="route_name"
                            placeholder="Route" />
                    </div>
                    <div class="mb-1 url_box_edit">
                        <label class="form-label">Url</label>
                        <input type="text" class="form-control" value="<?php echo e(old('url') ? old('url') : $menu->url); ?>"
                            name="url" placeholder="Url" />
                    </div>
                    <div class="mb-1 parent_menu_box_edit">
                        <label class="form-label">Parent Menu <?php echo e($menu->id); ?></label>
                        <select name="parent_id" id="parent_menu" class="form-select">
                            <option value="">Pilih Parent Menu</option>
                            <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($m->id); ?>" <?php echo e($m->id == $menu->parent_id ? 'selected' : ''); ?>>
                                    <?php echo e($m->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                <?php endif; ?>
                <div class="mb-1">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select" id="jenis_menu">
                        <option value="1" <?php echo e($menu->is_active == 1 ? 'selected' : ''); ?>>Aktif</option>
                        <option value="0" <?php echo e($menu->is_active == 0 ? 'selected' : ''); ?>>Tidak Aktif</option>
                    </select>
                </div>
                <div class="mb-1 box_icon_edit">
                    <label class="form-label">Icon <small class="text-muted">Referensi Icon : <a target="_blank"
                                href="https://feathericons.com/">https://feathericons.com/</a></small></label>
                    <input type="text" class="form-control" value="<?php echo e(old('icon') ? old('icon') : $menu->icon); ?>"
                        name="icon" placeholder="Icon" />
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
<?php /**PATH /var/www/resources/views/pages/role-management/partial/_modal_edit_menu.blade.php ENDPATH**/ ?>