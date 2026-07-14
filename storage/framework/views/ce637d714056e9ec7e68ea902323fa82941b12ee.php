
<?php $__env->startSection('content'); ?>
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                <?php echo $__env->make('pages.profile.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <div class="card">
                    <div class="card-header border-bottom">
                        <h4 class="card-title">Profile Details</h4>
                    </div>
                    <div class="card-body ">
                        <!-- form -->
                        <form class="validate-form mt-2" method="post" id="formadd" action="<?php echo e(route('profile.update')); ?>"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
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
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Nama</label>
                                    <input type="text" class="form-control" name="name" placeholder="John"
                                        value="<?php echo e(Auth::user()->name); ?>">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Email</label>
                                    <input type="text" class="form-control"name="email" placeholder="john@gmail.com"
                                        value="<?php echo e(Auth::user()->email); ?>">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label" for="accountLastName">Posisi</label>
                                    <input type="text" class="form-control" id="accountLastName" disabled
                                        value="<?php echo e(Auth::user()->roles->pluck('name')->first()); ?>">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label" for="accountLastName">Profile</label>
                                    <input class="form-control" type="file" name="profile" id="input-profile_edit">
                                    <small>Ukuran File Maks 2 Mb</small> <br>
                                    <small>Format yang di dukung : png, jpg, jpeg</small>
                                    <div class="mb-1">
                                        <img class="img-fluid rounded mb-75 w-100"
                                            src="<?php echo e(auth()->user()->profile == null ? url('no-image.png') : url('profiles/' . auth()->user()->profile)); ?> "
                                            id="preview_image_edit" alt="avatar img">
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-end">
                                    <button type="submit"
                                        class="btn btn-primary mt-1 me-1 waves-effect waves-float waves-light">Simpan
                                        Perubahan</button>
                                    <button type="reset"
                                        class="btn btn-outline-secondary mt-1 waves-effect">Batal</button>
                                </div>
                            </div>
                        </form>
                        <!--/ form -->
                    </div>
                </div>

                <!--/ security -->
            </div>
        </div>

    </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('custom-js'); ?>
    <script>
        $(document).ready(function() {
            addFormValidation();

            $('#input-profile_edit').change(function() {
                const file = this.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function(event) {
                        $('#preview_image_edit').attr('src', event.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            })
        });

        function addFormValidation() {
            jQuery.validator.addMethod("noSpace", function(value, element) {
                return value == '' || value.trim().length != 0;
            }, "Route tidak boleh ada spasi");
            let addForm = $('#formadd');
            addForm.validate({
                rules: {
                    name: {
                        required: true
                    },
                    email: {
                        required: true
                    },
                }
            });
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/profile/index.blade.php ENDPATH**/ ?>