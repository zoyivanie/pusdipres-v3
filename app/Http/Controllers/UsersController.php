<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Yajra\DataTables\DataTables;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Auth;
use App\Support\OperationalAccess;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class UsersController extends Controller
{
    private function manageableUsers()
    {
        return User::whereHas('roles', fn ($q) => $q->where('guard_name', 'web'))
            ->whereDoesntHave('roles', fn ($q) => $q->whereIn('name', OperationalAccess::PROTECTED_ROLES))
            ->where('users.id', '!=', auth()->id());
    }

    private function assignableRoles()
    {
        return Role::where('guard_name', 'web')->whereNotIn('name', OperationalAccess::PROTECTED_ROLES);
    }

    public function index()
    {
        $roles = $this->assignableRoles()->get();
        return view('pages.users.index', compact('roles'));
    }

    public function getAll()
    {
        $q = $this->manageableUsers()->whereDoesntHave('roles', fn ($q) => $q->where('name', 'Umum'))->get();

        return DataTables::of($q)
            ->addColumn('role_name', function ($query) {
                return $query->modelRole->role->name;
            })
            ->editColumn('profile', function ($q) {
                $poto = $q->profile == null ? url('no-image.png') : url('profiles/' . $q->profile);
                return '<img class="img-fluid rounded mb-75 w-100"
                    src="' . $poto . '" alt="avatar img">';
            })
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == true) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('departemen_id', function ($query) {
                return $query->departemen?->name;
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" onclick="edit(' . $encryptId . ')" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 me-50"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
                            <span>Edit</span>
                        </a>
                        <a class="dropdown-item" onclick="deleteBlock(' . $encryptId . ')" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash me-50"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            <span>Delete</span>
                        </a>
                        <a class="dropdown-item" onclick="resetPassword(' . $encryptId . ')" href="#">
                            <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"></path></svg>   
                            <span>Reset Password</span>
                        </a>
                    </div>
                </div>';
                return $btn;
            })
            ->rawColumns(['profile', 'is_active', 'role_name', 'aksi'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'role' => ['required', 'string', Rule::in($this->assignableRoles()->pluck('name')->all())],
            'email' => [
                'required',
                Rule::unique('users', 'email'),
            ],
            'image' => 'image|mimes:png,jpg,jpeg|max:2048'
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'role.required' => 'Posisi tidak boleh kosong',
            'email.unique' => 'Email sudah ada',
            'image.image' => 'profile harus berupa gambar',
            'image.mimes' => 'ekstensi profile harus png/jpg/jpeg',
            'image.max' => 'ukuran gambar maksimal 2mb',

        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }



        DB::beginTransaction();

        try {
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->is_active = $request->is_active;
            $user->password = Hash::make($request->email);



            if ($request->hasFile('profile')) {
                // $file = $request->file('profile');
                // $file_name = time() . md5(auth()->user()->id) . '.' . $file->getClientOriginalExtension();
                // $file->storeAs('public/user', $file_name);
                $exist_file = 'profiles/' . $user->profile;
                if (is_file($exist_file)) {
                    unlink($exist_file);
                }
                $file = $request->file('profile');
                $file_name = time() . md5(auth()->user()->id) . '.' . $file->getClientOriginalExtension();
                // $file->storeAs('public/user', $file_name);
                $file->move('profiles/', $file_name);
                $user->profile = $file_name;
            }

            $user->save();

            $user->assignRole($request->role);

            DB::commit();
            Log::info('pusdipres.user.created', ['actor' => auth()->id(), 'user_id' => $user->id, 'role' => $user->roles->pluck('name')->all()]);

            return redirect()->back()->with('success', 'Pengguna berhasil ditambahkan');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->back()->with('error', 'Pengguna gagal ditambahkan');
        }
    }

    public function edit(Request $request)
    {
        try {
            $roles = $this->assignableRoles()->get();
            $user = $this->manageableUsers()->findOrFail(Crypt::decrypt($request->id));
            return response()->view('pages.users.edit', compact('roles', 'user'));
        } catch (\Throwable $th) {
            return response()->view('error.notFoundInModal');
        }
    }

    public function resetPassword(Request $request)
    {
        try {
            $roles = $this->assignableRoles()->get();
            $user = $this->manageableUsers()->findOrFail(Crypt::decrypt($request->id));
            return response()->view('pages.users.resetPassword', compact('roles', 'user'));
        } catch (\Throwable $th) {
            return response()->view('error.notFoundInModal');
        }
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'role' => ['required', 'string', Rule::in($this->assignableRoles()->pluck('name')->all())],
            'no_wa' => 'required',
            'departemen_id' => 'required',
            'email' => [
                'required',
                Rule::unique('users', 'email')->ignore(Crypt::decrypt($id), 'id'),
            ],
            'image' => 'image|mimes:png,jpg,jpeg|max:2048'
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'role.required' => 'Posisi tidak boleh kosong',
            'email.unique' => 'Email sudah ada',
            'image.image' => 'profile harus berupa gambar',
            'image.mimes' => 'ekstensi profile harus png/jpg/jpeg',
            'image.max' => 'ukuran gambar maksimal 2mb',
            'no_wa.required' => 'No WA tidak boleh kosong',
            'departemen_id' => 'Departemen tidak boleh kosong'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with(['method' => 'patch', 'id' => $id])->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $user = $this->manageableUsers()->findOrFail(Crypt::decrypt($id));
            $user->name = $request->name;
            $user->email = $request->email;
            $user->is_active = $request->is_active;
            $user->no_wa = $request->no_wa;
            $user->departemen_id = $request->departemen_id;

            if ($request->hasFile('profile')) {
                // Storage::delete(url('storage/user/' . $user->profile));
                $exist_file = 'profiles/' . $user->profile;
                if (is_file($exist_file)) {
                    unlink($exist_file);
                }
                $file = $request->file('profile');
                $file_name = time() . md5(auth()->user()->id) . '.' . $file->getClientOriginalExtension();
                // $file->storeAs('public/user', $file_name);
                $file->move('profiles/', $file_name);
                $user->profile = $file_name;
            }

            $user->save();

            $user->syncRoles($request->role);
            DB::commit();
            Log::info('pusdipres.user.updated', ['actor' => auth()->id(), 'user_id' => $user->id, 'role' => $user->roles->pluck('name')->all()]);

            return redirect()->back()->with('success', 'Pengguna berhasil diubah');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->back()->with('error', 'Pengguna gagal diubah');
        }
    }

    public function updatePassword(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password.required' => 'Password tidak boleh kosong',
            'password.confirmed' => 'Konfirmasi password tidak sama dengan password',
            'password.min' => 'Password minimal 8 karakter'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with(['resetPassword' => 'error', 'id' => $id])->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $user = $this->manageableUsers()->findOrFail(Crypt::decrypt($id));
            $user->password = Hash::make($request->password);

            $user->save();
            DB::commit();
            Log::info('pusdipres.user.password_changed', ['actor' => auth()->id(), 'user_id' => $user->id, 'role' => $user->roles->pluck('name')->all()]);

            return redirect()->back()->with('success', 'Reset Password berhasil');
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->back()->with('error', 'Reset Password gagal');
        }
    }

    public function destroy(Request $request)
    {
        $id = Crypt::decrypt($request->id);
        $menu = $this->manageableUsers()->findOrFail($id);
        $menu->delete();
        Log::info('pusdipres.user.deleted', ['actor' => auth()->id(), 'user_id' => $id]);

        return response()->json();
    }

    public function indexAccountReq()
    {
        return view('pages.user-umum.index');
    }

    public function getAllAccountReq()
    {
        $q = User::whereHas('modelRole', function (Builder $q) {
            $q->whereHas('role', function (Builder $qq) {
                $qq->where('name', 'Umum');
            });
        })->orderBy('is_active', 'asc')->get();


        return DataTables::of($q)
            ->addColumn('jenis_akun', function ($query) {
                return ucfirst($query->jenis_akun);
            })
            ->editColumn('profile', function ($q) {
                $poto = $q->profile == null ? url('no-image.png') : url('profiles/' . $q->profile);
                return '<img class="img-fluid rounded mb-75 w-100"
                    src="' . $poto . '" alt="avatar img">';
            })
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Menunggu Verifikasi</span>';
                }
            })
            ->addColumn('aksi', function ($query) {
                $encryptId = "'" . Crypt::encrypt($query->id) . "'";
                $btn = '';
                $btn .= '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">';

                if ($query->is_active == 0) {
                    $btn .= '
                        <a class="dropdown-item" onclick="verifikasiAkun(' . $encryptId . ')" href="#">
                            <i class="fas fa-check"></i>
                            <span>Verifikasi Akun</span>
                        </a>
                        ';
                }

                $btn .= '
                        <a class="dropdown-item" onclick="showDetail(' . $encryptId . ')" href="#">
                            <i class="fas fa-eye"></i>
                            <span>Detail</span>
                        </a>
                        <a class="dropdown-item" onclick="resetPassword(' . $encryptId . ')" href="#">
                            <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"></path></svg>   
                            <span>Reset Password</span>
                        </a>';

                $btn .= '
                    </div>
                </div>';

                return $btn;
            })
            ->rawColumns(['profile', 'is_active', 'role_name', 'aksi'])
            ->addIndexColumn()
            ->make(true);
    }

    public function verifikasiAccountReq($id)
    {
        $id = Crypt::decrypt($id);
        $user = $this->manageableUsers()->whereHas('roles', fn ($q) => $q->where('name', 'Umum'))->findOrFail($id);
        $user->is_active = 1;
        $user->approve_by = Auth::user()->id;
        $user->save();

        return response()->json();
    }

    public function showAccountReq($id)
    {
        $id = Crypt::decrypt($id);
        $user = $this->manageableUsers()->whereHas('roles', fn ($q) => $q->where('name', 'Umum'))->findOrFail($id);
        $view = view('pages.user-umum._show', compact('user'))->render();
        return response()->json(['html' => $view]);
        // return response()->json($user);
    }
}
