<?php

namespace App\Http\Controllers;

use App\Models\PameranArsipCagarBudaya;
use App\Models\PameranArsipHariIni;
use App\Models\PameranArsipHariIniFoto;
use App\Models\PameranArsipSoekarno;
use App\Models\PameranArsipTetapSoekarno;
use App\Models\PameranArsipTetapSoekarnoFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class PameranArsipController extends Controller
{
    public function indexArsipHariIni()
    {
        return view('pages.pameran-arsip.index');
    }

    public function addArsipHariIni()
    {
        $deleteTemp = PameranArsipHariIniFoto::where('user_id', auth()->user()->id)->whereNull('parent_id')->get();
        foreach ($deleteTemp as $dt) {
            if (file_exists($dt->filename)) {
                unlink($dt->filename);
            }
            $dt->delete();
        }
        return view('pages.pameran-arsip.add');
    }

    public function uploadImageArsipHariIni(Request $request, $id = null)
    {
        $validatedData = Validator::make($request->all(), [
            'file' => 'required|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($validatedData->fails()) {
            return response()->json(['error' => $validatedData->errors()->first()]);
        }

        $user_id = auth()->user()->id;
        // create directory if not exists
        $directory = 'uploads/pameran-arsip/arsip-hari-ini/';
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        if ($request->hasFile('file')) {
            if ($id) {
                $file = $request->file('file');
                $fileName = time() . $file->getClientOriginalName();
                $file->move($directory, $fileName);
                $new = new PameranArsipHariIniFoto();
                $new->filename = $directory . $fileName;
                $new->original_name = $file->getClientOriginalName();
                $new->parent_id = $id;
                $new->save();
            } else {
                $file = $request->file('file');
                $fileName = time() . $file->getClientOriginalName();
                $file->move($directory, $fileName);
                $new = new PameranArsipHariIniFoto();
                $new->user_id = $user_id;
                $new->filename = $directory . $fileName;
                $new->original_name = $file->getClientOriginalName();
                $new->save();
            }
        } else {
            return response()->json(['error' => 'File tidak ditemukan']);
        }
        return response()->json(['success' => 'done']);
    }

    public function deleteImageArsipHariIni(Request $request)
    {
        if ($request->id) {
            $q = PameranArsipHariIniFoto::where('parent_id', $request->id)->where('original_name', $request->name)->first();
        } else {
            $q = PameranArsipHariIniFoto::where('original_name', $request->name)->where('user_id', auth()->user()->id)->whereNull('parent_id')->first();
        }
        if ($q) {
            $q->delete();
            return response()->json(['success' => 'done']);
        } else {
            return response()->json(['error' => 'File tidak ditemukan']);
        }
    }

    public function storeArsipHariIni(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'judul' => 'required',
            'status' => 'required',
        ], [
            'judul.required' => 'Judul harus diisi',
            'status.required' => 'Status harus diisi',
        ]);

        if ($validatedData->fails()) {
            return redirect()->back()->withInput()->withErrors($validatedData->errors());
        }

        $q = PameranArsipHariIniFoto::where('user_id', auth()->user()->id)->whereNull('parent_id')->first();
        if (!$q) {
            return redirect()->back()->withInput()->with('error', 'Foto harus diisi');
        }

        $user_id = auth()->user()->id;
        $new = new PameranArsipHariIni();
        $new->created_by = $user_id;
        $new->judul = $request->judul;
        $new->is_active = $request->status;
        $new->save();

        $q = PameranArsipHariIniFoto::where('user_id', $user_id)->whereNull('parent_id')->get();
        foreach ($q as $item) {
            $item->parent_id = $new->id;
            $item->save();
        }

        return redirect()->route('pameran-arsip.arsip-hariini.index')->with('success', 'Data berhasil disimpan');
    }

    public function getDataArsipHariIni()
    {
        $q = PameranArsipHariIni::all();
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
                        <a class="dropdown-item" href="' . route('pameran-arsip.arsip-hariini.edit', $encryptId) . '">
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
            ->rawColumns(['thumbnail', 'aksi', 'is_active'])
            ->addIndexColumn()
            ->make(true);
    }

    public function editArsipHariIni($id)
    {
        $id =  Crypt::decrypt($id);
        $data = PameranArsipHariIni::find($id);
        return view('pages.pameran-arsip.edit', compact('data'));
    }

    public function getImageArsipHariIni(Request $request)
    {
        if ($request->has('id')) {
            $images = PameranArsipHariIniFoto::where('parent_id', $request->id)->get();
        } else {
            $images = PameranArsipHariIniFoto::where('user_id', auth()->user()->id)->whereNull('parent_id')->get();
        }
        $data = [];
        foreach ($images as $image) {
            $data[] = [
                'url' => asset($image->filename),
                'name' => $image->original_name,
                'size' => filesize(public_path($image->filename)),
            ];
        }
        return response()->json($data);
    }

    public function updateArsipHariIni(Request $request, $id)
    {
        $id =  Crypt::decrypt($id);
        $validatedData = Validator::make($request->all(), [
            'judul' => 'required',
            'status' => 'required',
        ], [
            'judul.required' => 'Judul harus diisi',
            'status.required' => 'Status harus diisi',
        ]);

        if ($validatedData->fails()) {
            return redirect()->back()->withInput()->withErrors($validatedData->errors());
        }

        $q = PameranArsipHariIniFoto::where('parent_id', $id)->get();
        if ($q->count() == 0) {
            return redirect()->back()->withInput()->with('error', 'Foto harus diisi');
        }

        $new = PameranArsipHariIni::find($id);
        $new->judul = $request->judul;
        $new->is_active = $request->status;
        $new->save();

        return redirect()->route('pameran-arsip.arsip-hariini.index')->with('success', 'Data berhasil disimpan');
    }

    public function destroyArsipHariIni($id)
    {
        $id =  Crypt::decrypt($id);
        $q = PameranArsipHariIni::find($id);

        $images = PameranArsipHariIniFoto::where('parent_id', $id)->get();
        foreach ($images as $image) {
            if (file_exists($image->filename)) {
                unlink($image->filename);
            }
            $image->delete();
        }

        $q->delete();
        return response()->json(['success' => 'done']);
    }

    public function indexCagarBudaya()
    {
        return view('pages.pameran-arsip.cagar-budaya.index');
    }

    public function addCagarBudaya()
    {
        return view('pages.pameran-arsip.cagar-budaya.add');
    }

    public function storeCagarBudaya(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'judul' => 'required',
            'status' => 'required',
            'content' => 'required',
        ], [
            'judul.required' => 'Judul harus diisi',
            'status.required' => 'Status harus diisi',
            'content.required' => 'Konten harus diisi',
        ]);

        if ($validatedData->fails()) {
            return redirect()->back()->withInput()->withErrors($validatedData->errors());
        }

        $user_id = auth()->user()->id;
        $new = new PameranArsipCagarBudaya();
        $new->created_by = $user_id;
        $new->judul = $request->judul;
        $new->slug = \Str::slug($request->judul);
        $new->is_active = $request->status;
        $new->deskripsi = $request->content;

        if ($request->hasFile('thumbnail')) {
            // make folder if not exists
            $directory = 'uploads/pameran-arsip/cagar-budaya/';

            $file = $request->file('thumbnail');
            $fileName = time() . $file->getClientOriginalName();
            $file->move($directory, $fileName);
            $new->thumbnail = $directory . $fileName;
        }

        $new->save();

        return redirect()->route('pameran-arsip.cagar-budaya.index')->with('success', 'Data berhasil disimpan');
    }

    public function getCagarBudaya()
    {
        $q = PameranArsipCagarBudaya::all();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('thumbnail', function ($query) {
                return '<img src="' . asset($query->thumbnail) . '" class="rounded me-1" width="150" alt="gambar">';
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="' . route('pameran-arsip.cagar-budaya.edit', $encryptId) . '">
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
            ->rawColumns(['thumbnail', 'aksi', 'is_active'])
            ->addIndexColumn()
            ->make(true);
    }

    public function editCagarBudaya($id)
    {
        $id =  Crypt::decrypt($id);
        $data = PameranArsipCagarBudaya::find($id);
        return view('pages.pameran-arsip.cagar-budaya.edit', compact('data'));
    }

    public function updateCagarBudaya(Request $request, $id)
    {
        $id =  Crypt::decrypt($id);
        $validatedData = Validator::make($request->all(), [
            'judul' => 'required',
            'status' => 'required',
            'content' => 'required',
        ], [
            'judul.required' => 'Judul harus diisi',
            'status.required' => 'Status harus diisi',
            'content.required' => 'Konten harus diisi',
        ]);

        if ($validatedData->fails()) {
            return redirect()->back()->withInput()->withErrors($validatedData->errors());
        }

        $new = PameranArsipCagarBudaya::find($id);
        $new->judul = $request->judul;
        $new->slug = \Str::slug($request->judul);
        $new->is_active = $request->status;
        $new->deskripsi = $request->content;

        if ($request->hasFile('thumbnail')) {
            // delete old file
            if (file_exists($new->thumbnail)) {
                unlink($new->thumbnail);
            }
            // make folder if not exists
            $directory = 'uploads/pameran-arsip/cagar-budaya/';

            $file = $request->file('thumbnail');
            $fileName = time() . $file->getClientOriginalName();
            $file->move($directory, $fileName);
            $new->thumbnail = $directory . $fileName;
        }

        $new->save();

        return redirect()->route('pameran-arsip.cagar-budaya.index')->with('success', 'Data berhasil disimpan');
    }

    public function destroyCagarBudaya($id)
    {
        $id =  Crypt::decrypt($id);
        $q = PameranArsipCagarBudaya::find($id);

        if (file_exists($q->thumbnail)) {
            unlink($q->thumbnail);
        }

        $q->delete();
        return response()->json(['success' => 'done']);
    }

    public function indexPameranVirtual()
    {
        $data['data'] = PameranArsipSoekarno::find(1);
        return view('pages.pameran-arsip.pameran-virtual.index',$data);
    }

    public function updatePameranVirtual(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'iframe' => 'required',
        ], [
            'iframe.required' => 'Konten harus diisi',
        ]);

        if ($validatedData->fails()) {
            return response()->json(['error' => $validatedData->errors()->first()]);
        }

        $new = PameranArsipSoekarno::find(1);
        $new->iframe = $request->iframe;
        $new->save();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil disimpan']);
    }

    public function indexArsipTetapSoekarno()
    {
        $data['data'] = PameranArsipTetapSoekarno::find(1);
        return view('pages.pameran-arsip.arsiptetap.index',$data);
    }

    public function uploadImageArsipTetapSoekarno(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'file' => 'required|mimes:jpeg,jpg,png|max:51200',
        ]);

        if ($validatedData->fails()) {
            return response()->json(['error' => $validatedData->errors()->first()]);
        }
        // create directory if not exists
        $directory = 'uploads/pameran-arsip/arsip-tetap-soekarno/';
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . $file->getClientOriginalName();
            $file->move($directory, $fileName);
            $new = new PameranArsipTetapSoekarnoFoto();
            $new->filename = $directory . $fileName;
            $new->original_name = $file->getClientOriginalName();
            $new->save();
        } else {
            return response()->json(['error' => 'File tidak ditemukan']);
        }
        return response()->json(['success' => 'done']);
    }

    public function getImageArsipTetapSoekarno()
    {
        $images = PameranArsipTetapSoekarnoFoto::all();
        $data = [];
        foreach ($images as $image) {
            $data[] = [
                'url' => asset($image->filename),
                'name' => $image->original_name,
                'size' => filesize(public_path($image->filename)),
            ];
        }
        return response()->json($data);
    }

    public function deleteImageArsipTetapSoekarno(Request $request)
    {
        $q = PameranArsipTetapSoekarnoFoto::where('original_name', $request->name)->first();
        if ($q) {
            $q->delete();
            return response()->json(['success' => 'done']);
        } else {
            return response()->json(['error' => 'File tidak ditemukan']);
        }
    }

    public function updateArsipTetapSoekarno(Request $request)
    {
        // dd($request->all());
        $validatedData = Validator::make($request->all(), [
            'content' => 'required',
        ], [
            'content.required' => 'Konten harus diisi',
        ]);

        if ($validatedData->fails()) {
            return response()->json(['error' => $validatedData->errors()->first()]);
        }

        $new = PameranArsipTetapSoekarno::find(1);
        $new->content = $request->content;
        $new->save();

        return redirect()->route('pameran-arsip.arsip-tetap-soekarno.index')->with('success', 'Data berhasil disimpan');
    }
}
