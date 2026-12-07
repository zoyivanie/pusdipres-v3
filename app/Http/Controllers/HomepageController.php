<?php

namespace App\Http\Controllers;

use App\Models\Acara;
use App\Models\CmsFaq;
use App\Models\CmsHubungiKami;
use App\Models\CmsKritikSaran;
use App\Models\CmsLayananUnggulan;
use App\Models\CmsLinkTerkait;
use App\Models\CMSProfile;
use App\Models\CmsSlider;
use App\Models\CMSStrukturOrganisasi;
use App\Models\KhazanahArsip;
use App\Models\KontenKontribusiMasyarakat;
use App\Models\KontenKontribusiMasyarakatStatus;
use App\Models\LayananPublikKunjungan;
use App\Models\LayananPublikMekanisme;
use App\Models\LayananPublikTempatKunjungan;
use App\Models\NaskahSumber;
use App\Models\PameranArsipCagarBudaya;
use App\Models\PameranArsipHariIni;
use App\Models\PameranArsipHariIniFoto;
use App\Models\PameranArsipSoekarno;
use App\Models\PameranArsipTetapSoekarno;
use App\Models\PameranArsipTetapSoekarnoFoto;
use App\Models\PermintaanStudi;
use App\Models\PresidenPedia;
use App\Models\PresidenPediaSubMenu;
use App\Models\PresidenPediaSubMenuSub;
use App\Models\PresidenpediaTimeline;
use App\Models\PublikasiBerita;
use App\Models\PublikasiDop;
use App\Models\PublikasiJasaPresiden;
use App\Models\PublikasiJasaPresidenFoto;
use App\Models\PublikasiTag;
use App\Models\PublikasiTopSecret;
use App\Models\PublikasiWawancara;
use App\Models\SaranaBantuTemu;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;


class HomepageController extends Controller
{
    // public function search(Request $request)
    // {
    //     $result = [];
    //     $i = 0;
    //     $jenis_pencarian = 'tag';
    //     if (isset($request->tag)) {
    //         $jenis_pencarian = 'tag';
    //         $q = PublikasiTag::where('tag', $request->tag)->get();
    //         foreach ($q as $item) {
    //             if ($item->jenis_publikasi == 'berita') {
    //                 $berita = PublikasiBerita::find($item->publikasi_id);
    //                 $result[$i]['judul'] = $berita->judul;
    //                 $result[$i]['thumbnail'] = asset('uploads/berita/' . $berita->thumbnail);
    //                 $result[$i]['link_detail'] = route('publikasi.berita.detail', $berita->slug);
    //                 $result[$i]['tanggal'] = dateTimeIndo($berita->created_at);
    //                 $result[$i]['desc'] = limitDescription($berita->deskripsi, 100);
    //                 $i++;
    //             } else if ($item->jenis_publikasi == 'event') {
    //                 $event = Acara::find($item->publikasi_id);
    //                 $result[$i]['judul'] = $event->judul;
    //                 $result[$i]['thumbnail'] = asset('uploads/event/' . $event->thumbnail);
    //                 $result[$i]['link_detail'] = route('publikasi.event.detail', $event->slug);
    //                 $result[$i]['tanggal'] = dateTimeIndo($event->created_at);
    //                 $result[$i]['desc'] = limitDescription($event->deskripsi, 100);
    //                 $i++;
    //             } else if ($item->jenis_publikasi == 'topsecret') {
    //                 $top = PublikasiTopSecret::find($item->publikasi_id);
    //                 $result[$i]['judul'] = $top->judul;
    //                 $result[$i]['thumbnail'] = asset('uploads/topsecret/' . $top->thumbnail);
    //                 $result[$i]['link_detail'] = route('publikasi.top.detail', $top->slug);
    //                 $result[$i]['tanggal'] = dateTimeIndo($top->created_at);
    //                 $result[$i]['desc'] = limitDescription($top->deskripsi, 100);
    //                 $i++;
    //             } else if ($item->jenis_publikasi == 'dop') {
    //                 $dop = PublikasiDop::find($item->publikasi_id);
    //                 $result[$i]['judul'] = $dop->judul;
    //                 $result[$i]['thumbnail'] = asset('uploads/dop/' . $dop->thumbnail);
    //                 $result[$i]['link_detail'] = route('publikasi.diskusi.detail', $dop->slug);
    //                 $result[$i]['tanggal'] = dateTimeIndo($dop->created_at);
    //                 $result[$i]['desc'] = limitDescription($dop->deskripsi, 100);
    //                 $i++;
    //             }
    //         }
    //     } else {
    //         $jenis_pencarian = 'keyword';
    //         $q = PublikasiBerita::where('judul', 'like', '%' . $request->keyword . '%')
    //             ->orWhere('deskripsi', 'like', '%' . $request->keyword . '%')
    //             ->get();

    //         foreach ($q as $item) {
    //             $result[$i]['judul'] = $item->judul;
    //             $result[$i]['thumbnail'] = asset('uploads/berita/' . $item->thumbnail);
    //             $result[$i]['link_detail'] = route('publikasi.berita.detail', $item->slug);
    //             $result[$i]['tanggal'] = dateTimeIndo($item->created_at);
    //             $result[$i]['desc'] = limitDescription($item->deskripsi, 100);
    //             $i++;
    //         }

    //         $q = Acara::where('judul', 'like', '%' . $request->keyword . '%')
    //             ->orWhere('deskripsi', 'like', '%' . $request->keyword . '%')
    //             ->get();

    //         foreach ($q as $item) {
    //             $result[$i]['judul'] = $item->judul;
    //             $result[$i]['thumbnail'] = asset('uploads/event/' . $item->thumbnail);
    //             $result[$i]['link_detail'] = route('publikasi.event.detail', $item->slug);
    //             $result[$i]['tanggal'] = dateTimeIndo($item->created_at);
    //             $result[$i]['desc'] = limitDescription($item->deskripsi, 100);
    //             $i++;
    //         }

    //         $q = PublikasiTopSecret::where('judul', 'like', '%' . $request->keyword . '%')
    //             ->orWhere('deskripsi', 'like', '%' . $request->keyword . '%')
    //             ->get();

    //         foreach ($q as $item) {
    //             $result[$i]['judul'] = $item->judul;
    //             $result[$i]['thumbnail'] = asset('uploads/topsecret/' . $item->thumbnail);
    //             $result[$i]['link_detail'] = route('publikasi.top.detail', $item->slug);
    //             $result[$i]['tanggal'] = dateTimeIndo($item->created_at);
    //             $result[$i]['desc'] = limitDescription($item->deskripsi, 100);
    //             $i++;
    //         }

    //         $q = PublikasiDop::where('judul', 'like', '%' . $request->keyword . '%')
    //             ->orWhere('deskripsi', 'like', '%' . $request->keyword . '%')
    //             ->get();

    //         foreach ($q as $item) {
    //             $result[$i]['judul'] = $item->judul;
    //             $result[$i]['thumbnail'] = asset('uploads/dop/' . $item->thumbnail);
    //             $result[$i]['link_detail'] = route('publikasi.diskusi.detail', $item->slug);
    //             $result[$i]['tanggal'] = dateTimeIndo($item->created_at);
    //             $result[$i]['desc'] = limitDescription($item->deskripsi, 100);
    //             $i++;
    //         }

    //         $q = PublikasiWawancara::where('judul', 'like', '%' . $request->keyword . '%')
    //             ->orWhere('deskripsi', 'like', '%' . $request->keyword . '%')
    //             ->get();

    //         foreach ($q as $item) {
    //             $result[$i]['judul'] = $item->judul;
    //             $result[$i]['thumbnail'] = asset('uploads/wawancara/' . $item->thumbnail);
    //             $result[$i]['link_detail'] = route('publikasi.wawancara.detail', $item->slug);
    //             $result[$i]['tanggal'] = dateTimeIndo($item->created_at);
    //             $result[$i]['desc'] = limitDescription($item->deskripsi, 100);
    //             $i++;
    //         }
    //     }

    //     $data['jenis_pencarian'] = $jenis_pencarian;
    //     $data['tag'] = $request->tag;
    //     $data['keyword'] = $request->keyword;
    //     $data['result'] = $result;


    //     return view('fe.search_page', $data);
    // }


    public function search(Request $request)
    {
        $result = [];
        $resPresiden = []; // Untuk Presidenpedia
        $resKhazanah = []; // Untuk Khazanah
        $resOthers = [];   // Untuk Berita, Event, dll.

        $jenis_pencarian = 'keyword';
        $keyword = $request->keyword;
        $rawKeyword = $keyword;
        $keyword = strtolower($keyword);

        $keywordMap = [
            'sukarno'  => ['soekarno'],
            'soekarno' => ['sukarno'],
            'soeharto' => ['suharto'],
            'suharto'  => ['soeharto'],
        ];

        $keywords = [$keyword];
        if (isset($keywordMap[$keyword])) {
            $keywords = array_merge($keywords, $keywordMap[$keyword]);
        }

        $keywords = array_unique($keywords);
        $tag = $request->tag;

        if (isset($tag)) {
            $jenis_pencarian = 'tag';
            $q = PublikasiTag::where('tag', $tag)->get();
            foreach ($q as $item) {
                $model = null;
                $path = '';
                $route = '';

                switch ($item->jenis_publikasi) {
                    case 'jasa_presiden':
                        $model = PublikasiJasaPresiden::with('fotos')->find($item->publikasi_id);
                        $path = 'jaspres';
                        $route = 'publikasi.jaspres'; // karena route detail belum ada
                        break;
                    case 'topsecret':
                        $model = PublikasiTopSecret::find($item->publikasi_id);
                        $path = 'topsecret';
                        $route = 'publikasi.top.detail';
                        break;
                    case 'dop':
                        $model = PublikasiDop::find($item->publikasi_id);
                        $path = 'dop';
                        $route = 'publikasi.diskusi.detail';
                        break;
                    case 'wawancara':
                        $model = PublikasiWawancara::find($item->publikasi_id);
                        $path = 'wawancara';
                        $route = 'publikasi.wawancara.detail';
                        break;
                    case 'berita':
                        $model = PublikasiBerita::find($item->publikasi_id);
                        $path = 'berita';
                        $route = 'publikasi.berita.detail';
                        break;
                    case 'event':
                        $model = Acara::find($item->publikasi_id);
                        $path = 'event';
                        $route = 'publikasi.event.detail';
                        break;
                }

                if ($model) {
                    $thumbnail = asset('assets-fe/images-new/anri/logo-anri-new.png'); // fallback

                    // KHUSUS JASA PRESIDEN → ambil dari tabel foto
                    if ($item->jenis_publikasi === 'jasa_presiden') {
                        $foto = $model->fotos->first();

                        if ($foto && $foto->filename) {
                            $thumbnail = asset($foto->filename);
                        }
                    } else {
                        // selain jasa presiden (berita, event, dll)
                        $thumbnail = asset("uploads/$path/" . $model->thumbnail);
                    }

                    $resOthers[] = [
                        'judul' => $model->judul,
                        'thumbnail' => $thumbnail,
                        'link_detail' => route($route, $model->link_instagram ?? $model->slug),
                        'tanggal' => dateTimeIndo($model->created_at),
                        'desc' => $model->deskripsi,
                        'badges' => ucfirst($item->jenis_publikasi)
                    ];
                }
            }
        } else {
            if (!empty($keyword)) {
                // 1. Presidenpedia (Prioritas 1)
                $presidens = \App\Models\PresidenPedia::where(function ($query) use ($keywords) {
                    foreach ($keywords as $key) {
                        $query->orWhere('nama_presiden', 'like', "%$key%")
                            ->orWhere('pencarian', 'like', "%$key%");
                    }
                })->get();
                foreach ($presidens as $p) {
                    $resPresiden[] = [
                        'judul' => $p->nama_presiden,
                        'thumbnail' => asset("assets-fe/images-new/anri/logo-anri-new.png"),
                        'link_detail' => route('fe.presidenpedia.index', ['slug' => $p->slug]),
                        'tanggal' => '-',
                        'desc' => "Profil lengkap " . $p->nama_presiden,
                        'badges' => 'Presidenpedia'
                    ];
                }

                $subSubMenus = \App\Models\PresidenPediaSubMenuSub::where(function ($query) use ($keywords) {
                    foreach ($keywords as $key) {
                        $query->orWhere('konten', 'like', "%$key%")
                            ->orWhere('nama_menu', 'like', "%$key%");
                    }
                })->get();

                foreach ($subSubMenus as $ssm) {
                    $presiden = $ssm->submenu->presidenpedia ?? null;
                    if ($presiden) {
                        $resPresiden[] = [
                            'judul' => $ssm->nama_menu . " - " . $presiden->nama_presiden,
                            'thumbnail' => asset("assets-fe/images-new/anri/logo-anri-new.png"),
                            'link_detail' => route('fe.presidenpedia.index', ['slug' => $presiden->slug]),
                            'tanggal' => dateTimeIndo($ssm->created_at),
                            'desc' => $ssm->konten,
                            'badges' => 'Presidenpedia Content'
                        ];
                    }
                }

                // 2. Khazanah Arsip (Prioritas 2)
                $khazanah = \App\Models\KhazanahArsip::where(function ($query) use ($keywords) {
                    foreach ($keywords as $key) {
                        $query->orWhere('judul', 'like', "%$key%")
                            ->orWhere('deskripsi', 'like', "%$key%");
                    }
                })->get();

                foreach ($khazanah as $k) {
                    $resKhazanah[] = [
                        'judul' => $k->judul,
                        'thumbnail' => asset($k->thumbnail),
                        'link_detail' => route('arsip.khazanah.detail', $k->slug),
                        'tanggal' => dateTimeIndo($k->created_at),
                        'desc' => $k->deskripsi,
                        'badges' => 'Khazanah Arsip'
                    ];
                }

                $jaspres = PublikasiJasaPresiden::with('fotos')
                    ->where(function ($q) use ($keywords) {
                        foreach ($keywords as $key) {
                            $q->orWhere('judul', 'like', "%$key%")
                                ->orWhere('deskripsi', 'like', "%$key%");
                        }
                    })->get();

                foreach ($jaspres as $jp) {
                    $foto = $jp->fotos->first();

                    $thumbnail = $foto && $foto->filename
                        ? asset($foto->filename)
                        : asset('assets-fe/images-new/anri/logo-anri-new.png');

                    $resOthers[] = [
                        'judul' => $jp->judul,
                        'thumbnail' => $thumbnail,
                        'link_detail' => $jp->link_instagram ?? '#', // TANPA slug
                        'tanggal' => dateTimeIndo($jp->created_at),
                        'desc' => $jp->deskripsi,
                        'badges' => 'Jasa Presiden'
                    ];
                }

                // 3. Lain-lain (Prioritas 3)
                $tables = [
                    ['model' => new PublikasiTopSecret, 'path' => 'topsecret', 'route' => 'publikasi.top.detail', 'label' => 'Top Secret'],
                    ['model' => new PublikasiDop, 'path' => 'dop', 'route' => 'publikasi.diskusi.detail', 'label' => 'Diskusi Online'],
                    ['model' => new PublikasiWawancara, 'path' => 'wawancara', 'route' => 'publikasi.wawancara.detail', 'label' => 'Wawancara Sejarah Lisan'],
                    ['model' => new PublikasiBerita, 'path' => 'berita', 'route' => 'publikasi.berita.detail', 'label' => 'Berita'],
                    ['model' => new Acara, 'path' => 'event', 'route' => 'publikasi.event.detail', 'label' => 'Event'],
                ];

                foreach ($tables as $t) {
                    $items = $t['model']::where(function ($query) use ($keywords) {
                        foreach ($keywords as $key) {
                            $query->orWhere('judul', 'like', "%$key%")
                                ->orWhere('deskripsi', 'like', "%$key%");
                        }
                    })->get();

                    foreach ($items as $item) {
                        $resOthers[] = [
                            'judul' => $item->judul,
                            'thumbnail' => asset("uploads/{$t['path']}/" . $item->thumbnail),
                            'link_detail' => route($t['route'], $item->slug),
                            'tanggal' => dateTimeIndo($item->created_at),
                            'desc' => $item->deskripsi,
                            'badges' => $t['label']
                        ];
                    }
                }
            }
        }

        // --- PENGGABUNGAN SESUAI URUTAN PRIORITAS ---
        $result = array_merge($resPresiden, $resKhazanah, $resOthers);

        // --- PROSES MANUAL PAGINATION ---
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $itemCollection = collect($result);
        $perPage = 10;
        $currentPageItems = $itemCollection->slice(($currentPage * $perPage) - $perPage, $perPage)->all();

        $paginatedResult = new LengthAwarePaginator($currentPageItems, count($itemCollection), $perPage);
        $paginatedResult->setPath(config('app.url') . '/' . $request->path());
        $paginatedResult->appends($request->all());

        $data = [
            'jenis_pencarian' => $jenis_pencarian,
            'tag' => $tag,
            'keyword' => $keyword,
            'result' => $paginatedResult,
            'link_paginate' => $paginatedResult->links('fe.pages.custom_paging_2')->render()
        ];

        if ($request->ajax()) {
            return response()->json([
                'view_list' => view('fe.search_page', $data)->render(),
                'pagination' => $data['link_paginate']
            ]);
        }

        return view('fe.search_page', $data);
    }

    public function renderFlipbook(Request $request)
    {
        $filePath = $request->file_path;
        $flipbook = renderFlipbook($filePath);

        $data['flipbook'] = $flipbook;
        $data['html'] = view('fe.pages.arsipkepres._flippage', $data)->render();

        return response()->json($data);
    }

    public function pageFlipbook(Request $request)
    {
        $filePath = $request->file_path;
        $data['dokumen'] = $filePath;
        return view('fe.page_flipbook', $data);
    }

    public function pageTimeLine(Request $request)
    {
        $jenis = $request->jenis;
        if ($jenis == 'submenu') {
            $menu = PresidenPediaSubMenu::find($request->menu_id);
        } else {
            $menu = PresidenPediaSubMenuSub::find($request->menu_id);
        }
        $data['timeline'] = $menu->timeline;
        return view('fe.page_timeline', $data);
    }

    public function pageArsipHariIni(Request $request)
    {
        $id = $request->id;
        $data = PameranArsipHariIni::find($id);
        $fotoWithPaginate = PameranArsipHariIniFoto::where('parent_id', $id)->paginate(8);
        $fotoPerPage = 8;
        $paginates = $fotoWithPaginate->links('fe.pages.custom_paging_2')->render();
        return view('fe.page_arsip', compact('data', 'fotoWithPaginate', 'paginates', 'fotoPerPage'));
    }

    public function pageJasaPresiden(Request $request)
    {
        $id = $request->id;
        $data = PublikasiJasaPresiden::find($id);
        $foto = PublikasiJasaPresidenFoto::where('publikasi_jasa_presiden_id', $id)->paginate(8);
        $link_paginate = $foto->links('fe.pages.custom_paging_2')->render();
        return view('fe.page_jasa_presiden', compact('data', 'foto', 'link_paginate'));
    }

    public function index()
    {
        $data['slider'] = CmsSlider::where('is_active', 1)->take(5)->get();
        $layanan = CmsLayananUnggulan::all();
        $data['visitor'] = Visitor::count();

        // layanan dibagi per 3 item
        $data['layanan'] = array_chunk($layanan->toArray(), 3);


        $lastEvent = Acara::where('is_active', 1)->orderBy('created_at', 'desc')->first();
        $lastTopSecret = PublikasiTopSecret::where('is_active', 1)->orderBy('created_at', 'desc')->first();
        $lastDiskusiOnline = PublikasiDop::where('is_active', 1)->orderBy('created_at', 'desc')->first();
        $lastWawancara = PublikasiWawancara::where('is_active', 1)->orderBy('created_at', 'desc')->first();


        $data['publikasi_terbaru'] = [];

        if ($lastEvent) {
            $data['publikasi_terbaru'][] = [
                'judul' => $lastEvent->judul,
                'thumbnail' => asset('uploads/event/' . $lastEvent->thumbnail),
                'link_detail' => route('publikasi.event.detail', $lastEvent->slug),
                'tanggal' => dateTimeIndo($lastEvent->created_at),
                'desc' => limitDescription($lastEvent->deskripsi, 100),
                'badge' => 'Event'
            ];
        }

        if ($lastTopSecret) {
            $data['publikasi_terbaru'][] = [
                'judul' => $lastTopSecret->judul,
                'thumbnail' => asset('uploads/topsecret/' . $lastTopSecret->thumbnail),
                'link_detail' => route('publikasi.top.detail', $lastTopSecret->slug),
                'tanggal' => dateTimeIndo($lastTopSecret->created_at),
                'desc' => limitDescription($lastTopSecret->deskripsi, 100),
                'badge' => 'Top Secret'
            ];
        }

        if ($lastDiskusiOnline) {
            $data['publikasi_terbaru'][] = [
                'judul' => $lastDiskusiOnline->judul,
                'thumbnail' => asset('uploads/dop/' . $lastDiskusiOnline->thumbnail),
                'link_detail' => route('publikasi.diskusi.detail', $lastDiskusiOnline->slug),
                'tanggal' => dateTimeIndo($lastDiskusiOnline->created_at),
                'desc' => limitDescription($lastDiskusiOnline->deskripsi, 100),
                'badge' => 'Diskusi'
            ];
        }

        if ($lastWawancara) {
            $data['publikasi_terbaru'][] = [
                'judul' => $lastWawancara->judul,
                'thumbnail' => asset('uploads/wawancara/' . $lastWawancara->thumbnail),
                'link_detail' => route('publikasi.wawancara.detail', $lastWawancara->slug),
                'tanggal' => dateTimeIndo($lastWawancara->created_at),
                'desc' => limitDescription($lastWawancara->deskripsi, 100),
                'badge' => 'Sejarah Lisan'
            ];
        }

        $data['link_terkait'] = array_chunk(CmsLinkTerkait::where('is_active', 1)->get()->toArray(), 6);
        $data['faq'] = CmsFaq::where('is_active', 1)->take(5)->get();
        $data['jasa_presiden'] = PublikasiJasaPresiden::where('is_active', 1)->take(20)->get();

        return view('fe.pages.home', $data);
    }

    public function indexProfileAbout()
    {
        $data['about'] = CMSProfile::find(1);
        return view('fe.pages.profil.about', $data);
    }

    public function indexProfileStruktur()
    {
        $data['data'] = CMSStrukturOrganisasi::find(1);
        return view('fe.pages.profil.struktur', $data);
    }

    public function indexArsipKhazanah()
    {

        return view('fe.pages.arsipkepres.khazanah');
    }

    public function dataDaftarArsipKhazanah(Request $request)
    {
        $isdata = true;
        if ($isdata) {
            $datas = KhazanahArsip::query();

            if (isset($request->keyword)) {
                $keyword = $request->keyword;
                $datas->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            }

            $datas = $datas->where('is_active', 1)
                ->where('jenis', 'daftar')
                ->orderBy('created_at','desc')
                ->paginate(6);

            $data['items'] = $datas;
            $data['view_list'] = view('fe.pages.arsipkepres.data_khazanah', $data)->render();
            $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

            return response()->json($data);
        }
    }

    public function dataInventarisArsipKhazanah(Request $request)
    {
        $isdata = true;
        if ($isdata) {
            $datas = KhazanahArsip::query();

            if (isset($request->keyword)) {
                $keyword = $request->keyword;
                $datas->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            }

            $datas = $datas->where('is_active', 1)
                ->where('jenis', 'inventaris')
                ->orderBy('created_at', 'desc')
                ->paginate(6);

            $data['items'] = $datas;
            $data['view_list'] = view('fe.pages.arsipkepres.data_khazanah', $data)->render();
            $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

            return response()->json($data);
        }
    }

    public function dataGuideArsipKhazanah(Request $request)
    {
        $isdata = true;
        if ($isdata) {
            $datas = KhazanahArsip::query();

            if (isset($request->keyword)) {
                $keyword = $request->keyword;
                $datas->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            }

            $datas = $datas->where('is_active', 1)
                ->where('jenis', 'guide')
                ->orderBy('created_at', 'desc')
                ->paginate(6);

            $data['items'] = $datas;
            $data['view_list'] = view('fe.pages.arsipkepres.data_khazanah', $data)->render();
            $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

            return response()->json($data);
        }
    }

    public function detailArsipKhazanah($slug)
    {
        $data['data'] = KhazanahArsip::where('slug', $slug)->first();
        return view('fe.pages.arsipkepres.detail_khazanah', $data);
    }

    public function indexSumberBantu()
    {
        return view('fe.pages.arsipkepres.sumber');
    }

    public function dataSumberBantu(Request $request)
    {
        $isdata = true;
        if ($isdata) {
            $datas = NaskahSumber::query();

            if (isset($request->keyword)) {
                $keyword = $request->keyword;
                $datas->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            }

            $datas = $datas->where('is_active', 1)->where('kategori', 'naskah-sumber')->orderBy('created_at', 'desc')->paginate(6);

            $data['items'] = $datas;
            $data['view_list'] = view('fe.pages.arsipkepres.data_sumber', $data)->render();
            $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

            return response()->json($data);
        }
    }

    public function detailArsip($slug)
    {
        $data['data'] = NaskahSumber::where('slug', $slug)->first();
        return view('fe.pages.arsipkepres.detail_arsip', $data);
    }

    public function indexKatalog()
    {
        return view('fe.pages.arsipkepres.katalog');
    }

    public function dataKatalog(Request $request)
    {
        $isdata = true;
        if ($isdata) {
            $datas = NaskahSumber::query();

            if (isset($request->keyword)) {
                $keyword = $request->keyword;
                $datas->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            }

            $datas = $datas->where('is_active', 1)->where('kategori', 'katalog')->orderBy('created_at', 'desc')->paginate(6);

            $data['items'] = $datas;
            $data['view_list'] = view('fe.pages.arsipkepres.data_katalog', $data)->render();
            $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

            return response()->json($data);
        }
    }

    public function detailKatalog($slug)
    {
        $data['data'] = NaskahSumber::where('slug', $slug)->first();
        return view('fe.pages.arsipkepres.detail_katalog', $data);
    }

    public function sumberArsipFlip($slug)
    {


        $data = NaskahSumber::where('slug', $slug)->first();

        if (!$data) return abort(404);

        $file = asset('storage/' . $data->dokumen);
        return view('home.publikasi.view_pdf', compact('file', 'title'));
    }

    public function dataSaranaBantu(Request $request)
    {
        $isdata = true;
        if ($isdata) {
            $datas = SaranaBantuTemu::query();

            if (isset($request->keyword)) {
                $keyword = $request->keyword;
                $datas->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            }

            $datas = $datas->where('is_active', 1)->paginate(5);

            $data['items'] = $datas;
            $data['view_list'] = view('fe.pages.arsipkepres.data_sarana', $data)->render();
            $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

            return response()->json($data);
        }
    }

    public function indexSaranaBantu()
    {
        return view('fe.pages.arsipkepres.sarana');
    }

    public function indexBerita()
    {
        $shuffleBerita = PublikasiBerita::where('is_active', 1)->inRandomOrder()->limit(5)->get();
        $data['shuffleBerita'] = $shuffleBerita;
        return view('fe.pages.publikasi.berita', $data);
    }

    public function dataBerita(Request $request)
    {
        $isdata = true;
        if ($isdata) {
            $datas = PublikasiBerita::query();

            if (isset($request->keyword)) {
                $keyword = $request->keyword;
                $datas->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            }

            $datas = $datas->where('is_active', 1)->orderBy('tanggal_berita', 'desc')->paginate(5);
            $datas->onEachSide(1);

            $data['items'] = $datas;
            $data['view_list'] = view('fe.pages.publikasi.data_berita', $data)->render();
            $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

            return response()->json($data);
        }
    }

    public function dataBeritaHome()
    {
        $data['items'] = PublikasiBerita::where('is_active', 1)->orderBy('created_at', 'desc')->paginate(3);
        $data['list'] = view('fe.pages.publikasi.data_berita_home', $data)->render();
        $data['pagination'] = $data['items']->links('fe.pages.custom_paging_home')->render();
        return response()->json($data);
    }

    public function indexKontak()
    {
        $data['maps'] = CmsHubungiKami::where('flag', 'maps')->first();
        $data['email'] = CmsHubungiKami::where('flag', 'email')->first();
        $data['telp'] = CmsHubungiKami::where('flag', 'telp')->first();
        $data['alamat'] = CmsHubungiKami::where('flag', 'alamat')->first();
        $data['jam_kerja'] = CmsHubungiKami::where('flag', 'jam_kerja')->first();
        return view('fe.pages.profil.kontak', $data);
    }

    public function detailBerita($slug)
    {
        $data['data'] = PublikasiBerita::where('slug', $slug)->first();
        // count view
        $berita = PublikasiBerita::find($data['data']->id);
        $berita->visit = $berita->visit + 1;
        $berita->save();
        return view('fe.pages.publikasi.detail_berita', $data);
    }

    public function indexEvent()
    {
        $shuffleData = Acara::where('is_active', 1)->inRandomOrder()->limit(5)->get();
        $data['shuffleData'] = $shuffleData;
        return view('fe.pages.publikasi.event', $data);
    }

    public function dataEvent(Request $request)
    {
        $isdata = true;
        if ($isdata) {
            $datas = Acara::query();

            if (isset($request->keyword)) {
                $keyword = $request->keyword;
                $datas->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            }

            $datas = $datas->where('is_active', 1)->orderBy('tanggal_acara', 'desc')->paginate(5);

            $data['items'] = $datas;
            $data['view_list'] = view('fe.pages.publikasi.event_data', $data)->render();
            $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

            return response()->json($data);
        }
    }

    public function detailEvent($slug)
    {
        $data['data'] = Acara::where('slug', $slug)->first();
        return view('fe.pages.publikasi.event_detail', $data);
    }

    public function indexJaspres()
    {
        return view('fe.pages.publikasi.jasa_presiden');
    }

    public function dataJaspres(Request $request)
    {
        // Menggunakan with('fotos') agar relasi foto terangkut
        $query = PublikasiJasaPresiden::with('fotos');

        if ($request->keyword) {
            $keywords = explode(' ', trim($request->keyword));

            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->where(function ($sub) use ($word) {
                        $sub->where('judul', 'like', '%' . $word . '%')
                            ->orWhere('deskripsi', 'like', '%' . $word . '%');
                    });
                }
            });
        }

        $datas = $query->where('is_active', 1)->orderBy('created_at', 'desc')->paginate(6);

        $data['items'] = $datas;
        $data['view_list'] = view('fe.pages.publikasi.jasa_presiden_data', $data)->render();
        $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

        return response()->json($data);
    }

    public function detailJaspres($id)
    {
        // Cari berdasarkan ID
        $data['data'] = PublikasiJasaPresiden::findOrFail($id);
        return view('fe.pages.publikasi.jasa_presiden_detail', $data);
    }
    public function indexTop()
    {
        return view('fe.pages.publikasi.top');
    }

    public function dataTop(Request $request)
    {
        $isdata = true;
        if ($isdata) {
            $datas = PublikasiTopSecret::query();

            if (isset($request->keyword)) {
                $keyword = $request->keyword;
                $datas->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            }

            $datas = $datas->where('is_active', 1)->orderBy('created_at','desc')->paginate(5);

            $data['items'] = $datas;
            $data['view_list'] = view('fe.pages.publikasi.top_data', $data)->render();
            $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

            return response()->json($data);
        }
    }

    public function detailTop($slug)
    {
        $data['data'] = PublikasiTopSecret::where('slug', $slug)->first();
        return view('fe.pages.publikasi.top_detail', $data);
    }

    public function indexDiskusi()
    {
        return view('fe.pages.publikasi.diskusi');
    }

    public function dataDiskusi(Request $request)
    {
        $isdata = true;
        if ($isdata) {
            $datas = PublikasiDop::query();

            if (isset($request->keyword)) {
                $keyword = $request->keyword;
                $datas->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            }

            $datas = $datas->where('is_active', 1)->orderBy('created_at', 'desc')->paginate(5);

            $data['items'] = $datas;
            $data['view_list'] = view('fe.pages.publikasi.diskusi_data', $data)->render();
            $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

            return response()->json($data);
        }
    }

    public function detailDiskusi($slug)
    {
        $data['data'] = PublikasiDop::where('slug', $slug)->first();
        return view('fe.pages.publikasi.diskusi_detail', $data);
    }

    public function indexWawancara()
    {
        return view('fe.pages.publikasi.wawancara');
    }

    public function dataWawancara(Request $request)
    {
        $isdata = true;
        if ($isdata) {
            $datas = PublikasiWawancara::query();

            if (isset($request->keyword)) {
                $keyword = $request->keyword;
                $datas->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            }

            $datas = $datas->where('is_active', 1)->orderBy('created_at', 'desc')->paginate(5);

            $data['items'] = $datas;
            $data['view_list'] = view('fe.pages.publikasi.wawancara_data', $data)->render();
            $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

            return response()->json($data);
        }
    }

    public function detailWawancara($slug)
    {
        $data['data'] = PublikasiWawancara::where('slug', $slug)->first();
        return view('fe.pages.publikasi.wawancara_detail', $data);
    }

    public function indexPameranSoekarno()
    {
        $data['data'] = PameranArsipSoekarno::find(1);
        return view('fe.pages.publikasi.pameran_soekarno', $data);
    }

    public function indexArsipHariIni()
    {
        $data['data'] = PameranArsipHariIni::where('is_active', 1)->orderBy('id', 'asc')->paginate(2);
        $data['link_paginate'] = $data['data']->links('fe.pages.custom_paging')->render();
        return view('fe.pages.pameran_arsip.pameran_arsip_hari_ini', $data);
    }

    public function indexCagarBudaya()
    {
        return view('fe.pages.pameran_arsip.pameran_arsip_cagar_budaya');
    }

    public function dataCagarBudaya(Request $request)
    {
        $isdata = true;
        if ($isdata) {
            $datas = PameranArsipCagarBudaya::query();

            if (isset($request->keyword)) {
                $keyword = $request->keyword;
                $datas->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            }

            $datas = $datas->where('is_active', 1)->orderBy('created_at','desc')->paginate(10);

            $data['items'] = $datas;
            $data['view_list'] = view('fe.pages.pameran_arsip.pameran_arsip_cagar_budaya_data', $data)->render();
            $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

            return response()->json($data);
        }
    }

    public function detailCagarBudaya($slug)
    {
        $data['data'] = PameranArsipCagarBudaya::where('slug', $slug)->first();
        return view('fe.pages.pameran_arsip.pameran_arsip_cagar_budaya_detail', $data);
    }


    public function indexPresidenpedia(Request $request)
    {

        $data['listPresiden'] = Cache::remember('list_presiden_dropdown', 3600, function () {
            return PresidenPedia::select('nama_presiden', 'slug')->orderBy('sort', 'asc')->get();
        });


        $slug = $request->query('slug') ?? $data['listPresiden']->first()?->slug;

        if (!$slug) {
            return view('errors.404');
        }


        $data['data'] = Cache::remember("presiden_detail_{$slug}", 3600, function () use ($slug) {
            return PresidenPedia::where('slug', $slug)->first();
        });

        if (!$data['data']) {
            abort(404);
        }

        $data['activeSlug'] = $slug;

        return view('fe.pages.presidenpedia.index', $data);
    }

    public function postDropdown(Request $request)
    {
        // Ambil slug dari POST request body
        $newSlug = $request->input('slug');

        // Redirect ke fungsi GET indexPresidenpedia
        // Ini akan membersihkan URL dan hanya menyisakan parameter slug di query string.
        return redirect()->route('fe.presidenpedia.index', ['slug' => $newSlug]);
    }

    public function storeKontribusi(Request $request)
    {
        $validateData = Validator::make($request->all(), [
            'judul' => 'required',
            'content' => 'required',
            'thumbnail' => 'required|image|mimes:png,jpg|max:2048',
            'dokumen' => 'required|mimes:pdf|max:20000',
        ], [
            'judul.required' => 'Judul tidak boleh kosong',
            'content.required' => 'Konten tidak boleh kosong',
            'thumbnail.required' => 'Thumbnail tidak boleh kosong',
            'thumbnail.image' => 'Thumbnail harus berupa gambar',
            'thumbnail.mimes' => 'Thumbnail harus berupa gambar dengan format png atau jpg',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2MB',
            'dokumen.required' => 'Dokumen tidak boleh kosong',
            'dokumen.mimes' => 'Dokumen harus berupa file pdf',
            'dokumen.max' => 'Ukuran dokumen maksimal 20MB',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $new = new KontenKontribusiMasyarakat();
        $new->judul = $request->judul;
        $new->deskripsi = $request->content;
        $new->slug = \Str::slug($request->judul);
        $new->status = 'pending';
        $new->created_by = Auth::user()->id;

        if ($request->hasFile('thumbnail')) {
            // check folder exists
            if (!file_exists('uploads/kontribusi_masyarakat/thumbnail')) {
                mkdir('uploads/kontribusi_masyarakat/thumbnail', 0777, true);
            }

            $file = $request->file('thumbnail');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move('uploads/kontribusi_masyarakat/thumbnail', $filename);
            $new->thumbnail = $filename;
        }

        if ($request->hasFile('dokumen')) {
            // check folder exists
            if (!file_exists('uploads/kontribusi_masyarakat/dokumen')) {
                mkdir('uploads/kontribusi_masyarakat/dokumen', 0777, true);
            }

            $file = $request->file('dokumen');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(
                'uploads/kontribusi_masyarakat/dokumen',
                $filename
            );
            $new->dokumen = $filename;
        }

        $new->save();

        $riwayat = new KontenKontribusiMasyarakatStatus();
        $riwayat->konten_id = $new->id;
        $riwayat->status = 'pending';
        $riwayat->user_id = Auth::user()->id;
        $riwayat->save();

        return redirect()->back()->with('success', 'Artikel Berhasil di ajukan, silahkan cek status pengajuan di menu Riwayat Kontribusi Masyarakat');
    }

    public function getDataKontribusi()
    {
        $q = KontenKontribusiMasyarakat::where('created_by', Auth::user()->id)
            ->with('user', 'user_approve') // Memuat relasi
            ->get();

        return DataTables::of($q)
            ->editColumn('status', function ($query) {
                // Menggunakan kelas Tailwind CSS untuk status
                if ($query->status == 'pending') {
                    return '<span class="text-yellow-500">Menunggu Di Verifikasi</span>';
                } else if ($query->status == 'approved') {
                    return '<span class="text-green-600">Di Setujui</span>';
                } else if ($query->status == 'rejected') {
                    return '<span class="text-red-500">Di Tolak</span>';
                } else if ($query->status == 'publish') {
                    // Menggunakan link biru seperti di JS Anda
                    return '<a href="#" class="text-blue-600 hover:text-blue-800">Dipublish</a>';
                } else if ($query->status == 'unpublish') {
                    return '<span class="text-gray-500">Draft</span>';
                }
                return '<span class="text-gray-600">N/A</span>';
            })

            ->editColumn('thumbnail', function ($query) {
                // Menggunakan kelas Tailwind CSS untuk styling gambar
                if ($query->thumbnail) {
                    $url = asset('uploads/kontribusi_masyarakat/thumbnail/' . $query->thumbnail);
                    return '<img src="' . $url . '" alt="Thumbnail" class="w-16 h-10 object-cover rounded-sm">';
                }
                // Mengembalikan div abu-abu jika tidak ada gambar (sesuai logika JS sebelumnya)
                return '<div class="w-16 h-10 bg-gray-200 rounded-sm"></div>';
            })

            ->editColumn('tanggal_diajukan', function ($query) {
                return dateTimeIndo($query->created_at);
            })

            // Kolom 'Judul Artikel' sudah default: $query->judul

            // Kolom 'Di Verifikasi Oleh'
            ->addColumn('approved_by', function ($query) {
                return optional($query->user_approve)->name ?? '-';
            })

            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";

                // Tombol Aksi dengan Ikon Mata SVG dan kelas Tailwind CSS
                $btn = '<button type="button" class="flex items-center text-sm px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md border border-gray-300" onclick="detailKontribusi(' . $encryptId . ')">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                <span>Detail</span>
            </button>';
                return $btn;
            })
            ->rawColumns(['thumbnail', 'aksi', 'status']) // WAJIB: memberitahu DataTables bahwa kolom ini berisi HTML
            ->addIndexColumn()
            ->make(true);
    }

    public function indexMekanisme()
    {
        $data['data'] = LayananPublikMekanisme::find(1);
        return view('fe.pages.layanan-publik.mekanisme.index', $data);
    }

    public function indexPameranArsip()
    {
        return view('fe.pages.kontribusi-masyarakat.pameran.index');
    }

    public function dataPameranArsip(Request $request)
    {
        $isdata = true;
        if ($isdata) {
            $datas = KontenKontribusiMasyarakat::query();

            if (isset($request->keyword)) {
                $keyword = $request->keyword;
                $datas->where(function ($query) use ($keyword) {
                    $query->where('judul', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            }

            $datas = $datas->where('status', 'publish')->orderBy('created_at','desc')->paginate(5);

            $data['items'] = $datas;
            $data['view_list'] = view('fe.pages.kontribusi-masyarakat.pameran.data', $data)->render();
            $data['pagination'] = $datas->links('fe.pages.custom_paging')->render();

            return response()->json($data);
        }
    }

    public function detailPameranArsip($slug)
    {
        $data['data'] = KontenKontribusiMasyarakat::where('slug', $slug)->first();
        return view('fe.pages.kontribusi-masyarakat.pameran.detail', $data);
    }

    public function indexKunjungan()
    {
        $data['shuffleData'] = PublikasiBerita::where('is_active', 1)->inRandomOrder()->limit(5)->get();
        $data['tempatKunjungan'] = LayananPublikTempatKunjungan::all();
        return view('fe.pages.layanan-publik.kunjungan.index', $data);
    }

    public function storeKunjungan(Request $request)
    {
        // Tetap perlu melakukan validasi di back-end untuk alasan keamanan dan keandalan data.
        $validateData = Validator::make($request->all(), [
            'tanggal_kunjungan' => 'required',
            'waktu_kunjungan' => 'required',
            'tujuan_kunjungan' => 'required',
            'kegiatan_kunjungan' => 'required',
            'tujuan_lainnya' => 'required_if:kegiatan_kunjungan,lainnya',
            'nama_institusi' => 'required',
            'jumlah_pengunjung' => 'required|numeric|min:1',

        ], [
            'tanggal_kunjungan.required' => 'Tanggal Kunjungan belum dipilih',
            'waktu_kunjungan.required' => 'Sesi Kunjungan harus diisi',
            'tujuan_kunjungan.required' => 'Tujuan Kunjungan harus diisi',
            'kegiatan_kunjungan.required' => 'Kegiatan Kunjungan harus diisi',
            'tujuan_lainnya.required_if' => 'Mohon isi detail Tujuan Lainnya',
            'nama_institusi.required' => 'Nama Institusi tidak boleh kosong',
            'jumlah_pengunjung.required' => 'Jumlah Pengunjung tidak boleh kosong',
            'jumlah_pengunjung.numeric' => 'Jumlah Pengunjung harus berupa angka',
            'jumlah_pengunjung.min' => 'Jumlah Pengunjung minimal 1 orang',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        if (!auth()->user()->is_active) {
        return redirect()->back()->with('error', 'Akun Anda belum diverifikasi. Silakan tunggu verifikasi dari admin sebelum mengajukan jadwal kunjungan.');
        }


        // 1. Batas Kuota per sesi
        $limitKuota = 100;

        // 2. Total approved pada sesi yang dipilih
        $totalApproved = LayananPublikKunjungan::where('tanggal_kunjungan', $request->tanggal_kunjungan)
            ->where('waktu_kunjungan', $request->waktu_kunjungan)
            ->where('status', 'approved')
            ->sum('jumlah_pengunjung');

        // 3. Sisa kuota sesi yang dipilih
        $sisaKuota = $limitKuota - $totalApproved;

        // 4. Jumlah pengajuan baru
        $pengajuanBaru = (int) $request->jumlah_pengunjung;

        // 5. Jika melebihi kuota
        if ($pengajuanBaru > $sisaKuota) {

            $sesiDipilih = $request->waktu_kunjungan;
            $sesiAlternatif = $sesiDipilih === 'pagi' ? 'siang' : 'pagi';

            // Total approved sesi alternatif
            $totalApprovedAlternatif = LayananPublikKunjungan::where('tanggal_kunjungan', $request->tanggal_kunjungan)
                ->where('waktu_kunjungan', $sesiAlternatif)
                ->where('status', 'approved')
                ->sum('jumlah_pengunjung');

            // Sisa kuota sesi alternatif
            $sisaKuotaAlternatif = $limitKuota - $totalApprovedAlternatif;

            // =============================
            // SKENARIO 1
            // Dua sesi sama-sama tidak cukup
            // =============================
            if ($sisaKuota < $pengajuanBaru && $sisaKuotaAlternatif < $pengajuanBaru) {

                $pesanError = "Mohon maaf, kuota kunjungan untuk Sesi " . ucfirst($sesiDipilih) .
                    " dan Sesi " . ucfirst($sesiAlternatif) .
                    " pada tanggal tersebut sudah penuh atau tidak mencukupi. Silakan memilih tanggal kunjungan yang lain.";
            }
            // =============================
            // SKENARIO 2
            // Sesi dipilih penuh, sesi alternatif masih tersedia
            // =============================
            else {

                if ($sisaKuota <= 0) {
                    $pesanError = "Mohon maaf, kuota kunjungan untuk Sesi " . ucfirst($sesiDipilih) .
                        " pada tanggal tersebut sudah penuh.";
                } else {
                    $pesanError = "Mohon maaf, kuota tersisa untuk Sesi " . ucfirst($sesiDipilih) .
                        " hanya tersedia {$sisaKuota} orang. Pengajuan Anda ({$pengajuanBaru} orang) melebihi kapasitas.";
                }

                $pesanError .= " Kuota Sesi " . ucfirst($sesiAlternatif) .
                    " masih tersedia {$sisaKuotaAlternatif} orang. Silakan mendaftar pada sesi tersebut atau memilih tanggal lain.";
            }

            return redirect()->back()
                ->with('error', $pesanError)
                ->withInput();
        }

        //Cek Validasi Apakah user sudah login atau punya akun
        //Kalo tidak punya akun tampilkan pesan
        $new = new LayananPublikKunjungan();
        if (Auth::check()) {
            $new->user_id = Auth::user()->id;
            $new->nama_institusi = Auth::user()->name;
            $new->status = 'pending';
        } else {
            return redirect()->back()->with('error', 'Maaf, Daftarkan akunmu dahulu ya sebelum membuat jadwal kunjungan');
        }

        $new->tanggal_kunjungan = $request->tanggal_kunjungan;
        $new->waktu_kunjungan = $request->waktu_kunjungan;
        $new->tempat_id = $request->tujuan_kunjungan;
        $new->kegiatan = $request->kegiatan_kunjungan;
        $new->tujuan_lainnya = $request->tujuan_lainnya;
        $new->jumlah_pengunjung = $request->jumlah_pengunjung;
        $new->nama_institusi = $request->nama_institusi;

        $new->save();

        // send email to dummy email psas.presiden@gmail.com
        $email = 'psas.presiden@gmail.com';
        $hariAngka = date('N', strtotime($new->tanggal_kunjungan));
        $waktuInput = $new->waktu_kunjungan; // 'pagi' atau 'siang'

        // Logika penentuan jam
        if ($hariAngka == 5) {
            $jamDetail = ($waktuInput == 'pagi') ? 'Pagi (09.00 - 11.00 WIB)' : 'Siang (13.30 - 15.00 WIB)';
        } else {
            $jamDetail = ($waktuInput == 'pagi') ? 'Pagi (09.00 - 12.00 WIB)' : 'Siang (13.00 - 15.00 WIB)';
        }

        $data = [
            'nama_institusi'    => $new->nama_institusi,
            'tanggal_kunjungan' => $new->tanggal_kunjungan,
            'waktu_kunjungan'   => $jamDetail, // Menggunakan variabel yang sudah diproses di atas
            'tujuan_kunjungan'  => $new->tempat->nama,
            'kegiatan_kunjungan' => $new->kegiatan == 'lainnya' ?  $new->kegiatan . '-' . $new->tujuan_lainnya : $new->kegiatan,
        ];


        try {
            Mail::send('email.kunjungan', $data, function ($m) use ($email) {
                $m->to($email, 'Admin')->subject('Permohonan Kunjungan Baru');
            });
        } catch (\Throwable $th) {
        }

        return redirect()->back()->with('success', 'Permohonan Kunjungan berhasil diajukan, silahkan cek status pengajuan di menu Akun Saya -> Riwayat Kunjungan');
    }

    public function storeSaran(Request $request)
    {
        $validateData = Validator::make($request->all(), [
            'nama' => 'required',
            'email' => 'required|email',
            'pesan' => 'required|min:10',

        ], [
            'nama.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email tidak valid',
            'pesan.required' => 'Pesan tidak boleh kosong',
            'pesan.min' => 'Pesan minimal 10 karakter',

        ]);

        if ($validateData->fails()) {
            //return redirect()->back()->withErrors($validateData)->withInput();
            return response()->json(['status' => 'error', 'message' => $validateData->errors()->first()]);
        }

        $new = new CmsKritikSaran();
        $new->nama = $request->nama;
        $new->email = $request->email;
        $new->pesan = $request->pesan;
        $new->save();

        //return redirect()->back()->with('success', 'Pesan berhasil dikirim, Terima kasih atas kritik dan saran yang diberikan');

        return response()->json(['status' => 'success', 'message' => 'Pesan berhasil dikirim, Terima kasih atas kritik dan saran yang diberikan']);
    }

    public function indexArsipTetapSoekarno()
    {
        $data['data'] = PameranArsipTetapSoekarno::find(1);
        $data['foto'] = PameranArsipTetapSoekarnoFoto::all();
        return view('fe.pages.pameran_arsip.arsip_tetap', $data);
    }

    public function indexPermintaanStudi()
    {
        return view('fe.pages.layanan-publik.permintaan-studi.index');
    }

    public function storePermintaanStudi(Request $request)
    {
        $validateData = Validator::make($request->all(), [
            'keperluan_studi' => 'required',

        ], [
            'keperluan_studi.required' => 'Keperluan Studi tidak boleh kosong',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        if (!auth()->user()->is_active) {
        return redirect()->back()->with('error', 'Akun Anda belum diverifikasi. Silakan tunggu verifikasi dari admin sebelum mengajukan permintaan studi.');
        }

        $new = new PermintaanStudi();
        $new->user_id = auth()->user()->id;
        $new->keperluan_studi = $request->keperluan_studi;
        $new->save();
        return redirect()->back()->with('success', 'Permintaan Studi berhasil diajukan, kami akan menghubungi anda melalui email yang telah diberikan');
    }
}
