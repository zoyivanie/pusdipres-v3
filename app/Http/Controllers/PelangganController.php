<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PelangganController extends Controller
{
    public function index()
    {

        return view('pages.pelanggan.index');
    }

    public function add()
    {
        $query = Pelanggan::orderBy('id', 'desc');
        $awalan = 'ZDX-' . date('Ym');
        $lebar = 4;
        $jumlahrecord = $query->count();
        if ($jumlahrecord == 0) {
            $nomor = 1;
        } else {
            $row = $query->get()->toArray();
            $nomor = intval(substr($row[0]['kode'], strlen($awalan))) + 1;
        }

        if ($lebar > 0)
            $angka = $awalan . str_pad($nomor, $lebar, "0", STR_PAD_LEFT);
        else
            $angka = $awalan . $nomor;


        $data['kode'] = $angka;
        $data['paket'] = Paket::all();
        return view('pages.pelanggan.add', $data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode' => 'required|unique:pelanggan,kode',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {

            $user = new User();
            $user->name = $request->nama;
            $user->email = $request->email;
            $user->password = bcrypt('zadexnet123');
            $user->is_active = 1;
            $user->save();

            $user->assignRole(8);

            $pelanggan = new Pelanggan();
            $pelanggan->user_id = $user->id;
            $pelanggan->kode = $request->kode;
            $pelanggan->nama = $request->nama;
            $pelanggan->alamat = $request->alamat;
            $pelanggan->no_wa = $request->no_wa;
            $pelanggan->rt = $request->rt;
            $pelanggan->rw = $request->rw;
            $pelanggan->paket_id = $request->paket_id;
            $pelanggan->tanggal_pasang = $request->tgl_pasang;
            $pelanggan->save();


            DB::commit();
            return redirect()->route('master.customers.index')->with('success', 'Data berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Data gagal disimpan');
        }



        return redirect()->route('master.customers.index')->with('success', 'Data berhasil disimpan');
    }
}
