

<?php $__env->startSection('custom-css'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('title', 'Tentang Pusdipres'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="content-body">
        <section class="full-editor">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Pengaturan Footer</h4>
                        </div>

                        <form action="<?php echo e(route('cms-management.setting-footer.update')); ?>" method="POST" id="addForm"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <div class="card-body">
                                <?php if(session('success')): ?>
                                    <div class="alert alert-success" role="alert">
                                        <div class="alert-body d-flex align-items-center">
                                            <?php echo getSvgBold('icon-check'); ?>

                                            <span> <?php echo e(session('success')); ?> </span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if(session('error')): ?>
                                    <div class="alert alert-danger" role="alert">
                                        <div class="alert-body d-flex align-items-center">
                                            <?php echo getSvgBold('icon-trash'); ?>

                                            <span> <?php echo e(session('error')); ?> </span>
                                        </div>
                                    </div>
                                <?php endif; ?>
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

                                <div class="row">
                                    <div class="col-sm-12">
                                        <img src="<?php echo e(asset($logo->content)); ?>" alt="logo" id="img-logo"
                                            class="img-fluid" style="width: 200px;">

                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group mt-1 mb-1">
                                            <label for="customFile">Pilih Logo</label>
                                            <input type="file" name="logo" class="form-control" id="customFile">
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label">Judul</label>
                                        <input type="text" class="form-control" name="judul" placeholder="Judul"
                                            value="<?php echo e($judul->content); ?>">
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label">Alamat</label>
                                        <textarea class="form-control" name="alamat" placeholder="Alamat" rows="3"><?php echo e($alamat->content); ?></textarea>
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" placeholder="Email"
                                            value="<?php echo e($email->content); ?>">
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label">No Telpon</label>
                                        <input type="text" class="form-control" name="no_telpon" placeholder="No Telpon"
                                            value="<?php echo e($no_telpon->content); ?>">
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label">Copyright</label>
                                        <input type="text" class="form-control" name="copyright" placeholder="Copyright"
                                            value="<?php echo e($copy_right->content); ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-sm-12">
                                        <label class="form-label mt-1 fs-5 fw-bold">Link Sosial Media</label>
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label mt-1">Facebook</label>
                                        <input type="url" class="form-control" name="facebook" placeholder="Facebook"
                                            value="<?php echo e($link_facebook->content); ?>">
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label mt-1">X / Twitter</label>
                                        <input type="url" class="form-control" name="twitter" placeholder="Twitter"
                                            value="<?php echo e($link_twitter->content); ?>">
                                    </div>
                                    
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label mt-1">Instagram</label>
                                        <input type="url" class="form-control" name="instagram" placeholder="Instagram"
                                            value="<?php echo e($link_instagram->content); ?>">
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label mt-1">Youtube</label>
                                        <input type="url" class="form-control" name="youtube" placeholder="Youtube"
                                            value="<?php echo e($link_youtube->content); ?>">
                                    </div>


                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="col-12 d-flex justify-content-end">

                                            <button type="submit" id="btn-save"
                                                class="btn btn-primary mt-1 waves-effect waves-float waves-light">Simpan
                                                Perubahan
                                            </button>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom-js'); ?>
    <script>
        $(document).ready(function() {
            $('#customFile').change(function() {
                var file = $(this)[0].files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#img-logo').attr('src', e.target.result);
                }
                reader.readAsDataURL(file);
            });

            formValidation();


        });

        function formValidation() {
            let addForm = $('#addForm');
            addForm.validate({
                rules: {
                    judul: {
                        required: true,
                    },
                    alamat: {
                        required: true,
                    },
                    email: {
                        required: true,
                        email: true,
                    },
                    no_telpon: {
                        required: true,
                    },
                    logo: {
                        extension: "jpg|jpeg|png",
                    },
                    copyright:{
                        required: true,
                    },
                    facebook:{
                        required: true,
                        url: true,
                    },
                    twitter:{
                        required: true,
                        url: true,
                    },
                    instagram:{
                        required: true,
                        url: true,
                    },
                    youtube:{
                        required: true,
                        url: true,
                    }
                },
                messages: {
                    judul: {
                        required: "Judul tidak boleh kosong",
                    },
                    alamat: {
                        required: "Alamat tidak boleh kosong",
                    },
                    email: {
                        required: "Email tidak boleh kosong",
                        email: "Email tidak valid",
                    },
                    no_telpon: {
                        required: "No Telpon tidak boleh kosong",
                    },
                    logo: {
                        extension: "File harus berupa gambar",
                    },
                    copyright:{
                        required: "Copyright tidak boleh kosong",
                    },
                    facebook:{
                        required: "Facebook tidak boleh kosong",
                        url: "Facebook tidak valid",
                    },
                    twitter:{
                        required: "Twitter tidak boleh kosong",
                        url: "Twitter tidak valid",
                    },
                    instagram:{
                        required: "Instagram tidak boleh kosong",
                        url: "Instagram tidak valid",
                    },
                    youtube:{
                        required: "Youtube tidak boleh kosong",
                        url: "Youtube tidak valid",
                    }

                },
            });
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/cms/layout/setting-footer.blade.php ENDPATH**/ ?>