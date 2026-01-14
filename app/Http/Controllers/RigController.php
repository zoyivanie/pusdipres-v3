<?php

namespace App\Http\Controllers;

use App\Jobs\SendNotification;
use App\Models\Field;
use App\Models\JarakReservasi;
use App\Models\Kurs;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Reservasi;
use App\Models\Rig;
use App\Models\RigComan;
use App\Models\RigPosition;
use App\Models\RigSpecification;
use App\Models\RigTools;
use App\Models\RuteReservasi;
use App\Models\Struktur;
use App\Models\Sumur;
use App\Models\TempReservasi;
use App\Models\ToolsType;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use GoogleMaps\Facade\GoogleMapsFacade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class RigController extends Controller
{
    public function savePosition(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'apikey' => 'required|string',
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric',
            ],
            [
                'apikey.required' => 'API key is required',
                'apikey.string' => 'API key must be a string',
                'latitude.required' => 'Latitude is required',
                'latitude.numeric' => 'Latitude must be a number',
                'longitude.required' => 'Longitude is required',
                'longitude.numeric' => 'Longitude must be a number',
            ]

        );

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ]);
        }

        $rig = Rig::where('apikey', $request->apikey)->first();
        if (!$rig) {
            return response()->json([
                'status' => 'error',
                'message' => 'API key is invalid',
            ]);
        }

        $rpos = new RigPosition();
        $rpos->rig_id = $rig->id;
        $rpos->lat = $request->latitude;
        $rpos->long = $request->longitude;
        $rpos->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Position saved',
        ]);
    }

    public function index()
    {
        return view('pages.rig.index');
    }
    public function indexFront()
    {
        return view('pages.rig.master_front');
    }

    public function create()
    {
        $rig = new Rig();
        $data = [
            'rig' => $rig,
            'field' => Field::get(),
            'kurs' => Kurs::latest()->first(),
            'specs' => RigSpecification::SPECIFICATIONS
        ];
        return view('pages.rig.form', $data);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:rig,rig_name',
            'photo' => 'image|mimes:png,jpg,jpeg|max:2048'
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'name.unique' => 'Nama sudah ada',
            'photo.image' => 'Photo harus berupa gambar',
            'photo.mimes' => 'Ekstensi photo harus png/jpg/jpeg',
            'photo.max' => 'Ukuran gambar maksimal 2mb',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $rig = new Rig();
            $rig->rig_name = $request->name;
            $rig->color = $request->color;
            $rig->apikey  = md5($request->name . time());
            $rig->field_id = $request->field_id;
            $rig->kurs_id = Kurs::latest()->first()->id;
            $rig->hp = $request->hp;
            $rig->status = $request->status;
            $rig->plo = $request->plo;
            $rig->rate_hp_day = $request->rate_hp_day;
            $rig->tho = str_replace(',', '', $request->tho);
            $rig->biaya_rig = str_replace(',', '', $request->biaya_rig);
            $rig->harga_solar = str_replace(',', '', $request->harga_solar);
            $rig->konsumsi_solar = str_replace(',', '', $request->konsumsi_solar);
            $rig->is_active = $request->is_active;

            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $file_name = time() . md5(auth()->user()->id) . '.' . $file->getClientOriginalExtension();
                $file->move('rig/', $file_name);
                $rig->photo = $file_name;
            }

            $rig->save();

            if ($request->filled('specs')) {
                foreach ($request->specs as $value) {
                    RigSpecification::create([
                        'rig_id' => $rig->id,
                        'specification' => $value
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('master.rig.index')->with('success', 'Rig berhasil ditambahkan');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->back()->with('error', 'Rig gagal ditambahkan');
        }
    }

    public function getAll()
    {
        $q = Rig::get();

        return DataTables::of($q)
            ->editColumn('photo', function ($query) {
                $poto = $query->photo == null ? url('no-image.png') : url('rig/' . $query->photo);
                return '<img class="img-fluid rounded mb-75 w-100"
                    src="' . $poto . '" alt="avatar img">';
            })
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == true) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('field_id', function ($query) {
                return $query->field ? $query->field->name : '-';
            })
            ->editColumn('plo', function ($query) {
                return dateIndo($query->plo);
            })
            ->addColumn('specs', function ($query) {
                return $query->specs?->pluck('specification')->implode(', ') ?? '-';
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";

                if (Auth::user()->hasRole('Coman')) {
                    // check if rig is in coman
                    $html =  '<a href="' . route('movement-sim-gps.rig.index', $encryptId) . '" class="btn btn-sm btn-warning mb-1 w-100">Set Lokasi</a>';
                    $html .=  '<a href="javascript:void(0)" class="btn btn-sm btn-info mb-1 w-100" onclick="showJadwal(this)" data-id="' . $encryptId . '">Jadwal Rig</a>';
                    $coman = RigComan::where('rig_id', $query->id)->first();
                    if ($coman) {
                        $html .= '<a href="javascript:void(0)" onclick="awasiRig(this)" id=' . $encryptId . ' data-is_awasi="0" class="btn btn-sm btn-danger mb-1 w-100">Berhenti Awasi</a>';
                    } else {
                        $html .= '<a href="javascript:void(0)" onclick="awasiRig(this)" id=' . $encryptId . ' data-is_awasi="1" class="btn btn-sm btn-primary mb-1 w-100">Awasi Rig</a>';
                    }
                    return $html;
                } else {
                    $btn = '';
                    $btn .= '<div class="dropdown">
        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
        </button>
        <div class="dropdown-menu dropdown-menu-end">';

                    if (Auth::user()->can('Button Hapus Rig')) {
                        $btn .= '<a class="dropdown-item" onclick="deleteBlock(' . $encryptId . ')" href="#">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash me-50"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
            <span>Delete</span>
        </a>';
                    }
                    if (Auth::user()->can('Button Edit Rig')) {
                        $btn .= '<a class="dropdown-item" href="' . route('master.rig.edit', $encryptId) . '">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 me-50"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
            <span>Edit</span>
        </a>';
                    }
                    if (Auth::user()->can('Button Edit Peralatan Rig')) {
                        $btn .= '<a class="dropdown-item" href="' . route('master.rig.tools', $encryptId) . '">
            <i class="fa-solid fa-screwdriver-wrench"></i>
            <span>Peralatan</span>
        </a>';
                    }
                    if (Auth::user()->can('Button Simulasi GPS')) {
                        $btn .= '<a class="dropdown-item" href="' . route('movement-sim.rig.index', $encryptId) . '">
            <i class="fa-solid fa-route"></i>
            <span>Simulasi Pergerakan</span>
        </a>
        <a class="dropdown-item" href="' . route('movement-sim-gps.rig.index', $encryptId) . '">
            <i class="fa-solid fa-route"></i>
            <span>Simulasi GPS Modul</span>
        </a>';
                    }

                    $btn .= '</div></div>';
                    return $btn;
                }
            })
            ->rawColumns(['is_active', 'aksi', 'photo'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $rig = Rig::find($id);
        $data = [
            'rig' => $rig,
            'field' => Field::get(),
            'kurs' => Kurs::latest()->first(),
            'specs' => RigSpecification::SPECIFICATIONS
        ];
        return view('pages.rig.form', $data);
    }

    public function update(Request $request, $id)
    {
        $id = Crypt::decrypt($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:rig,rig_name,' . $id,
            'photo' => 'image|mimes:png,jpg,jpeg|max:2048'
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'name.unique' => 'Nama sudah ada',
            'photo.image' => 'Photo harus berupa gambar',
            'photo.mimes' => 'Ekstensi photo harus png/jpg/jpeg',
            'photo.max' => 'Ukuran gambar maksimal 2mb',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $rig = Rig::find($id);
            $rig->rig_name = $request->name;
            $rig->field_id = $request->field_id;
            $rig->hp = $request->hp;
            $rig->status = $request->status;
            $rig->plo = $request->plo;
            $rig->color = $request->color;
            $rig->rate_hp_day = $request->rate_hp_day;
            $rig->tho = str_replace(',', '', $request->tho);
            $rig->biaya_rig = str_replace(',', '', $request->biaya_rig);
            $rig->harga_solar = str_replace(',', '', $request->harga_solar);
            $rig->konsumsi_solar = str_replace(',', '', $request->konsumsi_solar);
            $rig->is_active = $request->is_active;

            if ($request->hasFile('photo')) {
                $exist_file = 'rig/' . $rig->photo;
                if (is_file($exist_file)) {
                    unlink($exist_file);
                }
                $file = $request->file('photo');
                $file_name = time() . md5(auth()->user()->id) . '.' . $file->getClientOriginalExtension();
                $file->move('rig/', $file_name);
                $rig->photo = $file_name;
            }

            $rig->save();

            if ($request->filled('specs')) {
                foreach ($request->specs as $value) {
                    RigSpecification::firstOrCreate([
                        'rig_id' => $rig->id,
                        'specification' => $value
                    ]);
                }
                RigSpecification::where('rig_id', $rig->id)->whereNotIn('specification', $request->specs)->delete();
            }

            DB::commit();

            return redirect()->route('master.rig.index')->with('success', 'Rig berhasil diubah');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->back()->with('error', 'Rig gagal diubah' . $th->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        $id = Crypt::decrypt($request->id);
        $rig = Rig::find($id);
        $rig->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Rig berhasil dihapus',
        ]);
    }

    public function tools($id)
    {
        $id = Crypt::decrypt($id);
        $rig = Rig::find($id);
        $data = [
            'rig' => $rig,
            'tools' => $rig->tools,
            'toolsType' => ToolsType::get(),
        ];
        return view('pages.rig.tools', $data);
    }

    public function toolsUpdate($id, Request $request)
    {
        // dd($request->all());
        // dd($id);
        $deletePrev = RigTools::where('rig_id', $id)->delete();
        foreach ($request->tools as $tools_id => $val) {
            foreach ($val['description'] as $key => $desc) {
                $new = new RigTools();
                $new->rig_id = $id;
                $new->tools_id = $tools_id;
                $new->description = $desc;
                $new->specification = $val['specification'][$key];
                $new->save();
            }
        }

        return redirect()->route('master.rig.index')->with('success', 'Peralatan berhasil simpan');
    }

    public function movementPatterns()
    {

        $data['rig'] = Rig::get();
        $data['fields'] = Field::get();
        $data['struktur'] = Struktur::get();
        return view('pages.rig.movement-pattern', $data);
    }

    public function movementPatternsData(Request $request)
    {
        $pisah = explode(' - ', $request->date);
        $start = date('Y-m-d', strtotime($pisah[0])) . ' 00:00:00';
        $end = date('Y-m-d', strtotime($pisah[1])) . ' 23:59:59';
        // dd($start, $end);

        $rig = Rig::with(['pos_history' => function ($query) use ($start, $end) {
            $query->whereBetween('created_at', [$start, $end])->orderBy('created_at', 'desc');
        }])->whereHas('pos_history', function ($query) use ($start, $end) {
            $query->whereBetween('created_at', [$start, $end]);
        });

        // Debugging: Print the generated SQL query
        $sql = $rig->toSql();
        // dd($sql, $start, $end);

        if ($request->rig_id) {
            $rig->where('id', $request->rig_id);
        }

        $rig = $rig->get();

        return response()->json($rig);
    }

    public function movementPatternsDataDistance(Request $request)
    {
        $pisah = explode(' - ', $request->date);
        $start = date('Y-m-d', strtotime($pisah[0])) . ' 00:00:00';
        $end = date('Y-m-d', strtotime($pisah[1])) . ' 23:59:59';

        // get pos history first data and last data for each rig
        $rig = Rig::with(['pos_history' => function ($query) use ($start, $end) {
            $query->whereBetween('created_at', [$start, $end]);
        }])->whereHas('pos_history', function ($query) use ($start, $end) {
            $query->whereBetween('created_at', [$start, $end]);
        });

        if ($request->rig_id) {
            $rig->where('id', $request->rig_id);
        }

        $rig = $rig->get();

        $data = [];
        foreach ($rig as $key => $r) {
            $data[$key]['rig'] = $r->rig_name;
            $data[$key]['color'] = $r->color;
            $start = $r->pos_history->first();
            $end = $r->pos_history->last();

            $startTime = dateTimeIndo($start->created_at);
            $endTime = dateTimeIndo($end->created_at);
            $duration = date_diff(date_create($start->created_at), date_create($end->created_at));
            $data[$key]['start_time'] = $startTime;
            $data[$key]['end_time'] = $endTime;
            $data[$key]['duration'] = $this->formatDuration($duration);

            $response = GoogleMapsFacade::load('distancematrix')
                ->setParamByKey('origins', $start->lat . ',' . $start->long)
                ->setParamByKey('destinations', $end->lat . ',' . $end->long)
                ->get();

            $results = json_decode($response, true);
            if ($results['status'] == 'OK') {
                $data[$key]['distance'] = $results['rows'][0]['elements'][0]['distance']['text'];
                $data[$key]['start_address'] = $results['origin_addresses'][0];
                $data[$key]['end_address'] = $results['destination_addresses'][0];
            } else {
                $data[$key]['distance'] = '-';
                $data[$key]['start_address'] = '-';
                $data[$key]['end_address'] = '-';
            }
        }

        $datas['data'] = $data;
        return view('pages.rig._distance', $datas);

        return response()->json($data);
    }

    function formatDuration($duration)
    {
        $days = $duration->format('%d');
        $hours = $duration->format('%h');
        $minutes = $duration->format('%i');
        $seconds = $duration->format('%s');

        $durationString = '';

        if ($days > 0) {
            $durationString .= $days . ' hari ';
        }
        if ($hours > 0) {
            $durationString .= $hours . ' jam ';
        }
        if ($minutes > 0) {
            $durationString .= $minutes . ' menit ';
        }
        if ($seconds > 0) {
            $durationString .= $seconds . ' detik';
        }

        return trim($durationString);
    }

    public function movementSim($id)
    {
        $id = Crypt::decrypt($id);
        $data = [
            'rig' => Rig::find($id),
        ];
        return view('pages.rig.movement-sim', $data);
    }

    public function movementSimSavePosition(Request $request)
    {

        $validator = Validator::make(
            $request->all(),
            [
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric',
            ],
            [

                'latitude.required' => 'Latitude is required',
                'latitude.numeric' => 'Latitude must be a number',
                'longitude.required' => 'Longitude is required',
                'longitude.numeric' => 'Longitude must be a number',
            ]

        );

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ]);
        }

        $rpos = new RigPosition();
        $rpos->rig_id = $request->rig_id;
        $rpos->lat = $request->latitude;
        $rpos->long = $request->longitude;
        $rpos->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Position saved',
        ]);
    }

    public function indexAvalabilityRig()
    {
        $cekTemp = TempReservasi::where('user_id', Auth::user()->id)->first();
        $data['is_temp'] = false;
        if ($cekTemp) {
            $data['is_temp'] = true;
        }
        return view('pages.front.rig.index', $data);
    }

    public function getAllSumur(Request $request)
    {
        $q = $request->q;


        $well = Sumur::where('well_name', 'like', '%' . $q . '%')->get();


        $formattedResults = $well->map(function ($item) {
            return [
                'id' => $item->id,
                'text' => $item->well_name,
            ];
        });

        return response()->json([
            'data' => $formattedResults,
        ]);
    }

    public function getRating(Request $request)
    {
        return response()->json([
            'data' => round($this->hitungHPDrawwork($request->kedalaman_sumur)),
        ]);
    }

    public function searchRig(Request $request)
    {
        // dd($request->all());
        $sumur = Sumur::find($request->well_id);
        $rigRating = $request->rig_rating;

        $rig = Rig::where('hp', '>=', $rigRating)
            ->whereHas('specs', function ($query) use ($request) {
                $query->where('specification', $request->jenis_pekerjaan);
            });


        if (isset($request->peralatan)) {
            $rig->whereHas('tools', function ($query) use ($request) {
                $query->where('specification', 'like', '%' . $request->peralatan . '%');
            });
        }

        $rig = $rig->get();

        $datas = [];
        foreach ($rig as $key => $r) {
            $lastPos = RigPosition::where('rig_id', $r->id)->latest()->first();
            if ($lastPos) {
                $datas[$key]['rig'] = $r;
                $lat = $lastPos->lat;
                $long = $lastPos->long;


                $cekReservasi = Reservasi::where('rig_id', $r->id)
                    ->first();

                $datas[$key]['status'] = 'Available';
                $datas[$key]['sisa_hari'] = 0;
                $datas[$key]['status_color'] = 'success';
                if ($cekReservasi) {
                    if ($cekReservasi->status == 'moving') {
                        $datas[$key]['status'] = 'Rig Move';
                        $datas[$key]['status_color'] = 'warning';
                        $datas[$key]['sumur_operasi'] = $cekReservasi->sumur->well_name;
                        $sisaHari = date_diff(date_create($cekReservasi->tanggal_selesai_engineer), date_create(date('Y-m-d')))->format('%a');
                        $datas[$key]['sisa_hari'] = $sisaHari;
                    } else if ($cekReservasi->status == 'operation') {
                        $datas[$key]['status'] = 'Sedang Beroperasi';
                        $datas[$key]['status_color'] = 'warning';
                        $datas[$key]['sumur_operasi'] = $cekReservasi->sumur->well_name;
                        $sisaHari = date_diff(date_create($cekReservasi->tanggal_selesai_operasi), date_create(date('Y-m-d')))->format('%a');
                        $datas[$key]['sisa_hari'] = $sisaHari;
                    } else if ($cekReservasi->status == 'rig-up') {
                        $datas[$key]['status'] = 'Rig Up';
                        $datas[$key]['status_color'] = 'warning';
                        $datas[$key]['sumur_operasi'] = $cekReservasi->sumur->well_name;
                        $sisaHari = date_diff(date_create($cekReservasi->tanggal_selesai_operasi), date_create(date('Y-m-d')))->format('%a');
                        $datas[$key]['sisa_hari'] = $sisaHari;
                    } else if ($cekReservasi->status == 'rig-down') {
                        $datas[$key]['status'] = 'Rig Down';
                        $datas[$key]['status_color'] = 'warning';
                        $datas[$key]['sumur_operasi'] = $cekReservasi->sumur->well_name;
                        $sisaHari = date_diff(date_create($cekReservasi->tanggal_selesai_operasi), date_create(date('Y-m-d')))->format('%a');
                        $datas[$key]['sisa_hari'] = $sisaHari;
                    }
                }

                // dump($datas[$key]);

                $response = GoogleMapsFacade::load('directions')
                    ->setParamByKey('origin', $sumur->latitude . ',' . $sumur->longitude)
                    ->setParamByKey('destination', $lat . ',' . $long)
                    ->setParamByKey('mode', 'driving') // Set the mode to driving
                    ->setParamByKey('avoid', 'tolls') // Avoid toll roads
                    ->get();

                $response = json_decode($response, true);

                if ($response['status'] == 'OK') {
                    $distance = $response['routes'][0]['legs'][0]['distance']['text'];
                    $duration = $response['routes'][0]['legs'][0]['duration']['text'];
                    $datas[$key]['distance_int'] = (int)str_replace(' km', '', $distance);
                    $datas[$key]['distance'] = $distance;
                    $datas[$key]['duration'] = $duration;
                    $biayaSolar = ($r->konsumsi_solar * $request->hari_pekerjaan) * $r->harga_solar;
                    $datas[$key]['biaya_solar'] = $biayaSolar;
                    $biayaRig = $r->biaya_rig * $request->hari_pekerjaan;
                    $datas[$key]['biaya_operasional_total'] = $biayaSolar + $biayaRig;
                    $datas[$key]['waktu_tempuh_aktual'] = hitungAktualTempuh($datas[$key]['distance_int']);
                    // dump(hitungAktualTempuh($datas[$key]['distance_int']));
                }
            }
        }

        // die();

        // sort data by distance and biaya operasional total

        if (isset($request->filter_by)) {
            $filterSort = $request->type; // asc or desc
            // $filterBy = $request->filter_by == 'jarak' ? 'distance_int' : 'biaya_operasional_total';

            if ($request->filter_by == 'jarak') {
                $filterBy = 'distance_int';
            } else if ($request->filter_by == 'biaya') {
                $filterBy = 'biaya_operasional_total';
            } else {
                $filterBy = 'sisa_hari';
            }

            usort($datas, function ($a, $b) use ($filterBy, $filterSort) {
                return $filterSort == 'asc' ? $a[$filterBy] <=> $b[$filterBy] : $b[$filterBy] <=> $a[$filterBy];
            });
        }

        $data['data'] = $datas;
        $data['sumur'] = $sumur;

        return view('pages.front.rig.list_rig', $data);
    }

    public function previewRute(Request $request)
    {
        $wellID = $request->well_id;
        $rigID = $request->rig_id;

        $sumur = Sumur::find($wellID);
        $rig = Rig::find($rigID);
        $rigPos = RigPosition::where('rig_id', $rigID)->latest()->first();
        $posLat = $rigPos->lat;
        $posLong = $rigPos->long;

        // Get direction from well to rig

        $response = GoogleMapsFacade::load('directions')
            ->setParamByKey('origin', $sumur->latitude . ',' . $sumur->longitude)
            ->setParamByKey('destination', $posLat . ',' . $posLong)
            ->setParamByKey('mode', 'driving') // Set the mode to driving
            ->setParamByKey('avoid', 'tolls') // Avoid toll roads
            ->get();

        $response = json_decode($response, true);

        $data['sumur'] = $sumur;
        $data['rig'] = $rig;
        $data['rigPos'] = $rigPos;
        $data['detail_view'] = view('pages.front.rig._detail', $data)->render();
        if ($response['status'] == 'OK') {
            $distance = $response['routes'][0]['legs'][0]['distance']['text'];
            $duration = $response['routes'][0]['legs'][0]['duration']['text'];
            $data['distance'] = $distance;
            $data['duration'] = $duration;
            $data['distance_int'] = (int)str_replace(' km', '', $distance);

            $polyline = $response['routes'][0]['overview_polyline']['points'];
            $data['polyline'] = $polyline;
            $data['waktu_tempuh_aktual'] = hitungAktualTempuh($data['distance_int']);
        }

        return response()->json($data);
    }

    public function reservasi(Request $request)
    {

        $cekTemp = TempReservasi::where('user_id', auth()->user()->id)->first();
        if ($cekTemp) {
            $cekTemp->delete();
        }
        // dd($request->all());

        $temp = new TempReservasi();
        $temp->user_id = auth()->user()->id;
        $temp->sumur_id = $request->well_id;
        $temp->rig_id = $request->rig_id;
        $temp->kedalaman_sumur = $request->kedalaman_sumur;
        $temp->rig_rating = $request->rig_rating;
        $tanggalpisah = explode(' to ', $request->tanggal);
        $temp->tanggal_mulai = date('Y-m-d', strtotime($tanggalpisah[0]));
        $temp->tanggal_selesai = date('Y-m-d', strtotime($tanggalpisah[1]));
        $temp->hari_pekerjaan = $request->hari_pekerjaan;
        $temp->jenis_pekerjaan = $request->jenis_pekerjaan;
        $temp->save();

        $temp = TempReservasi::where('user_id', auth()->user()->id)->first();
        // return view

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil disimpan',
            'data' => $temp
        ]);
    }

    public function summaryReservasi()
    {
        $temp = TempReservasi::where('user_id', auth()->user()->id)->first();
        $rig = Rig::find($temp->rig_id);
        $sumurLat = $temp->sumur->latitude;
        $sumurLong = $temp->sumur->longitude;
        $rigPos = RigPosition::where('rig_id', $temp->rig_id)->latest()->first();
        $posLat = $rigPos->lat;
        $posLong = $rigPos->long;
        $jarak = JarakReservasi::where('user_id', auth()->user()->id)->where('is_temp', 1)->first();

        $response = GoogleMapsFacade::load('directions')
            ->setParamByKey('origin', $sumurLat . ',' . $sumurLong)
            ->setParamByKey('destination', $posLat . ',' . $posLong)
            ->setParamByKey('mode', 'driving') // Set the mode to driving
            ->setParamByKey('avoid', 'tolls') // Avoid toll roads
            ->setParamByKey('language', 'id')
            ->setParamByKey('alternatives', 'true')
            ->setParamByKey('departure_time', 'now') // Use 'now' to get current traffic conditions
            ->setParamByKey('traffic_model', 'best_guess') // Use 'best_guess' to get the best estimate of travel time given what is known about both historical traffic conditions and live traffic
            ->get();

        $response = json_decode($response, true);

        // cek reservasi rig same
        $checkRigReserved = Reservasi::where('rig_id', $temp->rig_id)
            ->whereIn('status', ['moving', 'operation'])
            ->first();

        $data['is_reserved'] = false;
        if ($checkRigReserved) {
            $data['rig_reserved'] = $checkRigReserved;
            $data['is_reserved'] = true;
        }

        // dd($response);

        if ($response['status'] == 'OK') {
            $distance = $response['routes'][0]['legs'][0]['distance']['text'];
            $duration = $response['routes'][0]['legs'][0]['duration']['text'];
            $dataRig['distance'] = $distance;
            $dataRig['duration'] = $duration;
            $dataRig['distance_int'] = (int)str_replace(' km', '', $distance);
            $dataRig['waktu_tempuh_aktual'] = hitungAktualTempuh($dataRig['distance_int']);

            // save to database
            $jarakReservasi = JarakReservasi::where('user_id', auth()->user()->id)->where('is_temp', 1)->first();
            if ($jarakReservasi) {
                $jarakReservasi->delete();
            }

            $jarakReservasi = new JarakReservasi();
            $jarakReservasi->user_id = auth()->user()->id;
            $jarakReservasi->is_temp = 1;
            $jarakReservasi->latitude =  $rigPos->lat;
            $jarakReservasi->longitude = $rigPos->long;
            $jarakReservasi->distance = $distance;
            $jarakReservasi->duration = $duration;
            $jarakReservasi->waktu_tempuh_aktual = $dataRig['waktu_tempuh_aktual'];
            $jarakReservasi->save();

            $polyline = $response['routes'][0]['overview_polyline']['points'];
            $dataRig['polyline'] = $polyline;

            // save polyline to database


            $biayaSolar = ($rig->konsumsi_solar * $temp->hari_pekerjaan) * $rig->harga_solar;
            $dataRig['biaya_solar'] = $biayaSolar;
            $biayaRig = $rig->biaya_rig * $temp->hari_pekerjaan;
            $dataRig['biaya_rig'] = $biayaRig;
            $dataRig['biaya_operasional_total'] = $biayaSolar + $biayaRig;

            $googleMapsLink = "https://www.google.com/maps/dir/?api=1&origin={$sumurLat},{$sumurLong}&destination={$posLat},{$posLong}&travelmode=driving&avoid=tolls&language=id";
            $dataRig['google_maps_link'] = $googleMapsLink;

            $rute = new RuteReservasi();
            $rute->user_id = auth()->user()->id;
            $rute->is_temp = 1;
            $rute->polyline = json_encode($polyline);
            $rute->google_maps_link = $googleMapsLink;
            $rute->save();
        }

        $data['temp'] = TempReservasi::where('user_id', auth()->user()->id)->first();
        $data['dataRig'] = $dataRig;
        $data['rigPos'] = $rigPos;
        $data['jarak'] = $jarak;
        return view('pages.front.rig.summary', $data);
    }

    public function summaryReservasiPrint(Request $request)
    {
        try {
            if ($request->filled('reservasi')) {
                $temp = Reservasi::findOrFail($request->reservasi);
                $jarakReservasi = $temp->jarak;
                $ruteReservasi = $temp->rute;
            } else {
                $temp = TempReservasi::where('user_id', auth()->user()->id)->first();
                $jarakReservasi = JarakReservasi::where('user_id', auth()->user()->id)->where('is_temp', 1)->first();
                $ruteReservasi = RuteReservasi::where('user_id', auth()->user()->id)->where('is_temp', 1)->first();
            }
            $rig = Rig::find($temp->rig_id);
            $toolsType = ToolsType::get();
            $rigPos = RigPosition::where('rig_id', $temp->rig_id)->latest()->first();

            $dataRig['distance'] = $jarakReservasi->distance;
            $dataRig['duration'] = $jarakReservasi->duration;
            $dataRig['polyline'] = $ruteReservasi->polyline;
            $biayaSolar = ($rig->konsumsi_solar * $temp->hari_pekerjaan) * $rig->harga_solar;
            $dataRig['biaya_solar'] = $biayaSolar;
            $biayaRig = $rig->biaya_rig * $temp->hari_pekerjaan;
            $dataRig['biaya_rig'] = $biayaRig;
            $dataRig['biaya_operasional_total'] = $biayaSolar + $biayaRig;
            $dataRig['google_maps_link'] = $ruteReservasi->google_maps_link;
            $dataRig['waktu_tempuh_aktual'] = $jarakReservasi->waktu_tempuh_aktual;

            $data['savedReservasi'] = $request->filled('reservasi');
            $data['temp'] = $temp;
            $data['dataRig'] = $dataRig;
            $data['rigPos'] = $rigPos;
            $data['toolsType'] = $toolsType;

            $imgData = $request->input('imgData');
            $imgData = str_replace('data:image/png;base64,', '', $imgData);
            $imgData = str_replace(' ', '+', $imgData);
            $image = base64_decode($imgData);

            $imageName = 'screenshot_' . time() . '.png';
            $imagePath = public_path('screenshot_rute_rig/' . $imageName);
            if (!File::exists(public_path('screenshot_rute_rig'))) {
                File::makeDirectory(public_path('screenshot_rute_rig'), 0755, true);
            }
            file_put_contents($imagePath, $image);

            $data['imageRute'] = $imagePath;

            $pdf = Pdf::loadView('pages.front.rig.summary-print', $data);
            $response = $pdf->download('summary_reservasi_' . time() . '.pdf');
            File::delete($imagePath);

            return $response;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function saveReservasi(Request $request)
    {
        $tempReservasi = TempReservasi::where('user_id', auth()->user()->id)->first();
        // die();
        if ($tempReservasi) {
            DB::beginTransaction();

            try {
                $imgData = $request->input('imgData');
                $imgData = str_replace('data:image/png;base64,', '', $imgData);
                $imgData = str_replace(' ', '+', $imgData);
                $image = base64_decode($imgData);

                $imageName = 'rsvpt_' . time() . '.png';
                $imagePath = public_path('rsvpt_rute_rig/' . $imageName);
                if (!File::exists(public_path('rsvpt_rute_rig'))) {
                    File::makeDirectory(public_path('rsvpt_rute_rig'), 0755, true);
                }
                file_put_contents($imagePath, $image);

                $reservasi = new Reservasi();
                $reservasi->user_id = auth()->user()->id;
                $reservasi->sumur_id = $tempReservasi->sumur_id;
                $reservasi->rig_id = $tempReservasi->rig_id;
                $reservasi->kedalaman_sumur = $tempReservasi->kedalaman_sumur;
                $reservasi->tanggal_mulai_engineer = $tempReservasi->tanggal_mulai;
                $reservasi->tanggal_selesai_engineer = $tempReservasi->tanggal_selesai;
                $reservasi->estimasi_hari_engineer = $tempReservasi->hari_pekerjaan;
                $reservasi->rig_rating_dibutuhkan = $tempReservasi->rig_rating;
                $reservasi->jenis_pekerjaan = $tempReservasi->jenis_pekerjaan;
                $reservasi->total_biaya_solar = $tempReservasi->rig->konsumsi_solar * $tempReservasi->hari_pekerjaan * $tempReservasi->rig->harga_solar;
                $reservasi->total_biaya_operasional = $tempReservasi->rig->biaya_rig * $tempReservasi->hari_pekerjaan;
                $reservasi->status = 'open';
                $reservasi->tanggal_reservasi = date('Y-m-d H:i:s');
                $reservasi->gambar_rute = $imageName;
                $reservasi->save();

                $jarakReservasi = JarakReservasi::where('user_id', auth()->user()->id)->where('is_temp', 1)->orderBy('id', 'desc')->first();
                if ($jarakReservasi) {
                    $jarakReservasi->is_temp = 0;
                    $jarakReservasi->reservasi_id = $reservasi->id;
                    $jarakReservasi->save();
                }

                $ruteReservasi = RuteReservasi::where('user_id', auth()->user()->id)->where('is_temp', 1)->orderBy('id', 'desc')->first();
                if ($ruteReservasi) {
                    $ruteReservasi->is_temp = 0;
                    $ruteReservasi->reservasi_id = $reservasi->id;
                    $ruteReservasi->save();
                }

                $tempReservasi->delete();

                // send notifikasi 
                DB::commit();
                $this->test($reservasi->id);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Reservasi berhasil disimpan, silahkan cek di menu reservasi',
                ]);
            } catch (\Throwable $th) {
                dd($th);
                DB::rollback();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Reservasi gagal disimpan',
                ]);
            }
        }
    }

    public function test($reservasi_id)
    {
        $reservasi = Reservasi::find($reservasi_id);
        $jarakData = $reservasi->jarak;
        $rute = $reservasi->rute;

        $messageWa = "Reservasi baru telah dibuat oleh " . auth()->user()->name . " pada tanggal " .  dateTimeIndo(date('Y-m-d H:i:s'))  . ". Silahkan cek di menu Pengawasan Rig Untuk menindak lanjuti, dengan detail sebagai berikut: \n\n";
        $messageWa .= "Nama Sumur: " . $reservasi->sumur->well_name . "\n";
        $messageWa .= "Field: " . $reservasi->sumur->field->name . "\n";
        $messageWa .= "Struktur: " . $reservasi->sumur->struktur->name . "\n";
        $messageWa .= "Nama Rig: " . $reservasi->rig->rig_name . "\n\n";
        $messageWa .= "JARAK SUMUR KE RIG: \n";
        $messageWa .= "Jarak Tempuh: " . $jarakData->distance . " \n";
        $messageWa .= "Durasi Tempuh: " . $jarakData->duration . "\n\n";
        $messageWa .= "Link Rute: " . url('rsvpt_rute_rig/' . $reservasi->gambar_rute) . "\n\n";

        $messageInApp = "Reservasi baru untuk Rig " . $reservasi->rig->rigname . "  telah dibuat oleh " . auth()->user()->name . " pada tanggal " . dateTimeIndo(date('Y-m-d H:i:s'))  . ". Silahkan cek di menu Pengawasan Rig Untuk menindak lanjuti";
        $queueIntervalSeconds = 0;
        // $targetUser = User::whereNotNull('departemen_id')->get();
        $notif = new Notification();
        $notif->ref_id = $reservasi->id;
        $notif->type = 'RESERVASI';
        $notif->message = $messageInApp;
        $notif->save();

        $rigComan = RigComan::where('rig_id', $reservasi->rig_id)->pluck('user_id')->toArray();
        $targetUser = User::whereIn('id', $rigComan)->get();



        foreach ($targetUser as $user) {
            $message = "Halo " . $user->name . ",\n";
            $message .= 'Departemen: ' . $user->departemen->name . "\n";
            $message .= $messageWa;
            $nomor = $user->no_wa;
            $email = $user->email;

            $data['nomor'] = $nomor;
            $data['user'] = $user;
            $data['reservasi'] = $reservasi;
            $data['jarak'] = $jarakData;
            $data['rute'] = $rute;
            $data['gambar_rute'] = url('rsvpt_rute_rig/' . $reservasi->gambar_rute);
            // dd($data);

            $notifUser = new NotificationUser();
            $notifUser->notification_id = $notif->id;
            $notifUser->user_id = $user->id;
            $notifUser->is_read = 0;
            $notifUser->save();

            // echo view('email.notif', $data);
            dispatch(new SendNotification($data, $message))->delay(now()->addSeconds($queueIntervalSeconds));


            $queueIntervalSeconds += 5;
        }
    }

    function hitungHPDrawwork($depth)
    {
        $berat_DC = 13; // lbs/ft
        $berat_DP = 10.4; // lbs/ft
        $berat_Block_Assy = 25000; // lbs
        $margin_max_overpull = 50000; // lbs
        $buoyancy_factor = 0.8;
        $hoisting_speed = 30; // ft/min
        $eff_block = 0.8;
        $eff_mekanis = 0.8;
        $eff_transmisi = 0.7;
    
        // Calculations
        $berat_DC_total = $depth * $berat_DC;
        $berat_DP_total = $depth * $berat_DP;
        $jumlah_beban_drill_string_block = $berat_DC_total + $berat_DP_total + $berat_Block_Assy;
        $beban_total = ($jumlah_beban_drill_string_block + $margin_max_overpull) / $buoyancy_factor;
    
        // Calculate Drawwork
        $total_beban = $beban_total * $hoisting_speed;
        $rig_rating = ($total_beban / (33000 * $eff_block * $eff_mekanis * $eff_transmisi));
    
        // Round to nearest HP
        $rig_rating_hp = ceil($rig_rating);
    
        // Minimum rig rating required
        $minimum_rig_rating_hp = 340;
    
        // return array(
        //     'berat_DC_total' => $berat_DC_total,
        //     'berat_DP_total' => $berat_DP_total,
        //     'jumlah_beban_drill_string_block' => $jumlah_beban_drill_string_block,
        //     'beban_total' => $beban_total,
        //     'rig_rating_hp' => $rig_rating_hp,
        //     'minimum_rig_rating_hp' => $minimum_rig_rating_hp
        // );

        return $rig_rating_hp;
    }



    // $resutls = $well->items();
    // $formattedResults = array_map(function ($item) {
    //     return [
    //         'id' => $item->id,
    //         'text' => $item->well_name,
    //     ];
    // }, $resutls);

    // return response()->json([
    //     'data' => $formattedResults,
    //     'current_page' => $well->currentPage(),
    //     'page' => $well->currentPage(),
    //     'last_page' => $well->lastPage()
    // ]);


    public function indexPengawasanRig()
    {
        $rig = Rig::whereHas('pengawasanComan', function ($query) {
            $query->where('user_id', Auth::user()->id);
        })->get();
        $data['rig'] = $rig;
        return view('pages.front.pengawasan-rig.index', $data);
    }

    public function searchReservasi(Request $request)
    {
        $reservasi = Reservasi::where('rig_id', $request->rig)->get();
        return view('pages.front.pengawasan-rig.list_reservasi', ['list_reservasi' => $reservasi]);
    }

    public function movementSimGps($rig_id)
    {
        $rig_id = Crypt::decrypt($rig_id);
        $rig = Rig::find($rig_id);
        $data = [
            'rig' => $rig,
        ];

        if (Auth::user()->hasRole('Coman')) {
            return view('pages.rig.gps', $data);
        }
        return view('pages.rig.movement-sim-gps', $data);
    }
    public function movementSimGpsFront($rig_id)
    {
        $rig_id = Crypt::decrypt($rig_id);
        $rig = Rig::find($rig_id);
        $data = [
            'rig' => $rig,
        ];
        return view('pages.rig.movement-sim-gps', $data);
    }

    public function movementSimGpsSave(Request $request)
    {
        $rigId = $request->rig_id;
        $lat = $request->latitude;
        $long = $request->longitude;


        $rigPos = new RigPosition();
        $rigPos->rig_id = $rigId;
        $rigPos->lat = $lat;
        $rigPos->long = $long;
        $rigPos->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Position saved',
        ]);
    }

    public function awasi(Request $request)
    {
        $id = Crypt::decrypt($request->id);
        $rig = Rig::find($id);

        $is_awasi =  $request->is_awasi;
        if ($is_awasi == '1') {
            $jmlComan = RigComan::where('rig_id', $id)->count();
            if ($jmlComan >= 2) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Maksimal 2 Coman mengawasi rig ini',
                ]);
            }
            //create to table
            $awasi = new RigComan();
            $awasi->rig_id = $id;
            $awasi->user_id = Auth::user()->id;
            $awasi->save();
        } else {
            //delete from table
            $awasi = RigComan::where('rig_id', $id)->where('user_id', Auth::user()->id)->first();
            $awasi->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil',
        ]);
    }

    public function jadwalRig(Request $request)
    {
        if ($request->has('is_encrypted') && $request->is_encrypted) {
            $rig_id = Crypt::decrypt($request->rig_id);
        } else {
            $rig_id = $request->rig_id;
        }
        $reservasi = Reservasi::where('rig_id', $rig_id)->whereIn('status', ['moving', 'operation', 'rig-up', 'rig-down'])->get();
        $gantData = [];
        $k = 0;

        $startDate = date('Y-m-d', strtotime('-30 days'));
        $endDate = date('Y-m-d', strtotime('+60 days'));

        $data['startDate'] = $startDate;
        $data['endDate'] = $endDate;


        foreach ($reservasi as $key => $r) {
            $gantData[$k]['name'] = $r->sumur->well_name . ' - ' . $r->user->name;
            if ($r->status == 'operation') {
                $gantData[$k]['start'] = $r->tanggal_mulai_operasi;
                $gantData[$k]['end'] = $r->tanggal_selesai_operasi;
            } else {
                $gantData[$k]['start'] = $r->tanggal_mulai_engineer;
                $gantData[$k]['end'] = $r->tanggal_selesai_engineer;
            }
            $gantData[$k]['color'] = $r->status == 'moving' ? '#f39c12' : ($r->status == 'operation' ? '#00a65a' : ($r->status == 'rig-up' ? '#00c0ef' : '#dd4b39'));
            $k++;
        }

        $reservasiOpen = Reservasi::where('rig_id', $rig_id)->where('status', 'open')->orderBy('tanggal_mulai_engineer', 'asc')->get();
        foreach ($reservasiOpen as $key => $r) {
            $gantData[$k]['name'] = $r->user->name;
            $gantData[$k]['start'] = $r->tanggal_mulai_engineer;
            $gantData[$k]['end'] = $r->tanggal_selesai_engineer;
            $gantData[$k]['color'] = '#f56954';
            $k++;
        }

        $data['gantData'] = $gantData;
        $data['rig'] = Rig::find($rig_id);


        return response()->json($data);
    }
}
