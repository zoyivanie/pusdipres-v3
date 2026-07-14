<?php $__env->startSection('custom-css'); ?>
    <?php echo RecaptchaV3::initJs(); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <main id="register-content" class="flex relative">
        <div class="login-wrapper relative w-full lg:flex">
            <div class="login-image relative lg:relative lg:w-[45%] overflow-hidden max-h-[600px] lg:h-screen lg:max-h-full">
                <img class="object-cover w-full h-full" src="<?php echo e(asset('assets-fe')); ?>/images-new/anri/Daftar.png"
                    alt="login-image" loading="lazy">
            </div>
            <div
                class="form-container relative  lg:relative lg:w-[55%] flex items-start -mt-[50%] lg:mt-0 z-5 p-6 bg-transparent lg:bg-gray-50  lg:pt-6 overflow-y-auto">
                <div class="bg-white p-4 md:p-10 rounded-xl shadow-xl w-full space-y-4">
                    <div id="form-messages"></div>
                    <div id="account-type" class="space-y-4">
                        <p class="text-lg font-medium text-black">Pendaftaran Akun Pengguna</p>
                        <p class="text-black text-sm">Pilih jenis akun Anda</p>
                        <button id="umum" type="button"
                            class="w-full text-sm text-black bg-white border !border-black ring-black text-center flex justify-between items-center px-3 py-2 rounded-lg hover:!bg-gray-500 hover:text-white hover:!border-gray-500 focus:outline-none">
                            Umum
                            <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M1 5h12m0 0L9 1m4 4L9 9" />
                            </svg>
                        </button>
                        <button id="pelajar" type="button"
                            class="w-full text-sm text-black bg-white border !border-black ring-black text-center flex justify-between items-center px-3 py-2 rounded-lg hover:!bg-gray-500 hover:text-white hover:!border-gray-500 focus:outline-none">
                            Pelajar atau Mahasiswa
                            <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M1 5h12m0 0L9 1m4 4L9 9" />
                            </svg>
                        </button>
                        <button id="institusi" type="button"
                            class="w-full text-sm text-black bg-white border !border-black ring-black text-center flex justify-between items-center px-3 py-2 rounded-lg hover:!bg-gray-500 hover:text-white hover:!border-gray-500 focus:outline-none">
                            Instansi Pemerintah atau Swasta
                            <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M1 5h12m0 0L9 1m4 4L9 9" />
                            </svg>
                        </button>
                        <p class="text-black text-sm">Are you a foreigner? Choose the type of account to use</p>
                        <button id="public" type="button"
                            class="w-full text-sm text-black bg-white border !border-black ring-black text-center flex justify-between items-center px-3 py-2 rounded-lg hover:!bg-gray-500 hover:text-white hover:!border-gray-500 focus:outline-none">
                            Public
                            <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M1 5h12m0 0L9 1m4 4L9 9" />
                            </svg>
                        </button>
                        <button id="writer" type="button"
                            class="w-full text-sm text-black bg-white border !border-black ring-black text-center flex justify-between items-center px-3 py-2 rounded-lg hover:!bg-gray-500 hover:text-white hover:!border-gray-500">
                            Writer or Author
                            <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M1 5h12m0 0L9 1m4 4L9 9" />
                            </svg>
                        </button>
                        <button id="graduate" type="button"
                            class="w-full text-sm text-black bg-white border !border-black ring-black text-center flex justify-between items-center px-3 py-2 rounded-lg hover:!bg-gray-500 hover:text-white hover:!border-gray-500">
                            Graduate, Master, Doctor, and Professor
                            <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M1 5h12m0 0L9 1m4 4L9 9" />
                            </svg>
                        </button>
                    </div>
                    <form id="form" action="<?php echo e(route('register.post')); ?>" method="post" enctype="multipart/form-data"
                        class="max-w-4xl mx-auto mt-0 bg-white hidden relative">
                        <?php echo csrf_field(); ?>
                        <?php echo view('honeypot::honeypotFormFields'); ?>
                        <div
                            class="form-process w-full absolute inset-0 z-5 bg-white/75 flex justify-center items-center hidden">
                            <div class="css3-spinner">
                                <div
                                    class="css3-spinner-scaler animate-spin h-8 w-8 border-4 border-t-4 border-blue-500 rounded-full border-t-transparent">
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="jenis_akun" id="jenis_akun">
                        <div id="umum-input">
                            <div class="mb-4 flex flex-wrap items-center">
                                <label for="form-name"
                                    class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Nama
                                    Lengkap</label>
                                <div class="w-full sm:w-2/3">
                                    <input type="text" name="nama_lengkap" id="form-name"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                        placeholder="Nama Lengkap">
                                </div>
                            </div>

                            <div class="mb-4 flex flex-wrap items-center">
                                <label for="form-sex"
                                    class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Jenis
                                    Kelamin</label>
                                <div class="w-full sm:w-2/3">
                                    <div class="flex w-[300px] h-[43px] border border-gray-300 rounded-lg overflow-hidden"
                                        id="gender-toggle-group">
                                        <input type="radio" class="hidden" name="jenis_kelamin" id="form-male"
                                            value="L" checked>
                                        <label for="form-male" id="label-male"
                                            class="flex-1  text-center h-full text-sm px-3 py-2 cursor-pointer transition duration-150 ease-in-out
                                                        bg-black text-white
                                                        border-r border-gray-300">
                                            Laki-laki
                                        </label>

                                        <input type="radio" class="hidden" name="jenis_kelamin" id="form-female"
                                            value="P">
                                        <label for="form-female" id="label-female"
                                            class="flex-1 text-center h-full text-sm px-3 py-2 cursor-pointer transition duration-150 ease-in-out
                                                        bg-gray-100 text-gray-800">
                                            Perempuan
                                        </label>

                                    </div>
                                </div>
                            </div>
                            <div class="mb-4 flex flex-wrap items-center">
                                <label for="form-name"
                                    class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Tempat
                                    Tanggal Lahir</label>
                                <div class="w-full sm:w-2/3">
                                    <div class="flex space-x-2" id="ttl-container">
                                        <div class="flex-1">
                                            <input type="text" name="tempat_lahir" id="form-place"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                                placeholder="Tempat Lahir">
                                            <div id="tempat-lahir-error"></div>
                                        </div>
                                        <div class="flex-1">
                                            <input type="date" value="" name="tanggal_lahir"
                                                class="w-full text-sm px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm placeholder:text-gray-500"
                                                placeholder="DD-MM-YYYY">
                                            <div id="tanggal-lahir-error"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4 flex flex-wrap items-center">
                                <label for="form-no-id"
                                    class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Nomor Kartu
                                    Identitas</label>
                                <div class="w-full sm:w-2/3">
                                    <input type="number" name="nomor_identitas" id="form-no-id"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                        value="" placeholder="Nomor Kartu Identitas">
                                </div>
                            </div>

                            <div class="mb-4 flex flex-wrap items-start">
                                <label for="form-addreess"
                                    class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Alamat</label>
                                <div class="w-full sm:w-2/3">
                                    <textarea name="alamat" id="form-addreess"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm h-24"></textarea>
                                </div>
                            </div>

                            <div class="mb-4 flex flex-wrap items-center">
                                <label for="form-no-wa"
                                    class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">No
                                    Whatsapp</label>
                                <div class="w-full sm:w-2/3">
                                    <input type="text" name="no_wa" id="form-no-wa"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                        value="" placeholder="No Whatsapp">
                                </div>
                            </div>
                        </div>
                        <div id="public-input" class="hidden">
                            <div class="mb-4 flex flex-wrap items-center">
                                <label for="form-first-name"
                                    class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Name</label>
                                <div class="w-full sm:w-2/3">
                                    <div class="flex space-x-2" id="name-container">
                                        <div class="flex-1">
                                            <input type="text" name="nama_depan" id="form-first-name"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                                value="" placeholder="First Name">
                                            <div id="nama-depan-error"></div>
                                        </div>
                                        <div class="flex-1">
                                            <input type="text" name="nama_belakang" id="form-last-name"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                                value="" placeholder="Last Name">
                                            <div id="nama-belakang-error"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4 flex flex-wrap items-center">
                                <label for="form-passport-id"
                                    class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Card Identity
                                    Number</label>
                                <div class="w-full sm:w-2/3">
                                    <input type="number" name="card_identity_number" id="form-passport-id"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                        value="" placeholder="Card Identity Number">
                                </div>
                            </div>
                        </div>
                        <div class="mb-4 flex flex-wrap items-center">
                            <label for="form-username"
                                class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Username</label>
                            <div class="w-full sm:w-2/3">
                                <input type="text" name="username" id="form-username"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                    value="" placeholder="Username">
                            </div>
                        </div>
                        <div class="mb-4 flex flex-wrap items-center">
                            <label for="form-email"
                                class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Email</label>
                            <div class="w-full sm:w-2/3">
                                <input type="email" name="email" id="form-email"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                    value="" placeholder="Enter your Email">
                            </div>
                        </div>

                        <div class="mb-4 flex flex-wrap items-center">
                            <label for="form-password"
                                class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Password</label>
                            <div class="w-full sm:w-2/3">
                                <input type="password" name="password" id="form-password"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                    value="" placeholder="Password">
                            </div>
                        </div>

                        <div class="mb-4 flex flex-wrap items-center">
                            <label for="form-password-confirm"
                                class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Konfirmasi
                                Password</label>
                            <div class="w-full sm:w-2/3">
                                <input type="password" name="konfirmasi_password" id="form-password-confirm"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                    value="" placeholder="Password">
                            </div>
                        </div>

                        <div class="mb-4 flex flex-wrap items-center hidden" id="student-input">
                            <label for="form-school"
                                class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Nama
                                Sekolah/Universitas</label>
                            <div class="w-full sm:w-2/3">
                                <input type="text" name="nama_sekolah" id="form-school"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                    value="" placeholder="Nama Sekolah/Universitas">
                            </div>
                        </div>

                        <div class="mb-4 flex flex-wrap items-center hidden" id="institution-input">
                            <label for="form-institution"
                                class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Nama
                                Institusi/Lembaga</label>
                            <div class="w-full sm:w-2/3">
                                <input type="text" name="nama_institusi" id="form-institution"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                    value="" placeholder="Nama Institusi/Lembaga">
                            </div>
                        </div>
                        <div id="keperluan">
                            <div class="mb-4 flex flex-wrap items-center">
                                <label for="select-type"
                                    class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Jenis
                                    Keperluan</label>
                                <div class="w-full sm:w-2/3">
                                    <select
                                        class="w-full text-sm px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black appearance-none"
                                        name="kebutuhan_akun" id="select-type">
                                        <option class="text-sm" value="">-- Pilih Jenis Keperluan --</option>
                                        <option class="text-sm" value="daftar">Hanya Daftar Akun</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4 flex flex-wrap items-center">
                                <label for="form-judul"
                                    class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Judul
                                    Keperluan</label>
                                <div class="w-full sm:w-2/3">
                                    <input type="text" name="judul_kebutuhan" id="form-judul"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                        value="" placeholder="Judul Keperluan">
                                </div>
                            </div>
                        </div>
                        <div id="need-input" class="hidden">
                            <div class="mb-4 flex flex-wrap items-center">
                                <label for="select-type-eng"
                                    class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Type of
                                    Need</label>
                                <div class="w-full sm:w-2/3">
                                    <select
                                        class="w-full text-sm px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black appearance-none"
                                        name="kebutuhan_akun_eng" id="select-type-eng">
                                        <option class="text-sm" value="">-- Select type of need --</option>
                                        <option class="text-sm" value="daftar">Just register an account</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4 flex flex-wrap items-center">
                                <label for="form-judul-eng"
                                    class="w-full sm:w-1/3 block text-black text-sm font-medium mb-1 sm:mb-0">Requirement
                                    Title</label>
                                <div class="w-full sm:w-2/3">
                                    <input type="text" name="judul_kebutuhan_eng" id="form-judul-eng"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-black placeholder:text-sm"
                                        value="" placeholder="Requirement Title">
                                </div>
                            </div>
                        </div>

                        <?php echo RecaptchaV3::field('register'); ?>


                        <div class="mt-8 flex justify-end items-center space-x-2">
                            <button type="button" id="kembali"
                                class="px-4 py-2 bg-gray-500 text-white text-sm font-normal rounded-lg shadow-md hover:bg-black transition duration-150">Kembali</button>
                            <button type="submit" id="register" name="form-submit"
                                class="px-4 py-2 bg-blue-600 text-white text-sm font-normal rounded-lg shadow-md hover:bg-black transition duration-150">Daftar
                                Akun</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </main>
    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom-js'); ?>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/vendors.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
    <script>
        // <script>
        $(document).ready(function() {
            // ... (Variabel awal Anda tetap sama)
            const $form = $('#form');
            const $overlay = $('.form-process');
            const $submitButton = $('#register');

            // Mencegat event submit pada formulir
            $form.submit(function(e) {
                // SELALU cegah form submit default (kita akan submit pakai AJAX)
                e.preventDefault();

                // Ambil type akun terbaru
                currentType = $('#jenis_akun').val() || "";

                // Cek validasi dengan .valid()
                if (!$form.valid()) {
                    // JIKA VALIDASI GAGAL:
                    $overlay.addClass('hidden');
                    return;
                }

                // JIKA VALIDASI SUKSES (TRUE):

                // 1. Tampilkan overlay
                $overlay.removeClass('hidden');
                $submitButton.prop('disabled', true); // Nonaktifkan tombol

                // 2. Kirim data form menggunakan AJAX
                $.ajax({
                    url: $form.attr('action'), // Menggunakan URL action dari form Anda
                    type: $form.attr('method'), // Menggunakan method dari form Anda
                    data: $form.serialize(), // Mengambil semua data form
                    success: function(response) {
                        // Hapus overlay dan nonaktifkan tombol submit
                        $overlay.addClass('hidden');
                        $submitButton.prop('disabled', false);

                        // --- GANTI LOGIKA INI SESUAI RESPON SERVER ANDA ---
                        if (response.success) {
                            clearAllFormFields();
                            hideForm();
                            //Tampilkan sukses
                            $('#form-messages').html('<div class="alert alert-success">' +
                                response.message + '</div>');
                        } else {
                            //Tampilkan error dari server
                            $('#form-messages').html('<div class="alert alert-danger">' +
                                response.message + '</div>');
                            // scroll to top to show form errors
                            $('html, body').animate({
                                scrollTop: $('#form-messages').offset().top - 100
                            }, 500);
                        }
                        // ----------------------------------------------------
                    },
                    error: function(xhr, status, error) {
                        // Hapus overlay dan aktifkan kembali tombol jika ada error server/network
                        $overlay.addClass('hidden');
                        $submitButton.prop('disabled', false);
                        $('#form-messages').html(
                            '<div class="alert alert-danger">Terjadi kesalahan saat menghubungi server.</div>'
                        );
                        console.error("AJAX Error:", status, error);
                    }
                });
            });
        });
    </script>
    </script>

    <script>
        const form = document.getElementById('form');
        const accountTypeSection = document.getElementById('account-type');
        let type = ""

        const btnUmum = document.getElementById('umum');
        const btnPelajar = document.getElementById('pelajar');
        const btnInstitusi = document.getElementById('institusi');

        const btnPublic = document.getElementById('public');
        const btnWriter = document.getElementById('writer');
        const btnGraduate = document.getElementById('graduate');

        const btnKembali = document.getElementById('kembali');

        function showForm(type) {
            form.classList.remove('hidden');
            accountTypeSection.classList.add('hidden');

            if (type === 'pelajar') {
                document.getElementById('student-input').classList.remove('hidden');
            } else if (type === 'institusi') {
                document.getElementById('institution-input').classList.remove('hidden');
            } else if (type === 'public' || type === 'writer' || type === 'graduate') {
                document.getElementById('public-input').classList.remove('hidden');
                document.getElementById('umum-input').classList.add('hidden');
                document.getElementById('need-input').classList.remove('hidden');
                document.getElementById('keperluan').classList.add('hidden');
            }
        }

        function resetForm() {
            if (type === 'pelajar') {
                document.getElementById('student-input').classList.add('hidden');
            } else if (type === 'institusi') {
                document.getElementById('institution-input').classList.add('hidden');
            } else if (type === 'public' || type === 'writer' || type === 'graduate') {
                document.getElementById('public-input').classList.add('hidden');
                document.getElementById('umum-input').classList.remove('hidden');
                document.getElementById('need-input').classList.add('hidden');
                document.getElementById('keperluan').classList.remove('hidden');
            }

            $('#form-messages').html('');
        }

        function hideForm() {
            form.classList.add('hidden');
            accountTypeSection.classList.remove('hidden');
            resetForm();
        }

        function clearAllFormFields() {
            const $form = $('#form');

            // 1. Mengosongkan Nilai Input
            // Mencari semua input teks, email, password, angka, dan textarea, lalu mengosongkan nilainya.
            $form.find(
                'input[type=text], input[type=date], input[type=email], input[type=password], input[type=number], textarea'
            ).val('');

            // 2. Mereset Checkbox/Radio Button
            // Mengatur semua checkbox dan radio button agar tidak tercentang.
            $form.find('input[type=checkbox], input[type=radio]').prop('checked', false);

            // 3. Mereset Dropdown (Select)
            // Mengatur elemen select kembali ke opsi pertama (biasanya opsi placeholder/default).
            $form.find('select').prop('selectedIndex', 0);

            // 4. Mereset Status Validasi (Penting untuk jQuery Validation)

            // Menghapus semua pesan error individual (label.error)
            $form.find('label.error').remove();

            // Menghapus kelas styling error/valid yang ditambahkan oleh plugin (termasuk kelas Tailwind/CSS custom Anda)
            $form.find('.error, .valid, :input')
                .removeClass('border border-red-500 focus:ring-1 focus:ring-red-500 focus:border-red-500')
                .removeClass('border border-green-500 focus:ring-1 focus:ring-green-500 focus:border-green-500');

            // 5. Menghapus Pesan Error Global
            // Menghapus pesan error yang ditampilkan di div khusus (misalnya, #form-errors)
            $('#form-messages').html('');
        }

        btnUmum.addEventListener('click', function() {
            $('#form').validate().destroy();
            showForm()
            type = ""
            registerFormValidation(type);
            $('#jenis_akun').val('umum')
            $('#kembali').text('Kembali');
            $('#register').text('Daftar Akun');
        });
        btnPelajar.addEventListener('click', function() {
            $('#form').validate().destroy();
            showForm('pelajar')
            type = 'pelajar'
            registerFormValidation(type);
            $('#jenis_akun').val('pelajar')
            $('#kembali').text('Kembali');
            $('#register').text('Daftar Akun');
        });
        btnInstitusi.addEventListener('click', function() {
            $('#form').validate().destroy();
            showForm('institusi')
            type = 'institusi'
            registerFormValidation(type);
            $('#jenis_akun').val('institusi');
            $('#kembali').text('Kembali');
            $('#register').text('Daftar Akun');
        });
        btnPublic.addEventListener('click', function() {
            $('#form').validate().destroy();
            showForm('public')
            type = 'public'
            registerFormValidation(type);
            $('#jenis_akun').val('public')
            $('#kembali').text('Back');
            $('#register').text('Create Account');
        });
        btnWriter.addEventListener('click', function() {
            $('#form').validate().destroy();
            showForm('writer')
            type = 'writer'
            registerFormValidation(type);
            $('#jenis_akun').val('writer')
            $('#kembali').text('Back');
            $('#register').text('Create Account');
        });
        btnGraduate.addEventListener('click', function() {
            $('#form').validate().destroy();
            showForm('graduate')
            type = 'graduate'
            registerFormValidation(type);
            $('#jenis_akun').val('graduate')
            $('#kembali').text('Back');
            $('#register').text('Create Account');
        });


        btnKembali.addEventListener('click', function() {

            $('#form').validate().destroy();
            hideForm()
            $('#jenis_akun').val('')
        });

        function registerFormValidation(type) {
            let rules;
            let messages;
            $.validator.addMethod("passwordFormat", function(value, element) {
                    return this.optional(element) ||
                        /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(value);
                },
                "Password must be at least 8 characters long and include a lowercase letter, an uppercase letter, a number, and a special character."
            );
            if (type == "") {
                rules = {
                    nama_lengkap: {
                        required: true,
                    },
                    jenis_kelamin: {
                        required: true,
                    },
                    tempat_lahir: {
                        required: true,
                    },
                    tanggal_lahir: {
                        required: true,
                    },
                    nomor_identitas: {
                        required: true,
                        digits: true
                    },
                    alamat: {
                        required: true,
                    },
                    no_wa: {
                        required: true,
                    },
                    username: {
                        required: true,
                    },
                    email: {
                        required: true,
                    },
                    password: {
                        required: true,
                        passwordFormat: true
                    },
                    konfirmasi_password: {
                        required: true,
                        equalTo: "#form-password"
                    },
                    kebutuhan_akun: {
                        required: true,
                    },
                    judul_kebutuhan: {
                        required: true,
                    },
                }
            } else if (type == "pelajar") {
                rules = {
                    nama_lengkap: {
                        required: true,
                    },
                    jenis_kelamin: {
                        required: true,
                    },
                    tempat_lahir: {
                        required: true,
                    },
                    tanggal_lahir: {
                        required: true,
                    },
                    nomor_identitas: {
                        required: true,
                        digits: true
                    },
                    alamat: {
                        required: true,
                    },
                    no_wa: {
                        required: true,
                    },
                    username: {
                        required: true,
                    },
                    email: {
                        required: true,
                    },
                    password: {
                        required: true,
                        passwordFormat: true
                    },
                    konfirmasi_password: {
                        required: true,
                        equalTo: "#form-password"
                    },
                    kebutuhan_akun: {
                        required: true,
                    },
                    judul_kebutuhan: {
                        required: true,
                    },
                    nama_sekolah: {
                        required: true,
                    },
                }
            } else if (type == "institusi") {
                rules = {
                    nama_lengkap: {
                        required: true,
                    },
                    jenis_kelamin: {
                        required: true,
                    },
                    tempat_lahir: {
                        required: true,
                    },
                    tanggal_lahir: {
                        required: true,
                    },
                    nomor_identitas: {
                        required: true,
                        digits: true
                    },
                    alamat: {
                        required: true,
                    },
                    no_wa: {
                        required: true,
                    },
                    username: {
                        required: true,
                    },
                    email: {
                        required: true,
                    },
                    password: {
                        required: true,
                        passwordFormat: true
                    },
                    konfirmasi_password: {
                        required: true,
                        equalTo: "#form-password"
                    },
                    kebutuhan_akun: {
                        required: true,
                    },
                    judul_kebutuhan: {
                        required: true,
                    },
                    nama_institusi: {
                        required: true,
                    },
                }
            } else if (type == "public" || type == "writer" || type == "graduate") {
                rules = {
                    nama_depan: {
                        required: true,
                    },
                    nama_belakang: {
                        required: true,
                    },
                    card_identity_number: {
                        required: true,
                        digits: true
                    },
                    username: {
                        required: true,
                    },
                    email: {
                        required: true,
                    },
                    password: {
                        required: true,
                        passwordFormat: true
                    },
                    konfirmasi_password: {
                        required: true,
                        equalTo: "#form-password"
                    },
                    kebutuhan_akun_eng: {
                        required: true,
                    },
                    judul_kebutuhan_eng: {
                        required: true,
                    },
                }
            }

            if (type == "") {
                messages = {
                    nama_lengkap: {
                        required: "Nama Lengkap harus diisi",
                    },
                    jenis_kelamin: {
                        required: "Jenis Kel amin harus diisi",
                    },
                    tempat_lahir: {
                        required: "Tempat Lahir harus diisi",
                    },
                    tanggal_lahir: {
                        required: "Tanggal Lahir harus diisi",
                    },
                    nomor_identitas: {
                        required: "Nomor Identitas harus diisi",
                        digits: "Nomor Identitas harus berupa angka"
                    },
                    alamat: {
                        required: "Alamat harus diisi",
                    },
                    no_wa: {
                        required: "No Whatsapp harus diisi",
                    },
                    username: {
                        required: "Username harus diisi",
                    },
                    email: {
                        required: "Email harus diisi",
                    },
                    password: {
                        required: "Password harus diisi",
                        passwordFormat: "Kata sandi harus terdiri dari setidaknya 8 karakter dan menyertakan huruf kecil, huruf besar, angka, dan karakter khusus.",
                    },
                    konfirmasi_password: {
                        required: "Konfirmasi Password harus diisi",
                        equalTo: "Konfirmasi Password harus sama dengan Password",
                    },
                    kebutuhan_akun: {
                        required: "Jenis Keperluan harus diisi",
                    },
                    judul_kebutuhan: {
                        required: "Judul Keperluan harus diisi",
                    },
                }
            } else if (type == "pelajar") {
                messages = {
                    nama_lengkap: {
                        required: "Nama Lengkap harus diisi",
                    },
                    jenis_kelamin: {
                        required: "Jenis Kel amin harus diisi",
                    },
                    tempat_lahir: {
                        required: "Tempat Lahir harus diisi",
                    },
                    tanggal_lahir: {
                        required: "Tanggal Lahir harus diisi",
                    },
                    nomor_identitas: {
                        required: "Nomor Identitas harus diisi",
                        digits: "Nomor Identitas harus berupa angka"
                    },
                    alamat: {
                        required: "Alamat harus diisi",
                    },
                    no_wa: {
                        required: "No Whatsapp harus diisi",
                    },
                    username: {
                        required: "Username harus diisi",
                    },
                    email: {
                        required: "Email harus diisi",
                    },
                    password: {
                        required: "Password harus diisi",
                        passwordFormat: "Kata sandi harus terdiri dari setidaknya 8 karakter dan menyertakan huruf kecil, huruf besar, angka, dan karakter khusus.",
                    },
                    konfirmasi_password: {
                        required: "Konfirmasi Password harus diisi",
                        equalTo: "Konfirmasi Password harus sama dengan Password",
                    },
                    kebutuhan_akun: {
                        required: "Jenis Keperluan harus diisi",
                    },
                    judul_kebutuhan: {
                        required: "Judul Keperluan harus diisi",
                    },
                    nama_sekolah: {
                        required: "Nama Sekolah harus diisi",
                    },
                }
            } else if (type == "institusi") {
                messages = {
                    nama_lengkap: {
                        required: "Nama Lengkap harus diisi",
                    },
                    jenis_kelamin: {
                        required: "Jenis Kel amin harus diisi",
                    },
                    tempat_lahir: {
                        required: "Tempat Lahir harus diisi",
                    },
                    tanggal_lahir: {
                        required: "Tanggal Lahir harus diisi",
                    },
                    nomor_identitas: {
                        required: "Nomor Identitas harus diisi",
                        digits: "Nomor Identitas harus berupa angka"
                    },
                    alamat: {
                        required: "Alamat harus diisi",
                    },
                    no_wa: {
                        required: "No Whatsapp harus diisi",
                    },
                    username: {
                        required: "Username harus diisi",
                    },
                    email: {
                        required: "Email harus diisi",
                    },
                    password: {
                        required: "Password harus diisi",
                        passwordFormat: "Kata sandi harus terdiri dari setidaknya 8 karakter dan menyertakan huruf kecil, huruf besar, angka, dan karakter khusus.",
                    },
                    konfirmasi_password: {
                        required: "Konfirmasi Password harus diisi",
                        equalTo: "Konfirmasi Password harus sama dengan Password",
                    },
                    kebutuhan_akun: {
                        required: "Jenis Ke perluan harus diisi",
                    },
                    judul_kebutuhan: {
                        required: "Judul Keperluan harus diisi",
                    },
                    nama_institusi: {
                        required: "Nama Institusi harus diisi",
                    },

                }
            } else if (type == "public" || type == "writer" || type == "graduate") {
                messages = {
                    nama_depan: {
                        required: "First Name must be filled",
                    },
                    nama_belakang: {
                        required: "Last Name must be filled",
                    },
                    card_identity_number: {
                        required: "Card Identity Number must be filled",
                        digits: "Card Identity Number must be a number"
                    },
                    username: {
                        required: "Username must be filled",
                    },
                    email: {
                        required: "Email must be filled",
                    },
                    password: {
                        required: "Password must be filled",
                        passwordFormat: "Password must be at least 8 characters long and include a lowercase letter, an uppercase letter, a number, and a special character.",
                    },
                    konfirmasi_password: {
                        required: "Konfirmasi Password must be filled",
                        equalTo: "Konfirmasi Password must be the same as Password",
                    },
                    kebutuhan_akun_eng: {
                        required: "Type of Need must be filled",
                    },
                    judul_kebutuhan_eng: {
                        required: "Requirement Title must be filled",
                    },
                }
            }


            let addForm = $('#form');
            addForm.validate({
                rules: rules,
                messages: messages,

                // 1. Tentukan di mana pesan error akan muncul
                errorPlacement: function(error, element) {
                    error.addClass('text-red-500 text-xs mt-1 w-full');

                    if (element.attr("name") == "tempat_lahir") {
                        $('#tempat-lahir-error').find('label').remove();
                        error.appendTo('#tempat-lahir-error');
                    } else if (element.attr("name") == "tanggal_lahir") {
                        $('#tanggal-lahir-error').find('label').remove();
                        error.appendTo('#tanggal-lahir-error');
                    } else if (element.attr("name") == "nama_depan") {
                        $('#nama-depan-error').find('label').remove();
                        error.appendTo('#nama-depan-error');
                    } else if (element.attr("name") == "nama_belakang") {
                        $('#nama-belakang-error').find('label').remove();
                        error.appendTo('#nama-belakang-error');
                    } else if (element.closest('.w-full.sm\\:w-2\\/3').length) {
                        error.insertAfter(element.closest('.w-full.sm\\:w-2\\/3').children().last());
                    } else {
                        error.insertAfter(element);
                    }
                },


                // 2. Kosongkan invalidHandler agar tidak menampilkan alert di atas
                invalidHandler: function(event, validator) {
                    // Kita hapus logika $('#form-messages').html(...)
                    // agar tidak ada pesan menumpuk di atas.

                    // Opsional: Tetap scroll ke field pertama yang error
                    if (validator.errorList.length) {
                        $('html, body').animate({
                            scrollTop: $(validator.errorList[0].element).offset().top - 150
                        }, 500);
                    }
                },

                // 3. Styling saat field Error
                highlight: function(element, errorClass, validClass) {
                    $(element)
                        .removeClass('border-gray-300 border-green-500 focus:ring-black focus:ring-green-500')
                        .addClass('border-red-500 focus:ring-red-500 focus:border-red-500');
                },

                // 4. Styling saat field Valid
                unhighlight: function(element, errorClass, validClass) {
                    $(element)
                        .removeClass('border-red-500 focus:ring-red-500 focus:border-red-500')
                        .addClass('border-green-500 focus:ring-green-500 focus:border-green-500');
                }
            });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', updateHeightContent);
        window.addEventListener('resize', updateHeightContent);
        window.addEventListener('orientationchange', updateHeightContent);
        window.addEventListener('load', updateHeightContent);

        function updateHeightContent() {
            var header = document.querySelector('.header');
            var registerContent = document.querySelector('#register-content');

            // Keluar jika elemen tidak ditemukan
            if (!registerContent) return;

            var viewportHeight = window.innerHeight;
            var screenWidth = window.innerWidth;
            var headerHeight = header.offsetHeight;
            var desktopBreakpoint = 992;

            var heightContent = viewportHeight - headerHeight;

            const dynamicHeightClass = "h-[" + heightContent + "px]";

            if (screenWidth >= desktopBreakpoint) {

                // Hapus kelas dinamis yang mungkin sudah ada (dengan nilai piksel berbeda)
                registerContent.classList.forEach(className => {
                    if (className.startsWith('h-[')) {
                        registerContent.classList.remove(className);
                    }
                });

                registerContent.classList.remove('h-auto');

                // Terapkan kelas dinamis yang baru dihitung
                registerContent.classList.add(dynamicHeightClass);

            } else {
                // Logika untuk mobile (di bawah breakpoint desktop)

                // Hapus semua kelas tinggi dinamis
                registerContent.classList.forEach(className => {
                    if (className.startsWith('h-[')) {
                        registerContent.classList.remove(className);
                    }
                });

                // Set ke tinggi otomatis untuk mobile/kecil
                registerContent.classList.add('h-auto');
            }
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const maleInput = document.getElementById('form-male');
            const femaleInput = document.getElementById('form-female');
            const maleLabel = document.getElementById('label-male');
            const femaleLabel = document.getElementById('label-female');

            const activeClasses = ['bg-black', 'text-white'];
            const inactiveClasses = ['bg-gray-100', 'text-gray-800'];

            // Fungsi untuk mengelola tampilan
            function updateGenderToggle() {
                if (maleInput.checked) {
                    maleLabel.classList.add(...activeClasses);
                    maleLabel.classList.remove(...inactiveClasses);

                    femaleLabel.classList.remove(...activeClasses);
                    femaleLabel.classList.add(...inactiveClasses);

                    maleInput.setAttribute('checked', 'true');
                    femaleInput.removeAttribute('checked');

                } else if (femaleInput.checked) {
                    femaleLabel.classList.add(...activeClasses);
                    femaleLabel.classList.remove(...inactiveClasses);

                    maleLabel.classList.remove(...activeClasses);
                    maleLabel.classList.add(...inactiveClasses);

                    femaleInput.setAttribute('checked', 'true');
                    maleInput.removeAttribute('checked');
                }
            }

            // 1. Inisialisasi default saat load (Laki-laki)
            // Karena Laki-laki sudah diberi kelas 'bg-black' di HTML, kita hanya perlu menginisialisasi
            // style Perempuan.

            // 2. Tambahkan event listener untuk fungsionalitas gonta-ganti
            maleInput.addEventListener('change', updateGenderToggle);
            femaleInput.addEventListener('change', updateGenderToggle);

            // Memastikan update terjadi jika diklik label
            maleLabel.addEventListener('click', updateGenderToggle);
            femaleLabel.addEventListener('click', updateGenderToggle);
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('fe.home-without-footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/auth/register.blade.php ENDPATH**/ ?>