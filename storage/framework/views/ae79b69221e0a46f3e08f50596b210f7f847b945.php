<?php $__env->startSection('custom-css'); ?>
    <?php echo RecaptchaV3::initJs(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="h-screen grid lg:grid-cols-2">

        <div class="flex flex-col pt-8 px-8 sm:px-8 lg:px-14 h-full">

            <header class="flex items-center justify-between mb-8">
                <a href="/" class="flex items-center">
                    <svg class="w-6 h-6 text-gray-800 cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <h1 class="ml-8 text-xl font-semibold text-gray-800">Edit Profil</h1>
                </a>
            </header>

            <div class="border-b border-gray-200 mb-8 ml-14 mr-14">
                <nav class="flex space-x-3 sm:space-x-4 -mb-px">
                    
                    <button id="tab-profile-btn"
                        class="tab-button pb-3 py-2 px-3 border-b-3 border-black text-black text-base hover:text-gray-700 focus:outline-none">
                        Ubah Profil
                    </button>
                    
                    <button id="tab-password-btn"
                        class="tab-button pb-3 py-2 px-3 border-b-3 border-transparent text-black text-base hover:text-gray-700 focus:outline-none">
                        Ubah Kata Sandi
                    </button>
                </nav>
            </div>

            <div class="w-full px-14 flex-grow overflow-y-auto">

                <div id="tab-profile-content">
                    <form action="<?php echo e(route('profil.update')); ?>" method="POST" id="profile-form" class="space-y-4"
                        enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo view('honeypot::honeypotFormFields'); ?>

                        <div class="flex items-center space-x-4 mb-10">
                            
                            <div class="relative group">
                                
                                <?php if(empty($user->profile)): ?>
                                    <img id="profile-avatar-preview" class="w-20 h-20 rounded-full object-cover"
                                        src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/ic_account.png" 
                                        alt="Avatar">
                                <?php else: ?>
                                    <img id="profile-avatar-preview" class="w-20 h-20 rounded-full object-cover"
                                        src="<?php echo e(asset('profiles/' . $user->profile)); ?>" 
                                        alt="Avatar">
                                <?php endif; ?>

                                
                                <input type="file" id="avatar-input" name="avatar" accept="image/*" class="hidden">

                                
                                <span id="change-avatar-btn"
                                    class="absolute bottom-0 right-0 p-1 bg-gray-200 text-gray-800 rounded-full border border-gray-300 cursor-pointer
                                        group-hover:bg-gray-300 transition-opacity duration-300">
                                    <svg class="w-3 h-3 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg">
                                        
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg>
                                </span>
                                <?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="text-red-500 text-sm mt-1 absolute -bottom-5 left-0 w-max"><?php echo e($message); ?>

                                    </p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            
                            <div>
                                <p class="text-xl font-bold text-gray-900"><?php echo e($user->name); ?></p>
                                <p class="text-base text-gray-600"><?php echo e($user->email); ?></p>
                            </div>
                        </div>

                        
                        <?php if(session('success')): ?>
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                                role="alert">
                                <span class="block sm:inline"><?php echo e(session('success')); ?></span>
                            </div>
                        <?php endif; ?>

                        
                        <?php if($errors->any() && !old('old_password') && !$errors->has('old_password')): ?>
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                                role="alert">
                                <span class="block sm:inline">Terdapat kesalahan saat memproses data profil. Silakan
                                    periksa
                                    kolom yang ditandai.</span>
                            </div>
                        <?php endif; ?>

                        <div id="profile-form-errors" class="text-red-500 text-sm hidden"></div>

                        <div>
                            <label for="nama" class="block text-base font-medium text-gray-700">Nama</label>
                            <input type="text" id="nama" name="nama" placeholder="Masukkan nama"
                                value="<?php echo e($user->name); ?>"
                                class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-black focus:border-black outline-none text-base">
                            <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div>
                            <label for="email" class="block text-base font-medium text-gray-700">Email</label>
                            <input type="email" id="email" name="email" placeholder="Masukkan email"
                                value="<?php echo e($user->email); ?>"
                                class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-black focus:border-black outline-none text-base">
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        </div>

                        <div>
                            <label for="no_wa" class="block text-base font-medium text-gray-700">No WhatsApp</label>
                            <input type="text" id="no_wa" name="no_wa" placeholder="Masukkan No WhatsApp"
                                value="<?php echo e($user->no_wa); ?>"
                                class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-black focus:border-black outline-none text-base">
                            <?php $__errorArgs = ['no_wa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        </div>

                        <div>
                            <label for="tanggal_lahir" class="block text-base font-medium text-gray-700">Tanggal
                                Lahir</label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" placeholder="Tanggal Lahir Anda"
                                value="<?php echo e($user->tanggal_lahir); ?>"
                                class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-black focus:border-black outline-none text-base">
                            <?php $__errorArgs = ['tanggal_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="alamat" class="block text-base font-medium text-gray-700">Alamat</label>
                            <textarea id="alamat" name="alamat" placeholder="Alamat"
                                class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-black focus:border-black outline-none text-base"><?php echo e($user->alamat); ?></textarea>
                            <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        

                        <?php echo RecaptchaV3::field('register'); ?>

                        <div class="pt-4 flex justify-start">
                            <button type="submit"
                                class="px-8 py-3 bg-black text-white text-base rounded-xl border !border-black hover:bg-white hover:!text-black hover:border-black
                                    transition duration-200 focus:outline-none">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>

                <div id="tab-password-content" class="hidden">
                    <form id="password-form" action="<?php echo e(route('profil.password.update')); ?>" method="POST"
                        class="space-y-4 pt-4">
                        <?php echo csrf_field(); ?>
                        <?php echo view('honeypot::honeypotFormFields'); ?>
                        <div id="password-form-errors" class="text-red-500 text-sm hidden"></div>

                        
                        <div>
                            <label for="old_password" class="block text-base font-medium text-gray-700">Kata Sandi
                                Lama</label>
                            <div class="relative mt-1">
                                <input type="password" id="old_password" name="old_password"
                                    placeholder="Masukkan kata sandi lama" required
                                    class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-black focus:border-black outline-none text-base pr-12">
                                <span
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer toggle-password"
                                    data-target="old_password">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                </span>
                            </div>
                        </div>

                        
                        <div>
                            <label for="new_password" class="block text-base font-medium text-gray-700">Kata Sandi
                                Baru</label>
                            <div class="relative mt-1">
                                <input type="password" id="new_password" name="new_password"
                                    placeholder="Masukkan kata sandi baru" required
                                    class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-black focus:border-black outline-none text-base pr-12">
                                <span
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer toggle-password"
                                    data-target="new_password">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                </span>
                            </div>
                        </div>

                        
                        <div>
                            <label for="new_password_confirmation"
                                class="block text-base font-medium text-gray-700">Konfirmasi
                                Kata Sandi Baru</label>
                            <div class="relative mt-1">
                                <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                                    placeholder="Ulangi kata sandi baru" required
                                    class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-black focus:border-black outline-none text-base pr-12">
                                <span
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer toggle-password"
                                    data-target="new_password_confirmation">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <?php echo RecaptchaV3::field('register'); ?>

                        <div class="pt-4 flex justify-start">
                            <button type="submit"
                                class="px-8 py-3 bg-black text-white text-base rounded-xl border !border-black hover:bg-white hover:!text-black hover:border-black
                                    transition duration-200 focus:outline-none">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

        <div class="hidden lg:block relative">

            
            <div
                class="absolute top-10 p-4 z-10
                flex flex-col items-center space-y-2
                lg:flex-row lg:space-x-4 lg:space-y-0
                lg:right-10 lg:left-auto lg:items-center">

                
                <img class="w-16 h-16 object-cover rounded-md"
                    src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/logo-anri.png" alt="Logo ANRI"
                    onerror="this.onerror=null;this.src='https://placehold.co/100x100/ffffff/000000?text=Logo'">

                
                <h1
                    class="text-white text-base font-bold max-w-[200px] leading-tight drop-shadow-lg
                   text-center lg:text-left sm:text-lg">
                    Pusat Studi Arsip Statis Kepresidenan
                </h1>
            </div>
            

            <img src="<?php echo e(asset('assets-fe/images-new/anri/loginuser.png')); ?>"
                alt="Bangunan bersejarah di samping formulir" class="w-full h-full object-cover">
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('custome-scripts'); ?>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/vendors.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>

    <script>
        $(document).ready(function() {
            setupTabs();
            profileFormValidation();
            passwordFormValidation();
            setupPasswordToggle();
            // **PANGGIL FUNGSI BARU**
            setupAvatarChange();
        });

        function setupTabs() {
            const profileBtn = $('#tab-profile-btn');
            const passwordBtn = $('#tab-password-btn');
            const profileContent = $('#tab-profile-content');
            const passwordContent = $('#tab-password-content');

            // Fungsi untuk mengaktifkan tab (Mengatur kelas Tailwind)
            function activateTab(buttonToActivate, contentToShow) {
                // Non-aktifkan semua tombol/konten
                $('.tab-button').removeClass('font-semibold border-black text-black bg-gray-300  rounded-t-lg').addClass(
                    'border-transparent text-gray-500');
                $('#tab-profile-content, #tab-password-content').addClass('hidden');

                // Aktifkan tombol yang dipilih
                buttonToActivate.removeClass('border-transparent text-gray-500').addClass(
                    'font-semibold border-black text-black bg-gray-300 rounded-t-lg');

                // Tampilkan konten yang dipilih
                contentToShow.removeClass('hidden');
            }

            // Event listener untuk tombol Ubah Profil
            profileBtn.on('click', function() {
                activateTab(profileBtn, profileContent);
            });

            // Event listener untuk tombol Ubah Kata Sandi
            passwordBtn.on('click', function() {
                activateTab(passwordBtn, passwordContent);
            });

            // Inisialisasi: Tab profil sudah aktif di HTML, tapi kita panggil ini untuk berjaga-jaga
            activateTab(profileBtn, profileContent);
        }

        /**
         * Validasi Formulir Ubah Profil
         */
        function profileFormValidation() {
            let profileForm = $('#profile-form');
            profileForm.validate({
                rules: {
                    nama: {
                        required: true,
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    no_wa: {
                        required: true,
                    },
                    tanggal_lahir: {
                        required: true,
                    },
                    alamat: {
                        required: false,
                    },
                    // **TAMBAH ATURAN UNTUK AVATAR**
                    avatar: {
                        extension: "jpeg|png|jpg|gif|svg", // Hanya izinkan format gambar
                        filesize: 2097152 // Maksimum 2MB (2 * 1024 * 1024)
                    }
                },
                messages: {
                    nama: {
                        required: "Nama tidak boleh kosong",
                    },
                    email: {
                        required: "Email tidak boleh kosong",
                        email: "Format email tidak valid"
                    },
                    no_wa: {
                        required: "No WhatsApp tidak boleh kosong",
                    },
                    tanggal_lahir: {
                        required: "Tanggal lahir tidak boleh kosong"
                    },
                    // **PESAN UNTUK AVATAR**
                    avatar: {
                        extension: "Hanya izinkan file gambar (JPG, PNG, GIF, SVG)",
                        filesize: "Ukuran file maksimal adalah 2MB"
                    }
                },
                errorPlacement: function(error, element) {
                    // Cek apakah elemen adalah input file 'avatar'
                    if (element.attr("name") === "avatar") {
                        // Tampilkan pesan error di bawah ikon pensil atau di lokasi spesifik lainnya
                        let errorContainer = element.closest('.relative').find('p.text-red-500');
                        if (errorContainer.length === 0) {
                            errorContainer = $(
                                '<p class="text-red-500 text-sm mt-1 absolute -bottom-5 left-0 w-max"></p>');
                            element.closest('.relative').append(errorContainer);
                        }
                        errorContainer.text(error.text()).removeClass('hidden');
                    } else {
                        // Untuk input lain, error akan dihandle oleh server side jika tanpa errorPlacement custom
                        // Atau jika Anda ingin menampilkan error di bawah input, Anda bisa menambahkannya di sini.
                        // element.after(error);
                    }
                },
                success: function(label, element) {
                    // Sembunyikan pesan error jika valid
                    if ($(element).attr("name") === "avatar") {
                        $(element).closest('.relative').find('p.text-red-500').addClass('hidden');
                    }
                },
                invalidHandler: function(event, validator) {
                    let errors = validator.numberOfInvalids();
                    if (errors) {
                        // Hanya tampilkan error form general jika bukan error file avatar
                        let firstError = validator.errorList.find(err => err.element.name !== 'avatar');
                        if (firstError) {
                            $('#profile-form-errors').text(firstError.message).removeClass('hidden');
                        } else if (validator.errorMap.avatar) {
                            // Jika satu-satunya error adalah avatar, tampilkan pesan spesifik avatar di bawah ikon
                            $('#profile-form-errors').text(
                                "Terdapat kesalahan pada file gambar. Silakan periksa pesan di bawah gambar profil."
                            ).removeClass('hidden');
                        } else {
                            $('#profile-form-errors').text(
                                    "Terdapat kesalahan pada data profil. Silakan periksa kolom yang ditandai.")
                                .removeClass('hidden');
                        }
                    } else {
                        $('#profile-form-errors').addClass('hidden');
                    }

                    // Scroll ke bagian atas form jika ada error
                    $('html, body').animate({
                        scrollTop: profileForm.offset().top - 100
                    }, 500);
                },
                submitHandler: function(form) {
                    $('#profile-form-errors').addClass('hidden');
                    form.submit();
                },
                highlight: function(element, errorClass, validClass) {
                    // Hindari highlight border merah untuk input file
                    if ($(element).attr("type") !== "file") {
                        $(element).addClass('border-red-500').removeClass('border-gray-300');
                    }
                },
                unhighlight: function(element, errorClass, validClass) {
                    if ($(element).attr("type") !== "file") {
                        $(element).removeClass('border-red-500').addClass('border-gray-300');
                    }
                }
            });

            // Tambahkan method filesize untuk jQuery Validate
            if (typeof $.validator !== 'undefined') {
                $.validator.addMethod('filesize', function(value, element, param) {
                    return this.optional(element) || (element.files[0].size <= param);
                }, 'Ukuran file harus kurang dari {0} bytes'); // Pesan default diganti di messages:
            }
        }

        /**
         * Validasi Formulir Ubah Kata Sandi
         */
        function passwordFormValidation() {

            if (typeof $.validator !== 'undefined') {
                // Metode Kustom: Memeriksa kompleksitas kata sandi
                $.validator.addMethod("complexPassword", function(value, element) {
                        // Regex: Setidaknya 8 karakter, mengandung setidaknya satu lowercase, satu uppercase, satu digit, satu karakter khusus
                        return this.optional(element) ||
                            /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+])[A-Za-z\d!@#$%^&*()_+]{8,}$/.test(
                                value);
                    },
                    "Kata sandi harus minimal 8 karakter dan mengandung huruf besar, huruf kecil, angka, dan karakter khusus."
                );
            }

            let passwordForm = $('#password-form');
            passwordForm.validate({
                rules: {
                    old_password: {
                        required: true
                    },
                    new_password: {
                        required: true,
                        complexPassword: true
                    },
                    new_password_confirmation: {
                        required: true,
                        equalTo: "#new_password"
                    }
                },
                messages: {
                    old_password: {
                        required: "Kata sandi lama tidak boleh kosong"
                    },
                    new_password: {
                        required: "Kata sandi baru tidak boleh kosong"
                    },
                    new_password_confirmation: {
                        required: "Konfirmasi kata sandi tidak boleh kosong",
                        equalTo: "Kata sandi baru dan konfirmasi tidak cocok"
                    }
                },
                errorPlacement: function(error, element) {
                    // Menyembunyikan pesan error individual
                },
                invalidHandler: function(event, validator) {
                    let errors = validator.numberOfInvalids();
                    if (errors) {
                        let firstError = validator.errorList[0].message;
                        // Khusus untuk complexPassword, kita pastikan pesan yang ditampilkan lebih informatif jika gagal
                        if (validator.errorMap['new_password'] && firstError.includes(
                                "Kata sandi minimal harus 8 karakter")) {
                            firstError = validator.errorMap['new_password']; // Ambil pesan yang lebih lengkap
                        }

                        $('#password-form-errors').text(firstError).removeClass('hidden');
                    } else {
                        $('#password-form-errors').addClass('hidden');
                    }

                    // Scroll ke bagian atas tab jika ada error
                    $('html, body').animate({
                        scrollTop: passwordForm.offset().top - 100
                    }, 500);
                },
                submitHandler: function(form) {
                    $('#password-form-errors').addClass('hidden');

                    // Tampilkan loading/disable tombol
                    let submitButton = $(form).find('button[type="submit"]');
                    submitButton.prop('disabled', true).text('Menyimpan...');
                    $.ajax({
                        url: $(form).attr('action'),
                        method: $(form).attr('method'), // POST
                        data: $(form).serialize(), // Ambil semua data form
                        dataType: 'json', // Harapkan respons JSON dari controller
                        success: function(response) {
                            if (response.success) {
                                // Tampilkan pesan sukses
                                passwordForm.prepend(
                                    '<div class="alert-success bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">' +
                                    response.success + '</div>');
                                // Reset form setelah sukses
                                form.reset();
                            } else if (response.error) {
                                // Tampilkan pesan error
                                $('#password-form-errors').text(response.error).removeClass(
                                    'hidden');
                            }
                        },
                        error: function(xhr) {
                            // Penanganan error jika ada validasi dari sisi server (misal: password lama salah)
                            let errorMsg = 'Terjadi kesalahan. Password gagal diubah.';
                            if (xhr.responseJSON && xhr.responseJSON.error) {
                                // Ini akan menangani error 'Password lama salah'
                                errorMsg = xhr.responseJSON.error;
                            } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                                // Ini akan menangani error validasi Laravel (jika ada yang terlewat di JS)
                                errorMsg = Object.values(xhr.responseJSON.errors)[0][0];
                            }
                            $('#password-form-errors').text(errorMsg).removeClass('hidden');
                        },
                        complete: function() {
                            // Kembalikan tombol ke keadaan semula
                            submitButton.prop('disabled', false).text('Simpan');
                            // Scroll ke atas untuk melihat pesan
                            $('html, body').animate({
                                scrollTop: passwordForm.offset().top - 100
                            }, 500);
                        }
                    });
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('border-red-500').removeClass('border-gray-300');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('border-red-500').addClass('border-gray-300');
                }
            });
        }

        /**
         * Logika Toggle Show/Hide Password
         */
        function setupPasswordToggle() {
            $('.toggle-password').on('click', function() {
                const targetId = $(this).data('target');
                const passwordInput = $('#' + targetId);
                const icon = $(this).find('svg');

                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    // Ganti ikon mata terbuka menjadi tertutup (ikon slash)
                    icon.html(
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.775A3 3 0 0012 9a3 3 0 00-3 3m2.25 1.5l-2.5-2.5M21 12c-1.274 4.057-5.064 7-9.542 7a9.97 9.97 0 01-1.563-.171"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.707 10.707L12 12m2.293-2.293L12 12m2.293 2.293L12 12m-2.293 2.293L12 12M5 19l14-14"></path>'
                    );
                } else {
                    passwordInput.attr('type', 'password');
                    // Ganti ikon mata tertutup menjadi terbuka
                    icon.html(
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>'
                    );
                }
            });
        }

        /**
         * Logika Mengubah dan Preview Gambar Profil
         */
        function setupAvatarChange() {
            const changeAvatarBtn = $('#change-avatar-btn');
            const avatarInput = $('#avatar-input');
            const avatarPreview = $('#profile-avatar-preview');

            // 1. Klik ikon pensil memicu klik input file tersembunyi
            changeAvatarBtn.on('click', function() {
                avatarInput.click();
            });

            // 2. Tampilkan preview gambar ketika file dipilih
            avatarInput.on('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        avatarPreview.attr('src', e.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('fe.home-without-header-footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/akun-saya/profil.blade.php ENDPATH**/ ?>