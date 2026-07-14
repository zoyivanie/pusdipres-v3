<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabeledt">Detail Pengguna</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            
            <div class="mb-1">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" value="<?php echo e($data->nama); ?>" name="name" disabled
                    placeholder="Nama" />
            </div>
            <div class="mb-1">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" value="<?php echo e($data->email); ?>" name="email" disabled
                    placeholder="Email" />
            </div>
            <div class="mb-1">
                <label class="form-label">Pesan</label>
                <textarea class="form-control" name="pesan" disabled><?php echo e($data->pesan); ?></textarea>
            </div>
            
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                <span class="d-none d-sm-block">Tutup</span></button>
        </div>

    </div>
</div>
<?php /**PATH /var/www/resources/views/pages/cms/kritik-saran/detail.blade.php ENDPATH**/ ?>