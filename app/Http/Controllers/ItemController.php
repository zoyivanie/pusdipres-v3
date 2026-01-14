<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class ItemController extends Controller
{
    public function index()
    {
        $data['item'] = Item::orderBy('kode', 'asc')->get();
        return view('pages.item.index',$data);
    }

    public function add()
    {
        return view('pages.item.add');
    }

    public function getAddress(Request $request)
    {   
        $ltlg = $request->long.','.$request->lat;
        $url = 'https://api.mapbox.com/geocoding/v5/mapbox.places/'.$ltlg.'.json?access_token=' . env('MAPBOX_TOKEN');
        $response = Http::get($url)->json();
        try {
            $data = [
                'address' => $response['features'][0]['place_name'],
                'long' => $request->long,
                'lat' => $request->lat,
            ];
            return response()->json($data);
        } catch (\Throwable $th) {
            $data = [
                'address' => 'Tidak ditemukan',
                'long' => $request->long,
                'lat' => $request->lat,
            ];
            return response()->json($data);
        }
    }

    public function store(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'kode' => 'required|unique:items,kode',
        ],[
            'kode.required' => 'Kode harus diisi',
            'kode.unique' => 'Kode sudah ada',
        ]);

        if ($validation->fails()) {
            return redirect()->back()->withErrors($validation->errors());
        }

        $new = new Item();
        $new->kode = $request->kode;
        $new->status = $request->status;
        $new->keterangan = $request->keterangan;
        $new->long = $request->long;
        $new->lat = $request->lat;
        $new->alamat = $request->alamat;
        $new->created_by = auth()->user()->id;
        $new->save();

        return redirect()->route('master.item.index')->with('success', 'Berhasil menambahkan data');
    }

    public function printQr($id)
    {
        $id = decrypt($id);
        $item = Item::findOrFail($id);
        $data['item'] = $item;
        $data['links'] = route('report.getUnit',['kode' => $item->kode, 'valid_data' => 'ini-punya-aris']);
        return view('pages.item.print',$data);
    }
}
