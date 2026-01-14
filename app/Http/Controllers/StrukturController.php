<?php

namespace App\Http\Controllers;

use App\Models\Struktur;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class StrukturController extends Controller
{
    public function index()
    {
        return view('pages.struktur.index');
    }

    public function getAll()
    {
        $q = Struktur::get();

        return DataTables::of($q)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == true) {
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
            ->rawColumns(['is_active', 'aksi'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                Rule::unique('struktur', 'name'),
            ],
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'name.unique' => 'Nama sudah ada',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $struktur = new Struktur();
            $struktur->name = $request->name;
            $struktur->is_active = $request->is_active;
            $struktur->save();

            DB::commit();

            return redirect()->back()->with('success', 'Struktur berhasil ditambahkan');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->back()->with('error', 'Struktur gagal ditambahkan');
        }
    }

    public function edit(Request $request)
    {
        try {
            $struktur = Struktur::findOrFail(Crypt::decrypt($request->id));
            return response()->view('pages.struktur.edit', compact('struktur'));
        } catch (\Throwable $th) {
            return response()->view('error.notFoundInModal');
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                Rule::unique('struktur', 'name'),
            ],
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'name.unique' => 'Nama sudah ada',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with(['method' => 'patch', 'id' => $id])->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $struktur = Struktur::find(Crypt::decrypt($id));
            $struktur->name = $request->name;
            $struktur->is_active = $request->is_active;
            $struktur->save();

            DB::commit();

            return redirect()->back()->with('success', 'Struktur berhasil diubah');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->back()->with('error', 'Struktur gagal diubah');
        }
    }

    public function destroy(Request $request)
    {
        $id = Crypt::decrypt($request->id);
        $struktur = Struktur::find($id);
        $struktur->delete();

        return response()->json();
    }
}
