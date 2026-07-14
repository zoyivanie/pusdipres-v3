

<?php $__env->startSection('custom-css'); ?>
    <style>
        .float-btn {
            position: fixed;
            width: 200px;
            height: 40px;
            bottom: 50px;
            right: 100px;
            background-color: #0C9;
            color: #FFF;

            text-align: center;
            box-shadow: 2px 2px 3px #999;
        }

        .my-float {
            margin-top: 22px;
        }
    </style>
<?php $__env->stopSection(); ?>



<?php $__env->startSection('content'); ?>
    <section id="ajax-datatable">
        <div class="row">
            <div class="col-12">

                <?php if(session('success')): ?>
                    <div class="alert alert-success" role="alert">
                        <div class="alert-body d-flex align-items-center">
                            <?php echo getSvgBold('icon-check'); ?>

                            <span> <?php echo e(session('success')); ?> </span>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="card">
                    <div class="card-header border-bottom">
                        <h4 class="card-title"><?php echo e(menuActive()->name); ?></h4>
                        <div class="dt-action-buttons text-end">


                        </div>
                    </div>
                    <div class="card-datatable">
                        <form action="<?php echo e(route('role-management.access-rights.update')); ?>" id="formSubmit" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="table-responsive">
                                <table class="datatables-ajax table" id="datatable-menu">
                                    <thead>
                                        <tr>
                                            <th>Menu</th>
                                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <th><?php echo e($item->name); ?></th>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $no = 0;
                                        ?>
                                        <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $no++;
                                            ?>
                                            <tr>
                                                <td class="bg-light-secondary">
                                                    <strong><?php echo e($no); ?>. <?php echo e($menu->name); ?></strong>
                                                </td>
                                                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <td class="bg-light-secondary">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="checkbox"
                                                                <?php echo e($menu->menuRole->contains('role_id', $role->id) ? 'checked' : ''); ?>

                                                                value="<?php echo e($menu->id); ?>"
                                                                name="menuRole[<?php echo e($role->id); ?>][<?php echo e($menu->id); ?>]"
                                                                id="menu_<?php echo e($menu->id); ?>_<?php echo e($role->id); ?>">
                                                            <label for="menu_<?php echo e($menu->id); ?>_<?php echo e($role->id); ?>"
                                                                class="fs-7"><small><?php echo e($role->name); ?></small></label>
                                                        </div>
                                                    </td>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </tr>
                                            <?php $__currentLoopData = $menu->menuPermission; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuPermission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if(auth()->user()->hasRole('Developer')): ?>
                                                    <tr>

                                                        <td
                                                            class="ps-5 <?php echo e($menuPermission->permission->type == 'actions' ? '' : 'bg-light-warning'); ?>">
                                                            <?php echo e($menuPermission->permission->type == 'actions' ? 'View - ' : 'Akses - '); ?>  <?php echo e(!empty($menuPermission->permission->alias) ? $menuPermission->permission->alias : $menuPermission->permission->name); ?>

                                                        </td>
                                                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <?php if($menuPermission->permission->type == 'actions'): ?>
                                                                <td class="">
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            <?php echo e(checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : ''); ?>

                                                                            value="<?php echo e($menuPermission->permission->id); ?>"
                                                                            name="rolePermission[<?php echo e($role->id); ?>][<?php echo e($menuPermission->permission->id); ?>]"
                                                                            id="rolePermission_<?php echo e($menuPermission->id); ?>_<?php echo e($role->id); ?>">
                                                                            <label for="rolePermission_<?php echo e($menuPermission->id); ?>_<?php echo e($role->id); ?>"
                                                                                class="fs-7"><small><?php echo e($role->name); ?></small></label>
                                                                            

                                                                    </div>
                                                                </td>
                                                            <?php else: ?>
                                                                <td class="bg-light-warning">
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            <?php echo e(checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : ''); ?>

                                                                            value="<?php echo e($menuPermission->permission->id); ?>"
                                                                            name="rolePermission[<?php echo e($role->id); ?>][<?php echo e($menuPermission->permission->id); ?>]"
                                                                            id="rolePermission_<?php echo e($menuPermission->id); ?>">
                                                                            <label for="rolePermission_<?php echo e($menuPermission->id); ?>"
                                                                                class="fs-7"><small><?php echo e($role->name); ?></small></label>

                                                                    </div>
                                                                </td>
                                                            <?php endif; ?>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </tr>
                                                <?php else: ?>
                                                    <?php if($menuPermission->permission->is_dev != 1): ?>
                                                        <tr>
                                                            <td
                                                                class="ps-5 <?php echo e($menuPermission->permission->type == 'actions' ? '' : 'bg-light-warning'); ?>">
                                                                <?php echo e($menuPermission->permission->type == 'actions' ? 'View - ' : 'Akses - '); ?>  <?php echo e(!empty($menuPermission->permission->alias) ? $menuPermission->permission->alias : $menuPermission->permission->name); ?>

                                                            </td>
                                                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <?php if($menuPermission->permission->type == 'actions'): ?>
                                                                    <td class="">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                <?php echo e(checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : ''); ?>

                                                                                value="<?php echo e($menuPermission->permission->id); ?>"
                                                                                name="rolePermission[<?php echo e($role->id); ?>][<?php echo e($menuPermission->permission->id); ?>]"
                                                                                id="rolePermission_<?php echo e($menuPermission->id); ?>">
                                                                                <label for="rolePermission_<?php echo e($menuPermission->id); ?>"
                                                                                    class="fs-7"><small><?php echo e($role->name); ?></small></label>

                                                                        </div>
                                                                    </td>
                                                                <?php else: ?>
                                                                    <td class="bg-light-warning">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                <?php echo e(checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : ''); ?>

                                                                                value="<?php echo e($menuPermission->permission->id); ?>"
                                                                                name="rolePermission[<?php echo e($role->id); ?>][<?php echo e($menuPermission->permission->id); ?>]"
                                                                                id="rolePermission_<?php echo e($menuPermission->id); ?>">
                                                                                <label for="rolePermission_<?php echo e($menuPermission->id); ?>"
                                                                                    class="fs-7"><small><?php echo e($role->name); ?></small></label>

                                                                        </div>
                                                                    </td>
                                                                <?php endif; ?>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </tr>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                            <?php
                                                $childNo = 0;
                                            ?>
                                            <?php $__currentLoopData = $menu->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $children): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $childNo++;
                                                ?>
                                                <tr>
                                                    <td class="ps-3 fw-bold bg-light-secondary">
                                                        <?php echo e($no); ?>.<?php echo e($childNo); ?>

                                                        <?php echo e($children->name); ?>

                                                    </td>
                                                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <td class="bg-light-secondary">
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="checkbox"
                                                                    <?php echo e($children->menuRole->contains('role_id', $role->id) ? 'checked' : ''); ?>

                                                                    value="<?php echo e($children->id); ?>"
                                                                    name="menuRole[<?php echo e($role->id); ?>][<?php echo e($children->id); ?>]"
                                                                    id="chilmenu_<?php echo e($children->id); ?>">
                                                                    <label
                                                                        class="fs-7"><small><?php echo e($role->name); ?></small></label>

                                                            </div>
                                                        </td>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tr>
                                                <?php $__currentLoopData = $children->menuPermission; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuPermission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php if(!auth()->user()->hasRole('Developer')): ?>
                                                        <?php if($menuPermission->permission->is_dev != 1): ?>
                                                            <tr>
                                                                <td
                                                                    class="ps-5 <?php echo e($menuPermission->permission->type == 'actions' ? '' : 'bg-light-warning'); ?>">
                                                                    <?php echo e($menuPermission->permission->type == 'actions' ? 'View - ' : 'Akses - '); ?>  <?php echo e(!empty($menuPermission->permission->alias) ? $menuPermission->permission->alias : $menuPermission->permission->name); ?>

                                                                </td>
                                                                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <?php if($menuPermission->permission->type == 'actions'): ?>
                                                                        <td class="">
                                                                            <div class="form-check form-check-inline">
                                                                                <input class="form-check-input"
                                                                                    type="checkbox"
                                                                                    <?php echo e(checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : ''); ?>

                                                                                    value="<?php echo e($menuPermission->permission->id); ?>"
                                                                                    name="rolePermission[<?php echo e($role->id); ?>][<?php echo e($menuPermission->permission->id); ?>]"
                                                                                    id="childMenuPermission_<?php echo e($menuPermission->id); ?>">
                                                                                    <label
                                                                        class="fs-7"><small><?php echo e($role->name); ?></small></label>
                                                                                    

                                                                            </div>
                                                                        </td>
                                                                    <?php else: ?>
                                                                        <td class="bg-light-warning">
                                                                            <div class="form-check form-check-inline">
                                                                                <input class="form-check-input"
                                                                                    type="checkbox"
                                                                                    <?php echo e(checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : ''); ?>

                                                                                    value="<?php echo e($menuPermission->permission->id); ?>"
                                                                                    name="rolePermission[<?php echo e($role->id); ?>][<?php echo e($menuPermission->permission->id); ?>]"
                                                                                    id="childMenuPermission_<?php echo e($menuPermission->id); ?>">
                                                                                    <label
                                                                        class="fs-7"><small><?php echo e($role->name); ?></small></label>

                                                                            </div>
                                                                        </td>
                                                                    <?php endif; ?>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </tr>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td
                                                                class="ps-5 <?php echo e($menuPermission->permission->type == 'actions' ? '' : 'bg-light-warning'); ?>">
                                                                <?php echo e($menuPermission->permission->type == 'actions' ? 'View - ' : 'Akses - '); ?> <?php echo e(!empty($menuPermission->permission->alias) ? $menuPermission->permission->alias : $menuPermission->permission->name); ?>

                                                            </td>
                                                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <?php if($menuPermission->permission->type == 'actions'): ?>
                                                                    <td class="">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                <?php echo e(checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : ''); ?>

                                                                                value="<?php echo e($menuPermission->permission->id); ?>"
                                                                                name="rolePermission[<?php echo e($role->id); ?>][<?php echo e($menuPermission->permission->id); ?>]"
                                                                                id="childMenuPermission_<?php echo e($menuPermission->id); ?>">
                                                                                <label
                                                                        class="fs-7"><small><?php echo e($role->name); ?></small></label>

                                                                        </div>
                                                                    </td>
                                                                <?php else: ?>
                                                                    <td class="bg-light-warning">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                <?php echo e(checkPermission($menuPermission->permission->id, $role->id) ? 'checked' : ''); ?>

                                                                                value="<?php echo e($menuPermission->permission->id); ?>"
                                                                                name="rolePermission[<?php echo e($role->id); ?>][<?php echo e($menuPermission->permission->id); ?>]"
                                                                                id="childMenuPermission_<?php echo e($menuPermission->id); ?>">
                                                                                <label
                                                                        class="fs-7"><small><?php echo e($role->name); ?></small></label>

                                                                        </div>
                                                                    </td>
                                                                <?php endif; ?>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </tr>
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(count($other_permissions) > 0): ?>
                                            <tr>
                                                <td class="fw-bold bg-light-secondary" colspan="<?php echo e(count($roles) + 1); ?>">
                                                    <?php echo e($no + 1); ?>. Lainnya</td>
                                            </tr>
                                            <?php $__currentLoopData = $other_permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $other): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if(auth()->user()->hasRole('Developer')): ?>
                                                    <tr>
                                                        <td
                                                            class="ps-5 <?php echo e($other->type == 'actions' ? '' : 'bg-light-warning'); ?>">
                                                            <?php echo e($other->type == 'actions' ? 'View - ' : 'Akses - '); ?> <?php echo e(!empty($other->alias) ? $other->alias : $other->name); ?></td>
                                                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <?php if($other->type == 'actions'): ?>
                                                                <td class="">
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input"
                                                                            <?php echo e(checkPermission($other->id, $role->id) ? 'checked' : ''); ?>

                                                                            type="checkbox" value="<?php echo e($other->id); ?>"
                                                                            name="rolePermission[<?php echo e($role->id); ?>][<?php echo e($other->id); ?>]"
                                                                            id="otherPermission_<?php echo e($other->id); ?>">
                                                                            <label
                                                                        class="fs-7"><small><?php echo e($role->name); ?></small></label>
                                                                    </div>
                                                                </td>
                                                            <?php else: ?>
                                                                <td class="bg-light-warning">
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input"
                                                                            <?php echo e(checkPermission($other->id, $role->id) ? 'checked' : ''); ?>

                                                                            type="checkbox" value="<?php echo e($other->id); ?>"
                                                                            name="rolePermission[<?php echo e($role->id); ?>][<?php echo e($other->id); ?>]"
                                                                            id="otherPermission_<?php echo e($other->id); ?>">
                                                                            <label
                                                                        class="fs-7"><small><?php echo e($role->name); ?></small></label>
                                                                    </div>
                                                                </td>
                                                            <?php endif; ?>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                                    </tr>
                                                <?php else: ?>
                                                    <?php if($other->is_dev != 1): ?>
                                                        <tr>
                                                            <td
                                                                class="ps-5 <?php echo e($other->type == 'actions' ? '' : 'bg-light-warning'); ?>">
                                                                <?php echo e($other->type == 'actions' ? 'View - ' : 'Akses - '); ?> <?php echo e(!empty($other->alias) ? $other->alias : $other->name); ?></td>
                                                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <?php if($other->type == 'actions'): ?>
                                                                    <td class="">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input"
                                                                                <?php echo e(checkPermission($other->id, $role->id) ? 'checked' : ''); ?>

                                                                                type="checkbox"
                                                                                value="<?php echo e($other->id); ?>"
                                                                                name="rolePermission[<?php echo e($role->id); ?>][<?php echo e($other->id); ?>]"
                                                                                id="otherPermission_<?php echo e($other->id); ?>">
                                                                        </div>
                                                                    </td>
                                                                <?php else: ?>
                                                                    <td class="bg-light-warning">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input"
                                                                                <?php echo e(checkPermission($other->id, $role->id) ? 'checked' : ''); ?>

                                                                                type="checkbox"
                                                                                value="<?php echo e($other->id); ?>"
                                                                                name="rolePermission[<?php echo e($role->id); ?>][<?php echo e($other->id); ?>]"
                                                                                id="otherPermission_<?php echo e($other->id); ?>">
                                                                        </div>
                                                                    </td>
                                                                <?php endif; ?>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                                        </tr>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>

                                    </tbody>
                                </table>
                            </div>
                            <div class="divider"></div>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <a href="javascript:void(0)" class="float-btn btn btn-danger"
            onclick="pageBlocking();$('#formSubmit').submit();">
            Simpan Perubahan
        </a>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom-js'); ?>
    <script>
        const getAllUrl = '<?php echo e(route('role-management.list-permissions.get-all')); ?>';
        const tableMenu = $('#datatable-menu');

        $(document).ready(function() {

            <?php if($errors->any()): ?>
                $('#modalTambah').modal('show');
            <?php endif; ?>
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/role-management/access-rights/index.blade.php ENDPATH**/ ?>