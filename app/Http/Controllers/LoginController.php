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
                'email' => 'required|email|unique:users,email',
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
                'nama_depan' => 'required',
                'nama_belakang' => 'required',
                'card_identity_number' => 'required',
                'email' => 'required|email|unique:users,email',
                'konfirmasi_password' => 'required|same:password',
                'kebutuhan_akun_eng' => 'required',
                'judul_kebutuhan_eng' => 'required',
                // 'g-recaptcha-response' => 'required|recaptchav3:register,0.5'
            ];
            $arrayMessage = [];
        }

        $arrayValidate['jenis_akun'] = 'required|string|in:umum,pelajar,institusi,public,writer,graduate';
        $arrayValidate['password'] = 'required|string';
        $arrayValidate['username'] = 'required|string|max:255|unique:users,username';
        $arrayMessage += [
            'jenis_akun.in' => 'Pilih jenis akun yang tersedia.',
            'jenis_akun.required' => 'Pilih jenis akun terlebih dahulu.',
            'username.unique' => 'Username sudah digunakan.',
            'email.unique' => 'Email sudah terdaftar. Silakan masuk atau gunakan email lain.',
            'email.email' => 'Format email tidak valid.',
        ];

        $validator = Validator::make($request->all(), $arrayValidate, $arrayMessage);
        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            return back()->withErrors($validator);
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
        try {
            DB::transaction(function () use ($user) {
                if (!$user->save()) {
                    throw new \RuntimeException('Penyimpanan akun dibatalkan.');
                }
                $user->assignRole('Umum');
            });
        } catch (\Spatie\Permission\Exceptions\RoleDoesNotExist $exception) {
            report($exception);
            return response()->json(['code' => 'registration_role_missing'], 503);
        }

        $message = 'Pendaftaran berhasil. Silakan tunggu verifikasi admin sebelum masuk.';

        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => $message])
            : redirect()->route('register')->with('success', $message);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Masukkan email.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Masukkan kata sandi.',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
        } else {
            $inactive = false;
            $credentials = $request->only('email', 'password');
            // Only reveal activation status after a successful password check.
            if (Auth::attemptWhen($credentials, function (User $user) use (&$inactive) {
                $inactive = (string) $user->is_active === '0';
                return !$inactive;
            })) {
                $request->session()->regenerate();

                return $request->expectsJson()
                    ? response()->json(['success' => true, 'redirect_url' => route('homepage')])
                    : redirect()->route('homepage');
            }

            $errors = ['email' => [$inactive
                ? 'Akun belum aktif. Silakan hubungi admin untuk verifikasi.'
                : 'Email atau kata sandi salah.']];
        }

        return $request->expectsJson()
            ? response()->json(['errors' => $errors], 422)
            : redirect()->route('login')->withErrors($errors)->onlyInput('email');
    }
}
