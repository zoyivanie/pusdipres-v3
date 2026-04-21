<?php

namespace App\Http\Controllers;

use App\Models\ArsipDigitalDokumen;
use App\Models\ArsipDigitalFoto;
use App\Models\KhazanahArsip;
use App\Models\KhazanahArsipDokumen;
use App\Models\KhazanahArsipFoto;
use App\Models\NaskahSumber;
use App\Models\SaranaBantuTemu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ArsipKepresController extends Controller
{
    public function indexKhazanahArsip()
    {
        return view('pages.arsipkepres.khazanah.index');
    }

    public function addKhazanahArsip()
    {
        // delete all temporary images and dokumen
        $dokumen = KhazanahArsipDokumen::where('user_id', auth()->user()->id)->whereNull('khazanah_id')->get();
        foreach ($dokumen as $dok) {
            // delete file
            $path = public_path($dok->filename);
            if (file_exists($path))
                unlink($path);
            $dok->delete();
        }
        $images = KhazanahArsipFoto::where('user_id', auth()->user()->id)->whereNull('khazanah_id')->get();
        foreach ($images as $image) {
            // delete file
            $path = public_path($image->filename);
            if (file_exists($path))
                unlink($path);
            $image->delete();
        }
        return view('pages.arsipkepres.khazanah.add');
    }

    public function getDataKhazanahArsip()
    {
        $q = KhazanahArsip::all();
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
                        <a class="dropdown-item" href="' . route('arsip-kepresidenan.khazanah.edit', $encryptId) . '">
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

    public function storeKhazanahArsip(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'judul' => 'required',
            // 'dokumen' => 'required|mimes:pdf|max:51200',
            'jenis' => 'required|in:guide,daftar,inventaris',
            'thumbnail' => 'required|mimes:jpeg,jpg,png|max:51200',
        ]);

        if ($validatedData->fails()) {
            return redirect()->back()->withErrors($validatedData)->withInput();
        }

        $dokumen = $request->file('dokumen');
        $thumbnail = $request->file('thumbnail');

        //  make directory if not exists
        $directory = 'uploads/khazanah-arsip/';
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        //  upload file
        // $dokumenName = time() . '-' . $dokumen->getClientOriginalName();
        $thumbnailName = time() . '-' . $thumbnail->getClientOriginalName();
        // $dokumen->move($directory, $dokumenName);
        $thumbnail->move($directory, $thumbnailName);

        //  store to database
        $khazanahArsip = new KhazanahArsip();
        $khazanahArsip->judul = $request->judul;
        $khazanahArsip->slug = \Str::slug($request->judul);
        // $khazanahArsip->dokumen = $directory . $dokumenName;
        $khazanahArsip->thumbnail = $directory . $thumbnailName;
        $khazanahArsip->deskripsi = $request->content;
        $khazanahArsip->is_active = $request->status;
        $khazanahArsip->jenis = $request->jenis;
        $khazanahArsip->created_by = auth()->user()->id;
        $khazanahArsip->save();

        $tempFoto = KhazanahArsipFoto::where('user_id', auth()->user()->id)->whereNull('khazanah_id')->get();
        foreach ($tempFoto as $foto) {
            $foto->khazanah_id = $khazanahArsip->id;
            $foto->save();
        }

        $tempDokumen = KhazanahArsipDokumen::where('user_id', auth()->user()->id)->whereNull('khazanah_id')->get();
        foreach ($tempDokumen as $dok) {
            $dok->khazanah_id = $khazanahArsip->id;
            $dok->save();
        }


        return redirect()->route('arsip-kepresidenan.khazanah.index')->with('success', 'Data berhasil disimpan');
    }

    public function destroyKhazanahArsip($id)
    {

        $id = Crypt::decrypt($id);

        $khazanah = KhazanahArsip::find($id);
        if ($khazanah) {
            // delete file
            $deleteFoto = KhazanahArsipFoto::where('khazanah_id', $khazanah->id)->get();
            foreach ($deleteFoto as $foto) {
                $path = public_path($foto->filename);
                if (file_exists($path))
                    unlink($path);
                $foto->delete();
            }

            $deleteDokumen = KhazanahArsipDokumen::where('khazanah_id', $khazanah->id)->get();
            foreach ($deleteDokumen as $dokumen) {
                $path = public_path($dokumen->filename);
                if (file_exists($path))
                    unlink($path);
                $dokumen->delete();
            }

            // $path = public_path($khazanah->dokumen);
            // if (file_exists($path))
            //     unlink($path);
            $path = public_path($khazanah->thumbnail);
            if (file_exists($path))
                unlink($path);
            $khazanah->delete();

            return response()->json(['success' => 'Data berhasil dihapus']);
        } else {
            return response()->json(['error' => 'Data tidak ditemukan']);
        }
    }

    public function uploadImageKhazanahArsip(Request $request, $id = null)
    {
        $validatedData = Validator::make($request->all(), [
            'file' => 'required|mimes:jpeg,jpg,png|max:51200',
        ]);

        if ($validatedData->fails()) {
            return response()->json(['error' => $validatedData->errors()->first()]);
        }

        $user_id = auth()->user()->id;
        // create directory if not exists
        $directory = 'uploads/khazanah-arsip/';
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        if ($request->hasFile('file')) {
            if ($id) {
                $file = $request->file('file');
                $fileName = time() . $file->getClientOriginalName();
                $file->move($directory, $fileName);
                $new = new KhazanahArsipFoto();
                $new->user_id = $user_id;
                $new->khazanah_id = $id;
                $new->filename = $directory . $fileName;
                $new->original_name = $file->getClientOriginalName();
                $new->save();
            } else {
                $file = $request->file('file');
                $fileName = time() . $file->getClientOriginalName();
                $file->move($directory, $fileName);
                $new = new KhazanahArsipFoto();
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
    public function uploadDokumenKhazanahArsip(Request $request, $id = null)
    {
        $validatedData = Validator::make($request->all(), [
            'file' => 'required|mimes:pdf|max:51200',
        ]);

        if ($validatedData->fails()) {
            return response()->json(['error' => $validatedData->errors()->first()]);
        }

        $user_id = auth()->user()->id;
        // create directory if not exists
        $directory = 'uploads/khazanah-arsip/';
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        if ($request->hasFile('file')) {
            if ($id) {
                $file = $request->file('file');
                $fileName = time() . $file->getClientOriginalName();
                $file->move($directory, $fileName);
                $new = new KhazanahArsipDokumen();
                $new->user_id = $user_id;
                $new->khazanah_id = $id;
                $new->filename = $directory . $fileName;
                $new->original_name = $file->getClientOriginalName();
                $new->save();
            } else {
                $file = $request->file('file');
                $fileName = time() . $file->getClientOriginalName();
                $file->move($directory, $fileName);
                $new = new KhazanahArsipDokumen();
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

    public function deleteImageKhazanahArsip(Request $request)
    {
        if ($request->has('id')) {
            $q = KhazanahArsipFoto::where('khazanah_id', $request->id)->where('original_name', $request->name)->first();
        } else {
            $q = KhazanahArsipFoto::where('original_name', $request->name)->where('user_id', auth()->user()->id)->whereNull('khazanah_id')->first();
        }

        if ($q) {
            $q->delete();
            return response()->json(['success' => 'done']);
        } else {
            return response()->json(['error' => 'File tidak ditemukan']);
        }
    }

    public function deleteDokumenKhazanahArsip(Request $request)
    {
        if ($request->has('id')) {
            $q = KhazanahArsipDokumen::where('khazanah_id', $request->id)->where('original_name', $request->name)->first();
        } else {
            $q = KhazanahArsipDokumen::where('original_name', $request->name)->where('user_id', auth()->user()->id)->whereNull('khazanah_id')->first();
        }
        if ($q) {
            $q->delete();
            return response()->json(['success' => 'done']);
        } else {
            return response()->json(['error' => 'File tidak ditemukan']);
        }
    }

    public function getImageKhazanahArsip(Request $request)
    {
        if ($request->has('id')) {
            $images = KhazanahArsipFoto::where('khazanah_id', $request->id)->get();
        } else {
            $images = KhazanahArsipFoto::where('user_id', auth()->user()->id)->whereNull('khazanah_id')->get();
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

    public function getDokumenKhazanahArsip(Request $request)
    {
        if ($request->has('id')) {
            $images = KhazanahArsipDokumen::where('khazanah_id', $request->id)->get();
        } else {
            $images = KhazanahArsipDokumen::where('user_id', auth()->user()->id)->whereNull('khazanah_id')->get();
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

    public function editKhazanahArsip($id)
    {
        $id = Crypt::decrypt($id);
        $res = KhazanahArsip::find($id);
        $data['data'] = $res;
        return view('pages.arsipkepres.khazanah.edit', $data);
    }

    public function updateKhazanahArsip(Request $request, $id)
    {

        $validatedData = Validator::make($request->all(), [
            'judul' => 'required',
            'jenis' => 'required|in:guide,daftar,inventaris',
            'thumbnail' => 'mimes:jpeg,jpg,png|max:51200',
        ]);

        if ($validatedData->fails()) {
            return redirect()->back()->withErrors($validatedData)->withInput();
        }

        $id = Crypt::decrypt($id);
        $khazanah = KhazanahArsip::find($id);
        if ($khazanah) {

            if ($request->hasFile('thumbnail')) {
                //  delete old file
                $path = public_path($khazanah->thumbnail);
                if (is_file($path))
                    unlink($path);

                //  upload file
                $thumbnail = $request->file('thumbnail');
                $directory = 'uploads/khazanah-arsip/';
                if (!file_exists($directory)) {
                    mkdir($directory, 0777, true);
                }
                $thumbnailName = time() . '-' . $thumbnail->getClientOriginalName();
                $thumbnail->move($directory, $thumbnailName);
                $khazanah->thumbnail = $directory . $thumbnailName;
            }

            //  store to database
            $khazanah->judul = $request->judul;
            $khazanah->slug = \Str::slug($request->judul);
            $khazanah->deskripsi = $request->content;
            $khazanah->is_active = $request->status;
            $khazanah->kategori = $request->kategori;
            $khazanah->created_by = auth()->user()->id;
            $khazanah->save();

            return redirect()->route('arsip-kepresidenan.khazanah.index')->with('success', 'Data berhasil disimpan');
        } else {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }
    }

    public function indexNaskahSumber()
    {
        return view('pages.arsipkepres.naskah.index');
    }

    public function addNaskahSumber()
    {
        // delete all temporary images and dokumen
        $dokumen = ArsipDigitalDokumen::where('user_id', auth()->user()->id)->whereNull('naskah_id')->get();
        foreach ($dokumen as $dok) {
            // delete file
            $path = public_path($dok->filename);
            if (file_exists($path))
                unlink($path);
            $dok->delete();
        }

        $images = ArsipDigitalFoto::where('user_id', auth()->user()->id)->whereNull('naskah_id')->get();
        foreach ($images as $image) {
            // delete file
            $path = public_path($image->filename);
            if (file_exists($path))
                unlink($path);
            $image->delete();
        }
        return view('pages.arsipkepres.naskah.add');
    }

    public function getDataNaskahSumber()
    {
        $q = NaskahSumber::all();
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
                        <a class="dropdown-item" href="' . route('arsip-kepresidenan.naskah.edit', $encryptId) . '">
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

    public function editArsipDigital($id)
    {
        $id = Crypt::decrypt($id);
        $res = NaskahSumber::find($id);
        $data['data'] = $res;
        return view('pages.arsipkepres.naskah.edit', $data);
    }

    public function storeNaskahSumber(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'judul' => 'required',
            'dokumen' => 'required|mimes:pdf|max:51200',
            'thumbnail' => 'required|mimes:jpeg,jpg,png|max:51200',
            'kategori' => 'required|in:katalog,naskah-sumber',
            'jenis' => 'nullable|in:pameran,brosur',
        ]);

        if ($validatedData->fails()) {
            return redirect()->back()->withErrors($validatedData)->withInput();
        }

        $dokumen = $request->file('dokumen');
        $thumbnail = $request->file('thumbnail');

        //  make directory if not exists
        $directory = 'uploads/naskah-sumber/';
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        //  upload file
        $dokumenName = time() . '-' . $dokumen->getClientOriginalName();
        $thumbnailName = time() . '-' . $thumbnail->getClientOriginalName();

        $dokumen->move($directory, $dokumenName);
        $thumbnail->move($directory, $thumbnailName);

        //  store to database
        $naskah =  new NaskahSumber();
        $naskah->judul = $request->judul;
        $naskah->slug = \Str::slug($request->judul);
        $naskah->dokumen = $directory . $dokumenName;
        $naskah->thumbnail = $directory . $thumbnailName;
        $naskah->deskripsi = $request->content;
        $naskah->is_active = $request->status;
        $naskah->kategori = $request->kategori;
        $naskah->jenis = $request->jenis;
        $naskah->created_by = auth()->user()->id;
        $naskah->save();

        $tempFoto = ArsipDigitalFoto::where('user_id', auth()->user()->id)->whereNull('naskah_id')->get();
        foreach ($tempFoto as $foto) {
            $foto->naskah_id = $naskah->id;
            $foto->save();
        }

        $tempDokumen = ArsipDigitalDokumen::where('user_id', auth()->user()->id)->whereNull('naskah_id')->get();
        foreach ($tempDokumen as $dok) {
            $dok->naskah_id = $naskah->id;
            $dok->save();
        }


        return redirect()->route('arsip-kepresidenan.naskah.index')->with('success', 'Data berhasil disimpan');
    }

    public function destroyNaskahSumber($id)
    {
        $id = Crypt::decrypt($id);

        $naskah = NaskahSumber::find($id);
        if ($naskah) {
            // delete foto and dokumen
            $deleteFoto = ArsipDigitalFoto::where('naskah_id', $naskah->id)->get();
            foreach ($deleteFoto as $foto) {
                $path = public_path($foto->filename);
                if (file_exists($path))
                    unlink($path);
                $foto->delete();
            }

            $deleteDokumen = ArsipDigitalDokumen::where('naskah_id', $naskah->id)->get();
            foreach ($deleteDokumen as $dokumen) {
                $path = public_path($dokumen->filename);
                if (file_exists($path))
                    unlink($path);
                $dokumen->delete();
            }

            // delete file
            $path = public_path($naskah->dokumen);
            if (file_exists($path))
                unlink($path);
            $path = public_path($naskah->thumbnail);
            if (file_exists($path))
                unlink($path);
            $naskah->delete();

            return response()->json(['success' => 'Data berhasil dihapus']);
        }
    }

    public function uploadImageArsipDigital(Request $request, $id = null)
    {
        $validatedData = Validator::make($request->all(), [
            'file' => 'required|mimes:jpeg,jpg,png|max:51200',
        ]);

        if ($validatedData->fails()) {
            return response()->json(['error' => $validatedData->errors()->first()]);
        }

        $user_id = auth()->user()->id;
        // create directory if not exists
        $directory = 'uploads/arsip-digital/';
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        if ($request->hasFile('file')) {
            if ($id) {
                $file = $request->file('file');
                $fileName = time() . $file->getClientOriginalName();
                $file->move($directory, $fileName);
                $new = new ArsipDigitalFoto();
                $new->user_id = $user_id;
                $new->naskah_id = $id;
                $new->filename = $directory . $fileName;
                $new->original_name = $file->getClientOriginalName();
                $new->save();
            } else {
                $file = $request->file('file');
                $fileName = time() . $file->getClientOriginalName();
                $file->move($directory, $fileName);
                $new = new ArsipDigitalFoto();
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

    public function deleteImageArsipDigital(Request $request)
    {
        if ($request->has('id')) {
            $q = ArsipDigitalFoto::where('naskah_id', $request->id)->where('original_name', $request->name)->first();
        } else {
            $q = ArsipDigitalFoto::where('original_name', $request->name)->where('user_id', auth()->user()->id)->whereNull('naskah_id')->first();
        }
        if ($q) {
            $q->delete();
            return response()->json(['success' => 'done']);
        } else {
            return response()->json(['error' => 'File tidak ditemukan']);
        }
    }

    public function uploadDokumenArsipDigital(Request $request, $id = null)
    {
        $validatedData = Validator::make($request->all(), [
            'file' => 'required|mimes:pdf|max:51200',
        ]);

        if ($validatedData->fails()) {
            return response()->json(['error' => $validatedData->errors()->first()]);
        }

        $user_id = auth()->user()->id;
        // create directory if not exists
        $directory = 'uploads/arsip-digital/';
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        if ($request->hasFile('file')) {
            if ($id) {
                $file = $request->file('file');
                $fileName = time() . $file->getClientOriginalName();
                $file->move($directory, $fileName);
                $new = new ArsipDigitalDokumen();
                $new->user_id = $user_id;
                $new->naskah_id = $id;
                $new->filename = $directory . $fileName;
                $new->original_name = $file->getClientOriginalName();
                $new->save();
            } else {
                $file = $request->file('file');
                $fileName = time() . $file->getClientOriginalName();
                $file->move($directory, $fileName);
                $new = new ArsipDigitalDokumen();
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

    public function deleteDokumenArsipDigital(Request $request)
    {
        if ($request->has('id')) {
            $q = ArsipDigitalDokumen::where('naskah_id', $request->id)->where('original_name', $request->name)->first();
        } else {
            $q = ArsipDigitalDokumen::where('original_name', $request->name)->where('user_id', auth()->user()->id)->whereNull('naskah_id')->first();
        }
        if ($q) {
            $q->delete();
            return response()->json(['success' => 'done']);
        } else {
            return response()->json(['error' => 'File tidak ditemukan']);
        }
    }

    public function getImageArsipDigital(Request $request)
    {
        if ($request->has('id')) {
            $images = ArsipDigitalFoto::where('naskah_id', $request->id)->get();
        } else {
            $images = ArsipDigitalFoto::where('user_id', auth()->user()->id)->whereNull('naskah_id')->get();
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

    public function getDokumenArsipDigital(Request $request)
    {
        if ($request->has('id')) {
            $images = ArsipDigitalDokumen::where('naskah_id', $request->id)->get();
        } else {
            $images = ArsipDigitalDokumen::where('user_id', auth()->user()->id)->whereNull('naskah_id')->get();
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

    public function updateArsipDigital(Request $request, $id)
    {
        $validatedData = Validator::make($request->all(), [
            'judul' => 'required',
            'thumbnail' => 'mimes:jpeg,jpg,png|max:51200',
            'dokumen' => 'mimes:pdf|max:51200',
        ]);

        if ($validatedData->fails()) {
            return redirect()->back()->withErrors($validatedData)->withInput();
        }

        $id = Crypt::decrypt($id);
        $naskah = NaskahSumber::find($id);
        if ($naskah) {

            if ($request->hasFile('thumbnail')) {
                //  delete old file
                $path = public_path($naskah->thumbnail);
                if (is_file($path))
                    unlink($path);

                //  upload file
                $thumbnail = $request->file('thumbnail');
                $directory = 'uploads/naskah-sumber/';
                if (!file_exists($directory)) {
                    mkdir($directory, 0777, true);
                }
                $thumbnailName = time() . '-' . $thumbnail->getClientOriginalName();
                $thumbnail->move($directory, $thumbnailName);
                $naskah->thumbnail = $directory . $thumbnailName;
            }

            if($request->hasFile('dokumen')){
                //  delete old file
                $path = public_path($naskah->dokumen);
                if (is_file($path))
                    unlink($path);

                //  upload file
                $dokumen = $request->file('dokumen');
                $directory = 'uploads/naskah-sumber/';
                if (!file_exists($directory)) {
                    mkdir($directory, 0777, true);
                }
                $dokumenName = time() . '-' . $dokumen->getClientOriginalName();
                $dokumen->move($directory, $dokumenName);
                $naskah->dokumen = $directory . $dokumenName;
            }

            //  store to database
            $naskah->judul = $request->judul;
            $naskah->slug = \Str::slug($request->judul);
            $naskah->deskripsi = $request->content;
            $naskah->is_active = $request->status;
            $naskah->created_by = auth()->user()->id;
            $naskah->save();

            return redirect()->route('arsip-kepresidenan.naskah.index')->with('success', 'Data berhasil disimpan');
        } else {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }
    }

    public function indexSaranaBantu()
    {
        return view('pages.arsipkepres.sarana.index');
    }

    public function addSaranaBantu()
    {
        return view('pages.arsipkepres.sarana.add');
    }

    public function getDataSaranaBantu()
    {
        $q = SaranaBantuTemu::all();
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
                        <a class="dropdown-item" onclick="edit(' . $encryptId . ')" href="#">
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

    public function storeSaranaBantu(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'judul' => 'required',
            'dokumen' => 'required|mimes:pdf|max:51200',
            'thumbnail' => 'required|mimes:jpeg,jpg,png|max:51200',
        ]);

        if ($validatedData->fails()) {
            return redirect()->back()->withErrors($validatedData)->withInput();
        }

        $dokumen = $request->file('dokumen');
        $thumbnail = $request->file('thumbnail');

        //  make directory if not exists
        $directory = 'uploads/sarana-bantu/';
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        //  upload file
        $dokumenName = time() . '-' . $dokumen->getClientOriginalName();
        $thumbnailName = time() . '-' . $thumbnail->getClientOriginalName();

        $dokumen->move($directory, $dokumenName);
        $thumbnail->move($directory, $thumbnailName);

        //  store to database
        $sarana = new SaranaBantuTemu();
        $sarana->judul = $request->judul;
        $sarana->slug = \Str::slug($request->judul);
        $sarana->dokumen = $directory . $dokumenName;
        $sarana->thumbnail = $directory . $thumbnailName;
        $sarana->deskripsi = $request->content;
        $sarana->is_active = $request->status;
        $sarana->created_by = auth()->user()->id;
        $sarana->save();

        return redirect()->route('arsip-kepresidenan.sarana.index')->with('success', 'Data berhasil disimpan');
    }
}
