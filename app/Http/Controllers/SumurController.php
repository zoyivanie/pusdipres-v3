<?php

namespace App\Http\Controllers;

use App\Imports\SumurImport;
use App\Models\Field;
use App\Models\Struktur;
use App\Models\Sumur;
use GoogleMaps\Facade\GoogleMapsFacade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Svg\Tag\Rect;
use Yajra\DataTables\Facades\DataTables;

class SumurController extends Controller
{
    public function index()
    {
        return view('pages.sumur.index');
    }

    public function getAll(Request $request)
    {
        ini_set('memory_limit', '2048M');
        $start  = $request->start ?? 0;
        $no = $start + 1;
        $q = Sumur::orderBy('well_name', 'asc');
        return DataTables::of($q)
            ->addColumn('no', function ($q) use (&$no) {
                return $no++ . '.';
            })
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == true) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('struktur_id', function ($query) {
                return $query->struktur?->name;
            })
            ->editColumn('field_id', function ($query) {
                return $query->field?->name;
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="' . route('master.sumur.edit', $encryptId) . '">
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

    public function create()
    {
        $struktur = Struktur::get();
        $field = Field::get();
        $sumur = new Sumur();
        return view('pages.sumur.edit', compact('struktur', 'field', 'sumur'));
    }

    public function edit($id)
    {
        $struktur = Struktur::get();
        $field = Field::get();
        $sumur = Sumur::findOrFail(Crypt::decrypt($id));
        return view('pages.sumur.edit', compact('struktur', 'field', 'sumur'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'well_name' => ['required'],
            'struktur_id' => ['required'],
            'field_id' => ['required']
        ], [
            'well_name.required' => 'Nama tidak boleh kosong',
            'struktur_id.required' => 'Struktur tidak boleh kosong',
            'field_id.required' => 'Struktur tidak boleh kosong',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $struktur = Struktur::find(Crypt::decrypt($request->struktur_id));
        if (!$struktur) {
            DB::rollback();
            return redirect()->back()->withInput()->with('error', 'Struktur tidak valid');
        }
        $field = Field::find(Crypt::decrypt($request->field_id));
        if (!$field) {
            DB::rollback();
            return redirect()->back()->withInput()->with('error', 'Field tidak valid');
        }

        DB::beginTransaction();

        try {
            $lat = str_replace(',', '.', $request->latitude);
            $long = str_replace(',', '.', $request->longitude);

            $sumur = new Sumur();
            $sumur->well_name = $request->well_name;
            $sumur->is_active = $request->is_active;
            $sumur->struktur_id = $struktur->id;
            $sumur->field_id = $field->id;
            $sumur->latitude = $lat;
            $sumur->longitude = $long;
            $sumur->x = $request->x;
            $sumur->y = $request->y;
            $sumur->save();

            DB::commit();

            return redirect()->route('master.sumur.index')->with('success', 'Sumur berhasil ditambahkan');
        } catch (\Throwable $th) {
            dd($th);
            DB::rollback();
            return redirect()->back()->with('error', 'Sumur gagal ditambahkan');
        }
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'well_name' => ['required'],
            'struktur_id' => ['required'],
            'field_id' => ['required']
        ], [
            'well_name.required' => 'Nama tidak boleh kosong',
            'struktur_id.required' => 'Struktur tidak boleh kosong',
            'field_id.required' => 'Struktur tidak boleh kosong',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $struktur = Struktur::find(Crypt::decrypt($request->struktur_id));
        if (!$struktur) {
            DB::rollback();
            return redirect()->back()->withInput()->with('error', 'Struktur tidak valid');
        }
        $field = Field::find(Crypt::decrypt($request->field_id));
        if (!$field) {
            DB::rollback();
            return redirect()->back()->withInput()->with('error', 'Field tidak valid');
        }

        DB::beginTransaction();

        try {
            $lat = str_replace(',', '.', $request->latitude);
            $long = str_replace(',', '.', $request->longitude);

            $sumur = Sumur::findOrFail(Crypt::decrypt($id));
            $sumur->well_name = $request->well_name;
            $sumur->is_active = $request->is_active;
            $sumur->struktur_id = $struktur->id;
            $sumur->field_id = $field->id;
            $sumur->latitude = $lat;
            $sumur->longitude = $long;
            $sumur->x = $request->x;
            $sumur->y = $request->y;
            $sumur->save();

            DB::commit();

            return redirect()->route('master.sumur.index')->with('success', 'Sumur berhasil diubah');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->back()->with('error', 'Sumur gagal diubah');
        }
    }

    public function destroy(Request $request)
    {
        $id = Crypt::decrypt($request->id);
        $field = Sumur::find($id);
        $field->delete();

        return response()->json();
    }

    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => ['required', 'mimes:xlsx']
        ], [
            'file.required' => 'File tidak boleh kosong',
            'file.mimes' => 'File harus memiliki format .xlsx',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $request->validate([
            'file' => 'required|mimes:xlsx'
        ]);

        DB::beginTransaction();

        try {
            Excel::import(new SumurImport, $request->file('file'));

            DB::commit();
            return redirect()->route('master.sumur.index')->with('success', 'Berhasil mengimport data');
        } catch (ValidationException $e) {
            DB::rollBack();
            return redirect()->route('master.sumur.index')->with('error', 'Terjadi kesalahan. ' . $e->getMessage());
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('master.sumur.index')->with('error', 'Gagal mengimport data. ' . $e->getMessage());
        }
    }

    public function petaSebaran()
    {
        $data['fields'] = Field::get();
        $data['struktur'] = Struktur::get();
        return view('pages.sumur.peta-sebaran', $data);
    }

    public function getAllData(Request $request)
    {
        $well = Sumur::query();
        if ($request->field_id) {
            $well->where('field_id', $request->field_id);
        }

        if ($request->struktur_id) {
            $well->where('struktur_id', $request->struktur_id);
        }
        if($request->well_name){
            $well->where('well_name', 'like', '%'.$request->well_name.'%');
        }

        // exclude where latitude and longitude  = 0
        $well->where('latitude', '!=', 0);
        $well->where('longitude', '!=', 0);
       

        $data = $well->get();

        return response()->json($data);
    }

    public function getDetailData(Request $request)
    {
        $sumur = Sumur::find($request->id);

        // get address from lat long
        $response = GoogleMapsFacade::load('geocoding')
            ->setParamByKey('latlng', $sumur->latitude . ',' . $sumur->longitude)
            ->get('results.formatted_address');

        try {
            $sumur->address = $response['results'][1]['formatted_address'];
        } catch (\Throwable $th) {
            $sumur->address = '-';
        }
        $data['sumur'] = $sumur;
        $data['view'] = view('pages.sumur._modal_detail',$data)->render();
        return response()->json($data);
    }
}
