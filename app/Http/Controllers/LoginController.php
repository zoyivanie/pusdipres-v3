<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function indexLogin()
    {
        if (auth()->check()) {
            if (Auth::user()->hasRole('Umum')) {
                return view('fe.pages.profil.akun');
            } else {
                return view('fe.pages.auth.login');
            }
        }
        return view('fe.pages.auth.login');
    }
    public function indexRegister()
    {
        if (auth()->check()) {
            if (Auth::user()->hasRole('Umum')) {
                return view('fe.pages.profil.akun');
            } else {
                return view('fe.pages.auth.register');
            }
        }

        return view('fe.pages.auth.register');
    }

    public function register(Request $request)
    {
        $jenisAkun = $request->jenis_akun;

        if ($jenisAkun == 'umum' || $jenisAkun == 'pelajar' || $jenisAkun == 'institusi') {
            $arrayValidate = [
                'nama_lengkap' => 'required',
                'jenis_kelamin' => 'required',
                'tempat_lahir' => 'required',
                'tanggal_lahir' => 'required',
                'nomor_identitas' => 'required',
                'alamat' => 'required',
                'no_wa' => 'required',
                'username' => 'required|unique:users,username',
                'email' => 'required|email|unique:users,email',
                'password' => 'required',
                'konfirmasi_password' => 'required|same:password',
                'kebutuhan_akun' => 'required',
                'judul_kebutuhan' => 'required',
                // 'g-recaptcha-response' => 'required|recaptchav3:register,0.5'
            ];

            $arrayMessage = [
                'nama_lengkap.required' => 'Nama Lengkap harus diisi',
                'jenis_kelamin.required' => 'Jenis Kelamin harus diisi',
                'tempat_lahir.required' => 'Tempat Lahir harus diisi',
                'tanggal_lahir.required' => 'Tanggal Lahir harus diisi',
                'nomor_identitas.required' => 'Nomor Identitas harus diisi',
                'alamat.required' => 'Alamat harus diisi',
                'no_wa.required' => 'Nomor WA harus diisi',
                'username.required' => 'Username harus diisi',
                'email.required' => 'Email harus diisi',
                'password.required' => 'Password harus diisi',
                'konfirmasi_password.required' => 'Konfirmasi Password harus diisi',
                'konfirmasi_password.same' => 'Konfirmasi Password harus sama dengan Password',
                'kebutuhan_akun.required' => 'Kebutuhan Akun harus diisi',
                'judul_kebutuhan.required' => 'Judul Kebutuhan harus diisi',
            ];

            if ($jenisAkun == 'pelajar') {
                $arrayValidate['nama_sekolah'] = 'required';
                $arrayMessage['nama_sekolah.required'] = 'Nama Sekolah harus diisi';
            }

            if ($jenisAkun == 'institusi') {
                $arrayValidate['nama_institusi'] = 'required';
                $arrayMessage['nama_institusi.required'] = 'Nama Institusi harus diisi';
            }
        } else {
            $arrayValidate = [
                'jenis_akun' => 'required',
                'nama_depan' => 'required',
                'nama_belakang' => 'required',
                'card_identity_number' => 'required',
                'username' => 'required|unique:users,username',
                'email' => 'required|email|unique:users,email',
                'password' => 'required',
                'konfirmasi_password' => 'required|same:password',
                'kebutuhan_akun_eng' => 'required',
                'judul_kebutuhan_eng' => 'required',
                // 'g-recaptcha-response' => 'required|recaptchav3:register,0.5'
            ];
            $arrayMessage = [];
        }

        $validator = Validator::make($request->all(), $arrayValidate, $arrayMessage);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = new User();

        if ($jenisAkun == 'umum' || $jenisAkun == 'pelajar' || $jenisAkun == 'institusi') {
            $user->name = $request->nama_lengkap;
            $user->jenis_kelamin = $request->jenis_kelamin;
            $user->tempat_lahir = $request->tempat_lahir;
            $user->tanggal_lahir = $request->tanggal_lahir;
            $user->nomor_identitas = $request->nomor_identitas;
            $user->alamat = $request->alamat;
            $user->no_wa = $request->no_wa;
            $user->username = $request->username;
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->kebutuhan_akun = $request->kebutuhan_akun;
            $user->judul_kebutuhan = $request->judul_kebutuhan;
            $user->is_active = 0;

            if ($jenisAkun == 'pelajar') {
                $user->nama_sekolah = $request->nama_sekolah;
            }

            if ($jenisAkun == 'institusi') {
                $user->nama_institusi = $request->nama_institusi;
            }
        } else {
            $user->name = $request->nama_depan . ' ' . $request->nama_belakang;
            $user->nama_depan = $request->nama_depan;
            $user->nama_belakang = $request->nama_belakang;
            $user->card_identity_number = $request->card_identity_number;
            $user->username = $request->username;
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->kebutuhan_akun = $request->kebutuhan_akun_eng;
            $user->judul_kebutuhan = $request->judul_kebutuhan_eng;
            $user->is_active = 0;
            
        }
        $user->jenis_akun = $jenisAkun;
        $user->syncRoles('Umum');
        $user->save();
        //return redirect()->route('register')->with('success', 'Akun berhasil dibuat, silahkan login');
        return response()->json([
            'success' => true,
            'message' => 'Akun berhasil dibuat, silakan login.',
            'redirect_url' => route('register')
        ], 200);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            // 'g-recaptcha-response' => 'required|recaptchav3:register,0.5'
        ]);

        $credentials = $request->only('email', 'password');

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('homepage');
        }

        return redirect()->back()->with('error', 'Username atau password salah!');
    }
}
