@extends('fe.home-without-footer')
@section('custom-css')
    {!! RecaptchaV3::initJs() !!}
@endsection
@section('content')
    <main id="register-content" class="flex relative">    
        <div class="login-wrapper w-full lg:flex">        
            <div class="login-image absolute inset-0 lg:relative lg:w-[45%] overflow-hidden">
                <img class="object-cover w-full h-full" 
                    src="{{ asset('assets-fe') }}/images-new/anri/img_register.png" 
                    alt="login-image" loading="lazy">
            </div>

            <div class="form-container absolute inset-0 lg:relative lg:w-[55%] flex items-start z-10 p-6 sm:bg-white lg:bg-gray-50 pt-56 lg:pt-6 overflow-y-auto">
                <div class="w-full max-w-lg px-3 space-y-4"> 
                    <p class="text-lg font-medium text-black">Pendaftaran Akun Pengguna</p>  
                    <p class="text-black text-sm">Pilih jenis akun Anda</p>  
                    <button id="umum" type="button" class="w-full text-sm text-black bg-white border !border-black ring-black text-center flex justify-between items-center px-3 py-2 rounded-lg hover:!bg-gray-500 hover:text-white hover:!border-gray-500">
                        Umum
                        <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                        </svg>
                    </button>
                    <button id="pelajar" type="button" class="w-full text-sm text-black bg-white border !border-black ring-black text-center flex justify-between items-center px-3 py-2 rounded-lg hover:!bg-gray-500 hover:text-white hover:!border-gray-500">
                        Pelajar atau Mahasiswa
                        <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                        </svg>
                    </button>
                    <button id="institusi" type="button" class="w-full text-sm text-black bg-white border !border-black ring-black text-center flex justify-between items-center px-3 py-2 rounded-lg hover:!bg-gray-500 hover:text-white hover:!border-gray-500">
                        Instansi Pemerintah atau Swasta
                        <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                        </svg>
                    </button>
                    <p class="text-black text-sm">Are you a foreigner? Choose the type of account to use</p>
                    <button id="public" type="button" class="w-full text-sm text-black bg-white border !border-black ring-black text-center flex justify-between items-center px-3 py-2 rounded-lg hover:!bg-gray-500 hover:text-white hover:!border-gray-500">
                        Public
                        <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                        </svg>
                    </button>
                    <button id="writer" type="button" class="w-full text-sm text-black bg-white border !border-black ring-black text-center flex justify-between items-center px-3 py-2 rounded-lg hover:!bg-gray-500 hover:text-white hover:!border-gray-500">
                        Writer or Author
                        <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                        </svg>
                    </button>
                    <button id="graduate" type="button" class="w-full text-sm text-black bg-white border !border-black ring-black text-center flex justify-between items-center px-3 py-2 rounded-lg hover:!bg-gray-500 hover:text-white hover:!border-gray-500">
                        Graduate, Master, Doctor, and Professor
                        <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                        </svg>
                    </button>
                </div>
            </div>
            
        </div>
    </main>
@endsection

@section('custom-js')
    <script src="{{ asset('assets') }}/app-assets/vendors/js/vendors.min.js"></script>

    <script src="{{ asset('assets') }}/app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>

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
            form.classList.remove('visually-hidden');
            accountTypeSection.classList.add('visually-hidden');

            if (type === 'pelajar') {
                document.getElementById('student-input').classList.remove('visually-hidden');
            } else if (type === 'institusi') {
                document.getElementById('institution-input').classList.remove('visually-hidden');
            } else if (type === 'public' || type === 'writer' || type === 'graduate') {
                document.getElementById('public-input').classList.remove('visually-hidden');
                document.getElementById('umum-input').classList.add('visually-hidden');
                document.getElementById('need-input').classList.remove('visually-hidden');
                document.getElementById('keperluan').classList.add('visually-hidden');
            }
        }

        function resetForm() {
            if (type === 'pelajar') {
                document.getElementById('student-input').classList.add('visually-hidden');
            } else if (type === 'institusi') {
                document.getElementById('institution-input').classList.add('visually-hidden');
            } else if (type === 'public' || type === 'writer' || type === 'graduate') {
                document.getElementById('public-input').classList.add('visually-hidden');
                document.getElementById('umum-input').classList.remove('visually-hidden');
                document.getElementById('need-input').classList.add('visually-hidden');
                document.getElementById('keperluan').classList.remove('visually-hidden');
            }

            $('#form-errors').html('');
        }

        function hideForm() {
            form.classList.add('visually-hidden');
            accountTypeSection.classList.remove('visually-hidden');
            resetForm()
        }

        btnUmum.addEventListener('click', function() {
            $('#form').validate().destroy();
            showForm()
            type = ""
            registerFormValidation()
            $('#jenis_akun').val('umum')

        });
        btnPelajar.addEventListener('click', function() {
            $('#form').validate().destroy();
            showForm('pelajar')
            type = 'pelajar'
            registerFormValidation()
            $('#jenis_akun').val('pelajar')
        });
        btnInstitusi.addEventListener('click', function() {
            $('#form').validate().destroy();
            showForm('institusi')
            type = 'institusi'
            registerFormValidation()
            $('#jenis_akun').val('institusi')
        });
        btnPublic.addEventListener('click', function() {
            $('#form').validate().destroy();
            showForm('public')
            type = 'public'
            registerFormValidation()
            $('#jenis_akun').val('public')
        });
        btnWriter.addEventListener('click', function() {
            $('#form').validate().destroy();
            showForm('writer')
            type = 'writer'
            registerFormValidation()
            $('#jenis_akun').val('writer')
        });
        btnGraduate.addEventListener('click', function() {
            $('#form').validate().destroy();
            showForm('graduate')
            type = 'graduate'
            registerFormValidation()
            $('#jenis_akun').val('graduate')
        });


        // btnKembali.addEventListener('click', function() {

        //     $('#form').validate().destroy();
        //     hideForm()
        //     $('#jenis_akun').val('')
        // });

        // function registerFormValidation() {
        //     let rules;
        //     let messages;
        //     $.validator.addMethod("passwordFormat", function(value, element) {
        //             return this.optional(element) ||
        //                 /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(value);
        //         },
        //         "Password must be at least 8 characters long and include a lowercase letter, an uppercase letter, a number, and a special character."
        //     );
        //     if (type == "") {
        //         rules = {
        //             nama_lengkap: {
        //                 required: true,
        //             },
        //             jenis_kelamin: {
        //                 required: true,
        //             },
        //             tempat_lahir: {
        //                 required: true,
        //             },
        //             tanggal_lahir: {
        //                 required: true,
        //             },
        //             nomor_identitas: {
        //                 required: true,
        //                 digits: true
        //             },
        //             alamat: {
        //                 required: true,
        //             },
        //             no_wa: {
        //                 required: true,
        //             },
        //             username: {
        //                 required: true,
        //             },
        //             email: {
        //                 required: true,
        //             },
        //             password: {
        //                 required: true,
        //                 passwordFormat: true
        //             },
        //             konfirmasi_password: {
        //                 required: true,
        //                 equalTo: "#form-password"
        //             },
        //             kebutuhan_akun: {
        //                 required: true,
        //             },
        //             judul_kebutuhan: {
        //                 required: true,
        //             },
        //         }
        //     } else if (type == "pelajar") {
        //         rules = {
        //             nama_lengkap: {
        //                 required: true,
        //             },
        //             jenis_kelamin: {
        //                 required: true,
        //             },
        //             tempat_lahir: {
        //                 required: true,
        //             },
        //             tanggal_lahir: {
        //                 required: true,
        //             },
        //             nomor_identitas: {
        //                 required: true,
        //                 digits: true
        //             },
        //             alamat: {
        //                 required: true,
        //             },
        //             no_wa: {
        //                 required: true,
        //             },
        //             username: {
        //                 required: true,
        //             },
        //             email: {
        //                 required: true,
        //             },
        //             password: {
        //                 required: true,
        //                 passwordFormat: true
        //             },
        //             konfirmasi_password: {
        //                 required: true,
        //                 equalTo: "#form-password"
        //             },
        //             kebutuhan_akun: {
        //                 required: true,
        //             },
        //             judul_kebutuhan: {
        //                 required: true,
        //             },
        //             nama_sekolah: {
        //                 required: true,
        //             },
        //         }
        //     } else if (type == "institusi") {
        //         rules = {
        //             nama_lengkap: {
        //                 required: true,
        //             },
        //             jenis_kelamin: {
        //                 required: true,
        //             },
        //             tempat_lahir: {
        //                 required: true,
        //             },
        //             tanggal_lahir: {
        //                 required: true,
        //             },
        //             nomor_identitas: {
        //                 required: true,
        //                 digits: true
        //             },
        //             alamat: {
        //                 required: true,
        //             },
        //             no_wa: {
        //                 required: true,
        //             },
        //             username: {
        //                 required: true,
        //             },
        //             email: {
        //                 required: true,
        //             },
        //             password: {
        //                 required: true,
        //                 passwordFormat: true
        //             },
        //             konfirmasi_password: {
        //                 required: true,
        //                 equalTo: "#form-password"
        //             },
        //             kebutuhan_akun: {
        //                 required: true,
        //             },
        //             judul_kebutuhan: {
        //                 required: true,
        //             },
        //             nama_institusi: {
        //                 required: true,
        //             },
        //         }
        //     } else if (type == "public" || type == "writer" || type == "graduate") {
        //         rules = {
        //             nama_depan: {
        //                 required: true,
        //             },
        //             nama_belakang: {
        //                 required: true,
        //             },
        //             card_identity_number: {
        //                 required: true,
        //                 digits: true
        //             },
        //             username: {
        //                 required: true,
        //             },
        //             email: {
        //                 required: true,
        //             },
        //             password: {
        //                 required: true,
        //                 passwordFormat: true
        //             },
        //             konfirmasi_password: {
        //                 required: true,
        //                 equalTo: "#form-password"
        //             },
        //             kebutuhan_akun_eng: {
        //                 required: true,
        //             },
        //             judul_kebutuhan_eng: {
        //                 required: true,
        //             },
        //         }
        //     }

        //     if (type == "") {
        //         messages = {
        //             nama_lengkap: {
        //                 required: "Nama Lengkap harus diisi",
        //             },
        //             jenis_kelamin: {
        //                 required: "Jenis Kel amin harus diisi",
        //             },
        //             tempat_lahir: {
        //                 required: "Tempat Lahir harus diisi",
        //             },
        //             tanggal_lahir: {
        //                 required: "Tanggal Lahir harus diisi",
        //             },
        //             nomor_identitas: {
        //                 required: "Nomor Identitas harus diisi",
        //                 digits: "Nomor Identitas harus berupa angka"
        //             },
        //             alamat: {
        //                 required: "Alamat harus diisi",
        //             },
        //             no_wa: {
        //                 required: "No Whatsapp harus diisi",
        //             },
        //             username: {
        //                 required: "Username harus diisi",
        //             },
        //             email: {
        //                 required: "Email harus diisi",
        //             },
        //             password: {
        //                 required: "Password harus diisi",
        //                 passwordFormat: "Password must be at least 8 characters long and include a lowercase letter, an uppercase letter, a number, and a special character.",
        //             },
        //             konfirmasi_password: {
        //                 required: "Konfirmasi Password harus diisi",
        //                 equalTo: "Konfirmasi Password harus sama dengan Password",
        //             },
        //             kebutuhan_akun: {
        //                 required: "Jenis Keperluan harus diisi",
        //             },
        //             judul_kebutuhan: {
        //                 required: "Judul Keperluan harus diisi",
        //             },
        //         }
        //     } else if (type == "pelajar") {
        //         messages = {
        //             nama_lengkap: {
        //                 required: "Nama Lengkap harus diisi",
        //             },
        //             jenis_kelamin: {
        //                 required: "Jenis Kel amin harus diisi",
        //             },
        //             tempat_lahir: {
        //                 required: "Tempat Lahir harus diisi",
        //             },
        //             tanggal_lahir: {
        //                 required: "Tanggal Lahir harus diisi",
        //             },
        //             nomor_identitas: {
        //                 required: "Nomor Identitas harus diisi",
        //                 digits: "Nomor Identitas harus berupa angka"
        //             },
        //             alamat: {
        //                 required: "Alamat harus diisi",
        //             },
        //             no_wa: {
        //                 required: "No Whatsapp harus diisi",
        //             },
        //             username: {
        //                 required: "Username harus diisi",
        //             },
        //             email: {
        //                 required: "Email harus diisi",
        //             },
        //             password: {
        //                 required: "Password harus diisi",
        //                 passwordFormat: "Password must be at least 8 characters long and include a lowercase letter, an uppercase letter, a number, and a special character.",
        //             },
        //             konfirmasi_password: {
        //                 required: "Konfirmasi Password harus diisi",
        //                 equalTo: "Konfirmasi Password harus sama dengan Password",
        //             },
        //             kebutuhan_akun: {
        //                 required: "Jenis Keperluan harus diisi",
        //             },
        //             judul_kebutuhan: {
        //                 required: "Judul Keperluan harus diisi",
        //             },
        //             nama_sekolah: {
        //                 required: "Nama Sekolah harus diisi",
        //             },
        //         }
        //     } else if (type == "institusi") {
        //         messages = {
        //             nama_lengkap: {
        //                 required: "Nama Lengkap harus diisi",
        //             },
        //             jenis_kelamin: {
        //                 required: "Jenis Kel amin harus diisi",
        //             },
        //             tempat_lahir: {
        //                 required: "Tempat Lahir harus diisi",
        //             },
        //             tanggal_lahir: {
        //                 required: "Tanggal Lahir harus diisi",
        //             },
        //             nomor_identitas: {
        //                 required: "Nomor Identitas harus diisi",
        //                 digits: "Nomor Identitas harus berupa angka"
        //             },
        //             alamat: {
        //                 required: "Alamat harus diisi",
        //             },
        //             no_wa: {
        //                 required: "No Whatsapp harus diisi",
        //             },
        //             username: {
        //                 required: "Username harus diisi",
        //             },
        //             email: {
        //                 required: "Email harus diisi",
        //             },
        //             password: {
        //                 required: "Password harus diisi",
        //                 passwordFormat: "Password must be at least 8 characters long and include a lowercase letter, an uppercase letter, a number, and a special character.",
        //             },
        //             konfirmasi_password: {
        //                 required: "Konfirmasi Password harus diisi",
        //                 equalTo: "Konfirmasi Password harus sama dengan Password",
        //             },
        //             kebutuhan_akun: {
        //                 required: "Jenis Ke perluan harus diisi",
        //             },
        //             judul_kebutuhan: {
        //                 required: "Judul Keperluan harus diisi",
        //             },
        //             nama_institusi: {
        //                 required: "Nama Institusi harus diisi",
        //             },

        //         }
        //     } else if (type == "public" || type == "writer" || type == "graduate") {
        //         messages = {
        //             nama_depan: {
        //                 required: "First Name must be filled",
        //             },
        //             nama_belakang: {
        //                 required: "Last Name must be filled",
        //             },
        //             card_identity_number: {
        //                 required: "Card Identity Number must be filled",
        //                 digits: "Card Identity Number must be a number"
        //             },
        //             username: {
        //                 required: "Username must be filled",
        //             },
        //             email: {
        //                 required: "Email must be filled",
        //             },
        //             password: {
        //                 required: "Password must be filled",
        //                 passwordFormat: "Password must be at least 8 characters long and include a lowercase letter, an uppercase letter, a number, and a special character.",
        //             },
        //             konfirmasi_password: {
        //                 required: "Konfirmasi Password must be filled",
        //                 equalTo: "Konfirmasi Password must be the same as Password",
        //             },
        //             kebutuhan_akun_eng: {
        //                 required: "Type of Need must be filled",
        //             },
        //             judul_kebutuhan_eng: {
        //                 required: "Requirement Title must be filled",
        //             },
        //         }
        //     }


        //     let addForm = $('#form');
        //     addForm.validate({
        //         rules: rules,
        //         messages: messages,
        //         errorPlacement: function(error, element) {
        //             // Do not display individual error messages
        //         },
        //         invalidHandler: function(event, validator) {
        //             let errors = validator.numberOfInvalids();
        //             if (errors) {
        //                 console.log(validator.errorList);
        //                 let firstError = validator.errorList[0].message;
        //                 let message = '<div class="alert alert-danger">' + firstError + '</div>';
        //                 $('#form-errors').html(message);
        //             }

        //             // scroll to top to show form errors
        //             $('html, body').animate({
        //                 scrollTop: $('#form-errors').offset().top - 100
        //             }, 500);
        //         },
        //         highlight: function(element, errorClass, validClass) {
        //             $(element).addClass('is-invalid').removeClass('is-valid');
        //         },
        //         unhighlight: function(element, errorClass, validClass) {
        //             $(element).removeClass('is-invalid').addClass('is-valid');
        //         }
        //     });
        // }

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

            const dynamicHeightClass = "h-["+heightContent+"px]"; 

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

    
@endsection
