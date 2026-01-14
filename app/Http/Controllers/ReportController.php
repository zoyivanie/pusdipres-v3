<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Report;
use App\Models\ReportAttachment;
use App\Models\TempLampiran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

class ReportController extends Controller
{
    public function add($type)
    {

        $temp_file = TempLampiran::where('ip', request()->ip())->get();
        foreach ($temp_file as $file) {

            if (file_exists(storage_path('app/public/file_lampiran/' . $file->file))) {
                unlink(storage_path('app/public/file_lampiran/' . $file->file));
            }
        }

        TempLampiran::where('ip', request()->ip())->delete();

        $data['type'] = $type;
        $data['ipClient'] = request()->ip();
        return view('pages.public.add', $data);
    }

    public function postLampiran(Request $request)
    {

        $ip = request()->ip();
        if (!file_exists(storage_path('app/public/file_lampiran'))) {
            File::makeDirectory(storage_path('app/public/file_lampiran'), $mode = 0775, true, true);
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . $file->getClientOriginalName();
            $file->move(storage_path('app/public/file_lampiran'), $fileName);
            $new = new TempLampiran();
            $new->ip = $ip;
            $new->file = $fileName;
            $new->original_name = $file->getClientOriginalName();
            $new->save();
        } else {
            return response()->json(['error' => 'File tidak ditemukan']);
        }
        return response()->json(['success' => 'done']);
    }

    public function deleteLampiran(Request $request)
    {
        $file = TempLampiran::where('ip', $request->ipClient)->where('original_name', $request->name)->first();
        if ($file != null) {
            if (file_exists(storage_path('app/public/file_lampiran/' . $file->file))) {
                unlink(storage_path('app/public/file_lampiran/' . $file->file));
            }
            $file->delete();
        } else {
            return response()->json(['error' => 'File tidak ditemukan']);
        }

        return response()->json(['success' => 'done']);
    }

    public function getUnit($kode, $valids)
    {
        if ($valids != 'ini-punya-aris') {
            return response()->json(
                [
                    'message' => 'Qr Code tidak valid, Harap scan qrcode yang dikeluarkan oleh aplikasi',
                    'status' => 'error'
                ]
            );
        }else{
            $item = Item::where('kode', $kode)->first();
            if($item != null){
                return response()->json(
                    [
                        'message' => 'Unit ditemukan',
                        'status' => 'success',
                        'data' => $item
                    ]
                );
            }else{
                return response()->json(
                    [
                        'message' => 'Unit mungkin sudah tidak ada',
                        'status' => 'error'
                    ]
                );
            }
        }
    }

    public function addLaporan(Request $request)
    {
        $new = new Report();
        $new->unit_id = $request->id_pju;
        $new->status = $request->status;
        $new->keterangan = $request->keterangan;
        $new->nama = $request->nama;
        $new->email = $request->email;
        $new->lat = $request->user_lat;
        $new->long = $request->user_long;
        $new->alamat = $request->lokasi_saya;
        $new->jenis = 'laporan';
        $new->status_laporan = 0;
        $new->save();

        $temp_file = TempLampiran::where('ip', request()->ip())->get();
        foreach ($temp_file as $file) {
            $attac = new ReportAttachment();
            $attac->report_id = $new->id;
            $attac->file = $file->file;
            $attac->save();
        }

        TempLampiran::where('ip', request()->ip())->delete();

        return redirect()->back()->with('success', 'Laporan berhasil dikirim, Terima kasih atas laporan anda. Kami akan segera menindaklanjuti laporan anda dan menghubungi anda melalui email yang anda berikan.');
    }

    public function indexAdmin()
    {
        $data['reports'] = Report::where('jenis', 'laporan')->orderBy('id', 'desc')->get();
        return view('pages.report.laporan', $data);
    }

    public function detailAdmin($id)
    {
        $id = decrypt($id);
        $data['report'] = Report::findOrFail($id);
        return view('pages.report.detail', $data);
    }

    public function postfeedback(Request $request)
    {
        $report = Report::findOrFail($request->id);
        $report->feedback = $request->feedback;
        $report->status_laporan = 1;
        $report->save();
    
        
        $data['report'] = $report;
        // return view('pages.email.feedback', $data);

        Mail::send('pages.email.feedback', $data, function($message)use($data,$report) {
            $message->to($report->email, $report->email)
                    ->subject('Feddback Laporan');      
        });

        return redirect()->back()->with('success','Feedback berhasil di kirim');
    }
}
