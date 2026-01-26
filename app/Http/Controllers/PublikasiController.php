<?php

namespace App\Http\Controllers;

use App\Imports\BeritaImport;
use App\Models\Acara;
use App\Models\PublikasiBerita;
use App\Models\PublikasiDop;
use App\Models\PublikasiJasaPresiden;
use App\Models\PublikasiJasaPresidenFoto;
use App\Models\PublikasiTag;
use App\Models\PublikasiTopSecret;
use App\Models\PublikasiWawancara;
use Dotenv\Exception\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class PublikasiController extends Controller
{
    public function indexBerita()
    {

        return view('pages.publikasi.berita.index');
    }

    public function addBerita()
    {
        return view('pages.publikasi.berita.add');
    }

    public function editBerita($id)
    {
        $id = Crypt::decrypt($id);
        $data['berita'] = PublikasiBerita::find($id);
        return view('pages.publikasi.berita.edit', $data);
    }

    public function storeBerita(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'judul' => 'required|unique:publikasi_berita',
            'content' => 'required',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'judul.required' => 'Judul berita harus diisi',
            'judul.unique' => 'Judul berita sudah ada',
            'content.required' => 'Deskripsi berita harus diisi',
            'thumbnail.required' => 'Thumbnail berita harus diisi',
            'thumbnail.image' => 'Thumbnail berita harus berupa gambar',
            'thumbnail.mimes' => 'Thumbnail berita harus berupa gambar dengan format jpeg, png, jpg, gif, atau svg',
            'thumbnail.max' => 'Ukuran thumbnail berita maksimal 2MB',
        ]);

        // craete folder if not exist
        if (!file_exists(public_path('uploads/berita'))) {
            mkdir(public_path('uploads/berita'), 0777, true);
        }

        $thumbnail = $request->file('thumbnail');
        $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();

        $thumbnail->move(public_path('uploads/berita'), $thumbnailName);

        $berita = new PublikasiBerita();
        $berita->judul = $request->judul;
        $berita->slug = \Str::slug($request->judul);
        $berita->deskripsi = $request->content;
        $berita->thumbnail = $thumbnailName;
        $berita->is_active = $request->status;
        $berita->created_by = auth()->user()->id;
        $berita->tanggal_berita = $request->tanggal_berita;



        $berita->save();


        if ($request->tag) {
            if (count($request->tag) > 0) {
                foreach ($request->tag as $tag) {
                    $ntag = new PublikasiTag();
                    $ntag->jenis_publikasi = 'berita';
                    $ntag->publikasi_id = $berita->id;
                    $ntag->tag = $tag;
                    $ntag->save();
                }
            }
        }

        return redirect()->route('publikasi.berita.index')->with('success', 'Berita berhasil ditambahkan');
    }

    public function updateBerita($id, Request $request)
    {
        $id = Crypt::decrypt($id);
        $request->validate([
            'judul' => 'required|unique:publikasi_berita,judul,' . $id,
            'content' => 'required',
            'thumbnail' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'judul.required' => 'Judul berita harus diisi',
            'judul.unique' => 'Judul berita sudah ada',
            'content.required' => 'Deskripsi berita harus diisi',
            'thumbnail.image' => 'Thumbnail berita harus berupa gambar',
            'thumbnail.mimes' => 'Thumbnail berita harus berupa gambar dengan format jpeg, png, jpg, gif, atau svg',
            'thumbnail.max' => 'Ukuran thumbnail berita maksimal 2MB',
        ]);

        $berita = PublikasiBerita::find($id);
        $berita->judul = $request->judul;
        $berita->slug = \Str::slug($request->judul);
        $berita->deskripsi = $request->content;
        if ($request->hasFile('thumbnail')) {
            //  remove old image
            if (file_exists(public_path('uploads/berita/' . $berita->thumbnail))) {
                unlink(public_path('uploads/berita/' . $berita->thumbnail));
            }

            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();
            $thumbnail->move(public_path('uploads/berita'), $thumbnailName);
            $berita->thumbnail = $thumbnailName;
        }
        $berita->is_active = $request->status;
        $berita->tanggal_berita = $request->tanggal_berita;
        $berita->save();

        return redirect()->route('publikasi.berita.index')->with('success', 'Berita berhasil diupdate');
    }
    public function getDataBerita()
    {
        $q = PublikasiBerita::all();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('thumbnail', function ($query) {
                if ($query->thumbnail == null) {
                    return '<img src="https://image.pngaaa.com/13/1887013-middle.png" class="rounded me-1" width="150" alt="gambar">';
                }
                return '<img src="' . asset('uploads/berita/' . $query->thumbnail) . '" class="rounded me-1" width="150" alt="gambar">';
            })
            ->editColumn('tanggal_berita', function ($query) {
                return dateIndo($query->tanggal_berita);
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="' . route('publikasi.berita.edit', $encryptId) . '">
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

    public function destroyBerita($id)
    {
        $id = Crypt::decrypt($id);
        $berita = PublikasiBerita::find($id);
        if (file_exists(public_path('uploads/berita/' . $berita->thumbnail))) {
            try {
                unlink(public_path('uploads/berita/' . $berita->thumbnail));
            } catch (\Exception $e) {
            }
            // unlink(public_path('uploads/berita/' . $berita->thumbnail));
        }
        $berita->delete();
        return response()->json(['status' => 'success', 'message' => 'Berita berhasil dihapus']);
    }


    public function importBerita(Request $request)
    {
        $validateData = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls',
        ]);

        if ($validateData->fails()) {
            return redirect()->back()->withErrors($validateData)->withInput();
        }

        DB::beginTransaction();

        try {
            Excel::import(new BeritaImport, $request->file('file'));

            DB::commit();
            return redirect()->back()->with('success', 'Data berhasil diimport');
        } catch (ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan. ' . $e->getMessage());
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengimport data. ' . $e->getMessage());
        }
    }

    public function indexEvent()
    {
        return view('pages.publikasi.event.index');
    }

    public function addEvent()
    {
        return view('pages.publikasi.event.add');
    }

    public function storeEvent(Request $request)
    {
        $request->validate([
            'judul' => 'required|unique:publikasi_acara',
            'content' => 'required',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'judul.required' => 'Nam acara harus diisi',
            'judul.unique' => 'Nam acara sudah ada',
            'content.required' => 'Deskripsi berita harus diisi',
            'thumbnail.required' => 'Thumbnail berita harus diisi',
            'thumbnail.image' => 'Thumbnail berita harus berupa gambar',
            'thumbnail.mimes' => 'Thumbnail berita harus berupa gambar dengan format jpeg, png, jpg, gif, atau svg',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2MB',
        ]);

        // craete folder if not exist
        if (!file_exists(public_path('uploads/event'))) {
            mkdir(public_path('uploads/event'), 0777, true);
        }

        $thumbnail = $request->file('thumbnail');
        $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();

        $thumbnail->move(public_path('uploads/event'), $thumbnailName);

        $berita = new Acara();
        $berita->judul = $request->judul;
        $berita->slug = \Str::slug($request->judul);
        $berita->deskripsi = $request->content;
        $berita->thumbnail = $thumbnailName;
        $berita->is_active = $request->status;
        $berita->created_by = auth()->user()->id;
        $berita->tanggal_acara = $request->tanggal_acara;
        $berita->save();


        if ($request->tag) {
            if (count($request->tag) > 0) {
                foreach ($request->tag as $tag) {
                    $ntag = new PublikasiTag();
                    $ntag->jenis_publikasi = 'event';
                    $ntag->publikasi_id = $berita->id;
                    $ntag->tag = $tag;
                    $ntag->save();
                }
            }
        }

        return redirect()->route('publikasi.event.index')->with('success', 'Berita berhasil ditambahkan');
    }

    public function getDataEvent()
    {
        $q = Acara::all();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('thumbnail', function ($query) {
                return '<img src="' . asset('uploads/event/' . $query->thumbnail) . '" class="rounded me-1" width="150" alt="gambar">';
            })
            ->editColumn('tanggal_acara', function ($query) {
                return dateIndo($query->tanggal_acara);
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="' . route('publikasi.event.edit', $encryptId) . '">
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

    public function destroyEvent($id)
    {
        $id = Crypt::decrypt($id);
        $berita = Acara::find($id);
        if (file_exists(public_path('uploads/event/' . $berita->thumbnail))) {
            unlink(public_path('uploads/event/' . $berita->thumbnail));
        }
        $berita->delete();
        return response()->json(['status' => 'success', 'message' => 'Berita berhasil dihapus']);
    }

    public function editEvent($id)
    {
        $id = Crypt::decrypt($id);
        $data['data'] = Acara::find($id);
        return view('pages.publikasi.event.edit', $data);
    }

    public function updateEvent($id, Request $request)
    {
        $id = Crypt::decrypt($id);
        $request->validate([
            'judul' => 'required|unique:publikasi_acara,judul,' . $id,
            'content' => 'required',
            'thumbnail' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'judul.required' => 'Nam acara harus diisi',
            'judul.unique' => 'Nam acara sudah ada',
            'content.required' => 'Deskripsi berita harus diisi',
            'thumbnail.image' => 'Thumbnail berita harus berupa gambar',
            'thumbnail.mimes' => 'Thumbnail berita harus berupa gambar dengan format jpeg, png, jpg, gif, atau svg',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2MB',
        ]);

        $berita = Acara::find($id);
        $berita->judul = $request->judul;
        $berita->slug = \Str::slug($request->judul);
        $berita->deskripsi = $request->content;
        if ($request->hasFile('thumbnail')) {
            //  remove old image
            if (file_exists(public_path('uploads/event/' . $berita->thumbnail))) {
                unlink(public_path('uploads/event/' . $berita->thumbnail));
            }

            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();
            $thumbnail->move(public_path('uploads/event'), $thumbnailName);
            $berita->thumbnail = $thumbnailName;
        }
        $berita->is_active = $request->status;
        $berita->tanggal_acara = $request->tanggal_acara;
        $berita->save();

        return redirect()->route('publikasi.event.index')->with('success', 'Event berhasil diupdate');
    }

    public function indexJasPres()
    {
        $deleteTemp = PublikasiJasaPresidenFoto::where('user_id', auth()->user()->id)->whereNull('publikasi_jasa_presiden_id')->get();
        foreach ($deleteTemp as $dt) {
            if (file_exists($dt->filename)) {
                unlink($dt->filename);
            }
            $dt->delete();
        }
        return view('pages.publikasi.jaspres.index');
    }

    public function addJasPres()
    {
        return view('pages.publikasi.jaspres.add');
    }

    public function uploadFotoJasPres(Request $request, $id = null)
    {
        $validatedData = Validator::make($request->all(), [
            'file' => 'required|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($validatedData->fails()) {
            return response()->json(['error' => $validatedData->errors()->first()]);
        }

        $user_id = auth()->user()->id;
        // create directory if not exists
        $directory = 'uploads/jaspres/';
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        if ($request->hasFile('file')) {
            if ($id) {
                $file = $request->file('file');
                $fileName = time() . $file->getClientOriginalName();
                $file->move($directory, $fileName);
                $new = new PublikasiJasaPresidenFoto();
                $new->filename = $directory . $fileName;
                $new->original_name = $file->getClientOriginalName();
                $new->publikasi_jasa_presiden_id = $id;
                $new->save();
            } else {
                $file = $request->file('file');
                $fileName = time() . $file->getClientOriginalName();
                $file->move($directory, $fileName);
                $new = new PublikasiJasaPresidenFoto();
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

    public function getFotoJasPres(Request $request)
    {

        if ($request->has('id')) {
            $images = PublikasiJasaPresidenFoto::where('publikasi_jasa_presiden_id', $request->id)->get();
        } else {
            $images = PublikasiJasaPresidenFoto::where('user_id', auth()->user()->id)->whereNull('publikasi_jasa_presiden_id')->get();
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

    public function deleteFotoJasPres(Request $request)
    {
        if ($request->id) {
            $q = PublikasiJasaPresidenFoto::where('publikasi_jasa_presiden_id', $request->id)->where('original_name', $request->name)->first();
        } else {
            $q = PublikasiJasaPresidenFoto::where('original_name', $request->name)->where('user_id', auth()->user()->id)->whereNull('publikasi_jasa_presiden_id')->first();
        }
        if ($q) {
            $q->delete();
            return response()->json(['success' => 'done']);
        } else {
            return response()->json(['error' => 'File tidak ditemukan']);
        }
    }

    public function storeJasPres(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'content' => 'required',
            'link_instagram' => 'nullable|url',
        ], [
            'judul.required' => 'Nama harus diisi',
            'content.required' => 'Deskripsi harus diisi',
            'link_instagram.url' => 'Link Instagram tidak valid',
        ]);

        $user_id = auth()->user()->id;
        $foto = PublikasiJasaPresidenFoto::where('user_id', $user_id)->whereNull('publikasi_jasa_presiden_id')->get();
        if ($foto->count() == 0) {
            return redirect()->back()->with('error', 'Foto harus diisi');
        }

        $new = new PublikasiJasaPresiden();
        $new->judul = $request->judul;
        $new->slug = \Str::slug($request->slug);
        $new->deskripsi = $request->content;
        $new->is_active = $request->status;
        $new->link_instagram = $request->link_instagram;
        $new->created_by = $user_id;

        try {
            $new->save();

            foreach ($foto as $f) {
                $f->publikasi_jasa_presiden_id = $new->id;
                $f->save();
            }
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Data gagal disimpan, hindari penggunaan icon pada deskripsi');
        }


        return redirect()->route('publikasi.jaspres.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function getDataJasPres(Request $request)
    {
        $q = PublikasiJasaPresiden::all();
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
                        <a class="dropdown-item" href="' . route('publikasi.jaspres.edit', $encryptId) . '">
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

    public function destroyJasPres($id)
    {
        $id = Crypt::decrypt($id);
        $berita = PublikasiJasaPresiden::find($id);
        $foto = PublikasiJasaPresidenFoto::where('publikasi_jasa_presiden_id', $id)->get();
        foreach ($foto as $f) {
            if (file_exists($f->filename)) {
                unlink($f->filename);
            }
            $f->delete();
        }
        $berita->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }

    public function editJasPres($id)
    {
        $id = Crypt::decrypt($id);
        $data['data'] = PublikasiJasaPresiden::find($id);
        return view('pages.publikasi.jaspres.edit', $data);
    }

    public function updateJasPres($id, Request $request)
    {
        $id = Crypt::decrypt($id);
        $request->validate([
            'judul' => 'required',
            'content' => 'required',
            'link_instagram' => 'nullable|url',
        ], [
            'judul.required' => 'Nama harus diisi',
            'content.required' => 'Deskripsi harus diisi',
            'link_instagram.url' => 'Link Instagram tidak valid',
        ]);

        $foto = PublikasiJasaPresidenFoto::where('publikasi_jasa_presiden_id', $id)->get();
        if ($foto->count() == 0) {
            return redirect()->back()->with('error', 'Foto harus diisi');
        }

        $new = PublikasiJasaPresiden::find($id);
        $new->judul = $request->judul;
        $new->slug = \Str::slug($request->slug);
        $new->deskripsi = $request->content;
        $new->link_instagram = $request->link_instagram;
        $new->is_active = $request->status;
        try {
            $new->save();
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Data gagal disimpan, hindari penggunaan icon pada deskripsi');
        }

        return redirect()->route('publikasi.jaspres.index')->with('success', 'Data berhasil diupdate');
    }

    public function indexTop()
    {
        return view('pages.publikasi.topsecret.index');
    }

    public function addTop()
    {
        return view('pages.publikasi.topsecret.add');
    }

    public function storeTop(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required',
            'content' => 'required',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'id_youtube' => 'required',
        ], [
            'judul.required' => 'Judul harus diisi',
            'content.required' => 'Deskripsi harus diisi',
            'thumbnail.required' => 'Thumbnail harus diisi',
            'thumbnail.image' => 'Thumbnail harus berupa gambar',
            'thumbnail.mimes' => 'Thumbnail harus berupa gambar dengan format jpeg, png, jpg, gif, atau svg',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2MB',
            'id_youtube.required' => 'ID Youtube harus diisi',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $thumbnail = $request->file('thumbnail');
        $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();

        $thumbnail->move(public_path('uploads/topsecret'), $thumbnailName);

        $new = new PublikasiTopSecret();
        $new->judul = $request->judul;
        $new->slug = \Str::slug($request->judul);
        $new->deskripsi = $request->content;
        $new->thumbnail = $thumbnailName;
        $new->id_youtube = $request->id_youtube;
        $new->is_active = $request->status;
        $new->created_by = auth()->user()->id;
        $new->save();


        if ($request->tag) {
            if (count($request->tag) > 0) {
                foreach ($request->tag as $tag) {
                    $ntag = new PublikasiTag();
                    $ntag->jenis_publikasi = 'topsecret';
                    $ntag->publikasi_id = $new->id;
                    $ntag->tag = $tag;
                    $ntag->save();
                }
            }
        }


        return redirect()->route('publikasi.top.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function getDataTop()
    {
        $q = PublikasiTopSecret::all();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('thumbnail', function ($query) {
                return '<img src="' . asset('uploads/topsecret/' . $query->thumbnail) . '" class="rounded me-1" width="150" alt="gambar">';
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="' . route('publikasi.top.edit', $encryptId) . '">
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

    public function destroyTop($id)
    {
        $id = Crypt::decrypt($id);
        $berita = PublikasiTopSecret::find($id);
        if (file_exists(public_path('uploads/topsecret/' . $berita->thumbnail))) {
            unlink(public_path('uploads/topsecret/' . $berita->thumbnail));
        }
        $berita->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }

    public function editTop($id)
    {
        $id = Crypt::decrypt($id);
        $data['data'] = PublikasiTopSecret::find($id);
        return view('pages.publikasi.topsecret.edit', $data);
    }

    public function updateTop($id, Request $request)
    {
        $id = Crypt::decrypt($id);
        $request->validate([
            'judul' => 'required',
            'content' => 'required',
            'thumbnail' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'id_youtube' => 'required',
        ], [
            'judul.required' => 'Judul harus diisi',
            'content.required' => 'Deskripsi harus diisi',
            'thumbnail.image' => 'Thumbnail harus berupa gambar',
            'thumbnail.mimes' => 'Thumbnail harus berupa gambar dengan format jpeg, png, jpg, gif, atau svg',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2MB',
            'id_youtube.required' => 'ID Youtube harus diisi',
        ]);

        $berita = PublikasiTopSecret::find($id);
        $berita->judul = $request->judul;
        $berita->slug = \Str::slug($request->judul);
        $berita->deskripsi = $request->content;
        if ($request->hasFile('thumbnail')) {
            //  remove old image
            if (file_exists(public_path('uploads/topsecret/' . $berita->thumbnail))) {
                unlink(public_path('uploads/topsecret/' . $berita->thumbnail));
            }

            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();
            $thumbnail->move(public_path('uploads/topsecret'), $thumbnailName);
            $berita->thumbnail = $thumbnailName;
        }
        $berita->id_youtube = $request->id_youtube;
        $berita->is_active = $request->status;
        $berita->save();

        return redirect()->route('publikasi.top.index')->with('success', 'Data berhasil diupdate');
    }

    public function indexDop()
    {
        return view('pages.publikasi.dop.index');
    }

    public function addDop()
    {
        return view('pages.publikasi.dop.add');
    }

    public function storeDop(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required',
            'content' => 'required',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'id_youtube' => 'required',
        ], [
            'judul.required' => 'Judul harus diisi',
            'content.required' => 'Deskripsi harus diisi',
            'thumbnail.required' => 'Thumbnail harus diisi',
            'thumbnail.image' => 'Thumbnail harus berupa gambar',
            'thumbnail.mimes' => 'Thumbnail harus berupa gambar dengan format jpeg, png, jpg, gif, atau svg',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2MB',
            'id_youtube.required' => 'ID Youtube harus diisi',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $thumbnail = $request->file('thumbnail');
        $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();

        $thumbnail->move(public_path('uploads/dop'), $thumbnailName);

        $new = new PublikasiDop();
        $new->judul = $request->judul;
        $new->slug = \Str::slug($request->judul);
        $new->deskripsi = $request->content;
        $new->thumbnail = $thumbnailName;
        $new->id_youtube = $request->id_youtube;
        $new->is_active = $request->status;
        $new->created_by = auth()->user()->id;
        $new->save();


        if ($request->tag) {
            if (count($request->tag) > 0) {
                foreach ($request->tag as $tag) {
                    $ntag = new PublikasiTag();
                    $ntag->jenis_publikasi = 'dop';
                    $ntag->publikasi_id = $new->id;
                    $ntag->tag = $tag;
                    $ntag->save();
                }
            }
        }

        return redirect()->route('publikasi.dop.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function getDataDop()
    {
        $q = PublikasiDop::all();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('thumbnail', function ($query) {
                return '<img src="' . asset('uploads/dop/' . $query->thumbnail) . '" class="rounded me-1" width="150" alt="gambar">';
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="' . route('publikasi.dop.edit', $encryptId) . '">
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

    public function destroyDop($id)
    {
        $id = Crypt::decrypt($id);
        $berita = PublikasiDop::find($id);
        if (file_exists(public_path('uploads/dop/' . $berita->thumbnail))) {
            unlink(public_path('uploads/dop/' . $berita->thumbnail));
        }
        $berita->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }

    public function editDop($id)
    {
        $id = Crypt::decrypt($id);
        $data['data'] = PublikasiDop::find($id);
        return view('pages.publikasi.dop.edit', $data);
    }

    public function updateDop($id, Request $request)
    {
        $id = Crypt::decrypt($id);
        $request->validate([
            'judul' => 'required',
            'content' => 'required',
            'thumbnail' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'id_youtube' => 'required',
        ], [
            'judul.required' => 'Judul harus diisi',
            'content.required' => 'Deskripsi harus diisi',
            'thumbnail.image' => 'Thumbnail harus berupa gambar',
            'thumbnail.mimes' => 'Thumbnail harus berupa gambar dengan format jpeg, png, jpg, gif, atau svg',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2MB',
            'id_youtube.required' => 'ID Youtube harus diisi',
        ]);


        $berita = PublikasiDop::find($id);
        $berita->judul = $request->judul;
        $berita->slug = \Str::slug($request->judul);
        $berita->deskripsi = $request->content;
        if ($request->hasFile('thumbnail')) {
            //  remove old image
            if (file_exists(public_path('uploads/dop/' . $berita->thumbnail))) {
                unlink(public_path('uploads/dop/' . $berita->thumbnail));
            }

            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();
            $thumbnail->move(public_path('uploads/dop'), $thumbnailName);
            $berita->thumbnail = $thumbnailName;
        }
        $berita->id_youtube = $request->id_youtube;
        $berita->is_active = $request->status;
        $berita->save();

        return redirect()->route('publikasi.dop.index')->with('success', 'Data berhasil diupdate');
    }

    public function indexWawancara()
    {
        return view('pages.publikasi.wawancara.index');
    }

    public function addWawancara()
    {
        return view('pages.publikasi.wawancara.add');
    }

    public function wawancaraStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required',
            'content' => 'required',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:51200',
            'media' => 'required|mimes:mp4,mov,avi,3gp,wmv,flv,mp3,wav,ogg,oga,webm|max:51200',
        ], [
            'judul.required' => 'Judul harus diisi',
            'content.required' => 'Deskripsi harus diisi',
            'thumbnail.required' => 'Thumbnail harus diisi',
            'thumbnail.image' => 'Thumbnail harus berupa gambar',
            'thumbnail.mimes' => 'Thumbnail harus berupa gambar dengan format jpeg, png, jpg, gif, atau svg',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 50MB',
            'media.required' => 'Media harus diisi',
            'media.file' => 'Media harus berupa file',
            'media.mimes' => 'Media harus berupa file dengan format mp4, mov, avi, 3gp, wmv, flv, mp3, wav, ogg, oga, atau webm',
            'media.max' => 'Ukuran media maksimal 50MB',
        ]);

        if ($validator->fails()) {
            // dd($validator->errors());
            // displa error message
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $jenis_media = 'video';
        if ($request->media->getClientOriginalExtension() == 'mp3' || $request->media->getClientOriginalExtension() == 'wav' || $request->media->getClientOriginalExtension() == 'ogg' || $request->media->getClientOriginalExtension() == 'oga' || $request->media->getClientOriginalExtension() == 'webm') {
            $jenis_media = 'audio';
        }

        $thumbnail = $request->file('thumbnail');
        $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();

        $media = $request->file('media');
        $mediaName = time() . '.' . $media->getClientOriginalExtension();



        $thumbnail->move(public_path('uploads/wawancara'), $thumbnailName);
        $media->move(public_path('uploads/wawancara'), $mediaName);

        $new = new PublikasiWawancara();
        $new->judul = $request->judul;
        $new->slug = \Str::slug($request->judul);
        $new->deskripsi = $request->content;
        $new->thumbnail = $thumbnailName;
        $new->media =  $mediaName;
        $new->jenis_media  = $jenis_media;
        $new->is_active = $request->status;
        $new->deskripsi_singkat = $request->deskripsi_singkat;
        $new->id_youtube = $request->id_youtube;
        $new->created_by = auth()->user()->id;
        $new->save();

        return redirect()->route('publikasi.wawancara.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function getDataWawancara()
    {
        $q = PublikasiWawancara::all();
        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('thumbnail', function ($query) {
                return '<img src="' . asset('uploads/wawancara/' . $query->thumbnail) . '" class="rounded me-1" width="150" alt="gambar">';
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="' . route('publikasi.wawancara.edit', $encryptId) . '">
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

    public function destroyWawancara($id)
    {
        $id = Crypt::decrypt($id);
        $berita = PublikasiWawancara::find($id);
        if (file_exists(public_path('uploads/wawancara/' . $berita->thumbnail))) {
            unlink(public_path('uploads/wawancara/' . $berita->thumbnail));
        }
        if (file_exists(public_path('uploads/wawancara/' . $berita->media))) {
            unlink(public_path('uploads/wawancara/' . $berita->media));
        }
        $berita->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }

    public function editWawancara($id)
    {
        $id = Crypt::decrypt($id);
        $data['data'] = PublikasiWawancara::find($id);
        return view('pages.publikasi.wawancara.edit', $data);
    }

    public function updateWawancara($id, Request $request)
    {
        $id = Crypt::decrypt($id);
        $request->validate([
            'judul' => 'required',
            'content' => 'required',
            'thumbnail' => 'image|mimes:jpeg,png,jpg,gif,svg|max:51200',
            'media' => 'mimes:mp4,mov,avi,3gp,wmv,flv,mp3,wav,ogg,oga,webm|max:51200',
        ], [
            'judul.required' => 'Judul harus diisi',
            'content.required' => 'Deskripsi harus diisi',
            'thumbnail.image' => 'Thumbnail harus berupa gambar',
            'thumbnail.mimes' => 'Thumbnail harus berupa gambar dengan format jpeg, png, jpg, gif, atau svg',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 50MB',
            'media.file' => 'Media harus berupa file',
            'media.mimes' => 'Media harus berupa file dengan format mp4, mov, avi, 3gp, wmv, flv, mp3, wav, ogg, oga, atau webm',
            'media.max' => 'Ukuran media maksimal 50MB',
        ]);

        $berita = PublikasiWawancara::find($id);
        $berita->judul = $request->judul;
        $berita->slug = \Str::slug($request->judul);
        $berita->deskripsi = $request->content;
        $berita->deskripsi_singkat = $request->deskripsi_singkat;
        $berita->id_youtube = $request->id_youtube;
        if ($request->hasFile('thumbnail')) {
            //  remove old image
            if (file_exists(public_path('uploads/wawancara/' . $berita->thumbnail))) {
                unlink(public_path('uploads/wawancara/' . $berita->thumbnail));
            }

            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();
            $thumbnail->move(public_path('uploads/wawancara'), $thumbnailName);
            $berita->thumbnail = $thumbnailName;
        }

        if ($request->hasFile('media')) {
            //  remove old image
            if (file_exists(public_path('uploads/wawancara/' . $berita->media))) {
                unlink(public_path('uploads/wawancara/' . $berita->media));
            }

            if ($request->media->getClientOriginalExtension() == 'mp3' || $request->media->getClientOriginalExtension() == 'wav' || $request->media->getClientOriginalExtension() == 'ogg' || $request->media->getClientOriginalExtension() == 'oga' || $request->media->getClientOriginalExtension() == 'webm') {
                $jenis_media = 'audio';
            } else {
                $jenis_media = 'video';
            }

            $media = $request->file('media');
            $mediaName = time() . '.' . $media->getClientOriginalExtension();
            $media->move(public_path('uploads/wawancara'), $mediaName);
            $berita->media = $mediaName;
            $berita->jenis_media = $jenis_media;
        }

        $berita->is_active = $request->status;
        $berita->save();

        return redirect()->route('publikasi.wawancara.index')->with('success', 'Data berhasil diupdate');
    }
}
