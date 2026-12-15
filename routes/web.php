<?php

use App\Http\Controllers\ArsipKepresController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CMSManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\FrontDashboardController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\KontakDepartemenController;
use App\Http\Controllers\KontribusiMasyarakatController;
use App\Http\Controllers\LayananPublikController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ProfilesController;
use App\Http\Controllers\NotifController;
use App\Http\Controllers\PameranArsipController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PermintaanStudiController;
use App\Http\Controllers\PresidenPediaController;
use App\Http\Controllers\PublikasiController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\RigController;
use App\Http\Controllers\SettingContoller;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StrukturController;
use App\Http\Controllers\SumurController;
use App\Http\Controllers\UserProfilesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomepageController::class, 'index'])->name('homepage');
Route::get('/admin-panel', [AuthController::class, 'indexLogin'])->name('login.admin');
Route::post('/login-process-admin', [AuthController::class, 'login'])->name('login.post.admin');
Route::get('/test', [ReservasiController::class, 'test'])->name('test');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/render-flipbook', [HomepageController::class, 'renderFlipbook'])->name('render-flipbook');
Route::get('/page-flipbook', [HomepageController::class, 'pageFlipbook'])->name('page-flipbook');
Route::get('/page-timeline', [HomepageController::class, 'pageTimeLine'])->name('page-timeline');
Route::get('/page-arsip-hari-ini', [HomepageController::class, 'pageArsipHariIni'])->name('page-arsip-hari-ini');
Route::get('/page-jasa-presiden', [HomepageController::class, 'pageJasaPresiden'])->name('page-jasa-presiden');
Route::get('/search', [HomepageController::class, 'search'])->name('search');

Route::get('/login', [LoginController::class, 'indexLogin'])->name('login');
Route::post('/login-process', [LoginController::class, 'login'])->name('login.post');

Route::get('/register', [LoginController::class, 'indexRegister'])->name('register');
Route::post('/register-process', [LoginController::class, 'register'])->name('register.post');



Route::prefix('profil')->group(function () {
    Route::get('tentang', [HomepageController::class, 'indexProfileAbout'])->name('profil.tentang');
    Route::get('struktur-organisasi', [HomepageController::class, 'indexProfileStruktur'])->name('profil.struktur');
    Route::get('kontak', [HomepageController::class, 'indexKontak'])->name('profil.kontak');
});

Route::prefix('arsip-kepresidenan')->group(function () {
    Route::get('khazanah-arsip-kepresidenan', [HomepageController::class, 'indexArsipKhazanah'])->name('arsip.khazanah');
    Route::get('khazanah-arsip-kepresidenan/daftar-data', [HomepageController::class, 'dataDaftarArsipKhazanah'])->name('arsip.daftar.data');
    Route::get('khazanah-arsip-kepresidenan/inventaris-data', [HomepageController::class, 'dataInventarisArsipKhazanah'])->name('arsip.inventaris.data');
    Route::get('khazanah-arsip-kepresidenan/guide-data', [HomepageController::class, 'dataGuideArsipKhazanah'])->name('arsip.guide.data');
    Route::get('khazanah-arsip-kepresidenan/{slug}', [HomepageController::class, 'detailArsipKhazanah'])->name('arsip.khazanah.detail');

    Route::get('arsip-digital', [HomepageController::class, 'indexSumberBantu'])->name('arsip.digital');
    Route::get('arsip-digital-data', [HomepageController::class, 'dataSumberBantu'])->name('arsip.sumber-bantu.data');
    Route::get('arsip-digital/{slug}', [HomepageController::class, 'detailArsip'])->name('arsip.sumber-bantu.detail');
    Route::get('arsip-digital/view/{slug}', [HomepageController::class, 'sumberArsipFlip'])->name('arsip.sumber-bantu.flip');

    Route::get('katalog', [HomepageController::class, 'indexKatalog'])->name('arsip.katalog');
    Route::get('katalog-data', [HomepageController::class, 'dataKatalog'])->name('arsip.katalog.data');
    Route::get('katalog/{slug}', [HomepageController::class, 'detailKatalog'])->name('arsip.katalog.detail');

    Route::get('sarana-bantu-temu', [HomepageController::class, 'indexSaranaBantu'])->name('arsip.saranabantu');
    Route::get('sarana-bantu-temu-data', [HomepageController::class, 'dataSaranaBantu'])->name('arsip.saranabantu.data');
});

Route::prefix('pameran-arsip')->group(function () {
    Route::get('arsip-hari-ini', [HomepageController::class, 'indexArsipHariIni'])->name('pameran.arsip-hariini');
    Route::get('gedung-cagar-budaya-anri', [HomepageController::class, 'indexCagarBudaya'])->name('pameran.cagar-budaya');
    Route::get('get-gedung-cagar-budaya-anri', [HomepageController::class, 'dataCagarBudaya'])->name('pameran.cagar-budaya.data');
    Route::get('gedung-cagar-budaya-anri/{slug}', [HomepageController::class, 'detailCagarBudaya'])->name('pameran.cagar-budaya.detail');
    Route::get('arsip-tetap-sukarno', [HomepageController::class, 'indexArsipTetapSoekarno'])->name('pameran.arsip-tetap-soekarno');
});

Route::prefix('presidenpedia')->group(function () {
    Route::get('/', [HomepageController::class, 'indexPresidenpedia'])->name('fe.presidenpedia.index');
    Route::post('/presidenpedia/select', [HomepageController::class, 'postDropdown'])->name('fe.presidenpedia.select');
});

Route::post('post-saran', [HomepageController::class, 'storeSaran'])->name('post-saran');


Route::prefix('publikasi')->group(function () {
    Route::get('berita', [HomepageController::class, 'indexBerita'])->name('publikasi.berita');
    Route::get('berita-data', [HomepageController::class, 'dataBerita'])->name('publikasi.berita.data');
    Route::get('berita-home', [HomepageController::class, 'dataBeritaHome'])->name('publikasi.berita.data-home');
    Route::get('berita/{slug}', [HomepageController::class, 'detailBerita'])->name('publikasi.berita.detail');

    Route::get('event', [HomepageController::class, 'indexEvent'])->name('publikasi.event');
    Route::get('event-data', [HomepageController::class, 'dataEvent'])->name('publikasi.event.data');
    Route::get('event/{slug}', [HomepageController::class, 'detailEvent'])->name('publikasi.event.detail');

    Route::get('jasa-presiden', [HomepageController::class, 'indexJaspres'])->name('publikasi.jaspres');
    Route::get('jasa-presiden-data', [HomepageController::class, 'dataJaspres'])->name('publikasi.jaspres.data');
    Route::get('jasa-presiden/{id}', [HomepageController::class, 'detailJaspres'])->name('publikasi.jaspres.detail');

    Route::get('top-secret', [HomepageController::class, 'indexTop'])->name('publikasi.top');
    Route::get('top-secret-data', [HomepageController::class, 'dataTop'])->name('publikasi.top.data');
    Route::get('top-secret/{slug}', [HomepageController::class, 'detailTop'])->name('publikasi.top.detail');

    Route::get('diskusi-online', [HomepageController::class, 'indexDiskusi'])->name('publikasi.diskusi');
    Route::get('diskusi-data', [HomepageController::class, 'dataDiskusi'])->name('publikasi.diskusi.data');
    Route::get('diskusi/{slug}', [HomepageController::class, 'detailDiskusi'])->name('publikasi.diskusi.detail');

    Route::get('wawancara', [HomepageController::class, 'indexWawancara'])->name('publikasi.wawancara');
    Route::get('wawancara-data', [HomepageController::class, 'dataWawancara'])->name('publikasi.wawancara.data');
    Route::get('wawancara/{slug}', [HomepageController::class, 'detailWawancara'])->name('publikasi.wawancara.detail');
});

Route::prefix('pameran-arsip')->group(function () {
    Route::get('arsip-presiden-soekarno', [HomepageController::class, 'indexPameranSoekarno'])->name('pameran.soekarno');
});

Route::prefix('layanan-publik')->group(function () {
    Route::prefix('mekanisme-layanan')->group(function () {
        Route::get('/', [HomepageController::class, 'indexMekanisme'])->name('layanan.publik.mekanisme');
    });
    Route::prefix('kunjungan')->group(function () {
        Route::get('/', [HomepageController::class, 'indexKunjungan'])->name('layanan.publik.kunjungan');
        Route::post('store', [HomepageController::class, 'storeKunjungan'])->name('layanan.publik.kunjungan.store');
        Route::get('get-data', [LayananPublikController::class, 'dataKunjungan'])->middleware('auth')->name('layanan.publik.kunjungan.data');
        Route::get('get-data-calendar', [LayananPublikController::class, 'dataKunjunganCalendar'])->name('layanan.publik.kunjungan.data-calendar');
        Route::get('detail/{id?}', [LayananPublikController::class, 'detailKunjunganFE'])->middleware('auth')->name('layanan-publik.kunjungan.detail.fe');
    });
    Route::prefix('permintaan-studi')->group(function () {
        Route::get('/', [HomepageController::class, 'indexPermintaanStudi'])->name('layanan.publik.permintaan-studi');
        Route::post('store', [HomepageController::class, 'storePermintaanStudi'])->name('layanan.publik.permintaan-studi.store');
        Route::get('get-data', [LayananPublikController::class, 'dataPermintaanStudi'])->middleware('auth')->name('layanan.publik.permintaan-studi.data');
    });
});




Route::prefix('kontribusi-masyarakat')->group(function () {
    Route::prefix('pameran-arsip-jaringan-kepresidenan')->group(function () {
        Route::get('/', [HomepageController::class, 'indexPameranArsip'])->name('kontribusi-masyarakat.pameran-arsip');
        Route::get('get-data', [HomepageController::class, 'dataPameranArsip'])->name('kontribusi-masyarakat.pameran-arsip.data');
        Route::get('detail/{slug}', [HomepageController::class, 'detailPameranArsip'])->name('kontribusi-masyarakat.pameran-arsip.detail');
    });
});

Route::middleware('auth')->group(function () {
    Route::prefix('akun-saya')->group(function () {
        Route::get('/profil', [UserProfilesController::class, 'editProfile'])->name('profil.edit');
        Route::post('/update-profil', [UserProfilesController::class, 'updateProfile'])->name('profil.update');
        Route::post('/update-password', [UserProfilesController::class, 'updatePassword'])->name('profil.password.update');
        Route::get('/kontribusi-masyarakat', [UserProfilesController::class, 'kontribusiMasyarakat'])->name('profil.kontribusi-masyarakat');
        Route::get('/riwayat-kontribusi', [UserProfilesController::class, 'riwayatKontribusi'])->name('profil.riwayat-kontribusi');
        Route::get('/riwayat-kunjungan', [UserProfilesController::class, 'riwayatKunjungan'])->name('profil.riwayat-kunjungan');
        Route::get('/riwayat-permintaan-studi', [UserProfilesController::class, 'permintaanStudi'])->name('profil.riwayat-permintaan-studi');
    });

    Route::prefix('kontribusi-masyarakat')->group(function () {
        Route::post('store', [HomepageController::class, 'storeKontribusi'])->name('kontribusi-masyarakat.store');
        Route::get('get-data', [HomepageController::class, 'getDataKontribusi'])->name('kontribusi-masyarakat.get-data');
        Route::get('detail/{id?}', [KontribusiMasyarakatController::class, 'detailArtikelFe'])->name('kontribusi-masyarakat.artikel.detail.fe');
    });
});


// route with auth middleware
Route::group(['middleware' => ['auth', 'permission']], function () {
    // dashboard
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
        Route::post('get-data', [DashboardController::class, 'getData'])->name('dashboard.getData');
    });

    Route::prefix('menu-fe')->group(function () {
        Route::get('/', [CMSManagementController::class, 'indexMenu'])->name('menu-fe.index');
        Route::get('get-data', [CMSManagementController::class, 'getDataMenu'])->name('menu-fe.get-data');
        Route::get('edit/{id?}', [CMSManagementController::class, 'editMenu'])->name('menu-fe.edit');
        Route::post('sort', [CMSManagementController::class, 'sortMenu'])->name('menu-fe.sort');
        Route::post('sort-sub', [CMSManagementController::class, 'sortMenuSub'])->name('menu-fe.sort.sub');
        Route::put('update/{id?}', [CMSManagementController::class, 'updateMenu'])->name('menu-fe.update');
    });

    Route::prefix('cms-management')->group(function () {
        Route::prefix('slider')->group(function () {
            Route::get('/', [CMSManagementController::class, 'indexSlider'])->name('cms-management.slider.index');
            Route::get('add', [CMSManagementController::class, 'addSlider'])->name('cms-management.slider.add');
            Route::post('store', [CMSManagementController::class, 'storeSlider'])->name('cms-management.slider.store');
            Route::get('data', [CMSManagementController::class, 'sliderData'])->name('cms-management.slider.data');
            Route::get('edit/{id}', [CMSManagementController::class, 'editSlider'])->name('cms-management.slider.edit');
            Route::put('update/{id}', [CMSManagementController::class, 'updateSlider'])->name('cms-management.slider.update');
            Route::delete('destroy/{id?}', [CMSManagementController::class, 'destroySlider'])->name('cms-management.slider.destroy');
        });
        Route::prefix('setting-logo')->group(function () {
            Route::get('/', [CMSManagementController::class, 'indexSettingLogo'])->name('cms-management.setting-logo.index');
            Route::put('update', [CMSManagementController::class, 'updateSettingLogo'])->name('cms-management.setting-logo.update');
        });
        Route::prefix('setting-footer')->group(function () {
            Route::get('/', [CMSManagementController::class, 'indexSettingFooter'])->name('cms-management.setting-footer.index');
            Route::put('update', [CMSManagementController::class, 'updateSettingFooter'])->name('cms-management.setting-footer.update');
        });

        Route::prefix('konten-layanan-unggulan')->group(function () {
            Route::get('/', [CMSManagementController::class, 'indexKontenLayanan'])->name('cms-management.konten-layanan.index');
            Route::get('add', [CMSManagementController::class, 'addKontenLayanan'])->name('cms-management.konten-layanan.add');
            Route::post('store', [CMSManagementController::class, 'storeKontenLayanan'])->name('cms-management.konten-layanan.store');
            Route::get('edit/{id}', [CMSManagementController::class, 'editKontenLayanan'])->name('cms-management.konten-layanan.edit');
            Route::put('update/{id}', [CMSManagementController::class, 'updateKontenLayanan'])->name('cms-management.konten-layanan.update');
            Route::get('destroy/{id?}', [CMSManagementController::class, 'destroyKontenLayanan'])->name('cms-management.konten-layanan.destroy');
        });
        Route::prefix('link-terkait')->group(function () {
            Route::get('/', [CMSManagementController::class, 'indexLinkTerkait'])->name('cms-management.link-terkait.index');
            Route::get('add', [CMSManagementController::class, 'addLinkTerkait'])->name('cms-management.link-terkait.add');
            Route::post('store', [CMSManagementController::class, 'storeLinkTerkait'])->name('cms-management.link-terkait.store');
            Route::get('data', [CMSManagementController::class, 'linkTerkaitData'])->name('cms-management.link-terkait.data');
            Route::get('edit/{id}', [CMSManagementController::class, 'editLinkTerkait'])->name('cms-management.link-terkait.edit');
            Route::put('update/{id}', [CMSManagementController::class, 'updateLinkTerkait'])->name('cms-management.link-terkait.update');
            Route::delete('destroy/{id?}', [CMSManagementController::class, 'destroyLinkTerkait'])->name('cms-management.link-terkait.destroy');
        });
        Route::prefix('faq')->group(function () {
            Route::get('/', [CMSManagementController::class, 'indexFAQ'])->name('cms-management.faq.index');
            Route::get('add', [CMSManagementController::class, 'addFAQ'])->name('cms-management.faq.add');
            Route::post('store', [CMSManagementController::class, 'storeFAQ'])->name('cms-management.faq.store');
            Route::get('data', [CMSManagementController::class, 'faqData'])->name('cms-management.faq.data');
            Route::get('edit/{id}', [CMSManagementController::class, 'editFAQ'])->name('cms-management.faq.edit');
            Route::put('update/{id}', [CMSManagementController::class, 'updateFAQ'])->name('cms-management.faq.update');
            Route::delete('destroy/{id?}', [CMSManagementController::class, 'destroyFAQ'])->name('cms-management.faq.destroy');
        });
        Route::prefix('infografis')->group(function () {
            Route::get('/', [CMSManagementController::class, 'indexFAQ'])->name('cms-management.infografis.index');
        });
        Route::prefix('kritik-saran')->group(function () {
            Route::get('/', [CMSManagementController::class, 'indexKritikSaran'])->name('cms-management.kritik-saran.index');
            Route::get('data', [CMSManagementController::class, 'kritikSaranData'])->name('cms-management.kritik-saran.data');
            Route::get('detail/{id?}', [CMSManagementController::class, 'detailKritikSaran'])->name('cms-management.kritik-saran.detail');
        });
    });

    Route::prefix('cms-profile')->group(function () {
        Route::prefix('about-us')->group(function () {
            Route::get('/', [CMSManagementController::class, 'indexAboutUs'])->name('cms-management.about-us.index');
            Route::post('/', [CMSManagementController::class, 'updateAboutUs'])->name('cms-management.about-us.update');
        });
        Route::prefix('struktur')->group(function () {
            Route::get('/', [CMSManagementController::class, 'indexStruktur'])->name('cms-management.struktur.index');
            Route::post('/', [CMSManagementController::class, 'updateStruktur'])->name('cms-management.struktur.update');
        });
        Route::prefix('hubungi-kami')->group(function () {
            Route::get('/', [CMSManagementController::class, 'indexHubungiKami'])->name('cms-management.hubungi-kami.index');
            Route::post('/', [CMSManagementController::class, 'updateHubungiKami'])->name('cms-management.hubungi-kami.update');
        });
    });

    Route::prefix('arsip-kepresidenan')->group(function () {
        Route::prefix('khazanah-arsip')->group(function () {
            Route::get('/', [ArsipKepresController::class, 'indexKhazanahArsip'])->name('arsip-kepresidenan.khazanah.index');
            Route::get('add', [ArsipKepresController::class, 'addKhazanahArsip'])->name('arsip-kepresidenan.khazanah.add');
            Route::get('get-data', [ArsipKepresController::class, 'getDataKhazanahArsip'])->name('arsip-kepresidenan.khazanah.get-data');
            Route::post('store', [ArsipKepresController::class, 'storeKhazanahArsip'])->name('arsip-kepresidenan.khazanah.store');
            Route::delete('destroy/{id?}', [ArsipKepresController::class, 'destroyKhazanahArsip'])->name('arsip-kepresidenan.khazanah.destroy');
            Route::post('upload-image/{id?}', [ArsipKepresController::class, 'uploadImageKhazanahArsip'])->name('arsip-kepresidenan.khazanah.upload-image');
            Route::post('delete-image', [ArsipKepresController::class, 'deleteImageKhazanahArsip'])->name('arsip-kepresidenan.khazanah.delete-image');
            Route::post('upload-dokumen/{id?}', [ArsipKepresController::class, 'uploadDokumenKhazanahArsip'])->name('arsip-kepresidenan.khazanah.upload-dokumen');
            Route::post('delete-dokumen', [ArsipKepresController::class, 'deleteDokumenKhazanahArsip'])->name('arsip-kepresidenan.khazanah.delete-dokumen');
            Route::get('get-image', [ArsipKepresController::class, 'getImageKhazanahArsip'])->name('arsip-kepresidenan.khazanah.get-images');
            Route::get('get-dokumen', [ArsipKepresController::class, 'getDokumenKhazanahArsip'])->name('arsip-kepresidenan.khazanah.get-dokumen');
            Route::get('edit/{id}', [ArsipKepresController::class, 'editKhazanahArsip'])->name('arsip-kepresidenan.khazanah.edit');
            Route::put('update/{id}', [ArsipKepresController::class, 'updateKhazanahArsip'])->name('arsip-kepresidenan.khazanah.update');
        });
        Route::prefix('naskah-sumber')->group(function () {
            Route::get('/', [ArsipKepresController::class, 'indexNaskahSumber'])->name('arsip-kepresidenan.naskah.index');
            Route::get('add', [ArsipKepresController::class, 'addNaskahSumber'])->name('arsip-kepresidenan.naskah.add');
            Route::get('edit/{id}', [ArsipKepresController::class, 'editArsipDigital'])->name('arsip-kepresidenan.naskah.edit');
            Route::get('get-data', [ArsipKepresController::class, 'getDataNaskahSumber'])->name('arsip-kepresidenan.naskah.get-data');
            Route::post('store', [ArsipKepresController::class, 'storeNaskahSumber'])->name('arsip-kepresidenan.naskah.store');
            Route::delete('destroy/{id?}', [ArsipKepresController::class, 'destroyNaskahSumber'])->name('arsip-kepresidenan.naskah.destroy');
            Route::post('upload-image/{id?}', [ArsipKepresController::class, 'uploadImageArsipDigital'])->name('arsip-kepresidenan.naskah.upload-image');
            Route::post('delete-image', [ArsipKepresController::class, 'deleteImageArsipDigital'])->name('arsip-kepresidenan.naskah.delete-image');
            Route::post('upload-dokumen/{id?}', [ArsipKepresController::class, 'uploadDokumenArsipDigital'])->name('arsip-kepresidenan.naskah.upload-dokumen');
            Route::post('delete-dokumen', [ArsipKepresController::class, 'deleteDokumenArsipDigital'])->name('arsip-kepresidenan.naskah.delete-dokumen');
            Route::get('get-image', [ArsipKepresController::class, 'getImageArsipDigital'])->name('arsip-kepresidenan.naskah.get-images');
            Route::get('get-dokumen', [ArsipKepresController::class, 'getDokumenArsipDigital'])->name('arsip-kepresidenan.naskah.get-dokumen');
            Route::put('update/{id}', [ArsipKepresController::class, 'updateArsipDigital'])->name('arsip-kepresidenan.naskah.update');
        });
    });

    Route::prefix('mn-publikasi')->group(function () {
        Route::prefix('berita')->group(function () {
            Route::get('/', [PublikasiController::class, 'indexBerita'])->name('publikasi.berita.index');
            Route::get('add', [PublikasiController::class, 'addBerita'])->name('publikasi.berita.add');
            Route::get('edit/{id}', [PublikasiController::class, 'editBerita'])->name('publikasi.berita.edit');
            Route::get('get-data', [PublikasiController::class, 'getDataBerita'])->name('publikasi.berita.get-data');
            Route::post('store', [PublikasiController::class, 'storeBerita'])->name('publikasi.berita.store');
            Route::post('update/{id}', [PublikasiController::class, 'updateBerita'])->name('publikasi.berita.update');
            Route::delete('destroy/{id?}', [PublikasiController::class, 'destroyBerita'])->name('publikasi.berita.destroy');
            Route::post('import', [PublikasiController::class, 'importBerita'])->name('publikasi.berita.import');
        });
        Route::prefix('event')->group(function () {
            Route::get('/', [PublikasiController::class, 'indexEvent'])->name('publikasi.event.index');
            Route::get('add', [PublikasiController::class, 'addEvent'])->name('publikasi.event.add');
            Route::post('store', [PublikasiController::class, 'storeEvent'])->name('publikasi.event.store');
            Route::get('get-data', [PublikasiController::class, 'getDataEvent'])->name('publikasi.event.get-data');
            Route::delete('destroy/{id?}', [PublikasiController::class, 'destroyEvent'])->name('publikasi.event.destroy');
            Route::get('edit/{id}', [PublikasiController::class, 'editEvent'])->name('publikasi.event.edit');
            Route::post('update/{id}', [PublikasiController::class, 'updateEvent'])->name('publikasi.event.update');
        });
        Route::prefix('jasa-presiden')->group(function () {
            Route::get('/', [PublikasiController::class, 'indexJasPres'])->name('publikasi.jaspres.index');
            Route::get('add', [PublikasiController::class, 'addJasPres'])->name('publikasi.jaspres.add');
            Route::post('upload-image/{id?}', [PublikasiController::class, 'uploadFotoJasPres'])->name('publikasi.jaspres.upload-image');
            Route::get('get-image', [PublikasiController::class, 'getFotoJasPres'])->name('publikasi.jaspres.get-image');
            Route::post('delete-image', [PublikasiController::class, 'deleteFotoJasPres'])->name('publikasi.jaspres.delete-image');
            Route::post('store', [PublikasiController::class, 'storeJasPres'])->name('publikasi.jaspres.store');
            Route::get('get-data', [PublikasiController::class, 'getDataJasPres'])->name('publikasi.jaspres.get-data');
            Route::delete('destroy/{id?}', [PublikasiController::class, 'destroyJasPres'])->name('publikasi.jaspres.destroy');
            Route::get('edit/{id}', [PublikasiController::class, 'editJasPres'])->name('publikasi.jaspres.edit');
            Route::put('update/{id}', [PublikasiController::class, 'updateJasPres'])->name('publikasi.jaspres.update');
        });
        Route::prefix('top-secret')->group(function () {
            Route::get('/', [PublikasiController::class, 'indexTop'])->name('publikasi.top.index');
            Route::get('add', [PublikasiController::class, 'addTop'])->name('publikasi.top.add');
            Route::post('store', [PublikasiController::class, 'storeTop'])->name('publikasi.top.store');
            Route::get('get-data', [PublikasiController::class, 'getDataTop'])->name('publikasi.top.get-data');
            Route::delete('destroy/{id?}', [PublikasiController::class, 'destroyTop'])->name('publikasi.top.destroy');
            Route::get('edit/{id}', [PublikasiController::class, 'editTop'])->name('publikasi.top.edit');
            Route::put('update/{id}', [PublikasiController::class, 'updateTop'])->name('publikasi.top.update');
        });
        Route::prefix('dop')->group(function () {
            Route::get('/', [PublikasiController::class, 'indexDop'])->name('publikasi.dop.index');
            Route::get('add', [PublikasiController::class, 'addDop'])->name('publikasi.dop.add');
            Route::post('store', [PublikasiController::class, 'storeDop'])->name('publikasi.dop.store');
            Route::get('get-data', [PublikasiController::class, 'getDataDop'])->name('publikasi.dop.get-data');
            Route::delete('destroy/{id?}', [PublikasiController::class, 'destroyDop'])->name('publikasi.dop.destroy');
            Route::get('edit/{id}', [PublikasiController::class, 'editDop'])->name('publikasi.dop.edit');
            Route::put('update/{id}', [PublikasiController::class, 'updateDop'])->name('publikasi.dop.update');
        });
        Route::prefix('wawancara')->group(function () {
            Route::get('/', [PublikasiController::class, 'indexWawancara'])->name('publikasi.wawancara.index');
            Route::get('add', [PublikasiController::class, 'addWawancara'])->name('publikasi.wawancara.add');
            Route::post('store', [PublikasiController::class, 'wawancaraStore'])->name('publikasi.wawancara.store');
            Route::get('get-data', [PublikasiController::class, 'getDataWawancara'])->name('publikasi.wawancara.get-data');
            Route::delete('destroy/{id?}', [PublikasiController::class, 'destroyWawancara'])->name('publikasi.wawancara.destroy');
            Route::get('edit/{id}', [PublikasiController::class, 'editWawancara'])->name('publikasi.wawancara.edit');
            Route::put('update/{id}', [PublikasiController::class, 'updateWawancara'])->name('publikasi.wawancara.update');
        });
    });

    Route::prefix('mn-pameran-arsip')->group(function () {
        Route::prefix('pameran-arsip')->group(function () {
            Route::get('/', [PameranArsipController::class, 'indexArsipHariIni'])->name('pameran-arsip.arsip-hariini.index');
            Route::get('add', [PameranArsipController::class, 'addArsipHariIni'])->name('pameran-arsip.arsip-hariini.add');
            Route::get('get-data', [PameranArsipController::class, 'getDataArsipHariIni'])->name('pameran-arsip.arsip-hariini.get-data');
            Route::get('edit/{id}', [PameranArsipController::class, 'editArsipHariIni'])->name('pameran-arsip.arsip-hariini.edit');
            Route::post('upload-image/{id?}', [PameranArsipController::class, 'uploadImageArsipHariIni'])->name('pameran-arsip.arsip-hariini.upload-image');
            Route::post('delete-image', [PameranArsipController::class, 'deleteImageArsipHariIni'])->name('pameran-arsip.arsip-hariini.delete-image');
            Route::get('get-image', [PameranArsipController::class, 'getImageArsipHariIni'])->name('pameran-arsip.arsip-hariini.get-image');
            Route::post('store', [PameranArsipController::class, 'storeArsipHariIni'])->name('pameran-arsip.arsip-hariini.store');
            Route::put('update/{id}', [PameranArsipController::class, 'updateArsipHariIni'])->name('pameran-arsip.arsip-hariini.update');
            Route::delete('destroy/{id?}', [PameranArsipController::class, 'destroyArsipHariIni'])->name('pameran-arsip.arisp-hariini.destroy');
        });
        Route::prefix('gedung-cagar-budaya')->group(function () {
            Route::get('/', [PameranArsipController::class, 'indexCagarBudaya'])->name('pameran-arsip.cagar-budaya.index');
            Route::get('add', [PameranArsipController::class, 'addCagarBudaya'])->name('pameran-arsip.cagar-budaya.add');
            Route::post('store', [PameranArsipController::class, 'storeCagarBudaya'])->name('pameran-arsip.cagar-budaya.store');
            Route::get('get-data', [PameranArsipController::class, 'getCagarBudaya'])->name('pameran-arsip.cagar-budaya.get-data');
            Route::get('edit/{id}', [PameranArsipController::class, 'editCagarBudaya'])->name('pameran-arsip.cagar-budaya.edit');
            Route::delete('destroy/{id?}', [PameranArsipController::class, 'destroyCagarBudaya'])->name('pameran-arsip.cagar-budaya.destroy');
            Route::put('update/{id}', [PameranArsipController::class, 'updateCagarBudaya'])->name('pameran-arsip.cagar-budaya.update');
        });
        Route::prefix('arsip-tetap-sukarno')->group(function () {
            Route::get('/', [PameranArsipController::class, 'indexArsipTetapSoekarno'])->name('pameran-arsip.arsip-tetap-soekarno.index');
            Route::post('upload-image', [PameranArsipController::class, 'uploadImageArsipTetapSoekarno'])->name('pameran-arsip.arsip-tetap-soekarno.upload-image');
            Route::post('delete-image', [PameranArsipController::class, 'deleteImageArsipTetapSoekarno'])->name('pameran-arsip.arsip-tetap-soekarno.delete-image');
            Route::get('get-image', [PameranArsipController::class, 'getImageArsipTetapSoekarno'])->name('pameran-arsip.arsip-tetap-soekarno.get-image');
            Route::post('update', [PameranArsipController::class, 'updateArsipTetapSoekarno'])->name('pameran-arsip.arsip-tetap-soekarno.update');
        });
        Route::prefix('pameran-virtual-soekarno')->group(function () {
            Route::get('/', [PameranArsipController::class, 'indexPameranVirtual'])->name('pameran-arsip.pameran-virtual.index');
            Route::post('update', [PameranArsipController::class, 'updatePameranVirtual'])->name('pameran-arsip.pameran-virtual.update');
        });
    });

    Route::prefix('mn-presidenpedia')->group(function () {
        Route::get('/', [PresidenPediaController::class, 'index'])->name('presidenpedia.index');
        Route::get('add', [PresidenPediaController::class, 'add'])->name('presidenpedia.add');
        Route::get('get-data', [PresidenPediaController::class, 'getData'])->name('presidenpedia.get-data');
        Route::post('store', [PresidenPediaController::class, 'store'])->name('presidenpedia.store');
        Route::put('update-sorting', [PresidenPediaController::class, 'updateSorting'])->name('presidenpedia.update-sorting');
        Route::put('update-sorting-sub-menu', [PresidenPediaController::class, 'updateSortingSubMenu'])->name('presidenpedia.update-sorting-sub-menu');
        Route::put('update-sorting-sub-menu-sub', [PresidenPediaController::class, 'updateSortingSubMenuSub'])->name('presidenpedia.update-sorting-sub-menu-sub');
        Route::get('edit/{id}', [PresidenPediaController::class, 'edit'])->name('presidenpedia.edit');
        Route::put('update/{id}', [PresidenPediaController::class, 'update'])->name('presidenpedia.update');
        Route::delete('destroy/{id?}', [PresidenPediaController::class, 'destroy'])->name('presidenpedia.destroy');
        Route::get('kelola-sub-menu/{id}', [PresidenPediaController::class, 'kelolaSubMenu'])->name('presidenpedia.kelola-sub-menu');
        Route::get('get-sub-menu/{id?}', [PresidenPediaController::class, 'getSubMenu'])->name('presidenpedia.get-sub-menu');
        Route::get('add-sub-menu/{id}', [PresidenPediaController::class, 'addSubMenu'])->name('presidenpedia.add-sub-menu');
        Route::post('store-sub-menu', [PresidenPediaController::class, 'storeSubMenu'])->name('presidenpedia.store-sub-menu');
        Route::get('edit-sub-menu/{presidenpedia_id}-{id}', [PresidenPediaController::class, 'editSubMenu'])->name('presidenpedia.edit-sub-menu');
        Route::put('update-submenu/{id}', [PresidenPediaController::class, 'updateSubMenu'])->name('presidenpedia.update-sub-menu');
        Route::delete('destroy-sub-menu/{id?}', [PresidenPediaController::class, 'destroySubMenu'])->name('presidenpedia.destroy-sub-menu');
        Route::get('kelola-sub-menu-sub/{id}', [PresidenPediaController::class, 'kelolaSubMenuSub'])->name('presidenpedia.kelola-sub-menu-sub');
        Route::get('get-sub-menu-sub/{id?}', [PresidenPediaController::class, 'getSubMenuSub'])->name('presidenpedia.get-sub-menu-sub');
        Route::get('add-sub-menu-sub/{id}', [PresidenPediaController::class, 'addSubMenuSub'])->name('presidenpedia.add-sub-menu-sub');
        Route::post('store-sub-menu-sub', [PresidenPediaController::class, 'storeSubMenuSub'])->name('presidenpedia.store-sub-menu-sub');
        Route::get('edit-sub-menu-sub/{id}', [PresidenPediaController::class, 'editSubMenuSub'])->name('presidenpedia.edit-sub-menu-sub');
        Route::put('update-sub-menu-sub/{id}', [PresidenPediaController::class, 'updateSubMenuSub'])->name('presidenpedia.update-sub-menu-sub');
        Route::delete('destroy-sub-menu-sub/{id?}', [PresidenPediaController::class, 'destroySubMenuSub'])->name('presidenpedia.destroy-sub-menu-sub');
        Route::get('konten-linimasa/{id?}', [PresidenPediaController::class, 'kontenLinimasa'])->name('presidenpedia.konten-linimasa');
        Route::get('konten-linimasa-sub-menu/{id?}', [PresidenPediaController::class, 'kontenLinimasaSubMenu'])->name('presidenpedia.konten-linimasa-sub-menu');
        Route::post('konten-linimasa/{id?}', [PresidenPediaController::class, 'createkontenLinimasa'])->name('presidenpedia.create-konten-linimasa');
        Route::get('get-konten-linimasa/{id?}', [PresidenPediaController::class, 'getKontenLinimasa'])->name('presidenpedia.get-konten-linimasa');
        Route::get('get-konten-linimasa-sub/{id?}', [PresidenPediaController::class, 'getKontenLinimasaSub'])->name('presidenpedia.get-konten-linimasa-sub');
        Route::get('edit-konten-linimasa/{id?}', [PresidenPediaController::class, 'editKontenLinimasa'])->name('presidenpedia.edit-konten-linimasa');
        Route::put('update-konten-linimasa/{id?}', [PresidenPediaController::class, 'updateKontenLinimasa'])->name('presidenpedia.update-konten-linimasa');
        Route::delete('destroy-konten-linimasa/{id?}', [PresidenPediaController::class, 'destroyKontenLinimasa'])->name('presidenpedia.destroy-konten-linimasa');
    });

    Route::prefix('mn-layanan-publik')->group(function () {
        Route::prefix('mekanisme-layanan')->group(function () {
            Route::get('/', [LayananPublikController::class, 'indexMekanisme'])->name('layanan-publik.mekanisme.index');
            Route::put('update', [LayananPublikController::class, 'updateMekanisme'])->name('layanan-publik.mekanisme.update');
        });

        Route::prefix('kunjungan')->group(function () {
            Route::get('/', [LayananPublikController::class, 'indexKunjungan'])->name('layanan-publik.kunjungan.index');
            Route::get('add', [LayananPublikController::class, 'addKunjungan'])->name('layanan-publik.kunjungan.add');
            Route::get('edit/{id}', [LayananPublikController::class, 'editKunjungan'])->name('layanan-publik.kunjungan.edit');
            Route::post('update/{id}', [LayananPublikController::class, 'updateKunjungan'])->name('layanan-publik.kunjungan.update');
            Route::get('get-data', [LayananPublikController::class, 'getDataKunjungan'])->name('layanan-publik.kunjungan.get-data');
            Route::get('detail/{id?}', [LayananPublikController::class, 'detailKunjungan'])->name('layanan-publik.kunjungan.detail');
            Route::post('post-status', [LayananPublikController::class, 'postStatus'])->name('layanan-publik.kunjungan.post-status');
            Route::post('delete', [LayananPublikController::class, 'deleteKunjungan'])->name('layanan-publik.kunjungan.delete');
            Route::post('export', [LayananPublikController::class, 'exportKunjungan'])->name('layanan-publik.kunjungan.export');
        });

        Route::prefix('permintaan-studi')->group(function () {
            Route::get('/', [PermintaanStudiController::class, 'index'])->name('layanan-publik.permintaan-studi.index');
            Route::get('create', [PermintaanStudiController::class, 'create'])->name('layanan-publik.permintaan-studi.create');
            Route::post('store', [PermintaanStudiController::class, 'store'])->name('layanan-publik.permintaan-studi.store');
            Route::get('edit/{id}', [PermintaanStudiController::class, 'edit'])->name('layanan-publik.permintaan-studi.edit');
            Route::post('update/{id}', [PermintaanStudiController::class, 'update'])->name('layanan-publik.permintaan-studi.update');
            Route::post('delete', [PermintaanStudiController::class, 'destroy'])->name('layanan-publik.permintaan-studi.destroy');
            Route::post('update-status', [PermintaanStudiController::class, 'updateStatus'])->name('layanan-publik.permintaan-studi.update-status');
        });
    });

    Route::prefix('mn-kontribusi-masyarakat')->group(function () {
        Route::prefix('artikel')->group(function () {
            Route::get('/', [KontribusiMasyarakatController::class, 'indexArtikel'])->name('kontribusi-masyarakat.artikel.index');
            Route::get('get-data', [KontribusiMasyarakatController::class, 'getDataArtikel'])->name('kontribusi-masyarakat.artikel.get-data');
            Route::get('detail/{id?}', [KontribusiMasyarakatController::class, 'detailArtikel'])->name('kontribusi-masyarakat.artikel.detail');
            Route::post('post-status', [KontribusiMasyarakatController::class, 'postStatus'])->name('kontribusi-masyarakat.artikel.post-status');
        });
    });

    Route::get('readNotif', [NotifController::class, 'readAllNotif'])->name('notification.readAll');
    Route::get('readNotif/{id}', [NotifController::class, 'readNotif'])->name('notification.readOne');

    Route::prefix('role-management')->group(function () {
        // role
        Route::prefix('list-role')->group(function () {
            Route::get('/', [RoleManagementController::class, 'index'])->name('role-management.list-role.index');
            Route::post('store', [RoleManagementController::class, 'storeRole'])->name('role-management.list-role.store');
            Route::get('edit', [RoleManagementController::class, 'editRole'])->name('role-management.list-role.edit');
            Route::get('destroy/{id}', [RoleManagementController::class, 'destroyRole'])->name('role-management.list-role.destroy');
            Route::patch('update/{id}', [RoleManagementController::class, 'updateRole'])->name('role-management.list-role.update');
            Route::get('user-data', [RoleManagementController::class, 'userDataRole'])->name('role-management.list-role.user-data');
        });

        // menu
        Route::prefix('list-menu')->group(function () {
            Route::get('/', [RoleManagementController::class, 'listMenu'])->name('role-management.list-menu.index');
            Route::get('get-all-menu', [RoleManagementController::class, 'getAllMenu'])->name('role-management.list-menu.get-all');
            Route::post('store-menu', [RoleManagementController::class, 'storeMenu'])->name('role-management.list-menu.store-menu');
            Route::get('sort-menu', [RoleManagementController::class, 'sortMenu'])->name('role-management.list-menu.sort-menu');
            Route::get('delete-menu', [RoleManagementController::class, 'deleteMenu'])->name('role-management.list-menu.delete-menu');
            Route::get('edit-menu', [RoleManagementController::class, 'editMenu'])->name('role-management.list-menu.edit-menu');
            Route::post('update-menu/{id}', [RoleManagementController::class, 'updateMenu'])->name('role-management.list-menu.update-menu');
            Route::get('mapping-permission', [RoleManagementController::class, 'mappingPermission'])->name('role-management.list-menu.mapping-permission');
            Route::post('mapping-permission-update', [RoleManagementController::class, 'mappingPermissionUpdate'])->name('role-management.list-menu.mapping-permission-update');
        });


        // permission
        Route::prefix('list-permissions')->group(function () {
            Route::get('/', [RoleManagementController::class, 'listPermission'])->name('role-management.list-permissions.index');
            Route::get('get-all-permission', [RoleManagementController::class, 'getAllPermission'])->name('role-management.list-permissions.get-all');
            Route::get('sync-permission', [RoleManagementController::class, 'syncPermission'])->name('role-management.list-permissions.sync-permission');
            Route::get('edit-permission', [RoleManagementController::class, 'editPermission'])->name('role-management.list-permissions.edit-permission');
            Route::post('update-permission/{id}', [RoleManagementController::class, 'updatePermission'])->name('role-management.list-permissions.update-permission');
            Route::post('store-permission', [RoleManagementController::class, 'storePermission'])->name('role-management.list-permissions.store-permission');
            Route::get('delete-permission', [RoleManagementController::class, 'deletePermission'])->name('role-management.list-permissions.delete-permission');
        });

        Route::prefix('access-rights')->group(function () {
            Route::get('/', [RoleManagementController::class, 'accessRights'])->name('role-management.access-rights.index');
            Route::post('update', [RoleManagementController::class, 'updateAccessRights'])->name('role-management.access-rights.update');
        });
    });

    Route::prefix('master')->group(function () {

        Route::prefix('list-users')->group(function () {
            Route::get('/', [UsersController::class, 'index'])->name('master.list-users.index');
            Route::get('get-all', [UsersController::class, 'getAll'])->name('master.list-users.get-all');
            Route::post('/', [UsersController::class, 'store'])->name('master.list-users.store');
            Route::get('/edit', [UsersController::class, 'edit'])->name('master.list-users.edit');
            Route::get('/resetPassword', [UsersController::class, 'resetPassword'])->name('master.list-users.resetPassword');
            Route::post('/resetPassword/{id}', [UsersController::class, 'updatePassword'])->name('master.list-users.upddatePassword');
            Route::patch('/{id}', [UsersController::class, 'update'])->name('master.list-users.update');
            Route::get('/delete', [UsersController::class, 'destroy'])->name('master.list-users.delete');
        });

        Route::prefix('account-request')->group(function () {
            Route::get('/', [UsersController::class, 'indexAccountReq'])->name('master.account-request.index');
            Route::get('get-all', [UsersController::class, 'getAllAccountReq'])->name('master.account-request.get-all');
            Route::post('verifikasi/{id?}', [UsersController::class, 'verifikasiAccountReq'])->name('master.account-request.verifikasi');
            Route::get('show/{id?}', [UsersController::class, 'showAccountReq'])->name('master.account-request.show');
        });

        Route::prefix('profile')->group(function () {
            Route::get('/', [ProfilesController::class, 'index'])->name('profile.index');
            Route::patch('/', [ProfilesController::class, 'update'])->name('profile.update');
            Route::get('/security', [ProfilesController::class, 'security'])->name('profile.security');
            Route::patch('/changePassword', [ProfilesController::class, 'updatePassword'])->name('profile.update-password');
        });
    });
});
