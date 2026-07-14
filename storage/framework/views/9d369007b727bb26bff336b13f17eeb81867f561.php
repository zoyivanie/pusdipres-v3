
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
        #full-container {
            height: 200px;
            margin-bottom: 100px;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <section class="page-title page-title-mini">
        <div class="container">
            <div class="page-title-row">

                <div class="page-title-content">
                    <h1>Akun Saya</h1>
                    
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="#">Akun Saya</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo e(Auth::user()->name); ?></li>
                    </ol>
                </nav>

            </div>
        </div>
    </section><!-- .page-title end -->
    <section id="content">
        <div class="content-wrap">
            <div class="container">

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
                        <div
                            class="alert-body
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


                <div id="side-navigation" class="row">

                    <div class="col-md-6 col-lg-4">
                        <div class="nav flex-column align-items-start text-start list-group" id="v-pills-tab" role="tablist"
                            aria-orientation="vertical"
                            style="--bs-list-group-active-bg: var(--cnvs-themecolor); --bs-list-group-active-border-color: var(--cnvs-themecolor);">
                            <button class="list-group-item w-100 d-flex active" id="v-pills-home-tab" data-bs-toggle="pill"
                                data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home"
                                aria-selected="true"><i class="me-2 bi-person"></i>Profil<i
                                    class="bi bi-chevron-right ms-auto"></i></button>
                            <button class="list-group-item w-100 d-flex nav-link" id="v-pills-profile-tab"
                                data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab"
                                aria-controls="v-pills-profile" aria-selected="false"><i
                                    class="me-2 bi-pencil-square"></i>Kontribusi Masyarakat<i
                                    class="bi bi-chevron-right ms-auto"></i></button>
                            <button class="list-group-item w-100 d-flex nav-link" id="v-pills-disabled-tab"
                                data-bs-toggle="pill" data-bs-target="#v-pills-disabled" type="button" role="tab"
                                aria-controls="v-pills-disabled" aria-selected="false"><i
                                    class="me-2 bi-clock-history"></i>Riwayat Kontribusi<i
                                    class="bi bi-chevron-right ms-auto"></i></button>
                            <button class="list-group-item w-100 d-flex nav-link" id="v-pills-one-tab" data-bs-toggle="pill"
                                data-bs-target="#v-pills-one" type="button" role="tab" aria-controls="v-pills-one"
                                aria-selected="false"><i class="me-2 bi-calendar"></i>Riwayat Kunjungan<i
                                    class="bi bi-chevron-right ms-auto"></i></button>
                            <button class="list-group-item w-100 d-flex nav-link" id="v-pills-layanan-tab" data-bs-toggle="pill"
                                data-bs-target="#v-pills-layanan" type="button" role="tab" aria-controls="v-pills-layanan"
                                aria-selected="false"><i class="me-2 bi-clipboard-fill"></i>Sayarat & Ketentuan Layanan<i
                                    class="bi bi-chevron-right ms-auto"></i></button>

                        </div>
                    </div>
                    <div class="col-md-6 col-lg-8">
                        <div class="tab-content" id="v-pills-tabContent">
                            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                                aria-labelledby="v-pills-home-tab" tabindex="0">

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">

                                                    <div class="col-md-9">

                                                        <h4><?php echo e(Auth::user()->name); ?></h4>
                                                        <?php if(Auth::user()->jenis_akun == 'umum' ||
                                                                Auth::user()->jenis_akun == 'pelajar' ||
                                                                Auth::user()->jenis_akun == 'institusi'): ?>
                                                            <small>Email</small>
                                                            <p><?php echo e(Auth::user()->email); ?></p>

                                                            <small>Username</small>
                                                            <p><?php echo e(Auth::user()->username); ?></p>

                                                            <small>No. Identitas</small>
                                                            <p><?php echo e(Auth::user()->nomor_identitas); ?></p>

                                                            <small>No. Telepon / Wa</small>
                                                            <p><?php echo e(Auth::user()->no_wa); ?></p>

                                                            <small>Alamat</small>
                                                            <p><?php echo e(Auth::user()->alamat); ?></p>

                                                            <small>Tempat, Tanggal Lahir</small>
                                                            <p><?php echo e(Auth::user()->tempat_lahir); ?>,
                                                                <?php echo e(dateIndo(Auth::user()->tanggal_lahir)); ?></p>

                                                            <small>Jenis Kelamin</small>
                                                            <p><?php echo e(Auth::user()->jenis_kelamin == 'P' ? 'Perempuan' : 'Laki-laki'); ?>

                                                            </p>

                                                            <?php if(Auth::user()->jenis_akun == 'pelajar'): ?>
                                                                <small>Nama Sekolah</small>
                                                                <p><?php echo e(Auth::user()->nama_sekolah); ?></p>
                                                            <?php endif; ?>

                                                            <?php if(Auth::user()->jenis_akun == 'institusi'): ?>
                                                                <small>Nama Institusi</small>
                                                                <p><?php echo e(Auth::user()->nama_institusi); ?></p>
                                                            <?php endif; ?>

                                                            <small>Jenis Akun</small>
                                                            <p><?php echo e(ucfirst(Auth::user()->jenis_akun)); ?></p>

                                                            <small>Status Akun</small>
                                                            <p>
                                                                <?php if(Auth::user()->is_active == 1): ?>
                                                                    <span class="badge bg-success">Aktif</span>
                                                                <?php else: ?>
                                                                    <span class="badge bg-danger">Menunggu
                                                                        Konfirmasi</span>
                                                                <?php endif; ?>
                                                            </p>
                                                        <?php endif; ?>

                                                        <?php if(Auth::user()->jenis_akun == 'public' ||
                                                                Auth::user()->jenis_akun == 'writer' ||
                                                                Auth::user()->jenis_akun == 'graduate'): ?>
                                                            <small>Email</small>
                                                            <p><?php echo e(Auth::user()->email); ?></p>

                                                            <small>Username</small>
                                                            <p><?php echo e(Auth::user()->username); ?></p>

                                                            <small>Card Identity Number</small>
                                                            <p><?php echo e(Auth::user()->card_identity_number); ?></p>

                                                            <small>Account Status</small>
                                                            <p>
                                                                <?php if(Auth::user()->is_active == 1): ?>
                                                                    <span class="badge bg-success">Active</span>
                                                                <?php else: ?>
                                                                    <span class="badge bg-danger">Waiting for
                                                                        Confirmation</span>
                                                                <?php endif; ?>
                                                            </p>
                                                        <?php endif; ?>


                                                        <a href="" class="btn btn-primary"> <i
                                                                class="bi bi-pencil-square"></i> Edit Profil</a>

                                                        <a href="<?php echo e(route('logout')); ?>" class="btn btn-danger"> <i
                                                                class="bi bi-box-arrow-right"></i> Logout</a>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="v-pills-profile" role="tabpanel"
                                aria-labelledby="v-pills-profile-tab" tabindex="0">
                                <h3>Kontribusi Masyarakat</h3>

                                <div class="row">
                                    <div class="col-md-12">

                                        <div class="card">
                                            <div class="card-body">
                                                <div id="form-errors"></div>

                                                <?php if(Auth::user()->is_active == 0): ?>
                                                    <div class="alert alert-warning">
                                                        <i class="bi-info-circle"></i><strong>Perhatian!</strong>Fitur ini
                                                        hanya
                                                        bisa diakses jika akun anda sudah di verifikasi oleh admin.
                                                    </div>
                                                <?php else: ?>
                                                    <form class="validate-form mt-2 form-horizontal" method="post"
                                                        id="formadd"
                                                        action="<?php echo e(route('kontribusi-masyarakat.store')); ?>"
                                                        enctype="multipart/form-data">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo view('honeypot::honeypotFormFields'); ?>
                                                        <div class="row">

                                                            <div class="col-12 col-sm-6 mb-1">
                                                                <label class="form-label">Judul Artikel <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" name="judul"
                                                                    placeholder="Judul" value="">
                                                            </div>
                                                            <div class="col-12 col-sm-6 mb-1">
                                                                <label class="form-label">Thumbnail <span class="text-danger">*</span></label>
                                                                <input type="file" class="form-control"
                                                                    name="thumbnail" placeholder="Thumbnail"
                                                                    accept="image/jpeg,image/png" value="">
                                                                <br>
                                                                <small>

                                                                    Ukuran file maksimal 20MB <br>
                                                                    Format file harus berupa gambar dengan format jpg atau
                                                                    png
                                                                </small>
                                                            </div>
                                                            <input type="hidden" name="content" id="contentdesc">



                                                            <div class="col-12 col-sm-12 mb-1">
                                                                <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                                                                <div class="row">
                                                                    <div class="col-sm-12">
                                                                        <div id="full-wrapper">
                                                                            <div id="full-container">
                                                                                <div class="editor">

                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-12 col-sm-6 mb-1">
                                                                <label class="form-label">Dokumen (Opsional) </label>
                                                                <input type="file" class="form-control" name="dokumen"
                                                                    accept="application/pdf" value="">
                                                                <br>
                                                                <small>

                                                                    Ukuran file maksimal 2MB <br>
                                                                    Format file harus berupa pdf
                                                                </small>
                                                            </div>


                                                            <div class="col-12 d-flex justify-content-end">

                                                                <button type="submit"
                                                                    class="btn btn-primary mt-1 waves-effect waves-float waves-light">Ajukan
                                                                    Artikel
                                                                </button>

                                                            </div>
                                                        </div>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="v-pills-disabled" role="tabpanel"
                                aria-labelledby="v-pills-disabled-tab" tabindex="0">

                                <h3>Riwayat Kontribusi</h3>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <?php if(Auth::user()->is_active == 0): ?>
                                                    <div class="alert alert-warning">
                                                        <i class="bi-info-circle"></i><strong>Perhatian!</strong>Fitur ini
                                                        hanya
                                                        bisa diakses jika akun anda sudah di verifikasi oleh admin.
                                                    </div>
                                                <?php else: ?>
                                                    <table class="datatables-ajax table table-responsive"
                                                        id="datatable-sub-block" style="width: 100%">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 5%">No</th>
                                                                <th style="width: 15%">Judul Artikel</th>
                                                                <th style="width: 15%">Tanggal Diajukan</th>
                                                                <th style="width: 15%">Di Verifikasi Oleh</th>
                                                                <th style="width: 10%">Status</th>
                                                                <th style="width: 10%">Thumbnail</th>
                                                                <th style="width: 15%">Aksi</th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="v-pills-one" role="tabpanel"
                                aria-labelledby="v-pills-one-tab" tabindex="0">

                                <h3>Riwayat Kunjungan</h3>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table " id="datatable-kunjungan" style="width: 100%">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 5%">No</th>
                                                                <th style="width: 10%">Nama Institusi</th>
                                                                <th style="width: 10%">Tanggal Kunjungan</th>
                                                                <th style="width: 10%">Jumlah Pengunjung</th>
                                                                <th style="width: 20%">Tujuan Kunjungan</th>
                                                                <th style="width: 10%">Status</th>
                                                                <th style="width: 15%">Aksi</th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="v-pills-layanan" role="tabpanel"
                                aria-labelledby="v-pills-one-tab" tabindex="0">

                                <h3>Syarat & Ketentuan Layanan</h3>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <ol style="list-style-type: lower-alpha;">
                                                    <li dir="ltr">
                                                    <p dir="ltr">Layanan dan akses menuju situs web Kontribusi Masyarakat Presidenpedia tersedia untuk umum. Kontribusi Masyarakat Presidenpedia berhak mengubah atau menarik layanan dan akses tersebut dengan atau tanpa pemberitahuan terlebih dahulu. Kontribusi Masyarakat Presidenpedia juga tidak bertanggung jawab untuk dan atas alasan apapun jika pada suatu saat dan dalam jangka waktu tertentu, Pengguna tidak dapat mengakses situs web Kontribusi Masyarakat Presidenpedia dari lokasi tertentu. Dari waktu ke waktu, Kontribusi Masyarakat Presidenpedia dapat membatasi Pengguna terdaftar untuk mengakses layanan di situs Kontribusi Masyarakat Presidenpedia.</p>
                                                    <p dir="ltr">Berikut ketentuan penggunaan fitur dan layanan Kontribusi Masyarakat Presidenpedia:</p>
                                                    <ol>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Fitur dan Layanan Kontribusi Masyarakat Presidenpedia hanya bisa digunakan oleh Pengguna. Setelah mendaftar, setiap Pengguna terikat oleh seluruh ketentuan yang tercantum dalam Syarat dan Ketentuan Kontribusi Masyarakat Presidenpedia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Setiap pihak, baik personal maupun kelompok, bisa mendaftar dan mendapatkan akun Kontribusi Masyarakat Presidenpedia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Dalam pembuatan atau pemilihan Nama Akun, Pengguna dibolehkan memilih nama yang merepresentasikan diri.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Kontribusi Masyarakat Presidenpedia berhak mengganti dan/atau memblokir akun yang menggunakan Nama Akun yang tidak sesuai dengan Syarat dan Ketentuan Kontribusi Masyarakat Presidenpedia dan peraturan perundang-undangan yang berlaku.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Dalam membuat dan memilih nama akun, Pengguna mengizinkan Administrator Presidenpedia untuk:</p>
                                                    </li>
                                                    <ol>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Mengganti dan/atau memblokir Akun yang menggunakan Nama Akun yang tidak sesuai dengan Syarat dan Ketentuan Kontribusi Masyarakat Presidenpedia dan peraturan perundang-undangan yang berlaku.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Mengganti dan/atau mengalihkan kepemilikan Nama Akun kepada instansi atau lembaga atau individu yang memiliki hak atas nama tersebut.</p>
                                                    </li>
                                                    </ol>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Saat mendaftar, Pengguna dihimbau memasukkan identitas dan data diri dengan mengacu pada ketentuan laman registrasi.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Setelah memiliki akun di Presidenpedia, Pengguna dapat:</p>
                                                    </li>
                                                    <ol>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Menempatkan dan/atau menayangkan Konten yang tidak melanggar Ketentuan Konten.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Memberi komentar, peringkat, dan berbagi Konten ke berbagai situs Media Sosial (Social Media).</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Mengelola Konten yang telah dimasukkan dan ditayangkan melalui fitur pengelolaan yang tersedia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Pengguna wajib menjaga password, alamat email, dan data pribadi lainnya yang ditempatkan di Kontribusi Masyarakat Presidenpedia dengan tidak memberitahukannya ke pihak lain yang tidak berhak.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Pengguna wajib mematuhi Ketentuan Penggunaan saat menggunakan fasilitas yang disediakan di situs Kontribusi Masyarakat Presidenpedia dan wajib mematuhi Ketentuan Konten saat mengunggah konten ke situs web Kontribusi Masyarakat Presidenpedia dan/atau mengadakan komunikasi dengan pengguna lain di situs web Kontribusi Masyarakat Presidenpedia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Syarat dan ketentuan penggunaan situs web ini dan hubungan Pengguna dengan Presidenpedia diatur menurut hukum yang berlaku di Indonesia, dan Pengguna sepakat untuk terikat pada yurisdiksi pengadilan di Indonesia.</p>
                                                    </li>
                                                    </ol>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Sebelum mengunggah dan/atau menayangkan Konten, Pengguna wajib memastikan bahwa Konten tersebut tidak melanggar salah satu ketentuan yang tertulis pada Syarat dan Ketentuan.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Saat menayangkan Konten di Kontribusi Masyarakat Presidenpedia, Pengguna dilarang:</p>
                                                    </li>
                                                    <ol>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Membuat Judul dengan HURUF KAPITAL.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Menayangkan lebih dari satu Konten dalam kurun waktu yang bersamaan atau berdekatan. Jarak waktu tayang yang diperbolehkan antar-Konten adalah minimal satu jam.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Menjiplak atau menyalin-tempel (copy-paste) sebagian atau seluruh Konten milik orang atau pihak lain tanpa maksud menciptakan Konten baru yang dapat dianggap sebagai Konten karyanya sendiri. Menyertakan kutipan dari sumber lain diperbolehkan, sepanjang tidak lebih dari 25 persen dari total keseluruhan Konten.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Melakukan aksi plagiarisme dalam bentuk dan untuk alasan apapun, termasuk menggunakan dan/atau mengutip sebagian atau seluruh karya dalam bentuk teks, foto dan video milik orang lain serta hal-hal lain yang serupa, seolah-olah itu miliknya, tanpa dengan jelas dan tegas menyebutkan sumber data dan informasinya secara tepat dan memadai.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Menayangkan-ulang (reposting) Konten yang sama persis yang pernah ditayangkan sebelumnya di Kontribusi Masyarakat Presidenpedia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Menayangkan potongan atau cuplikan Konten dengan maksud mengarahkan pengunjung ke sumber asli Konten di luar Kontribusi Masyarakat Presidenpedia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Memuat dan/atau menayangkan konten berisi iklan, promosi, atau&nbsp; sejenisnya yang secara langsung atau tidak langsung atau dalam bentuk tautan (link) berisi ajakan untuk mengonsumsi/membeli produk barang atau jasa yang dimaksud dalam konten.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Saat menayangkan foto, ilustrasi, referensi, atau konten pelengkap lain, Pengguna wajib:</p>
                                                    </li>
                                                    <ol>
                                                    <li dir="ltr" aria-level="3">
                                                    <p dir="ltr" role="presentation">Menyebutkan sumber (nama orang atau pihak pencipta, pemilik, atau pemegang hak cipta) secara langsung atau melalui tautan menuju alamat sumber.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="3">
                                                    <p dir="ltr" role="presentation">Menyebutkan sumber lengkap dan jelas untuk Konten hasil pencarian dari mesin pencari (tidak dibenarkan hanya menyebut nama/merek mesin pencari sebagai sumbernya).</p>
                                                    </li>
                                                    </ol>
                                                    </ol>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Sebelum menayangkan Konten, Pengguna wajib memilih kategori atau sub-kategori yang sesuai dengan&nbsp; isi, tema, atau konteks Konten.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pengguna dilarang mengirim komentar berupa atau dimaksudkan sebagai pesan berantai (spamming), dengan/atau&nbsp; tanpa disertai tautan tertentu.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Terhadap Konten yang telah ditayangkan di Kontribusi Masyarakat Presidenpedia, Pengguna tidak dibenarkan untuk:</p>
                                                    </li>
                                                    <ol>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Mengubah substansi dan atau isi Konten.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Mengubah waktu tayang Konten.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Melakukan manipulasi dengan cara apapun terhadap fitur atribut yang terdapat pada Konten, termasuk jumlah Pembaca, jumlah Peringkat (rating) dan jumlah Komentar.</p>
                                                    </li>
                                                    </ol>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Terhadap Konten yang telah ditempatkan ke dalam sistem Kontribusi Masyarakat Presidenpedia, Pengguna mengizinkan Pengelola untuk:</p>
                                                    </li>
                                                    <ol>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Menghapus sebagian atau keseluruhan Konten, pesan, foto, gambar, dan/atau komentar yang melanggar Syarat dan Ketentuan berdasarkan atau tanpa aduan Pengguna atau pengguna internet dengan atau tanpa pemberitahuan sebelumnya kepada Akun pemilik Konten.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Menempatkan Foto sebagai ilustrasi atau pelengkap Konten untuk keperluan penayangan Artikel Utama (headline).</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Mengoreksi kekeliruan kode-kode HTML, termasuk mengoreksi penggunaan jenis huruf dan ukurannya, yang dapat mengganggu tampilan Konten maupun Presidenpedia secara keseluruhan.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Menyunting Label, Jenis dan Kategori Konten.</p>
                                                    </li>
                                                    </ol>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pengguna dengan kesadaran dan kemauan sendiri menempatkan dan menayangkan Konten, dan bersedia bertanggung jawab penuh atas seluruh Konten yang ditayangkan.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pengguna dilarang menyerang, menghina, dan/atau menjatuhkan karakter atau pribadi dengan cara dan tujuan apapun.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pengguna dilarang memperdebatkan dan/atau mempertentangkan ajaran agama tertentu, meliputi keyakinan dan ritual keagamaan.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pengguna dilarang menempatkan Konten apapun dengan cara apapun yang dapat merusak, melumpuhkan, membebani atau mengganggu server atau jaringan Presidenpedia dan/atau Arsip Nasional Republik Indonesia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Dengan mendaftar di Kontribusi Masyarakat Presidenpedia, Pengguna memahami dan setuju untuk tidak menggunakan, menempatkan, mengunduh, menautkan, melekatkan dan atau menayangkan Konten yang:</p>
                                                    </li>
                                                    <ol>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Melanggar atau menyalahi hak orang lain, termasuk tanpa kecuali, hak intelektual, hak paten, merek dagang, rahasia dagang, hak cipta, publisitas atau hak milik lainnya dari pihak ketiga.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Mengancam keselamatan, memfitnah, mencemarkan nama baik, menipu, mencurangi, dan/atau menimbulkan kebencian pada individu atau kelompok tertentu.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Memuat dan/atau berisi informasi palsu atau yang diragukan kebenarannya secara sengaja dengan maksud untuk menipu, membohongi atau memperdaya pembaca Kontribusi Masyarakat Presidenpedia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Menghina, menyinggung, melecehkan, merendahkan, mengintimidasi, memicu pertentangan dan/atau permusuhan individu atau kelompok berdasarkan Suku, Agama, Ras dan Antar Golongan (SARA), jenis kelamin, orientasi seksual, usia, atau cacat fisik.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Melanggar norma kesusilaan, mengandung unsur cabul dan pornografi.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Menganjurkan atau menyarankan perbuatan yang melanggar hukum.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Berisi kata-kata sumpah serapah, gambar, atau bentuk grafis lainnya yang berisi dan/atau menimbulkan rasa ngeri, kasar, kotor, dan jijik.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Menyebarkan ideologi atau ajaran tertentu yang melanggar hukum yang berlaku di wilayah Republik Indonesia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Mengandung virus atau kode komputer lainnya, file atau program yang dapat mengganggu, merusak atau membatasi fungsi dari perangkat lunak (software) atau perangkat keras (hardware) komputer atau peralatan komunikasi, atau memperbolehkan penggunaan komputer atau jaringan komputer yang tidak sah.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Melanggar Syarat dan Ketentuan, petunjuk atau kebijakan lainnya yang ada di Arsip Nasional Republik Indonesia.</p>
                                                    </li>
                                                    </ol>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pengguna tidak dibenarkan dan tidak berhak menyebut dirinya sebagai Wartawan/Jurnalis/Reporter Kontributor Presidenpedia dan/atau Arsip Nasional Republik Indonesia, baik di dalam Konten maupun pada saat melakukan kegiatan yang berkaitan dalam pembuatan konten.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pengguna tidak dibenarkan dan tidak berhak mengafiliasikan dirinya dan/atau menggunakan nama Presidenpedia dan/atau Arsip Nasional Republik Indonesia pada saat mengumpulkan, melaporkan, mengolah ataupun mempublikasikan suatu fakta kejadian atau peristiwa. Kontribusi Masyarakat Presidenpedia hanya bisa disebut sebagai Platform Micro-Blog yang semua Kontennya berasal dari Pengguna.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Kontribusi Masyarakat Presidenpedia dan/atau Arsip Nasional Republik Indonesia tidak mengeluarkan surat izin, surat keterangan, surat penugasan dan/atau surat kuasa kepada siapapun atau pihak manapun dalam rangka mengumpulkan, mengolah, melaporkan dan menyebarluaskan informasi, kejadian atau peristiwa.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Kontribusi Masyarakat Presidenpedia dibebaskan dari segala tuntutan dan pertanggungjawaban atas segala hal terkait Konten Pengguna.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pengguna tidak diperkenankan menggunakan sebagian atau seluruh rancangan produk Kontribusi Masyarakat Presidenpedia untuk tujuan apapun tanpa seizin Pusat Studi Arsip Statis Kepresidenan, Arsip Nasional Republik Indonesia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pengguna tidak diperkenankan untuk memodifikasi, menyalin, mengubah atau menambah rancangan produk Kontribusi Masyarakat Presidenpedia dalam keadaan atau kondisi apapun.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pengguna, Pembaca atau Pengakses Kontribusi Masyarakat Presidenpedia tidak diperkenankan mengambil, mengunduh, menautkan dan/atau melekatkan Konten tanpa mencantumkan nama pemilik Konten berikut sumbernya seperti tercantum pada alamat URL Konten.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Penggunaan Konten di Kontribusi Masyarakat Presidenpedia untuk keperluan komersil hanya boleh dilakukan atas seizin Pengguna dan pihak yang memiliki Konten tersebut.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Penggunaan nama, logo dan/atau atribut Presidenpedia dan/atau Arsip Nasional Republik Indonesia lainnya untuk tujuan apapun harus atas seizin Pusat Studi Arsip Statis Kepresidenan, Arsip Nasonal Republik Indonesia</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Seluruh rancangan produk Kontribusi Masyarakat Presidenpedia, termasuk namun tidak terbatas meliputi tulisan, desain, gambar, audio, video serta kode pemrograman di situs web <a href="http://www.presidenpedia.anri.go.id/">www.presidenpedia.anri.go.id</a> adalah hak cipta milik Arsip Nasional Republik Indonesia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Setiap Konten milik Pengguna yang ditempatkan dan/atau ditayangkan di Kontribusi Masyarakat Presidenpedia, sepanjang tidak ada klaim sebaliknya dari orang atau pihak lain, sepenuhnya menjadi milik Pengguna yang menempatkan dan/atau menayangkannya.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Konten milik orang atau pihak lain yang ditempatkan dan/atau ditayangkan di Kontribusi Masyarakat Presidenpedia atau diunduh (uploaded), ditautkan (linked) atau dilekatkan (embed) ke dalam materi yang ditayangkan di Kontribusi Masyarakat Presidenpedia, hak ciptanya tetap menjadi miliknya. Risiko terkait penggunaan konten milik orang atau pihak lain ini sepenuhnya menjadi tanggungjawab Pengguna yang menempatkan atau menayangkannya di Kontribusi Masyarakat Presidenpedia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pusat Studi Arsip Statis Kepresidenan, Arsip Nasional Republik Indonesia berhak untuk menggunakan Konten milik Pengguna demi kepentingan promosi Kontribusi Masyarakat Presidenpedia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Kontribusi Masyarakat Presidenpedia mendapat izin untuk menawarkan penggunaan Konten ke pihak lain, namun penggunaannya tetap atas seizin pemilik Konten.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Kontribusi Masyarakat Presidenpedia dan Pusat Studi Arsip Statis Kepresidenan, dan Arsip Nasional Republik Indonesia dibebaskan dari segala tuntutan dan pertanggungjawaban atas pelanggaran hak antara lain yang berkaitan dengan Hak Kekayaan Intelektual (HAKI) yang dilakukan oleh pihak ketiga terhadap Konten yang ditempatkan dan/atau ditayangkan di Kontribusi Masyarakat Presidenpedia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pengguna bertanggung jawab secara pribadi dan penuh serta setuju untuk membebaskan dan tidak membebani Presidenpedia dan/atau Arsip Nasional Republik Indonesia atas segala terjadinya tindakan penyalahgunaan atas konten yang ditulisnya dan ditayangkan di Kontribusi Masyarakat Presidenpedia dan bersedia untuk membebaskan Pusat Studi Arsip Statis Kepresidenan, dan Arsip Nasional Republik Indonesia dari segala bentuk permasalahan hukum yang timbul sebagai akibat dari pemuatan Konten di Kontribusi Masyarakat Presidenpedia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pengguna setuju untuk membebaskan serta tidak membebani Pusat Studi Arsip Statis Kepresidenan, dan Arsip Nasional Republik Indonesia selaku pihak yang menaunginya atas segala keluhan, protes, klaim, gugatan hak cipta, atau permasalahan hukum yang timbul atas konten yang ditulis dan ditayangkan di Kontribusi Masyarakat Presidenpedia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Kontribusi Masyarakat Presidenpedia dan Pusat Studi Arsip Statis Kepresidenan, dan Arsip Nasional Republik Indonesia tidak dikenai tanggung jawab untuk memastikan kebenaran, ketepatan, serta kesahihan informasi pada setiap Konten yang diunggah oleh Pengguna.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pusat Studi Arsip Statis Kepresidenan, dan Arsip Nasional Republik Indonesia tidak dapat dituntut dan dimintai tanggung jawab hukum atas setiap kekeliruan, kesalahan, atau ketidaktepatan pernyataan dan informasi di dalam Konten yang ditulis dan ditayangkan Pengguna.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pusat Studi Arsip Statis Kepresidenan, dan Arsip Nasional Republik Indonesia tidak bertanggung jawab atas akibat langsung atau tidak langsung dari penayangan segala bentuk Konten oleh Pengguna di Kontribusi Masyarakat Presidenpedia.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Pengguna bertanggung jawab secara pribadi dan penuh atas setiap isi komentar dan Konten yang dibagikan ke berbagai situs media sosial dan setuju untuk membebaskan serta tidak membebani Pusat Studi Arsip Statis Kepresidenan, dan Arsip Nasional Republik Indonesia atas segala terjadinya tindakan penyalahgunaan dan segala bentuk permasalahan hukum yang timbul sebagai akibat pemuatan komentar dan konten yang dibagikan ke berbagai situs media sosial.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Gugatan terkait penggunaan konten (teks/foto/video) dan materi apapun yang tidak sesuai dengan Ketentuan Layanan dan peraturan perundang-undangan yang berlaku sepenuhnya menjadi tanggung jawab Pengguna yang mengunggahnya. Pusat Studi Arsip Statis Kepresidenan, dan Arsip Nasional Republik Indonesia dibebaskan dari segala tuntutan dan gugatan atas penggunaan teks/foto/video tersebut.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="1">
                                                    <p dir="ltr" role="presentation">Dalam rangka menjaga Konten dari pelanggaran Syarat dan Ketentuan Kontribusi Masyarakat Presidenpedia maupun peraturan perundang-undangan yang berlaku, Kontribusi Masyarakat Presidenpedia menerima Pelaporan Konten dengan ketentuan sebagai berikut:</p>
                                                    </li>
                                                    <ol>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Administrator tidak melakukan pengawasan terhadap Konten sepanjang waktu. Pengguna dan Pembaca dapat ikut serta mengawasi dan memonitor Konten di Kontribusi Masyarakat Presidenpedia dengan menggunakan fitur pelaporan Konten (teks, gambar/foto, video) dan Komentar</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Pengguna dan Pembaca juga bisa melaporkan Akun Pengguna yang dianggap mengganggu kenyamanan dan/atau melanggar Ketentuan Layanan dengan menggunakan fitur 'Laporkan Pengguna' yang tersedia di setiap Halaman Profil Pengguna.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Fitur Laporan di Kontribusi Masyarakat Presidenpedia hanya boleh digunakan oleh Pengguna dan Pembaca untuk berpartisipasi melakukan pengawasan dan pengontrolan, bukan untuk tujuan lain. Pengelola akan memberikan teguran terhadap penyalahgunaan fitur tersebut.</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="2">
                                                    <p dir="ltr" role="presentation">Kontribusi Masyarakat Presidenpedia akan mempelajari setiap laporan yang masuk selama maksimal 2 x 24 jam pada hari kerja, dan berhak mengambil tindakan serta menerapkan sanksi yang diperlukan berupa namun tidak terbatas pada:</p>
                                                    </li>
                                                    <ol>
                                                    <li dir="ltr" aria-level="3">
                                                    <p dir="ltr" role="presentation">Peringatan Tertulis;</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="3">
                                                    <p dir="ltr" role="presentation">Penghapusan Konten; dan/atau</p>
                                                    </li>
                                                    <li dir="ltr" aria-level="3">
                                                    <p dir="ltr" role="presentation">Pemblokiran Akun Kontribusi Masyarakat Presidenpedia.</p>
                                                    </li>
                                                    </ol>
                                                    </ol>
                                                    </ol>
                                                    <p dir="ltr">&nbsp;</p>
                                                    <p dir="ltr">&nbsp;</p>
                                                    <p dir="ltr">Kontribusi Masyarakat Presidenpedia tunduk kepada peraturan dan ketentuan hukum yang berlaku di Republik Indonesia. Oleh karena itu, saat terjadi keluhan, protes, klaim dan/atau permasalahan hukum yang disebabkan oleh Konten yang dimasukkan dan/atau ditayangkan oleh Pengguna, Kontribusi Masyarakat Presidenpedia berhak menyampaikan segala informasi terkait pemilik Konten, termasuk, bila ada, alamat Internet Protocol (IP) yang terekam di dalam sistem Presidenpedia Arsip Nasional Republik Indonesia, kepada pejabat berwenang (Penyidik, Penyidik Pembantu, Penyelidik, Jaksa Penuntut Umum, Hakim) yang disertai dengan permohonan tertulis dari Kepolisian Republik Indonesia.</p>
                                                    <strong id="docs-internal-guid-853bd893-7fff-04dc-1c20-96d5e419d659"></strong></li>
                                                    </ol>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section><!-- #content end -->

    <div class="modal fade text-start" id="modalShow" tabindex="-1" aria-labelledby="myModalLabeledt"
        aria-hidden="true">


    </div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('custom-js'); ?>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/vendors.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/additional-methods.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/extensions/sweetalert2.all.min.js"></script>

    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/ui/jquery.sticky.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/editors/quill/katex.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/editors/quill/highlight.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/editors/quill/quill.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/forms/cleave/cleave.min.js"></script>


    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/tables/datatable/jquery.dataTables.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/tables/datatable/dataTables.bootstrap5.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/tables/datatable/dataTables.responsive.min.js"></script>
    <script src="<?php echo e(asset('assets')); ?>/app-assets/vendors/js/tables/datatable/responsive.bootstrap5.js"></script>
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

        // listen for full editor content change
        fullEditor.on('text-change', function(delta, oldDelta, source) {
            var html = fullEditor.root.innerHTML;
            console.log(html);
            $('#contentdesc').val(html);
        });

        function addFormValidation() {
            let addForm = $('#formadd');
            addForm.validate({
                rules: {
                    judul: {
                        required: true
                    },
                    thumbnail: {
                        required: true,
                        extension: "jpg|png",
                        // filesize: 2000000
                    },
                    dokumen: {
                        // required: true,
                        extension: "pdf",
                        // filesize: 2000000
                    },


                },
                messages: {
                    judul: {
                        required: "Judul harus diisi"
                    },
                    thumbnail: {
                        required: "Thumbnail harus diisi",
                        extension: "Format file harus berupa gambar dengan format jpg atau png",
                        // filesize: "Ukuran file maksimal 2MB"
                    },
                    dokumen: {
                        required: "Dokumen harus diisi",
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
                        let message = '<div class="alert alert-danger">' + firstError + '</div>';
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

        $('#formadd').submit(function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Apakah anda yakin?',
                text: "Anda akan mengajukan artikel ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Ajukan!'
            }).then((result) => {
                if (result.isConfirmed) {
                    if ($('#formadd').valid()) {
                        $('#formadd').unbind('submit').submit();
                    }
                }
            });
        });

        var tableBlock = $('#datatable-sub-block');
        var getAllUrl = "<?php echo e(route('kontribusi-masyarakat.get-data')); ?>";

        var tableKunjungan = $('#datatable-kunjungan');
        var getAllKunjunganUrl = "<?php echo e(route('layanan.publik.kunjungan.data')); ?>";

        function renderTableBlocks() {
            if (tableBlock.length) {
                tableBlock.DataTable({
                    processing: true,
                    ajax: getAllUrl,
                    columns: [{
                            data: 'DT_RowIndex'
                        },
                        {
                            data: 'judul'
                        },


                        {
                            data: 'tanggal_diajukan'
                        },
                        {
                            data: 'approved_by'
                        },
                        {
                            data: 'status'
                        },
                        {
                            data: 'thumbnail'
                        },
                        {
                            data: 'aksi'
                        },
                    ]
                });
            }
        }

        function renderTableKunjungan() {
            if (tableKunjungan.length) {
                tableKunjungan.DataTable({
                    processing: true,
                    ajax: getAllKunjunganUrl,
                    columns: [{
                            data: 'DT_RowIndex'
                        },
                        {
                            data: 'nama_institusi'
                        },
                        {
                            data: 'tanggal_kunjungan'
                        },
                        {
                            data: 'jumlah_pengunjung'
                        },
                        {
                            data: 'tempat_id'
                        },
                        {
                            data: 'status'
                        },
                        {
                            data: 'aksi'
                        },

                    ]
                });
            }
        }

        function detail(id) {
            // pageBlocking();
            $.ajax({
                url: '<?php echo e(route('kontribusi-masyarakat.artikel.detail.fe')); ?>' + '/' + id,
                type: 'GET',
                data: {
                    id: id
                },
                success: function(res) {
                    $('#modalShow').html(res);
                    $('#modalShow').modal('show');

                    // $.unblockUI();
                }
            })
        }

        function detailKunjungan(id) {
            $.ajax({
                url: '<?php echo e(route('layanan-publik.kunjungan.detail.fe')); ?>' + '/' + id,

                type: 'GET',
                success: function(res) {
                    $('#modalShow').html(res);
                    $('#modalShow').modal('show');
                }
            })
        }

        $(document).ready(function() {

            addFormValidation();
            renderTableBlocks();
            renderTableKunjungan();
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('fe.home', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/resources/views/fe/pages/profil/akun.blade.php ENDPATH**/ ?>