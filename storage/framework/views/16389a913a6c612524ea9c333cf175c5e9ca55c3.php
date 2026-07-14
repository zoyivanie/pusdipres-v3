

<?php $__env->startSection('custom-css'); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/editors/quill/katex.min.css">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/editors/quill/monokai-sublime.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/editors/quill/quill.snow.css">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/editors/quill/quill.bubble.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css2?family=Inconsolata&amp;family=Roboto+Slab&amp;family=Slabo+27px&amp;family=Sofia&amp;family=Ubuntu+Mono&amp;display=swap">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('assets')); ?>/app-assets/css/core/menu/menu-types/horizontal-menu.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/css/plugins/forms/form-quill-editor.css">

<?php $__env->stopSection(); ?>

<?php $__env->startSection('title', 'Tambah Khazanah Arsip Kepresidenan Anri'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Presidenpedia</a></li>
    
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="breadcrumb-item active" class="fw-bold"
            aria-current="page">Edit</a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="content-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body ">
                        <!-- form -->
                        <form class="validate-form mt-2 form-horizontal" method="post" id="formadd"
                            action="<?php echo e(route('presidenpedia.update',Crypt::encrypt($data->id))); ?>" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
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
                                    <label class="form-label">Nama Presiden</label>
                                    <input type="text" class="form-control" name="nama_presiden" placeholder="Nama Presiden"
                                        value="<?php echo e($data->nama_presiden); ?>">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Presiden Ke</label>
                                    <input type="number" class="form-control" name="presiden_ke" placeholder="Presiden Ke"
                                        value="<?php echo e($data->presiden_ke); ?>">
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Logo Header</label>
                                    <br>
                                    <a href="<?php echo e(asset('uploads/presidenpedia/'.$data->logo_header)); ?>" class="btn btn-sm btn-secondary mb-2"
                                        target="_blank"> Lihat
                                        Logo Header </a>
                                    </a>
                                    <input type="file" class="form-control" name="logo_header" placeholder="Logo Header"
                                        accept="image/jpeg,image/png" value="">
                                    <br>
                                    <small>
                                        Ukuran file maksimal 2MB <br>
                                        Format file harus berupa gambar dengan format jpg atau png
                                    </small>
                                </div>
                                

                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="">Pilih Status</option>
                                        <option value="1" <?php echo e($data->is_active == 1 ? 'selected' : ''); ?>>Aktif</option>
                                        <option value="0" <?php echo e($data->is_active == 0 ? 'selected' : ''); ?>>Tidak Aktif</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6 mb-1">
                                    <label class="form-label">Pencarian</label>
                                    <textarea class="form-control" name="pencarian" rows="3" placeholder="Pencarian"><?php echo e($data->pencarian); ?></textarea>
                                </div>
                                <div class="col-12 d-flex justify-content-end">
                                    <a href="<?php echo e(route('presidenpedia.index')); ?>"
                                        class="btn btn-outline-secondary me-1 mt-1 waves-effect">Batal</a>
                                    <button type="submit"
                                        class="btn btn-primary mt-1 waves-effect waves-float waves-light">Simpan
                                    </button>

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
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/ui/jquery.sticky.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/editors/quill/katex.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/editors/quill/highlight.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/editors/quill/quill.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/forms/cleave/cleave.min.js"></script>
    <script>
        var Font = Quill.import('formats/font');
        Font.whitelist = ['sofia', 'slabo', 'roboto', 'inconsolata', 'ubuntu'];
        Quill.register(Font, true);
        var fullEditor = new Quill('#full-container .editor', {
            bounds: '#full-container .editor',
            modules: {
                formula: true,
                syntax: true,
                toolbar: [
                    [{
                            font: []
                        },
                        {
                            size: []
                        }
                    ],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{
                            color: []
                        },
                        {
                            background: []
                        }
                    ],
                    [{
                            script: 'super'
                        },
                        {
                            script: 'sub'
                        }
                    ],
                    [{
                            header: '1'
                        },
                        {
                            header: '2'
                        },
                        'blockquote',
                        'code-block'
                    ],
                    [{
                            list: 'ordered'
                        },
                        {
                            list: 'bullet'
                        },
                        {
                            indent: '-1'
                        },
                        {
                            indent: '+1'
                        }
                    ],
                    [
                        'direction',
                        {
                            align: []
                        }
                    ],
                    ['link', 'image', 'video', 'formula'],
                    ['clean']
                ]
            },
            theme: 'snow'
        });



        function addFormValidation() {
            jQuery.validator.addMethod("minSelected", function(value, element, min) {
                let selected = $(element).val();
                return selected && selected.length >= min;
            }, "Silakan pilih minimal {0} opsi.");
            jQuery.validator.addMethod("noSpace", function(value, element) {
                return value == '' || value.trim().length != 0;
            }, "Route tidak boleh ada spasi");
            let addForm = $('#formadd');
            addForm.validate({
                rules: {
                    nama_presiden: {
                        required: true
                    },
                    logo_header: {
                        extension: "jpg|png"
                    },
                    status: {
                        required: true
                    }
                    pencarian: {
                        required: true
                    }

                },
                messages: {
                    nama_presiden: {
                        required: 'Nama Presiden harus diisi'
                    },
                    logo_header: {
                        extension: 'Format file harus berupa gambar dengan format jpg atau png'
                    },
                    status: {
                        required: 'Status harus diisi'
                    },
                    pencarian: {
                        required: 'Pencarian harus diisi'
                    }
                },
            });
        }

        $(document).ready(function() {

            addFormValidation();
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/pages/presidenpedia/edit.blade.php ENDPATH**/ ?>