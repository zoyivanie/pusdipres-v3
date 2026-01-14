<?php

namespace App\Http\Controllers;

use App\Models\Kurs;
use App\Models\SettingIcon;
use App\Models\SpeedAvg;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function kurs()
    {
        $data['kurs'] = Kurs::orderBy('id', 'desc')->get();
        $data['current_kurs'] = Kurs::latest()->first();
        return view('pages.setting.kurs', $data);
    }

    public function updateKurs(Request $request)
    {
        // $request->validate([
        //     'kurs' => 'required|numeric',
        // ]);

        $newKurs = str_replace(',', '', $request->kurs);
        $currentKurs = Kurs::latest()->first()->kurs;
        if ($newKurs == $currentKurs) {
            return redirect()->back()->with('error', 'Nilai tidak berubah');
        }

        $kurs = new Kurs();
        $kurs->kurs = $newKurs;
        $kurs->updated_by = auth()->user()->id;
        $kurs->save();

        return redirect()->back()->with('success', 'Kurs berhasil diupdate');
    }

    public function marker()
    {
        $data['marker'] = SettingIcon::get();
        return view('pages.setting.icon', $data);
    }

    public function updateMarker(Request $request)
    {
        // dd($request->all());

        foreach ($request->id as $key => $id) {
            if (isset($request->logo[$key])) {
                $fileImage = $request->file('logo')[$key];

                if (!file_exists(public_path('marker'))) {
                    mkdir(public_path('marker'), 0777, true);
                }
                $fileName = md5($fileImage->getClientOriginalName() . time()) . '.' . $fileImage->getClientOriginalExtension();
                $fileImage->move(public_path('marker'), $fileName);

                $marker = SettingIcon::find($id);
                $marker->icon = $fileName;
                $marker->save();
            }
        }

        return redirect()->back()->with('success', 'Marker berhasil diupdate');
    }

    public function rataRataKecepatan()
    {
        $data['kecepatan'] = SpeedAvg::orderBy('id', 'desc')->get();
        $data['current_kecepatan'] = SpeedAvg::latest()->first();
        return view('pages.setting.kecepatan', $data);
    }

    public function updateRataRataKecepatan(Request $request)
    {
        $newPeriode1 = $request->periode_1;
        $newPeriode2 = $request->periode_2;

        $currentKecepatan = SpeedAvg::latest()->first();
        if ($currentKecepatan && $currentKecepatan->periode_1 == $newPeriode1 && $currentKecepatan->periode_2 == $newPeriode2) {
            return redirect()->back()->with('error', 'Kecepatan tidak berubah');
        }

        $kecepatan = new SpeedAvg();
        $kecepatan->periode_1 = $newPeriode1;
        $kecepatan->periode_2 = $newPeriode2;
        $kecepatan->updated_by = auth()->user()->id;
        $kecepatan->save();

        return redirect()->back()->with('success', 'Kecepatan berhasil diupdate');
    }
}
