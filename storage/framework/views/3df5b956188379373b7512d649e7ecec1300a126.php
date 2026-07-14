<div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabeledt">Detail Artikel</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-1">
                        <label class="form-label fw-bold">Thumbnail</label>
                        <img class="img-fluid rounded mb-75 w-100"
                            src="<?php echo e($data->thumbnail == null ? url('no-image.png') : url('uploads/kontribusi_masyarakat/thumbnail/' . $data->thumbnail)); ?> "
                            id="preview_image_edit" alt="thumbnail img">
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label fw-bold">Judul Artikel</label>
                                <input type="text" class="form-control" value="<?php echo e($data->judul); ?>" name="judul"
                                    disabled placeholder="Judul Artikel" />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label fw-bold">Nama</label>
                                <input type="text" class="form-control" value="<?php echo e($data->user->name); ?>"
                                    name="judul" disabled placeholder="Judul Artikel" />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-1">
                                <a href="<?php echo e(url('uploads/kontribusi_masyarakat/dokumen/' . $data->dokumen)); ?>"
                                    target="_blank" class="btn btn-secondary btn-sm"> <i class="fa fa-download"></i>
                                    Lihat Dokumen</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-1">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <span class="form-control" name="deskripsi" disabled><?php echo $data->deskripsi; ?></span>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-1">
                        <label class="form-label fw-bold">Tanggal Diajukan</label>
                        <input type="text" class="form-control" value="<?php echo e(dateTimeIndo($data->created_at)); ?>"
                            name="judul" disabled placeholder="Judul Artikel" />
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-1">
                        <label class="form-label fw-bold">Status</label> <br>
                        <?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['status']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['status']); ?>
<?php foreach (array_filter((['status']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

                        <?php switch($data->status):
                            case ('pending'): ?>
                                <span class="badge badge-light-warning">Menunggu Di Verifikasi</span>
                            <?php break; ?>

                            <?php case ('approved'): ?>
                                <span class="badge badge-light-success">Di Setujui</span>
                            <?php break; ?>

                            <?php case ('rejected'): ?>
                                <span class="badge badge-light-danger">Di Tolak</span>
                            <?php break; ?>

                            <?php case ('publish'): ?>
                                <span class="badge badge-light-primary">Di Publikasikan</span>
                            <?php break; ?>

                            <?php case ('unpublish'): ?>
                                <span class="badge badge-light-danger">Draft</span>
                            <?php break; ?>

                            <?php default: ?>
                                <span class="badge badge-light-secondary">Unknown</span>
                        <?php endswitch; ?>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-1">
                        <label class="form-label fw-bold">Riwayat Status</label> <br>
                        <?php $__currentLoopData = $data->riwayat_status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span
                                class="badge badge-light-<?php echo e($item->status == 'pending' ? 'warning' : ($item->status == 'approved' ? 'success' : ($item->status == 'rejected' ? 'danger' : ($item->status == 'publish' ? 'primary' : 'secondary')))); ?>"><?php echo e($item->status == 'pending' ? 'Menunggu Di Verifikasi' : ($item->status == 'approved' ? 'Di Setujui' : ($item->status == 'rejected' ? 'Di Tolak' : ($item->status == 'publish' ? 'Di Publikasikan' : 'Draft')))); ?>

                            - <?php echo e($item->user->name); ?> - <?php echo e(dateTimeIndo($item->created_at)); ?></span> <br>
                            <?php if($key != count($data->riwayat_status) - 1): ?>
                                &nbsp; |
                                <br>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php if($data->status == 'rejected'): ?>
                    <div class="col-md-12">
                        <div class="mb-1">
                            <label class="form-label fw-bold">Alasan Penolakan</label>
                            <span class="form-control" name="deskripsi" disabled><?php echo $data->catatan_reject; ?></span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>



        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                <span class="d-none d-sm-block">Tutup</span></button>
        </div>

    </div>
</div>
<?php /**PATH /var/www/resources/views/pages/kontribusi-masyarakat/_detail.blade.php ENDPATH**/ ?>