<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\KontakDepartemen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class KontakDepartemenController extends Controller
{
    public function index()
    {
        $departemen = Departemen::get();
        return view('pages.kontak-departemen.index', compact('departemen'));
    }

    public function getAll()
    {
        $q = KontakDepartemen::get();

        return DataTables::of($q)
            ->editColumn('departemen_id', function ($query) {
                return $query->departemen?->name;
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
            ->rawColumns(['aksi'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => ['required'],
            'no_wa' => ['required'],
            'departemen_id' => ['required', 'exists:departemen,id']
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'no_wa.required' => 'No WA tidak boleh kosong',
            'departemen_id.required' => 'Departemen tidak boleh kosong',
            'departemen_id.exists' => 'Departemen tidak valid'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $kontak = new KontakDepartemen();
            $kontak->nama = $request->nama;
            $kontak->no_wa = $request->no_wa;
            $kontak->departemen_id = $request->departemen_id;
            $kontak->save();

            DB::commit();

            return redirect()->back()->with('success', 'Kontak Departemen berhasil ditambahkan');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->back()->with('error', 'Kontak Departemen gagal ditambahkan');
        }
    }

    public function edit(Request $request)
    {
        try {
            $departemen = Departemen::get();
            $kontak = KontakDepartemen::findOrFail(Crypt::decrypt($request->id));
            return response()->view('pages.kontak-departemen.edit', compact('kontak', 'departemen'));
        } catch (\Throwable $th) {
            return response()->view('error.notFoundInModal');
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama' => ['required'],
            'no_wa' => ['required'],
            'departemen_id' => ['required', 'exists:departemen,id']
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'no_wa.required' => 'No WA tidak boleh kosong',
            'departemen_id.required' => 'Departemen tidak boleh kosong',
            'departemen_id.exists' => 'Departemen tidak valid'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with(['method' => 'patch', 'id' => $id])->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $kontak = KontakDepartemen::find(Crypt::decrypt($id));
            $kontak->nama = $request->nama;
            $kontak->no_wa = $request->no_wa;
            $kontak->departemen_id = $request->departemen_id;
            $kontak->save();

            DB::commit();

            return redirect()->back()->with('success', 'Kontak Departemen berhasil diubah');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->back()->with('error', 'Kontak Departemen gagal diubah');
        }
    }

    public function destroy(Request $request)
    {
        $id = Crypt::decrypt($request->id);
        $kontak = KontakDepartemen::find($id);
        $kontak->delete();

        return response()->json();
    }
}
