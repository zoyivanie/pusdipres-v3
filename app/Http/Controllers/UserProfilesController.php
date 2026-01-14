<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserProfilesController extends Controller
{

    public function updateProfile(Request $request)
    {
        $id = Auth::user()->id;
        $validator = Validator::make($request->all(), [
            'nama' => 'required',
            'email' => [
                'required',
                Rule::unique('users', 'email')->ignore($id, 'id'),
            ],
            'no_wa' => 'required',
            'avatar' => 'image|mimes:png,jpg,jpeg|max:2048',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string|max:500'
        ], [
            'nama.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'email.unique' => 'Email sudah ada',
            'no_wa.required' => 'Nomor WhatsApp tidak boleh kosong',
            'avatar.image' => 'profile harus berupa gambar',
            'avatar.mimes' => 'ekstensi profile harus png/jpg/jpeg',
            'avatar.max' => 'ukuran gambar maksimal 2mb'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with(['method' => 'put', 'id' => $id])->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $user = User::find($id);
            $user->name = $request->nama;
            $user->email = $request->email;
            $user->no_wa = $request->input('no_wa');
            $user->tanggal_lahir = $request->input('tanggal_lahir');
            $user->alamat = $request->input('alamat');

            if ($request->hasFile('avatar')) {
                $exist_file = 'profiles/' . $user->profile;
                if (is_file($exist_file)) {
                    unlink($exist_file);
                }
                $file = $request->file('avatar');
                $file_name = time() . md5(auth()->user()->id) . '.' . $file->getClientOriginalExtension();
                $file->move('profiles/', $file_name);
                $user->profile = $file_name;
            }

            $user->save();
            DB::commit();

            return redirect()->back()->with('success', 'Profil berhasil diubah');
        } catch (\Throwable $th) {
            dd($th);
            DB::rollback();
            return redirect()->back()->with('error', 'Profil gagal diubah');
        }
    }
    public function security()
    {
        return view('pages.profile.security');
    }
    public function updatePassword(Request $request)
    {
        $id = Auth::user()->id;
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'new_password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'old_password.required' => 'Password saat ini tidak boleh kosong',
            'new_password.required' => 'Password tidak boleh kosong',
            'new_password.confirmed' => 'Konfirmasi password tidak sama dengan password',
            'new_password.min' => 'Password minimal 8 karakter'
        ]);

        if ($validator->fails()) {
            // Jika validasi Laravel gagal, kembalikan JSON dengan error (status 422 Unprocessable Entity)
            // Note: Sebagian besar validasi sudah ditangani oleh jQuery Validator di sisi klien.
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Cek Password Lama
        if (!Hash::check($request->old_password, Auth::user()->password)) {
            // Jika password lama salah, kembalikan JSON dengan error (status 403 Forbidden)
            return response()->json(['error' => 'Password lama salah'], 403);
        }



        DB::beginTransaction();

        try {
            $user = User::find($id);
            $user->password = Hash::make($request->password);

            $user->save();
            DB::commit();

            return response()->json(['success' => 'Password berhasil diubah']);

        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json(['error' => 'Password gagal diubah. Silakan coba lagi.'], 500);
        }
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('fe.pages.akun-saya.profil', compact('user'));
    }

    function kontribusiMasyarakat (){

        return view('fe.pages.akun-saya.kontribusi-masyarakat');
    }

    function riwayatKontribusi(){
        return view('fe.pages.akun-saya.riwayat-kontribusi-masyarakat');
    }

    function riwayatKunjungan(){
        return view('fe.pages.akun-saya.riwayat-kunjungan');
    }

    function permintaanStudi(){
        return view('fe.pages.akun-saya.riwayat-permintaan-studi');
    }
}
