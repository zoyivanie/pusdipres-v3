<?php

namespace App\Http\Controllers;

use App\Models\PresidenPedia;
use App\Models\PresidenPediaSubMenu;
use App\Models\PresidenPediaSubMenuSub;
use App\Models\PresidenpediaTimeline;
use App\Models\PublikasiTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class PresidenPediaController extends Controller
{
    public function index()
    {
        return view('pages.presidenpedia.index');
    }

    public function add()
    {
        return view('pages.presidenpedia.add');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_presiden' => 'required',
            'logo_header' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required',
        ], [
            'nama_presiden.required' => 'Nama Presiden wajib diisi',
            'logo_header.required' => 'Logo Header wajib diisi',
            'logo_header.image' => 'Logo Header harus berupa gambar',
            'logo_header.mimes' => 'Logo Header harus berformat jpeg, png, jpg',
            'logo_header.max' => 'Ukuran Logo Header maksimal 2MB',
            'status.required' => 'Status wajib diisi',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $sort = PresidenPedia::max('sort');

        $data = new PresidenPedia();
        $data->nama_presiden = $request->nama_presiden;
        $data->slug = \Str::slug($request->nama_presiden);
        $data->is_active = $request->status;
        $data->sort = $sort + 1;
        $data->presiden_ke = $request->presiden_ke;
        $data->created_by = auth()->user()->id;

        if ($request->hasFile('logo_header')) {
            // create folder uploads/presidenpedia
            if (!file_exists('uploads/presidenpedia')) {
                mkdir('uploads/presidenpedia', 0777, true);
            }

            $file = $request->file('logo_header');
            $filename = time() . "_" . $file->getClientOriginalExtension();
            $file->move('uploads/presidenpedia', $filename);
            $data->logo_header = $filename;
        }

        $data->save();

        return redirect()->route('presidenpedia.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenPedia::findOrFail($id);
        return view('pages.presidenpedia.edit', compact('data'));
    }

    public function getData()
    {
        $q = PresidenPedia::orderBy('sort', 'asc')->get();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('logo_header', function ($query) {
                return '<img src="' . asset('uploads/presidenpedia/' . $query->logo_header) . '" class="rounded me-1" width="150" alt="gambar">';
            })
            // create button sort up and down
            ->addColumn('sort', function ($query) {
                $btn = '';
                if ($query->sort != 1) {
                    $btn = '<a onclick="sortUp(' . $query->id . ')" href="javascript:void(0)" class="btn btn-sm btn-success"><i class="fas fa-arrow-up"></i></a>';
                }

                if ($query->sort != PresidenPedia::max('sort')) {
                    $btn .= '<a onclick="sortDown(' . $query->id . ')" href="javascript:void(0)" class="btn btn-sm btn-danger"><i class="fas fa-arrow-down"></i></a>';
                }

                return $btn;
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="' . route('presidenpedia.kelola-sub-menu', $encryptId) . '">
                            <i class="fas fa-caret-square-down"></i>
                            <span>Kelola Sub Menu</span>
                        </a>
                        <a class="dropdown-item" href="' . route('presidenpedia.edit', $encryptId) . '">
                            <i class="fas fa-edit me-50"></i>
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
            ->rawColumns(['logo_header', 'aksi', 'is_active', 'sort'])
            ->addIndexColumn()
            ->make(true);
    }

    public function update(Request $request, $id)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenPedia::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama_presiden' => 'required',
            'logo_header' => 'image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required',
            'pencarian' => 'nullable',
        ], [
            'nama_presiden.required' => 'Nama Presiden wajib diisi',
            'logo_header.image' => 'Logo Header harus berupa gambar',
            'logo_header.mimes' => 'Logo Header harus berformat jpeg, png, jpg',
            'logo_header.max' => 'Ukuran Logo Header maksimal 2MB',
            'status.required' => 'Status wajib diisi',

        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data->nama_presiden = $request->nama_presiden;
        $data->slug = \Str::slug($request->nama_presiden);
        $data->is_active = $request->status;
        $data->presiden_ke = $request->presiden_ke;
        $data->pencarian = $request->pencarian;

        if ($request->hasFile('logo_header')) {

            // create folder uploads/presidenpedia
            if (!file_exists('uploads/presidenpedia')) {
                mkdir('uploads/presidenpedia', 0777, true);
            }

            // delete old file
            if (file_exists('uploads/presidenpedia/' . $data->logo_header)) {
                unlink('uploads/presidenpedia/' . $data->logo_header);
            }

            $file = $request->file('logo_header');
            $filename = time() . "_" . $file->getClientOriginalExtension();
            $file->move('uploads/presidenpedia', $filename);
            $data->logo_header = $filename;
        }

        $data->save();

        return redirect()->route('presidenpedia.index')->with('success', 'Data berhasil diubah');
    }

    public function updateSorting(Request $request)
    {

        $data = PresidenPedia::findOrFail($request->id);
        $sort = $request->sort;

        if ($sort == 'up') {
            // update other data and sort
            // dd($data->sort);
            $data->sort = $data->sort - 1;


            $dataUp = PresidenPedia::where('sort', $data->sort)->first();

            $dataUp->sort = $dataUp->sort + 1;
            $dataUp->save();
        } else {
            // update other data and sort
            $data->sort = $data->sort + 1;

            $dataDown = PresidenPedia::where('sort', $data->sort)->first();
            $dataDown->sort = $dataDown->sort - 1;
            $dataDown->save();
        }

        $data->save();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil diurutkan']);
    }


    public function updateSortingSubMenu(Request $request)
    {
        $data = PresidenPediaSubMenu::findOrFail($request->id);
        $presidenpedia_id = $data->presidenpedia_id;
        $sort = $request->sort;

        if ($sort == 'up') {
            // update other data and sort
            // dd($data->sort);
            $data->sort = $data->sort - 1;


            $dataUp = PresidenPediaSubMenu::where('sort', $data->sort)->where('presidenpedia_id', $presidenpedia_id)->first();

            $dataUp->sort = $dataUp->sort + 1;
            $dataUp->save();
        } else {
            // update other data and sort
            $data->sort = $data->sort + 1;

            $dataDown = PresidenPediaSubMenu::where('sort', $data->sort)->where('presidenpedia_id', $presidenpedia_id)->first();
            $dataDown->sort = $dataDown->sort - 1;
            $dataDown->save();
        }

        $data->save();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil diurutkan']);
    }

    public function updateSortingSubMenuSub(Request $request)
    {
        $data = PresidenPediaSubMenuSub::findOrFail($request->id);
        $submenu_id = $data->submenu_id;
        $sort = $request->sort;

        if ($sort == 'up') {
            // update other data and sort
            // dd($data->sort);
            $data->sort = $data->sort - 1;


            $dataUp = PresidenPediaSubMenuSub::where('sort', $data->sort)->where('submenu_id', $submenu_id)->first();

            $dataUp->sort = $dataUp->sort + 1;
            $dataUp->save();
        } else {
            // update other data and sort
            $data->sort = $data->sort + 1;

            $dataDown = PresidenPediaSubMenuSub::where('sort', $data->sort)->where('submenu_id', $submenu_id)->first();
            $dataDown->sort = $dataDown->sort - 1;
            $dataDown->save();
        }

        $data->save();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil diurutkan']);
    }

    public function kelolaSubMenu($id)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenPedia::findOrFail($id);
        return view('pages.presidenpedia.index_sub_menu', compact('data'));
    }

    public function addSubMenu($id)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenPedia::findOrFail($id);
        return view('pages.presidenpedia.add_sub_menu', compact('data'));
    }

    public function storeSubMenu(Request $request)
    {
        // dd($request->all());
        $validateData = Validator::make($request->all(), [
            'presidenpedia_id' => 'required',
            'nama_sub_menu' => 'required',
            'status' => 'required',
            'content' => 'required',
            'dokumen' => 'mimes:pdf|max:2048',
        ], [
            'presidenpedia_id.required' => 'Nama Presiden wajib diisi',
            'nama_sub_menu.required' => 'Nama Sub Menu wajib diisi',
            'status.required' => 'Status wajib diisi',
            'content.required' => 'Content wajib diisi',
            'dokumen.mimes' => 'Dokumen harus berformat pdf',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $data = new PresidenPediaSubMenu();
        $data->presidenpedia_id = Crypt::decrypt($request->presidenpedia_id);
        $data->nama_menu = $request->nama_sub_menu;
        $data->slug = \Str::slug($request->nama_sub_menu);
        $data->is_active = $request->status;
        $data->konten = $request->content;
        $data->sort = PresidenPediaSubMenu::where('presidenpedia_id', $data->presidenpedia_id)->max('sort') + 1;

        if ($request->hasFile('dokumen')) {
            // create folder uploads/presidenpedia
            $path = 'uploads/presidenpedia/' . $data->slug . '/sub_menu';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            $file = $request->file('dokumen');
            $filename = time() . "_" . $file->getClientOriginalName();
            $file->move($path, $filename);
            $data->dokumen = $path . '/' . $filename;
        }

        $data->save();

        if ($request->tag) {
            if (count($request->tag) > 0) {
                foreach ($request->tag as $tag) {
                    $ntag = new PublikasiTag();
                    $ntag->jenis_publikasi = 'presidenpedia_submenu';
                    $ntag->publikasi_id = $data->id;
                    $ntag->tag = $tag;
                    $ntag->save();
                }
            }
        }

        return redirect()->route('presidenpedia.kelola-sub-menu', Crypt::encrypt($data->presidenpedia_id))->with('success', 'Data berhasil ditambahkan');
    }

    public function getSubMenu($id)
    {
        $q = PresidenPediaSubMenu::where('presidenpedia_id', $id)->orderBy('sort', 'asc')->get();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->addColumn('sort', function ($query) use ($id) {
                $btn = '';
                if ($query->sort != 1) {
                    $btn = '<a onclick="sortUp(' . $query->id . ')" href="javascript:void(0)" class="btn btn-sm btn-success"><i class="fas fa-arrow-up"></i></a>';
                }

                if ($query->sort != PresidenPediaSubMenu::where('presidenpedia_id', $id)->max('sort')) {
                    $btn .= '<a onclick="sortDown(' . $query->id . ')" href="javascript:void(0)" class="btn btn-sm btn-danger"><i class="fas fa-arrow-down"></i></a>';
                }

                return $btn;
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="' . route('presidenpedia.kelola-sub-menu-sub', $encryptId) . '">
                            <i class="fas fa-caret-square-down"></i>
                            <span>Kelola Sub Menu</span>
                        </a>
                        <a class="dropdown-item" href="' . route('presidenpedia.konten-linimasa', $encryptId) . '">
                            <i class="fas fa-route"></i>
                            <span>Kelola Konten Linimasa</span>
                        </a>
                        <a class="dropdown-item" href="' . route('presidenpedia.edit-sub-menu', ['presidenpedia_id' => Crypt::encrypt($query->presidenpedia_id), 'id' => $encryptId]) . '">
                            <i class="fas fa-edit me-50"></i>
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
            ->rawColumns(['logo_header', 'aksi', 'is_active', 'sort'])
            ->addIndexColumn()
            ->make(true);
    }

    public function editSubMenu($presidenpedia_id, $id)
    {
        $presidenpedia_id = Crypt::decrypt($presidenpedia_id);
        $id = Crypt::decrypt($id);
        $data['data'] = PresidenPediaSubMenu::findOrFail($id);
        $data['presiden'] = PresidenPedia::findOrFail($presidenpedia_id);
        return view('pages.presidenpedia.edit_sub_menu', $data);
    }

    public function updateSubMenu($id, Request $request)
    {
        // dd($request->all(),$id);
        $id = Crypt::decrypt($id);
        $data = PresidenPediaSubMenu::findOrFail($id);

        $validateData = Validator::make($request->all(), [
            'presidenpedia_id' => 'required',
            'nama_sub_menu' => 'required',
            'status' => 'required',
            // 'content' => 'required',
            'dokumen' => 'mimes:pdf|max:2048',
        ], [
            'presidenpedia_id.required' => 'Nama Presiden wajib diisi',
            'nama_sub_menu.required' => 'Nama Sub Menu wajib diisi',
            'status.required' => 'Status wajib diisi',
            // 'content.required' => 'Content wajib diisi',
            'dokumen.mimes' => 'Dokumen harus berformat pdf',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $data->nama_menu = $request->nama_sub_menu;
        $data->slug = \Str::slug($request->nama_sub_menu);
        $data->is_active = $request->status;
        $data->konten = $request->content;

        if ($request->hasFile('dokumen')) {
            // create folder uploads/presidenpedia
            $path = 'uploads/presidenpedia/' . $data->slug . '/sub_menu';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            // delete old file
            if (file_exists($data->dokumen)) {
                unlink($data->dokumen);
            }

            $file = $request->file('dokumen');
            $filename = time() . "_" . $file->getClientOriginalName();
            $file->move($path, $filename);
            $data->dokumen = $path . '/' . $filename;
        }

        $data->save();

        if ($request->tag) {
            if (count($request->tag) > 0) {
                PublikasiTag::where('publikasi_id', $data->id)->where('jenis_publikasi', 'presidenpedia_submenu')->delete();
                foreach ($request->tag as $tag) {
                    $ntag = new PublikasiTag();
                    $ntag->jenis_publikasi = 'presidenpedia_submenu';
                    $ntag->publikasi_id = $data->id;
                    $ntag->tag = $tag;
                    $ntag->save();
                }
            }
        }

        return redirect()->route('presidenpedia.kelola-sub-menu', Crypt::encrypt($data->presidenpedia_id))->with('success', 'Data berhasil diubah');
    }

    public function kelolaSubMenuSub($id)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenPediaSubMenu::findOrFail($id);
        $presiden = PresidenPedia::findOrFail($data->presidenpedia_id);
        $datas['data'] = $data;
        $datas['presiden'] = $presiden;
        return view('pages.presidenpedia.index_sub_menu_sub', $datas);
    }

    public function getSubMenuSub($id)
    {
        $q = PresidenPediaSubMenuSub::where('submenu_id', $id)->orderBy('sort', 'asc')->get();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->addColumn('sort', function ($query) use ($id) {
                $btn = '';
                if ($query->sort != 1) {
                    $btn = '<a onclick="sortUp(' . $query->id . ')" href="javascript:void(0)" class="btn btn-sm btn-success"><i class="fas fa-arrow-up"></i></a>';
                }

                if ($query->sort != PresidenPediaSubMenuSub::where('submenu_id', $id)->max('sort')) {
                    $btn .= '<a onclick="sortDown(' . $query->id . ')" href="javascript:void(0)" class="btn btn-sm btn-danger"><i class="fas fa-arrow-down"></i></a>';
                }

                return $btn;
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="' . route('presidenpedia.konten-linimasa-sub-menu', $encryptId) . '">
                            <i class="fas fa-route"></i>
                            <span>Kelola Konten Linimasa</span>
                        </a>
                        <a class="dropdown-item" href="' . route('presidenpedia.edit-sub-menu-sub', ['id' => $encryptId]) . '">
                            <i class="fas fa-edit me-50"></i>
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
            ->rawColumns(['logo_header', 'aksi', 'is_active', 'sort'])
            ->addIndexColumn()
            ->make(true);
    }

    public function addSubMenuSub($id)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenPediaSubMenu::findOrFail($id);
        $presiden = PresidenPedia::findOrFail($data->presidenpedia_id);
        $datas['data'] = $data;
        $datas['presiden'] = $presiden;
        return view('pages.presidenpedia.add_sub_menu_sub', $datas);
    }

    public function storeSubMenuSub(Request $request)
    {
        $validateData = Validator::make($request->all(), [
            'id' => 'required',
            'nama_sub_menu' => 'required',
            'status' => 'required',
            'content' => 'required',
            'dokumen' => 'mimes:pdf|max:2048',
        ], [
            'id.required' => 'Nama Presiden wajib diisi',
            'nama_sub_menu.required' => 'Nama Sub Menu wajib diisi',
            'status.required' => 'Status wajib diisi',
            'content.required' => 'Content wajib diisi',
            'dokumen.mimes' => 'Dokumen harus berformat pdf',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }
        $submenu = PresidenPediaSubMenu::findOrFail(Crypt::decrypt($request->id));

        $data = new PresidenPediaSubMenuSub();
        $data->submenu_id = $submenu->id;
        $data->presidenpedia_id = $submenu->presidenpedia_id;
        $data->nama_menu = $request->nama_sub_menu;
        $data->slug = \Str::slug($request->nama_sub_menu);
        $data->is_active = $request->status;
        $data->konten = $request->content;
        $data->sort = PresidenPediaSubMenuSub::where('submenu_id', $submenu->id)->max('sort') + 1;

        if ($request->hasFile('dokumen')) {
            // create folder uploads/presidenpedia
            $path = 'uploads/presidenpedia/' . $data->slug . '/sub_menu/' . $data->slug . '/sub_menu_sub';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            $file = $request->file('dokumen');
            $filename = time() . "_" . $file->getClientOriginalName();
            $file->move($path, $filename);
            $data->dokumen = $path . '/' . $filename;
        }

        $data->save();

        return redirect()->route('presidenpedia.kelola-sub-menu-sub', Crypt::encrypt($data->submenu_id))->with('success', 'Data berhasil ditambahkan');
    }

    public function editSubMenuSub($id)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenPediaSubMenuSub::findOrFail($id);
        $submenu = PresidenPediaSubMenu::findOrFail($data->submenu_id);
        $presiden = PresidenPedia::findOrFail($submenu->presidenpedia_id);

        $datas['data'] = $data;
        $datas['submenu'] = $submenu;
        $datas['presiden'] = $presiden;

        return view('pages.presidenpedia.edit_sub_menu_sub', $datas);
    }

    public function updateSubMenuSub($id, Request $request)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenPediaSubMenuSub::findOrFail($id);

        $validateData = Validator::make($request->all(), [
            'id' => 'required',
            'nama_sub_menu' => 'required',
            'status' => 'required',
            'content' => 'required',
            'dokumen' => 'mimes:pdf|max:2048',
        ], [
            'id.required' => 'Nama Presiden wajib diisi',
            'nama_sub_menu.required' => 'Nama Sub Menu wajib diisi',
            'status.required' => 'Status wajib diisi',
            'content.required' => 'Content wajib diisi',
            'dokumen.mimes' => 'Dokumen harus berformat pdf',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        $data->nama_menu = $request->nama_sub_menu;
        $data->slug = \Str::slug($request->nama_sub_menu);
        $data->is_active = $request->status;
        $data->konten = $request->content;

        if ($request->hasFile('dokumen')) {
            // create folder uploads/presidenpedia
            $path = 'uploads/presidenpedia/' . $data->slug . '/sub_menu/' . $data->slug . '/sub_menu_sub';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            // delete old file
            if (file_exists($data->dokumen)) {
                unlink($data->dokumen);
            }

            $file = $request->file('dokumen');
            $filename = time() . "_" . $file->getClientOriginalName();
            $file->move($path, $filename);
            $data->dokumen = $path . '/' . $filename;
        }

        $data->save();

        return redirect()->route('presidenpedia.kelola-sub-menu-sub', Crypt::encrypt($data->submenu_id))->with('success', 'Data berhasil diubah');
    }

    public function destroySubMenuSub($id)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenPediaSubMenuSub::findOrFail($id);

        // delete file
        if (file_exists($data->dokumen)) {
            unlink($data->dokumen);
        }

        $data->delete();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }

    public function kontenLinimasa($id)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenPediaSubMenu::findOrFail($id);
        return view('pages.presidenpedia.konten_linimasa', compact('data'));
    }

    public function kontenLinimasaSubMenu($id)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenPediaSubMenuSub::findOrFail($id);
        return view('pages.presidenpedia.konten_linimasa_submenu', compact('data'));
    }

    public function createkontenLinimasa(Request $request, $id)
    {
        // dd($request->all());
        $validateData = Validator::make($request->all(), [
            'tanggal' => 'required',
            'content' => 'required',
            'is_active' => 'required',
        ], [
            'tanggal.required' => 'Tanggal wajib diisi',
            'content.required' => 'Content wajib diisi',
            'is_active.required' => 'Status wajib diisi',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }


        $fixtanggal = '';
        if ($request->format == 'BB_TTTT') {
            $fixtanggal = $request->tanggal . '-01';
        } else if ($request->format == 'TTTT') {
            $fixtanggal = $request->tanggal . '-01-01';
        } else {
            $fixtanggal = $request->tanggal;
        }

        $id = Crypt::decrypt($id);

        $is_submenusub = isset($request->is_submenu);
        if ($is_submenusub) {
            $menu = PresidenPediaSubMenuSub::findOrFail($id);
        } else {
            $menu = PresidenPediaSubMenu::findOrFail($id);
        }

        $data = new PresidenpediaTimeline();
        $data->jenis_submenu = $is_submenusub ? 'submenu_sub' : 'submenu';
        $data->menu_id = $id;
        $data->presidenpedia_id = $menu->presidenpedia_id;
        $data->judul = $request->judul;
        $data->tanggal = $fixtanggal;
        $data->format_tampilan = $request->format;
        $data->content = $request->content;
        $data->is_active = $request->is_active;

        $data->save();

        return redirect()->back()->with('success', 'Data berhasil ditambahkan');
    }

    public function getKontenLinimasa($id)
    {
        $q = PresidenpediaTimeline::where('menu_id', $id)->where('jenis_submenu', 'submenu')->orderBy('tanggal', 'asc')->get();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('tanggal', function ($query) {
                if ($query->format_tampilan == 'BB_TTTT') {
                    return monthYearIndo($query->tanggal);
                } else if ($query->format_tampilan == 'TTTT') {
                    return yearIndo($query->tanggal);
                } else {
                    return dateIndo($query->tanggal);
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
                        <a class="dropdown-item" href="javascript:void(0)" onclick="editKonten(' . $encryptId . ')">
                            <i class="fas fa-edit me-50"></i>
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
            ->rawColumns(['aksi', 'is_active', 'sort'])
            ->addIndexColumn()
            ->make(true);
    }
    public function getKontenLinimasaSub($id)
    {
        $q = PresidenpediaTimeline::where('menu_id', $id)->where('jenis_submenu', 'submenu_sub')->orderBy('tanggal', 'asc')->get();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('tanggal', function ($query) {
                if ($query->format_tampilan == 'BB_TTTT') {
                    return monthYearIndo($query->tanggal);
                } else if ($query->format_tampilan == 'TTTT') {
                    return yearIndo($query->tanggal);
                } else {
                    return dateIndo($query->tanggal);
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
                        <a class="dropdown-item" href="javascript:void(0)" onclick="editKonten(' . $encryptId . ')">
                            <i class="fas fa-edit me-50"></i>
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
            ->rawColumns(['aksi', 'is_active', 'sort'])
            ->addIndexColumn()
            ->make(true);
    }

    public function editKontenLinimasa($id, Request $request)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenpediaTimeline::findOrFail($id);
        $is_submenusub = isset($request->is_submenu);
        $fixtanggal = '';
        if ($data->format_tampilan == 'BB_TTTT') {
            $fixtanggal = monthYearIndo($data->tanggal);
            $jenisInput = 'month';
        } else if ($data->format_tampilan == 'TTTT') {
            $fixtanggal = yearIndo($data->tanggal);
            $jenisInput = 'year';
        } else {
            $fixtanggal = dateIndo($data->tanggal);
            $jenisInput = 'date';
        }

        // dd($fixtanggal);

        return view('pages.presidenpedia._edit', compact('data', 'is_submenusub', 'fixtanggal', 'jenisInput'));
        // return response()->json($data);
    }

    public function updateKontenLinimasa(Request $request, $id)
    {
        $id = Crypt::decrypt($id);

        $data = PresidenpediaTimeline::findOrFail($id);

        $validateData = Validator::make($request->all(), [
            'tanggal' => 'required',
            'content' => 'required',
            'is_active' => 'required',
        ], [
            'tanggal.required' => 'Tanggal wajib diisi',
            'content.required' => 'Content wajib diisi',
            'is_active.required' => 'Status wajib diisi',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }


        $fixtanggal = '';
        if ($request->format == 'BB_TTTT') {
            $fixtanggal = $request->tanggal . '-01';
        } else if ($request->format == 'TTTT') {
            $fixtanggal = $request->tanggal . '-01-01';
        } else {
            $fixtanggal = $request->tanggal;
        }

        $data->judul = $request->judul;
        $data->tanggal = $fixtanggal;
        $data->format_tampilan = $request->format;
        $data->content = $request->content;
        $data->is_active = $request->is_active;

        $data->save();

        return redirect()->back()->with('success', 'Data berhasil diubah');
    }

    public function destroyKontenLinimasa($id)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenpediaTimeline::findOrFail($id);
        $data->delete();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }

    public function destroySubMenu($id)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenPediaSubMenu::findOrFail($id);

        // delete file
        if (file_exists($data->dokumen)) {
            unlink($data->dokumen);
        }

        // delete all sub menu sub
        $subMenuSub = PresidenPediaSubMenuSub::where('submenu_id', $id)->get();
        foreach ($subMenuSub as $sub) {
            if (file_exists($sub->dokumen)) {
                unlink($sub->dokumen);
            }
            $sub->delete();
        }

        $data->delete();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }

    public function destroy($id)
    {
        $id = Crypt::decrypt($id);
        $data = PresidenPedia::findOrFail($id);

        // delete file
        if (file_exists('uploads/presidenpedia/' . $data->logo_header)) {
            unlink('uploads/presidenpedia/' . $data->logo_header);
        }

        // delete all sub menu
        $subMenu = PresidenPediaSubMenu::where('presidenpedia_id', $id)->get();
        foreach ($subMenu as $sub) {
            if (file_exists($sub->dokumen)) {
                unlink($sub->dokumen);
            }

            // delete all sub menu sub
            $subMenuSub = PresidenPediaSubMenuSub::where('submenu_id', $sub->id)->get();
            foreach ($subMenuSub as $sub) {
                if (file_exists($sub->dokumen)) {
                    unlink($sub->dokumen);
                }
                $sub->delete();
            }

            $sub->delete();
        }

        $data->delete();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
