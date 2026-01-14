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

class ProfilesController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        return view('pages.profile.index', compact('roles'));
    }

    public function update(Request $request)
    {
        $id = Auth::user()->id;
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => [
                'required',
                Rule::unique('users', 'email')->ignore($id, 'id'),
            ],
            'image' => 'image|mimes:png,jpg,jpeg|max:2048'
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'email.unique' => 'Email sudah ada',
            'image.image' => 'profile harus berupa gambar',
            'image.mimes' => 'ekstensi profile harus png/jpg/jpeg',
            'image.max' => 'ukuran gambar maksimal 2mb'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with(['method' => 'patch', 'id' => $id])->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $user = User::find($id);
            $user->name = $request->name;
            $user->email = $request->email;

            if ($request->hasFile('profile')) {
                $exist_file = 'profiles/' . $user->profile;
                if(is_file($exist_file)){
                    unlink($exist_file);
                }
                $file = $request->file('profile');
                $file_name = time() . md5(auth()->user()->id) . '.' . $file->getClientOriginalExtension();
                // $file->storeAs('public/user', $file_name);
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
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'old_password.required' => 'Password saat ini tidak boleh kosong',
            'password.required' => 'Password tidak boleh kosong',
            'password.confirmed' => 'Konfirmasi password tidak sama dengan password',
            'password.min' => 'Password minimal 8 karakter'
        ]);
        if (!Hash::check($request->old_password, Auth::user()->password)) {
            return redirect()->back()->with('error', 'Password lama salah');
        }

        if ($validator->fails()) {
            return redirect()->back()->with(['method' => 'patch', 'id' => $id])->withErrors($validator)->withInput();
        }


        DB::beginTransaction();

        try {
            $user = User::find($id);
            $user->password = Hash::make($request->password);

            $user->save();
            DB::commit();

            return redirect()->back()->with('success', 'Password berhasil diubah');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->back()->with('error', 'Password gagal diubah');
        }
    }
}
