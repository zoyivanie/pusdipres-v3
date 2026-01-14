<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Field;
use App\Models\Reservasi;
use App\Models\Rig;
use App\Models\RigPosition;
use App\Models\Struktur;
use App\Models\Sumur;
use Illuminate\Http\Request;


class ApiRigController extends Controller
{
    public function getLastPosition()
    {

        $rig = Rig::get();
        $data = [];
        $keys = 0;
        foreach ($rig as $key => $r) {
            $position = RigPosition::where('rig_id', $r->id)->latest()->first();
            if ($position) {
                $data[$keys] = [
                    'rig_id' => $r->id,
                    'rig_name' => $r->rig_name,
                    'icon_url' => $this->getIconStatus($this->cekStatusRig($r->id)),
                    'latitude' => $position->lat,
                    'longitude' => $position->long,
                    'status' => $this->cekStatusRig($r->id),
                    'created_at' => $position->created_at,
                    
                ];

                if ($this->cekStatusRig($r->id) == 'operation') {
                    $reservasi = Reservasi::where('rig_id', $r->id)
                        ->where('status', 'operation')
                        ->first();
                    $data[$keys]['nama_sumur'] = $reservasi->sumur->well_name;
                }

                $keys++;
            }
        }
        return response()->json($data);
    }

    function getIconStatus($status)
    {
        if ($status == 'operation') {
            return getIconMarker('rig-operation');
        } elseif ($status == 'moving') {
            return getIconMarker('rig-moving');
        } else {
            return getIconMarker('rig-on');
        }
    }

    public function cekStatusRig($id)
    {
        $cekReservasi = Reservasi::where('rig_id', $id)
            ->whereIn('status', ['operation', 'moving'])
            ->first();

        if ($cekReservasi) {
            if ($cekReservasi->status == 'operation') {
                return $cekReservasi->status;
            } else {
                return 'available';
            }
        } else {
            return 'available';
        }
    }

    public function getDetail($id)
    {
        $data['rig'] = Rig::with('field')->find($id);
        $data['photo'] = $data['rig']->getPhoto();
        $data['rig_pos'] = RigPosition::where('rig_id', $id)->latest()->first();
        $cekReservasi = Reservasi::where('rig_id', $id)->first();
        // get distance and duration from
        // $mylat = $request->my_lat;
        // $mylong = $request->my_long;

        // $riglat = $data['rig_pos']->lat;
        // $riglong = $data['rig_pos']->long;

        // $response = GoogleMapsFacade::load('distancematrix')
        //     ->setParam([
        //         'origins' => $mylat . ',' . $mylong,
        //         'destinations' => $riglat . ',' . $riglong,
        //         'mode' => 'driving',
        //         'language' => 'id',
        //         'key' => env('GOOGLE_MAPS_API_KEY')
        //     ])
        //     ->get();

        // $result = json_decode($response, true);

        // if ($result['status'] == 'OK') {
        //     $data['distance'] = $result['rows'][0]['elements'][0]['distance']['text'];
        //     $data['duration'] = $result['rows'][0]['elements'][0]['duration']['text'];
        // }

        if ($cekReservasi) {
            $data['reservasi'] = $cekReservasi;
            if ($cekReservasi->status == 'operation') {
                $data['status'] = 'operation';
                $data['sumur_operasi'] = $cekReservasi->sumur->well_name;
                $sisaHari = date_diff(date_create($cekReservasi->tanggal_selesai_engineer), date_create(date('Y-m-d')))->format('%a');
                $data['sisa_hari'] = $sisaHari;
            } else {
                $data['status'] = 'available';
            }
        } else {
            $data['status'] = 'available';
        }

        return response()->json($data);
    }

    public function getListField()
    {
        $data = Field::get();
        return response()->json($data);
    }

    public function getListStruktur()
    {
        $data = Struktur::get();
        return response()->json($data);
    }

    public function getListSumur(Request $request)
    {

        if(empty($request->field_id) && empty($request->struktur_id)){
            return response()->json(['message' => 'Field ID or Struktur ID is required'], 400);
        }

        $sumur = Sumur::query();

        if ($request->field_id) {
            $sumur->where('field_id', $request->field_id);
        }

        if ($request->struktur_id) {
            $sumur->where('struktur_id', $request->struktur_id);
        }

        $data = $sumur->with('struktur', 'field')->get()->map(function ($item) {
            $item->icon_path = $item->getImagePathAttribute();
            return $item;
        });

        return response()->json(['data' => $data]);  
    }
}
