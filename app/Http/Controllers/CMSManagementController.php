<?php

namespace App\Http\Controllers;

use App\Models\AppMenuFe;
use App\Models\CmsFaq;
use App\Models\CmsFooter;
use App\Models\CmsHubungiKami;
use App\Models\CmsKritikSaran;
use App\Models\CmsLayananUnggulan;
use App\Models\CmsLinkTerkait;
use App\Models\CmsLogo;
use App\Models\CMSProfile;
use App\Models\CmsSlider;
use App\Models\CMSStrukturOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class CMSManagementController extends Controller
{
    public function indexMenu()
    {
        return view('pages.cms.menu.index');
    }

    public function indexSlider()
    {
        // $data['menu'] = AppMenuFe::orderBy('sort', 'asc')->get();
        return view('pages.cms.slider.index');
    }

    public function getDataMenu()
    {
        $appMenuFe = AppMenuFe::orderBy('sort', 'asc')->whereNull('parent_id')->get();
        $data['menu'] = $appMenuFe;
        $data['view'] = view('pages.cms.menu._data', $data)->render();
        return response()->json($data);
    }

    public function editMenu($id)
    {
        $data['menu'] = AppMenuFe::find($id);
        $data['view'] = view('pages.cms.menu._edit', $data)->render();
        return response()->json($data);
    }
    

    public function sortMenu(Request $request)
    {
        $sort = $request->type;
        $data = AppMenuFe::find($request->id);
        if ($sort == 'up') {
            $data->sort = $data->sort - 1;
            $dataUp = AppMenuFe::where('sort', $data->sort)->first();
            $dataUp->sort = $dataUp->sort + 1;
            $dataUp->save();
        } else {
            $data->sort = $data->sort + 1;

            $dataDown = AppMenuFe::where('sort', $data->sort)->first();
            $dataDown->sort = $dataDown->sort - 1;
            $dataDown->save();
        }

        $data->save();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil diupdate']);
    }

    public function sortMenuSub(Request $request)
    {
        $sort = $request->type;
        $data = AppMenuFe::find($request->id);
        $parent_id = $data->parent_id;
        if ($sort == 'up') {
            $data->sort = $data->sort - 1;
            $dataUp = AppMenuFe::where('sort', $data->sort)->where('parent_id', $parent_id)->first();
            $dataUp->sort = $dataUp->sort + 1;
            $dataUp->save();
        } else {
            $data->sort = $data->sort + 1;

            $dataDown = AppMenuFe::where('sort', $data->sort)->where('parent_id', $parent_id)->first();
            $dataDown->sort = $dataDown->sort - 1;
            $dataDown->save();
        }

        $data->save();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil diupdate']);
    }

    public function updateMenu(Request $request,$id)
    {
        $validateData = Validator::make($request->all(), [
            'nama_menu' => 'required',
            'is_active' => 'required',
        ], [
            'nama_menu.required' => 'Nama Menu tidak boleh kosong',
            'is_active.required' => 'Status tidak boleh kosong',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $data = AppMenuFe::find($id);
        $data->nama_menu = $request->nama_menu;
        $data->is_active = $request->is_active;
        $data->save();
        return redirect()->back()->with('success', 'Data berhasil diupdate');
    }

    public function addSlider()
    {
        return view('pages.cms.slider.add');
    }

    public function storeSlider(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'judul' => 'required',
            'deskripsi' => 'required',
            'jenis' => 'required',
            'gambar' => 'required_if:jenis,image|mimes:jpeg,jpg,png|max:4096',
            'video' => 'required_if:jenis,video',
        ], [
            'gambar.required_if' => 'Gambar tidak boleh kosong',
            'gambar.mimes' => 'Gambar harus berupa file dengan format: jpeg, jpg, png',
            'gambar.max' => 'Ukuran gambar maksimal 4MB',
            'video.required_if' => 'Video tidak boleh kosong',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $new = new CmsSlider();

        if ($request->jenis == 'image') {
            $file = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            // create folder if not exists
            if (!file_exists('uploads/cms/slider')) {
                mkdir('uploads/cms/slider', 0777, true);
            }
            $file->move('uploads/cms/slider', $fileName);
            $new->gambar = $fileName;
        } else {
            $new->id_youtube = $request->video;
        }
        $new->jenis = $request->jenis;
        $new->judul = $request->judul;
        $new->deskripsi = $request->deskripsi;
        $new->is_active = $request->status;
        $new->created_by = auth()->user()->id;


        $new->save();

        return redirect()->route('cms-management.slider.index')->with('success', 'Data berhasil disimpan');
    }

    public function sliderData()
    {
        $q = CmsSlider::all();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('gambar', function ($query) {
                if ($query->jenis == 'video') {
                    return '<img src="https://img.youtube.com/vi/' . $query->id_youtube . '/0.jpg" class="rounded me-1" width="150" alt="gambar">';
                } else {
                    return '<img src="' . asset('uploads/cms/slider/' . $query->gambar) . '" class="rounded me-1" width="150" alt="gambar">';
                }
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item"  href="' . route('cms-management.slider.edit', $encryptId) . '">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 me-50"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
                            <span>Edit</span>
                        </a>
                        <a class="dropdown-item" onclick="deleteBlock(' . $encryptId . ')" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash me-50"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            <span>Delete</span>
                        </a>
                    </div>
                </div>';
                return $btn;
            })
            ->rawColumns(['gambar', 'aksi', 'is_active'])
            ->addIndexColumn()
            ->make(true);
    }

    public function indexAboutUs()
    {
        $data['content'] = CMSProfile::find(1);
        return view('pages.cms.profil.index', $data);
    }

    public function updateAboutUs(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()]);
        }

        $new = CMSProfile::find(1);
        if ($new == null) {
            $new = new CMSProfile();
        }
        $new->content = $request->content;
        $new->save();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil disimpan']);
    }
    public function indexStruktur()
    {
        $data['content'] = CMSStrukturOrganisasi::find(1);
        return view('pages.cms.struktur_organisasi.index', $data);
    }

    public function updateStruktur(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()]);
        }

        $new = CMSStrukturOrganisasi::find(1);
        if ($new == null) {
            $new = new CMSStrukturOrganisasi();
        }
        $new->content = $request->content;
        $new->save();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil disimpan']);
    }

    public function editSlider($id)
    {
        $id = Crypt::decrypt($id);
        $data['slider'] = CmsSlider::find($id);
        return view('pages.cms.slider.edit', $data);
    }

    public function updateSlider($id, Request $request)
    {
        $id = Crypt::decrypt($id);
        $validator = Validator::make($request->all(), [
            'judul' => 'required',
            'deskripsi' => 'required',
            'jenis' => 'required',

        ], [
            'judul.required' => 'Judul tidak boleh kosong',
            'deskripsi.required' => 'Deskripsi tidak boleh kosong',
            'jenis.required' => 'Jenis tidak boleh kosong',
        ]);

        // custom validation

        if ($request->jenis == 'image') {
            // chek if image is not empty
            if ($request->hasFile('gambar')) {
                $validator = Validator::make($request->all(), [
                    'gambar' => 'mimes:jpeg,jpg,png|max:4096',
                ], [
                    'gambar.mimes' => 'Gambar harus berupa file dengan format: jpeg, jpg, png',
                    'gambar.max' => 'Ukuran gambar maksimal 4MB',
                ]);
            }
        } else {
            $validator = Validator::make($request->all(), [
                'video' => 'required',
            ], [
                'video.required' => 'Video tidak boleh kosong',
            ]);
        }

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $new = CmsSlider::find($id);

        if ($request->jenis == 'image') {
            if ($request->hasFile('gambar')) {
                // delete old file
                if ($new->gambar != null) {
                    if (file_exists('uploads/cms/slider/' . $new->gambar)) {
                        unlink('uploads/cms/slider/' . $new->gambar);
                    }
                }

                $file = $request->file('gambar');
                $fileName = time() . '_' . $file->getClientOriginalName();
                // create folder if not exists
                if (!file_exists('uploads/cms/slider')) {
                    mkdir('uploads/cms/slider', 0777, true);
                }
                $file->move('uploads/cms/slider', $fileName);
                $new->gambar = $fileName;
            }
        } else {
            $new->id_youtube = $request->video;
        }
        $new->jenis = $request->jenis;
        $new->judul = $request->judul;
        $new->deskripsi = $request->deskripsi;
        $new->is_active = $request->status;
        $new->created_by = auth()->user()->id;


        $new->save();

        return redirect()->route('cms-management.slider.index')->with('success', 'Data berhasil disimpan');
    }

    public function destroySlider($id)
    {
        $id = Crypt::decrypt($id);
        $data = CmsSlider::find($id);
        if ($data->gambar != null) {
            if (file_exists('uploads/cms/slider/' . $data->gambar)) {
                unlink('uploads/cms/slider/' . $data->gambar);
            }
        }
        $data->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }

    public function indexSettingLogo()
    {
        $data['content'] = CmsLogo::find(1);
        return view('pages.cms.layout.setting-logo', $data);
    }

    public function updateSettingLogo(Request $request)
    {
        $validateData = Validator::make($request->all(), [
            'logo' => 'required|mimes:jpeg,jpg,png|max:512',
        ], [
            'logo.required' => 'Tidak Ada Perubahan Logo',
            'logo.mimes' => 'Logo harus berupa file dengan format: jpeg, jpg, png',
            'logo.max' => 'Ukuran logo maksimal 512KB',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $data = CmsLogo::find(1);
        if ($request->hasFile('logo')) {
            // delete old file
            if ($data->logo != null) {
                if (file_exists('uploads/cms/logo/' . $data->logo)) {
                    unlink('uploads/cms/logo/' . $data->logo);
                }
            }

            $file = $request->file('logo');
            $fileName = time() . '.' . $file->getClientOriginalExtension();            // create folder if not exists
            if (!file_exists('uploads/cms/logo')) {
                mkdir('uploads/cms/logo', 0777, true);
            }
            $file->move('uploads/cms/logo', $fileName);
            $data->logo = 'uploads/cms/logo/' . $fileName;
        }

        $data->save();
        return redirect()->route('cms-management.setting-logo.index')->with('success', 'Data berhasil diupdate');
    }

    public function indexSettingFooter()
    {
        $data['logo'] = CmsFooter::where('flag', 'logo')->first();
        $data['judul'] = CmsFooter::where('flag', 'judul')->first();
        $data['alamat'] = CmsFooter::where('flag', 'alamat')->first();
        $data['email'] = CmsFooter::where('flag', 'email')->first();
        $data['no_telpon'] = CmsFooter::where('flag', 'no_telpon')->first();
        $data['copy_right'] = CmsFooter::where('flag', 'copy_right')->first();
        $data['link_facebook'] = CmsFooter::where('flag', 'link_facebook')->first();
        $data['link_instagram'] = CmsFooter::where('flag', 'link_instagram')->first();
        $data['link_youtube'] = CmsFooter::where('flag', 'link_youtube')->first();
        $data['link_twitter'] = CmsFooter::where('flag', 'link_twitter')->first();

        return view('pages.cms.layout.setting-footer', $data);
    }

    public function updateSettingFooter(Request $request)
    {
        // dd($request->all());

        $validateData = Validator::make($request->all(), [
            'logo' => 'mimes:jpeg,jpg,png|max:512',
            'judul' => 'required',
            'alamat' => 'required',
            'email' => 'required',
            'no_telpon' => 'required',
            'facebook' => 'required|url',
            'instagram' => 'required|url',
            'youtube' => 'required|url',
            'twitter' => 'required|url',

        ], [
            'logo.mimes' => 'Logo harus berupa file dengan format: jpeg, jpg, png',
            'logo.max' => 'Ukuran logo maksimal 512KB',
            'judul.required' => 'Judul tidak boleh kosong',
            'alamat.required' => 'Alamat tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'no_telpon.required' => 'No Telpon tidak boleh kosong',
            'facebook.required' => 'Link Facebook tidak boleh kosong',
            'facebook.url' => 'Link Facebook harus berupa URL',
            'instagram.required' => 'Link Instagram tidak boleh kosong',
            'instagram.url' => 'Link Instagram harus berupa URL',
            'youtube.required' => 'Link Youtube tidak boleh kosong',
            'youtube.url' => 'Link Youtube harus berupa URL',
            'twitter.required' => 'Link Twitter tidak boleh kosong',
            'twitter.url' => 'Link Twitter harus berupa URL',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $logo = CmsFooter::where('flag', 'logo')->first();
        if ($request->hasFile('logo')) {
            // delete old file
            if ($logo->content != null) {
                if (file_exists($logo->content)) {
                    unlink($logo->content);
                }
            }

            $file = $request->file('logo');
            $fileName = time() . '.' . $file->getClientOriginalExtension();            // create folder if not exists
            if (!file_exists('uploads/cms/logo')) {
                mkdir('uploads/cms/logo', 0777, true);
            }
            $file->move('uploads/cms/logo', $fileName);
            $logo->content = 'uploads/cms/logo/' . $fileName;
            $logo->flag = 'logo';
            $logo->save();
        }

        $judulFooter = CmsFooter::where('flag', 'judul')->first();
        $alamatFooter = CmsFooter::where('flag', 'alamat')->first();
        $emailFooter = CmsFooter::where('flag', 'email')->first();
        $noTelponFooter = CmsFooter::where('flag', 'no_telpon')->first();
        $copyRightFooter = CmsFooter::where('flag', 'copy_right')->first();
        $linkFacebookFooter = CmsFooter::where('flag', 'link_facebook')->first();
        $linkInstagramFooter = CmsFooter::where('flag', 'link_instagram')->first();
        $linkYoutubeFooter = CmsFooter::where('flag', 'link_youtube')->first();
        $linkTwitterFooter = CmsFooter::where('flag', 'link_twitter')->first();

        if ($judulFooter == null) {
            $judulFooter = new CmsFooter();
        }
        $judulFooter->flag = 'judul';
        $judulFooter->content = $request->judul;
        $judulFooter->save();


        if ($alamatFooter == null) {
            $alamatFooter = new CmsFooter();
        }
        $alamatFooter->flag = 'alamat';
        $alamatFooter->content = $request->alamat;
        $alamatFooter->save();

        if ($emailFooter == null) {
            $emailFooter = new CmsFooter();
        }
        $emailFooter->flag = 'email';
        $emailFooter->content = $request->email;
        $emailFooter->save();

        if ($noTelponFooter == null) {
            $noTelponFooter = new CmsFooter();
        }
        $noTelponFooter->flag = 'no_telpon';
        $noTelponFooter->content = $request->no_telpon;
        $noTelponFooter->save();

        if ($copyRightFooter == null) {
            $copyRightFooter = new CmsFooter();
        }
        $copyRightFooter->flag = 'copy_right';
        $copyRightFooter->content = $request->copyright;
        $copyRightFooter->save();

        if ($linkFacebookFooter == null) {
            $linkFacebookFooter = new CmsFooter();
        }
        $linkFacebookFooter->flag = 'link_facebook';
        $linkFacebookFooter->content = $request->facebook;
        $linkFacebookFooter->save();

        if ($linkInstagramFooter == null) {
            $linkInstagramFooter = new CmsFooter();
        }
        $linkInstagramFooter->flag = 'link_instagram';
        $linkInstagramFooter->content = $request->instagram;
        $linkInstagramFooter->save();

        if ($linkYoutubeFooter == null) {
            $linkYoutubeFooter = new CmsFooter();
        }
        $linkYoutubeFooter->flag = 'link_youtube';
        $linkYoutubeFooter->content = $request->youtube;
        $linkYoutubeFooter->save();

        if ($linkTwitterFooter == null) {
            $linkTwitterFooter = new CmsFooter();
        }
        $linkTwitterFooter->flag = 'link_twitter';
        $linkTwitterFooter->content = $request->twitter;
        $linkTwitterFooter->save();

        return redirect()->route('cms-management.setting-footer.index')->with('success', 'Data berhasil diupdate');
    }

    public function indexKontenLayanan()
    {
        $data['layanan'] = CmsLayananUnggulan::all();
        return view('pages.cms.layanan.index', $data);
    }

    public function addKontenLayanan()
    {
        return view('pages.cms.layanan.add');
    }

    public function storeKontenLayanan(Request $request)
    {
        $validateData = Validator::make($request->all(), [
            'judul' => 'required',
            'keterangan' => 'required',
            'gambar' => 'required|mimes:png|max:1024',
            'link' => 'required|url',
        ], [
            'judul.required' => 'Judul tidak boleh kosong',
            'keterangan.required' => 'Keterangan tidak boleh kosong',
            'gambar.required' => 'Gambar tidak boleh kosong',
            'gambar.mimes' => 'Gambar harus berupa file dengan format: png',
            'gambar.max' => 'Ukuran gambar maksimal 1MB',
            'link.required' => 'Link tidak boleh kosong',
            'link.url' => 'Link harus berupa URL',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $new = new CmsLayananUnggulan();
        $new->judul = $request->judul;
        $new->keterangan = $request->keterangan;
        $new->link = $request->link;

        $file = $request->file('gambar');
        $fileName = time() . '.' . $file->getClientOriginalExtension();            // create folder if not exists
        if (!file_exists('uploads/cms/layanan-unggulan')) {
            mkdir('uploads/cms/layanan-unggulan', 0777, true);
        }
        $file->move('uploads/cms/layanan-unggulan', $fileName);
        $new->gambar = $fileName;

        $new->save();

        return redirect()->route('cms-management.konten-layanan.index')->with('success', 'Data berhasil disimpan');
    }

    public function editKontenLayanan($id)
    {
        $id = Crypt::decrypt($id);
        $data['layanan'] = CmsLayananUnggulan::find($id);
        return view('pages.cms.layanan.edit', $data);
    }

    public function updateKontenLayanan(Request $request, $id)
    {
        $validateData = Validator::make($request->all(), [
            'judul' => 'required',
            'keterangan' => 'required',
            'gambar' => 'mimes:png|max:1024',
            'link' => 'required|url',
        ], [
            'judul.required' => 'Judul tidak boleh kosong',
            'keterangan.required' => 'Keterangan tidak boleh kosong',
            'gambar.mimes' => 'Gambar harus berupa file dengan format: png',
            'gambar.max' => 'Ukuran gambar maksimal 1MB',
            'link.url' => 'Link harus berupa URL',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $id = Crypt::decrypt($id);
        $data = CmsLayananUnggulan::find($id);
        $data->judul = $request->judul;
        $data->keterangan = $request->keterangan;
        $data->link = $request->link;

        if ($request->hasFile('gambar')) {
            // delete old file
            if ($data->gambar != null) {
                if (file_exists('uploads/cms/layanan-unggulan/' . $data->gambar)) {
                    unlink('uploads/cms/layanan-unggulan/' . $data->gambar);
                }
            }

            $file = $request->file('gambar');
            $fileName = time() . '.' . $file->getClientOriginalExtension();            // create folder if not exists
            if (!file_exists('uploads/cms/layanan-unggulan')) {
                mkdir('uploads/cms/layanan-unggulan', 0777, true);
            }
            $file->move('uploads/cms/layanan-unggulan', $fileName);
            $data->gambar = $fileName;
        }

        $data->save();

        return redirect()->route('cms-management.konten-layanan.index')->with('success', 'Data berhasil diupdate');
    }

    public function indexLinkTerkait()
    {
        return view('pages.cms.link.index');
    }

    public function addLinkTerkait()
    {
        return view('pages.cms.link.add');
    }

    public function storeLinkTerkait(Request $request)
    {
        $validateData = Validator::make($request->all(), [
            'judul' => 'required',
            'link' => 'required|url',
            'gambar' => 'mimes:png|max:1024',
        ], [
            'judul.required' => 'Judul tidak boleh kosong',
            'link.required' => 'Link tidak boleh kosong',
            'link.url' => 'Link harus berupa URL',
            'gambar.mimes' => 'Gambar harus berupa file dengan format: png',
            'gambar.max' => 'Ukuran gambar maksimal 1MB',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $new = new CmsLinkTerkait();
        $new->judul = $request->judul;
        $new->link = $request->link;
        $new->is_active = $request->status;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $fileName = time() . '.' . $file->getClientOriginalExtension();            // create folder if not exists
            if (!file_exists('uploads/cms/link-terkait')) {
                mkdir('uploads/cms/link-terkait', 0777, true);
            }
            $file->move('uploads/cms/link-terkait', $fileName);
            $new->gambar = 'uploads/cms/link-terkait/' . $fileName;
        }

        $new->save();

        return redirect()->route('cms-management.link-terkait.index')->with('success', 'Data berhasil disimpan');
    }

    public function linkTerkaitData()
    {
        $q = CmsLinkTerkait::all();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('gambar', function ($query) {
                return '<img src="' . asset($query->gambar) . '" class="rounded me-1" width="80" alt="gambar">';
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item"  href="' . route('cms-management.link-terkait.edit', $encryptId) . '">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 me-50"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
                            <span>Edit</span>
                        </a>
                        <a class="dropdown-item" onclick="deleteBlock(' . $encryptId . ')" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash me-50"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            <span>Delete</span>
                        </a>
                    </div>
                </div>';
                return $btn;
            })
            ->rawColumns(['gambar', 'aksi', 'is_active'])
            ->addIndexColumn()
            ->make(true);
    }

    public function editLinkTerkait($id)
    {
        $id = Crypt::decrypt($id);
        $data['data'] = CmsLinkTerkait::find($id);
        return view('pages.cms.link.edit', $data);
    }

    public function updateLinkTerkait(Request $request, $id)
    {
        $validateData = Validator::make($request->all(), [
            'judul' => 'required',
            'link' => 'required|url',
            'gambar' => 'mimes:png|max:1024',
        ], [
            'judul.required' => 'Judul tidak boleh kosong',
            'link.required' => 'Link tidak boleh kosong',
            'link.url' => 'Link harus berupa URL',
            'gambar.mimes' => 'Gambar harus berupa file dengan format: png',
            'gambar.max' => 'Ukuran gambar maksimal 1MB',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $id = Crypt::decrypt($id);
        $data = CmsLinkTerkait::find($id);
        $data->judul = $request->judul;
        $data->link = $request->link;

        if ($request->hasFile('gambar')) {
            // delete old file
            if ($data->gambar != null) {
                if (file_exists('uploads/cms/link-terkait/' . $data->gambar)) {
                    unlink('uploads/cms/link-terkait/' . $data->gambar);
                }
            }

            $file = $request->file('gambar');
            $fileName = time() . '.' . $file->getClientOriginalExtension();            // create folder if not exists
            if (!file_exists('uploads/cms/link-terkait')) {
                mkdir('uploads/cms/link-terkait', 0777, true);
            }
            $file->move('uploads/cms/link-terkait', $fileName);
            $data->gambar = 'uploads/cms/link-terkait/' . $fileName;
        }

        $data->is_active = $request->status;
        $data->save();

        return redirect()->route('cms-management.link-terkait.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroyLinkTerkait($id)
    {
        $id = Crypt::decrypt($id);
        $data = CmsLinkTerkait::find($id);
        if ($data->gambar != null) {
            if (file_exists($data->gambar)) {
                unlink($data->gambar);
            }
        }
        $data->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }

    public function indexFAQ()
    {
        return view('pages.cms.faq.index');
    }

    public function addFAQ()
    {
        return view('pages.cms.faq.add');
    }

    public function storeFAQ(Request $request)
    {
        $validateData = Validator::make($request->all(), [
            'pertanyaan' => 'required',
            'jawaban' => 'required',
        ], [
            'pertanyaan.required' => 'Pertanyaan tidak boleh kosong',
            'jawaban.required' => 'Jawaban tidak boleh kosong',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $new = new CmsFaq();
        $new->pertanyaan = $request->pertanyaan;
        $new->jawaban = $request->jawaban;
        $new->is_active = $request->status;
        $new->save();

        return redirect()->route('cms-management.faq.index')->with('success', 'Data berhasil disimpan');
    }

    public function faqData()
    {
        $q = CmsFaq::all();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item"  href="' . route('cms-management.faq.edit', $encryptId) . '">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 me-50"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
                            <span>Edit</span>
                        </a>
                        <a class="dropdown-item" onclick="deleteBlock(' . $encryptId . ')" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash me-50"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            <span>Delete</span>
                        </a>
                    </div>
                </div>';
                return $btn;
            })
            ->rawColumns(['gambar', 'aksi', 'is_active'])
            ->addIndexColumn()
            ->make(true);
    }

    public function editFAQ($id)
    {
        $id = Crypt::decrypt($id);
        $data['data'] = CmsFaq::find($id);
        return view('pages.cms.faq.edit', $data);
    }

    public function updateFAQ(Request $request, $id)
    {
        $validateData = Validator::make($request->all(), [
            'pertanyaan' => 'required',
            'jawaban' => 'required',
        ], [
            'pertanyaan.required' => 'Pertanyaan tidak boleh kosong',
            'jawaban.required' => 'Jawaban tidak boleh kosong',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $id = Crypt::decrypt($id);
        $data = CmsFaq::find($id);
        $data->pertanyaan = $request->pertanyaan;
        $data->jawaban = $request->jawaban;
        $data->is_active = $request->status;
        $data->save();

        return redirect()->route('cms-management.faq.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroyFAQ($id)
    {
        $id = Crypt::decrypt($id);
        $data = CmsFaq::find($id);
        $data->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }

    public function indexKritikSaran()
    {
        return view('pages.cms.kritik-saran.index');
    }

    public function kritikSaranData()
    {
        $q = CmsKritikSaran::orderBy('created_at', 'desc')->get();
        return DataTables::of($q)
            // ->editColumn('is_active', function ($query) {
            //     if ($query->is_active == 1) {
            //         return '<span class="badge badge-light-success">Aktif</span>';
            //     } else {
            //         return '<span class="badge badge-light-danger">Tidak Aktif</span>';
            //     }
            // })
            ->editColumn('pesan', function ($query) {
                return limitDescription($query->pesan, 50);
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item"  href="javascript:void(0)" onclick="showDetail(' . $encryptId . ')">
                           
                        <i class="fas fa-eye"></i>
                            <span>Detail</span>
                        </a>
                    </div>
                </div>';
                return $btn;
            })
            ->rawColumns(['gambar', 'aksi', 'is_active'])
            ->addIndexColumn()
            ->make(true);
    }

    public function detailKritikSaran($id)
    {
        $id = Crypt::decrypt($id);
        $data['data'] = CmsKritikSaran::find($id);
        return view('pages.cms.kritik-saran.detail', $data);
    }

    public function destroyKontenLayanan($id)
    {
        $id = Crypt::decrypt($id);
        $data = CmsLayananUnggulan::find($id);
        if ($data->gambar != null) {
            if (file_exists('uploads/cms/layanan-unggulan/' . $data->gambar)) {
                unlink('uploads/cms/layanan-unggulan/' . $data->gambar);
            }
        }
        $data->delete();
        return redirect()->route('cms-management.konten-layanan.index')->with('success', 'Data berhasil dihapus');
    }

    public function indexHubungiKami()
    {
        $data['maps'] = CmsHubungiKami::where('flag', 'maps')->first();
        $data['alamat'] = CmsHubungiKami::where('flag', 'alamat')->first();
        $data['email'] = CmsHubungiKami::where('flag', 'email')->first();
        $data['telp'] = CmsHubungiKami::where('flag', 'telp')->first();
        $data['jam_kerja'] = CmsHubungiKami::where('flag', 'jam_kerja')->first();
        return view('pages.cms.profil.hubungi_kami', $data);
    }

    public function updateHubungiKami(Request $request)
    {
        $validateData = Validator::make($request->all(), [
            'maps' => 'required',
            'alamat' => 'required',
            'email' => 'required',
            'telp' => 'required',
            'jam_kerja' => 'required',
        ], [
            'maps.required' => 'Maps tidak boleh kosong',
            'alamat.required' => 'Alamat tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'telp.required' => 'Telp tidak boleh kosong',
            'jam_kerja.required' => 'Jam Kerja tidak boleh kosong',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $maps = CmsHubungiKami::where('flag', 'maps')->first();
        if ($maps == null) {
            $maps = new CmsHubungiKami();
        }
        $maps->flag = 'maps';
        $maps->content = $request->maps;
        $maps->save();

        $alamat = CmsHubungiKami::where('flag', 'alamat')->first();
        if ($alamat == null) {
            $alamat = new CmsHubungiKami();
        }
        $alamat->flag = 'alamat';
        $alamat->content = $request->alamat;
        $alamat->save();

        $email = CmsHubungiKami::where('flag', 'email')->first();
        if ($email == null) {
            $email = new CmsHubungiKami();
        }
        $email->flag = 'email';
        $email->content = $request->email;
        $email->save();

        $telp = CmsHubungiKami::where('flag', 'telp')->first();
        if ($telp == null) {
            $telp = new CmsHubungiKami();
        }
        $telp->flag = 'telp';
        $telp->content = $request->telp;
        $telp->save();

        $jam_kerja = CmsHubungiKami::where('flag', 'jam_kerja')->first();
        if ($jam_kerja == null) {
            $jam_kerja = new CmsHubungiKami();
        }
        $jam_kerja->flag = 'jam_kerja';
        $jam_kerja->content = $request->jam_kerja;
        $jam_kerja->save();

        return redirect()->route('cms-management.hubungi-kami.index')->with('success', 'Data berhasil diupdate');
    }
}
