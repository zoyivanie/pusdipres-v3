<?php

namespace App\Http\Controllers;

use App\Jobs\SendNotification;
use App\Models\HistoriReservasiStatus;
use App\Models\JarakReservasi;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\Reservasi;
use App\Models\Rig;
use App\Models\RigComan;
use App\Models\RigPosition;
use App\Models\RuteReservasi;
use App\Models\User;
use GoogleMaps\Facade\GoogleMapsFacade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ReservasiController extends Controller
{
    public function index()
    {
        $data['reservasi'] = Reservasi::where('user_id', Auth::user()->id)->get();
        return view('pages.front.reservasi.index', $data);
    }

    public function detail($id)
    {
        $id = Crypt::decrypt($id);

        $data['reservasi'] = Reservasi::find($id);
        $response = GoogleMapsFacade::load('distancematrix')
            ->setParam([
                'origins' => $data['reservasi']->sumur->latitude . ',' . $data['reservasi']->sumur->longitude,
                'destinations' => $data['reservasi']->rig->latest_pos->lat . ',' . $data['reservasi']->rig->latest_pos->long,
                'mode' => 'driving',
                'language' => 'id',
                'key' => env('GOOGLE_MAPS_API_KEY')
            ])
            ->get();

        $result = json_decode($response, true);
        $data['distance_int'] =  $result['rows'][0]['elements'][0]['distance']['value'];
        $data['rig_pos'] = RigPosition::where('rig_id', $data['reservasi']->rig_id)->latest()->first();
        return view('pages.front.reservasi.detail', $data);
    }

    public function detailRig(Request $request)
    {
        $id = $request->id;
        $data['rig'] = Rig::find($id);
        $data['rig_pos'] = RigPosition::where('rig_id', $id)->latest()->first();
        $cekReservasi = Reservasi::where('rig_id', $id)->first();
        // get distance and duration from
        $mylat = $request->my_lat;
        $mylong = $request->my_long;

        $riglat = $data['rig_pos']->lat;
        $riglong = $data['rig_pos']->long;

        $response = GoogleMapsFacade::load('distancematrix')
            ->setParam([
                'origins' => $mylat . ',' . $mylong,
                'destinations' => $riglat . ',' . $riglong,
                'mode' => 'driving',
                'language' => 'id',
                'key' => env('GOOGLE_MAPS_API_KEY')
            ])
            ->get();

        $result = json_decode($response, true);

        if ($result['status'] == 'OK') {
            $data['distance'] = $result['rows'][0]['elements'][0]['distance']['text'];
            $data['duration'] = $result['rows'][0]['elements'][0]['duration']['text'];
        }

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
        // dd($data);
        return view('pages.front.dashboard._modal_detail', $data);
    }

    public function updateStatus(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $reservasi = Reservasi::find($request->reservasi_id);

            if ($reservasi->status == 'open') {
                $cekOther = Reservasi::where('rig_id', $reservasi->rig_id)->whereIn('status', ['operation', 'rig-up', 'rig-down', 'moving'])->where('id', '!=', $reservasi->id)->first();
                if ($cekOther) {
                    return response()->json(['status' => 'error', 'message' => 'Rig Sedang Digunakan']);
                }
            }

            if ($request->status == 'operation') {

                // check distance from sumur to rig


                $pisahtanggal = explode(' to ', $request->tanggal);
                $reservasi->tanggal_mulai_operasi = $pisahtanggal[0];
                $reservasi->tanggal_selesai_operasi = $pisahtanggal[1];
                $reservasi->estimasi_hari_operasi = $request->hari_pekerjaan_operasi;
                $reservasi->total_biaya_solar_operasi = str_replace(',', '', $request->biaya_solar);
                $reservasi->total_biaya_operasional_operasi = str_replace(',', '', $request->total_biaya_operasional);
            }

            $historys = new HistoriReservasiStatus();
            $historys->reservasi_id = $request->reservasi_id;
            $historys->status = $request->status;
            $historys->updated_by = Auth::user()->id;
            $historys->save();

            $reservasi->status = $request->status;

            $reservasi->save();

            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Status Reservasi Berhasil Diubah']);
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Status Reservasi Gagal Diubah']);
        }
    }

    public function updateLocation(Request $request)
    {
        $reservasi_id = $request->reservasi_id;
        $reservasi = Reservasi::find($reservasi_id);
        $rig = $reservasi->rig;
        $sumur = $reservasi->sumur;
        $rigLatestPos = $rig->latest_pos;


        $data['rig'] = $rig;
        $data['rig_pos'] = $rigLatestPos;
        $data['sumur'] = $sumur;


        $response = GoogleMapsFacade::load('directions')
            ->setParamByKey('origin', $sumur->latitude . ',' . $sumur->longitude)
            ->setParamByKey('destination', $rigLatestPos->lat . ',' . $rigLatestPos->long)
            ->setParamByKey('mode', 'driving') // Set the mode to driving
            ->setParamByKey('avoid', 'tolls') // Avoid toll roads
            ->get();

        $response = json_decode($response, true);

        if ($response['status'] == 'OK') {
            $distance = $response['routes'][0]['legs'][0]['distance']['text'];
            $duration = $response['routes'][0]['legs'][0]['duration']['text'];
            $data['distance'] = $distance;
            $data['duration'] = $duration;

            $polyline = $response['routes'][0]['overview_polyline']['points'];
            $data['polyline'] = $polyline;
            $data['distance_int'] = (int) str_replace(' km', '', $distance);
            $data['waktu_tempuh_aktual'] = hitungAktualTempuh($data['distance_int']);

            // get estimated time arrival
            $eta = date('Y-m-d H:i:s', strtotime('+' . $duration));
            $data['eta'] = dateTimeIndo($eta);
        }
        // $rigPos = RigPosition::where('rig_id', $rig_id)->latest()->first();
        // if($rigPos){

        // }

        return response()->json(['status' => 'success', 'data' => $data]);
    }

    public function test()
    {
        // $nomor = '085157712984';
        // $message = 'Test Kirim SMS';
        // dd(sendNotifWa($nomor, $message));
        $reservasi_id = 1;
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

        $messageInApp = "Reservasi baru untuk Rig " . $reservasi->rig->rig_name . "  telah dibuat oleh " . auth()->user()->name . " pada tanggal " . dateTimeIndo(date('Y-m-d H:i:s'))  . ". Silahkan cek di menu Pengawasan Rig Untuk menindak lanjuti";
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
            $notifUser->is_read = '0';
            $notifUser->save();

            // echo view('email.notif', $data);
            dispatch(new SendNotification($data, $message))->delay(now()->addSeconds($queueIntervalSeconds));


            $queueIntervalSeconds += 5;
        }
    }

    public function cancel(Request $request)
    {
        DB::beginTransaction();
        try {
            $id = Crypt::decrypt($request->id);
            $reservasi = Reservasi::findOrFail($id);
            
            HistoriReservasiStatus::where('reservasi_id', $reservasi->id)->delete();
            JarakReservasi::where('reservasi_id', $reservasi->id)->delete();
            RuteReservasi::where('reservasi_id', $reservasi->id)->delete();

            $reservasi->delete();

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Reservasi berhasil dibatalkan']);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Reservasi gagal dibatalkan']);
        }
    }
}
