<?php
    $no = 1;
?>
<?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
        $nos = 1;
        $nosubmenu = $no . '.' . $nos;
    ?>
    <tr>
        <td><?php echo e($key + 1); ?></td>
        <td><?php echo e($item->nama_menu); ?></td>
        <td>
            <?php if($item->is_active == 1): ?>
                <span class="badge badge-light-success">Aktif</span>
            <?php else: ?>
                <span class="badge badge-light-danger">Tidak Aktif</span>
            <?php endif; ?>



        </td>
        <td class="text-center">
            <?php if($item->sort > 1): ?>
                <button class="btn btn-success" onclick="sortMenu(<?php echo e($item->id); ?>, 'up')">
                    <i class="fas fa-arrow-up"></i>
                </button>
            <?php endif; ?>


            <?php if($item->sort != $menu->whereNull('parent_id')->max('sort')): ?>
                <button class="btn btn-danger" onclick="sortMenu(<?php echo e($item->id); ?>, 'down')">
                    <i class="fas fa-arrow-down"></i>
                </button>
            <?php endif; ?>
        </td>
        <td>
            <button type="button" class="btn btn-sm btn-warning" onclick="edit(this)" id="<?php echo e($item->id); ?>">
                <i class="fas fa-edit"></i>
            </button>

        </td>
    </tr>
    <?php $__currentLoopData = $item->submenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $nosubmenu = $no . '.' . $nos;
        ?>
        <tr>
            <td>&nbsp;&nbsp;<?php echo e($nosubmenu); ?></td>
            <td><?php echo e($submenu->nama_menu); ?></td>
            <td>
                <?php if($submenu->is_active == 1): ?>
                    <span class="badge badge-light-success">Aktif</span>
                <?php else: ?>
                    <span class="badge badge-light-danger">Tidak Aktif</span>
                <?php endif; ?>
            </td>
            <td class="text-center">
                <?php if($submenu->sort > 1): ?>
                    <button class="btn btn-sm btn-success" onclick="sortMenuSub(<?php echo e($submenu->id); ?>, 'up')">
                        <i class="fas fa-sort-amount-up"></i>
                    </button>
                <?php endif; ?>
                <?php if($submenu->sort != $item->submenu->max('sort')): ?>
                    <button class="btn btn-sm btn-danger" onclick="sortMenuSub(<?php echo e($submenu->id); ?>, 'down')">
                        <i class="fas fa-sort-amount-down"></i>
                    </button>
                <?php endif; ?>
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-warning" onclick="edit(this)" id="<?php echo e($submenu->id); ?>">
                    <i class="fas fa-edit"></i>
                </button>
            </td>
        </tr>
        <?php
            $nos++;
        ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php
        $no++;
    ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH /var/www/resources/views/pages/cms/menu/_data.blade.php ENDPATH**/ ?>