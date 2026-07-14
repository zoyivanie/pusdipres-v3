<?php $__env->startSection('custom-css'); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/editors/quill/katex.min.css">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/editors/quill/monokai-sublime.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/editors/quill/quill.snow.css">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/editors/quill/quill.bubble.css">

    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('assets')); ?>/app-assets/css/core/menu/menu-types/horizontal-menu.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets')); ?>/app-assets/css/plugins/forms/form-quill-editor.css">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/tables/datatable/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('assets')); ?>/app-assets/vendors/css/tables/datatable/responsive.bootstrap5.min.css">
    <style>
        /* Menggunakan min-height agar editor bisa membesar jika kontennya panjang */
        #full-container {
            min-height: 200px; 
            display: flex; /* Memastikan toolbar dan editor body dihandle dengan baik */
            flex-direction: column;
        }

        /* Menyesuaikan area konten editor Quill */
        #full-container .ql-editor {
            min-height: 200px; /* Tinggi minimum editor */
        }
        
        /* Fixes for Quill Editor on small screens */
        /* Memastikan toolbar wrap atau menyesuaikan diri pada layar sempit */
        .ql-toolbar.ql-snow {
            padding: 8px !important; /* Tambahkan padding agar tombol tidak menempel di tepi */
            border-top-left-radius: 0.5rem; /* Tambahkan radius agar sesuai dengan rounded-lg */
            border-top-right-radius: 0.5rem;
        }
        /* Menghilangkan scrollbar ganda pada editor */
        #full-container .ql-container.ql-snow {
            flex-grow: 1;
        }
    </style>
    <?php echo RecaptchaV3::initJs(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('include.partial.modal_notif2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="w-full pt-8 px-6 sm:px-8 lg:px-14 mb-[300px]">
        <div class="flex items-center justify-between mb-8">
            <a href="/" class="flex items-center">
                <svg class="w-6 h-6 text-gray-800 cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                <h1 class="ml-8 text-xl font-semibold text-gray-800">Kontribusi Masyarakat</h1>
            </a>
        </div>
        <div class="px-14">
            <?php if(session('success')): ?>
                <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-100 flex items-center" role="alert">
                    
                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="font-medium"><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-100 flex items-center" role="alert">
                    
                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="font-medium"><?php echo e(session('error')); ?></span>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-100" role="alert">
                    <div class="flex items-start">
                        <div class="font-medium">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo e($error); ?> <br>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <div id="form-errors"></div>
            <?php if(Auth::user()->is_active == 0): ?>
                <div class="alert alert-warning">
                    <i class="bi-info-circle"></i><strong> Perhatian! </strong>Fitur ini
                    hanya
                    bisa diakses jika akun anda sudah di verifikasi oleh admin.
                </div>
            <?php else: ?>
                <form id="formadd" action="<?php echo e(route('kontribusi-masyarakat.store')); ?>" method="POST"
                    enctype="multipart/form-data" class="space-y-6">
                    <?php echo csrf_field(); ?>
                    <?php echo view('honeypot::honeypotFormFields'); ?>
                    <div>
                        <label for="judul_artikel" class="block text-sm font-medium text-gray-700 mb-2">
                            Judul Artikel
                        </label>
                        <input type="text" id="judul" name="judul" placeholder="Tuliskan judul"
                            class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-black focus:border-black outline-none text-base">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Thumbnail
                            </label>
                            <div class="flex items-center space-x-2 border border-gray-300 rounded-lg p-1">
                                <label for="thumbnail"
                                    class="cursor-pointer bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm py-2 px-4 rounded-md transition duration-150">
                                    Choose File
                                </label>
                                <span id="thumbnail_filename" class="text-sm text-gray-500 truncate">
                                    No file Chosen
                                </span>
                                <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png"
                                    class="hidden">
                            </div>
                            <p class="text-xs text-red-500 mt-2">*Ukuran file maksimal 2MB</p>
                            <p class="text-xs text-red-500">Format file harus berupa gambar dengan format .jpg atau .png</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Dokumen
                            </label>
                            <div class="flex items-center space-x-2 border border-gray-300 rounded-lg p-1">
                                <label for="dokumen"
                                    class="cursor-pointer bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm py-2 px-4 rounded-md transition duration-150">
                                    Choose File
                                </label>
                                <span id="dokumen_filename" class="text-sm text-gray-500 truncate">
                                    No file Chosen
                                </span>
                                <input type="file" id="dokumen" name="dokumen" accept="application/pdf"
                                    class="hidden">
                            </div>
                            <p class="text-xs text-red-500 mt-2">*Ukuran file maksimal 2MB</p>
                            <p class="text-xs text-red-500">Format file harus berupa pdf</p>
                        </div>

                    </div>

                    <div>
                        <input type="hidden" name="content" id="contentdesc">
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi
                        </label>
                        <div id="full-container" >
                            <div class="editor">

                            </div>
                        </div>
                    </div>

                    <div class="w-full flex justify-end">
                        <button type="submit"
                            class="px-6 py-3 bg-black text-white text-base rounded-xl border !border-black hover:bg-white hover:!text-black hover:border-black 
                                    transition duration-200 focus:outline-none">
                            Ajukan Artikel
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('custome-scripts'); ?>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/vendors.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/additional-methods.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/extensions/sweetalert2.all.min.js"></script>

    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/ui/jquery.sticky.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/editors/quill/katex.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/editors/quill/highlight.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/editors/quill/quill.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/forms/cleave/cleave.min.js"></script>


    <script>
        var Font = Quill.import('formats/font');
        Font.whitelist = ['sofia', 'slabo', 'roboto', 'inconsolata', 'ubuntu', 'poppins'];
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

        // listen for full editor content change
        fullEditor.on('text-change', function(delta, oldDelta, source) {
            var html = fullEditor.root.innerHTML;
            console.log(html);
            $('#contentdesc').val(html);
        });

        function addFormValidation() {
            let addForm = $('#formadd');

            // Mendaftarkan metode kustom untuk validasi file required
            $.validator.addMethod('fileRequired', function(value, element) {
                return element.files.length > 0;
            }, 'Kolom ini wajib diisi.');

            addForm.validate({
                rules: {
                    judul: {
                        required: true
                    },
                    thumbnail: {
                        required: false, // Set false karena kita akan pakai method kustom
                        fileRequired: true, // Gunakan method kustom untuk required
                        extension: "jpg|png",
                        // filesize: 2000000
                    },
                    dokumen: {
                        required: false, // Set false karena kita akan pakai method kustom
                        fileRequired: true, // Gunakan method kustom untuk required
                        extension: "pdf",
                        // filesize: 2000000
                    },
                },
                messages: {
                    judul: {
                        required: "Judul harus diisi"
                    },
                    thumbnail: {
                        fileRequired: "Thumbnail harus diisi", // Pesan untuk required kustom
                        extension: "Format file harus berupa gambar dengan format jpg atau png",
                        // filesize: "Ukuran file maksimal 2MB"
                    },
                    dokumen: {
                        fileRequired: "Dokumen harus diisi", // Pesan untuk required kustom
                        extension: "Format file harus berupa pdf",
                    },
                },
                errorPlacement: function(error, element) {
                    // Do not display individual error messages
                },
                invalidHandler: function(event, validator) {
                    let errors = validator.numberOfInvalids();
                    if (errors) {
                        let firstError = validator.errorList[0].message;
                        let message = `<div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-100" role="alert">
                            ${firstError}
                        </div>`;
                        $('#form-errors').html(message);
                    }

                    // scroll to top to show form errors
                    $('html, body').animate({
                        scrollTop: $('#form-errors').offset().top - 100
                    }, 500);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid').removeClass('is-valid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid').addClass('is-valid');
                }
            });
        }

        const confirmationModal = $('#confirmationModal');
        const confirmBtn = $('#confirmSubmitBtn');
        const cancelBtn = $('#cancelSubmitBtn');
        const form = $('#formadd');

        $('#formadd').submit(function(e) {
            // Pastikan form validasi JQuery (jika menggunakan JQuery Validation)
            if (form.valid()) {
                e.preventDefault(); // Mencegah form submit default

                // Tampilkan modal konfirmasi
                confirmationModal.removeClass('hidden').addClass('flex');
                document.body.style.overflow = 'hidden'; // Nonaktifkan scrolling body
            }
            // Jika tidak valid, biarkan JQuery Validation menangani error
        });

        confirmBtn.on('click', function() {
            // Sembunyikan modal
            confirmationModal.removeClass('flex').addClass('hidden');
            document.body.style.overflow = 'auto'; // Aktifkan scrolling body

            // Hapus event listener submit yang asli (agar tidak muncul modal lagi saat submit ulang)
            form.unbind('submit');

            // Langsung submit form
            form.submit();
        });

        cancelBtn.on('click', function() {
            // Sembunyikan modal
            confirmationModal.removeClass('flex').addClass('hidden');
            document.body.style.overflow = 'auto'; // Aktifkan scrolling body
        });

        $(document).ready(function() {
            addFormValidation();
            updateFileNameDisplay('thumbnail', 'thumbnail_filename');
            updateFileNameDisplay('dokumen', 'dokumen_filename');
        });

        function updateFileNameDisplay(inputId, displayId) {
            const input = document.getElementById(inputId);
            const display = document.getElementById(displayId);

            if (input && display) {
                input.addEventListener('change', (e) => {
                    if (e.target.files.length > 0) {
                        display.textContent = e.target.files[0].name;
                    } else {
                        display.textContent = 'No file Chosen';
                    }
                });
            }
        }

        function openNotifModal(message) {
            const modal = document.getElementById('notifModal');
            const modalMessageElement = document.getElementById('modal-message');

            // 1. Tentukan pesan yang akan ditampilkan.
            // Gunakan nilai dari parameter 'message' jika disediakan, 
            // jika tidak, gunakan pesan default.
            const displayMessage = message || 'Maaf, Daftarkan akunmu dahulu ya sebelum membuat jadwal kunjungan.';

            // 2. Set pesan ke elemen HTML modal
            if (modalMessageElement) {
                modalMessageElement.innerHTML = displayMessage;
            }

            // 3. Tampilkan modal
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; // Nonaktifkan scrolling body
            }
        }

        function closeNotifModal() {
            const modal = document.getElementById('notifModal');

            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto'; // Aktifkan scrolling body
            }
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home-without-header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/akun-saya/kontribusi-masyarakat.blade.php ENDPATH**/ ?>