<?php

namespace App\Http\Controllers;

use App\Models\AppMenu;
use App\Models\AppPermission;
use App\Models\MenuPermission;
use App\Models\MenuRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Support\OperationalAccess;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\PermissionRegistrar;
use App\Models\RolePermission;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class RoleManagementController extends Controller
{
    public function index()
    {
        $roles = $this->editableRoles()->get();
        $data['roles'] = $roles;
        // dd($data);
        return view('pages.role-management.role-index', $data);
    }

    public function storeRole(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|not_in:Superadmin,Developer,Umum|unique:roles,name',
        ], [
            'name.required' => 'Nama Role tidak boleh kosong',
            'name.unique' => 'Role sudah ada',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $role = new Role();
        $role->name = $request->name;
        $role->save();
        Log::info('pusdipres.role.saved', ['actor' => auth()->id(), 'role_id' => $role->id, 'name' => $role->name]);

        return redirect()->back()->with('success', 'Role berhasil ditambahkan');
    }

    public function editRole(Request $request)
    {
        $role = $this->editableRoles()->findOrFail(Crypt::decrypt($request->id));
        $data['html'] = view('pages.role-management.partial._modal_edit_role', compact('role'))->render();
        return response()->json($data);
    }

    public function updateRole(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|not_in:Superadmin,Developer,Umum|unique:roles,name,' . $id,
        ], [
            'name.required' => 'Nama Role tidak boleh kosong',
            'name.unique' => 'Role sudah ada',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $role = $this->editableRoles()->findOrFail($id);
        $role->name = $request->name;
        $role->save();
        Log::info('pusdipres.role.saved', ['actor' => auth()->id(), 'role_id' => $role->id, 'name' => $role->name]);

        return redirect()->back()->with('success', 'Role berhasil diubah');
    }

    public function destroyRole($id)
    {
        $role = $this->editableRoles()->findOrFail(Crypt::decrypt($id));

        if ($role->users()->exists()) {
            return redirect()->back()->with('error', 'Pindahkan pengguna aktif role ini sebelum menghapusnya.');
        }
        DB::transaction(function () use ($role) {
            MenuRole::where('role_id', $role->id)->delete();
            $role->delete();
        });
        Log::info('pusdipres.role.deleted', ['actor' => auth()->id(), 'role_id' => $role->id]);

        return redirect()->back()->with('success', 'Role berhasil dihapus');
    }

    public function userDataRole(Request $request)
    {
        $q = User::query();
        if (isset($request->role_id)) {
            $q->whereHas('modelRole', function ($q) use ($request) {
                $q->where('role_id', $request->role_id);
            });
        }
        if (auth()->user()->hasRole('Developer')) {
            $q->whereHas('modelRole', function ($q) {
                $q->whereHas('role', function ($qq) {
                    $qq->where('name', '!=', 'Developer');
                });
            });
        }
        if (auth()->user()->hasRole('Superadmin')) {
            // dd('masuk');
            $q->whereHas('modelRole', function ($q) {
                $q->whereHas('role', function ($qq) {
                    $qq->where('name', '!=', 'Developer');
                    $qq->where('name', '!=', 'Superadmin');
                });
            });
        }
        $query = $q->get();
        return DataTables::of($query)
            ->editColumn('role', function ($query) {
                return $query->modelRole->role->name;
            })
            ->editColumn('created_at', function ($query) {
                return dateTimeIndo($query->created_at);
            })
            // ->addColumn('aksi', function ($query) {
            //     $btnContent = '';
            //     $btnContent .= ' <a class="dropdown-item" href="javascript:void(0)" onclick="editUser(this)" id="' . Crypt::encrypt($query->id) . '">
            //                         ' . getSvgBold('icon-edit-sm') . '
            //                         <span>Edit</span>
            //                     </a>';
            //     $btnContent .= ' <a class="dropdown-item" href="javascript:void(0)" onclick="deleteUser(this)" id="' . Crypt::encrypt($query->id) . '">
            //                         ' . getSvgBold('icon-trash-sm') . '
            //                         <span>Hapus</span>
            //                     </a>';
            //     return $btnContent;
            // })
            ->addIndexColumn()
            ->rawColumns(['aksi', 'is_active'])
            ->make(true);
    }

    public function listMenu()
    {
        $data['menus'] = AppMenu::whereNull('parent_id')->where('type', 'parent')->orderBy('sort', 'asc')->get();
        return view('pages.menu-management.list-menu', $data);
    }

    public function getAllMenu()
    {
        $query = AppMenu::orderBy('sort', 'asc')->orderBy('type', 'desc')->get();
        return DataTables::of($query)
            ->editColumn('is_active', function ($query) {
                if ($query->is_active == 1) {
                    return '<span class="badge badge-light-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-light-danger">Tidak Aktif</span>';
                }
            })
            ->editColumn('type', function ($query) {
                if ($query->type == 'single') {
                    return '<span class="badge badge-light-success">Single Menu</span>';
                } else if ($query->type == 'parent') {
                    return '<span class="badge badge-light-info">Menu Utama</span>';
                } else {
                    return '<span class="badge badge-light-warning">Menu Sub</span>';
                }
            })
            ->editColumn('route_name', function ($query) {
                if ($query->type == 'single') {
                    return $query->route_name;
                } else if ($query->type == 'parent') {
                    return '-';
                } else {
                    return $query->route_name;
                }
            })
            ->editColumn('sort', function ($query) {
                $btn = '';
                $btn .= '<span onclick="sortMenu(this)" id="' . Crypt::encrypt($query->id) . '" data-type="up"  class="badge bg-success" style="cursor:pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-chevron-up" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.25" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <polyline points="6 15 12 9 18 15"></polyline>
                            </svg>
                        </span>';
                $btn .= '<span onclick="sortMenu(this)" id="' . Crypt::encrypt($query->id) . '" data-type="down" class="badge bg-danger" style="cursor:pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-chevron-down" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.25" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </span>';
                // if ($query->type == 'single') {
                //     return $query->route_name;
                // } else if ($query->type == 'parent') {
                //     return '-';
                // } else {
                //     return $query->route_name;
                // }

                if ($query->type != 'sub') {
                    return $btn;
                } else {
                    return '-';
                }
            })
            ->addColumn('aksi', function ($query) {
                $btnContent = '';
                $btnContent .= ' <a class="dropdown-item" href="javascript:void(0)" onclick="editMenu(this)" id="' . Crypt::encrypt($query->id) . '">
                                    ' . getSvgBold('icon-edit-sm') . '
                                    <span>Edit</span>
                                </a>';

                if (count($query->children) == 0 && count($query->menuPermission) == 0) {
                    $btnContent .= ' <a class="dropdown-item" href="javascript:void(0)" onclick="deleteMenu(this)" id="' . Crypt::encrypt($query->id) . '">
                                        ' . getSvgBold('icon-trash-sm') . '
                                        <span>Hapus</span>
                                    </a>';
                }

                if (auth()->user()->hasRole('Developer')) {
                    if (!empty($query->parent_id) || $query->type == 'single') {
                        $btnContent .= ' <a class="dropdown-item" href="javascript:void(0)" onclick="mappingPermission(this)" id="' . Crypt::encrypt($query->id) . '">
                                            ' . getSvgBold('icon-mapping') . '
                                            <span>Mapping Permission</span>
                                        </a>';
                    }
                }


                $btn = '<div class="dropdown">
                            <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                               ' . $btnContent . '
                            </div>
                        </div>';
                return $btn;
            })
            ->rawColumns(['is_active', 'aksi', 'icon', 'type', 'sort'])
            ->addIndexColumn()
            ->make(true);
    }

    public function sortMenu(Request $request)
    {
        $menu = AppMenu::find(Crypt::decrypt($request->id));
        $currentSort = $menu->sort;
        $menu->sort = $request->type == 'up' ? $currentSort - 1 : $currentSort + 1;
        $menu->save();

        $opr = $request->type == 'up' ? '<' : '>';
        $opr2 = $request->type == 'up' ? 'desc' : 'asc';

        $otherMenu = AppMenu::where('sort', $opr, $currentSort)
            ->orderBy('sort', $opr2)
            ->first();

        if ($otherMenu) {
            $otherMenu->sort = $currentSort;
            $otherMenu->save();
        }




        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengurutkan menu'
        ]);
    }

    public function storeMenu(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'name' => 'unique:app_menu,name',
            'url' => 'unique:app_menu,url',
            'route_name' => $request->jenis_menu == 'menu-sub' || $request->jenis_menu == 'single-menu' ? '' : 'nullable',
        ], [
            'name.unique' => 'Nama menu sudah ada',
            'url.unique' => 'URL sudah ada',
            // 'route_name.unique' => 'Route name sudah terdaftar di menu lain',
        ]);

        // check route is exist

        $routes = Route::getRoutes()->getRoutes();
        $routeName = [];
        foreach ($routes as $route) {
            $routeName[] = $route->getName();
        }



        //check route is assigned
        if ($request->jenis_menu != 'menu-utama') {
            // $routeExistMenu = AppMenu::where('route_name', $request->route_name)->count();
            // if ($routeExistMenu > 0) {
            //     $validator->after(function ($validator) {
            //         $validator->errors()->add('route_name', 'Route name sudah terdaftar di menu lain !');
            //     });
            // }
        }

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($request->jenis_menu == 'menu-sub' || $request->jenis_menu == 'single-menu') {
            $route_uri = preg_replace('/\{.*?\}/', '', Route::getRoutes()->getByName($request->route_name)->uri);
        }

        // transaction
        DB::beginTransaction();

        try {
            $menu = new AppMenu();
            $menu->name = $request->name;

            $menu->icon = $request->icon;
            $menu->is_active = $request->is_active;
            if ($request->jenis_menu != 'menu-sub') {
                $previous_sort = AppMenu::whereNull('parent_id')->orderBy('sort', 'desc')->first();
                $menu->sort = $previous_sort->sort + 1;
            }
            if ($request->jenis_menu == 'menu-sub') {
                $menu->parent_id = $request->parent_id;
                $menu->route_name = $request->route_name;
                $menu->url = $route_uri;
                $menu->type = 'sub';
            } else if ($request->jenis_menu == 'single-menu') {
                $menu->route_name = $request->route_name;
                $menu->url = $route_uri;
                $menu->type = 'single';
            } else {
                $menu->type = 'parent';
                $menu->url = $request->url;
            }

            $menu->save();

            if (in_array($request->jenis_menu, ['menu-sub', 'single-menu'], true) && Route::has($menu->route_name)) {
                Permission::findOrCreate($menu->route_name, 'web');
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->back()->with('error', 'Menu gagal ditambahkan');
        }

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan');
    }

    public function editMenu(Request $request)
    {
        $id = Crypt::decrypt($request->id);
        $menu = AppMenu::find($id);
        $menus = AppMenu::whereNull('parent_id')->where('type', 'parent')->orderBy('sort', 'asc')->get();

        $data['menu'] = $menu;
        $data['menus'] = $menus;
        $data['view_html'] = view('pages.role-management.partial._modal_edit_menu', $data)->render();

        return response()->json($data);
    }

    public function updateMenu($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'unique:app_menu,name,' . $id,
            'url' => 'unique:app_menu,url,' . $id,
            'route_name' => $request->jenis_menu == 'menu-sub' || $request->jenis_menu == 'single-menu' ? 'unique:app_menu,route_name,' . $id  : 'nullable',
        ], [
            'name.unique' => 'Nama menu sudah ada',
            'url.unique' => 'URL sudah ada',
            'route_name.unique' => 'Route name sudah terdaftar di menu lain',
        ]);

        // check route is exist
        $routes = Route::getRoutes()->getRoutes();
        $routeName = [];
        foreach ($routes as $route) {
            $routeName[] = $route->getName();
        }


        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($request->jenis_menu == 'menu-sub' || $request->jenis_menu == 'single-menu') {
            $route_uri = preg_replace('/\{.*?\}/', '', Route::getRoutes()->getByName($request->route_name)->uri);
        }

        // transaction
        DB::beginTransaction();

        try {
            $menu = AppMenu::findOrFail($id);
            $menu->name = $request->name;

            $menu->icon = $request->icon;
            $menu->is_active = $request->is_active;
            // $previous_sort = AppMenu::whereNull('parent_id')->orderBy('sort', 'desc')->first();
            // $menu->sort = $previous_sort->sort + 1;
            if ($request->jenis_menu == 'menu-sub') {
                $menu->parent_id = $request->parent_id;
                $menu->route_name = $request->route_name;
                $menu->url = $route_uri;
                $menu->type = 'sub';
            } else if ($request->jenis_menu == 'single-menu') {
                $menu->route_name = $request->route_name;
                $menu->url = $route_uri;
                $menu->type = 'single';
            } else {
                $menu->type = 'parent';
                $menu->url = $request->url;
            }

            $menu->save();

            if (in_array($request->jenis_menu, ['menu-sub', 'single-menu'], true) && Route::has($menu->route_name)) {
                Permission::findOrCreate($menu->route_name, 'web');
            }
            DB::commit();
            return redirect()->back()->with('success', 'Menu berhasil diperbarui');
        } catch (\Throwable $th) {
            DB::rollback();
            dd($th);
            return redirect()->back()->with('error', 'Menu gagal ditambahkan');
        }
    }

    public function deleteMenu(Request $request)
    {
        $id = Crypt::decrypt($request->id);
        $menu = AppMenu::find($id);
        MenuRole::where('menu_id', $id)->delete();
        MenuPermission::where('menu_id', $id)->delete();
        $menu->delete();

        return response()->json();
    }

    public function mappingPermission(Request $request)
    {
        $id = Crypt::decrypt($request->id);
        $menu = AppMenu::find($id);
        $permission = AppPermission::all();

        $data['menu'] = $menu;
        $data['permission'] = $permission;
        $data['view_html'] = view('pages.role-management.partial._modal_mapping_permission', $data)->render();

        return response()->json($data);
    }

    public function mappingPermissionUpdate(Request $request)
    {
        if ($request->is_checked == 'true') {
            $update = MenuPermission::updateOrCreate(
                ['menu_id' => $request->menu_id, 'permission_id' => $request->permission_id],
            );
        } else {
            $update = MenuPermission::where('menu_id', $request->menu_id)->where('permission_id', $request->permission_id)->delete();
        }
        return response()->json($request);
    }

    public function listPermission()
    {
        return view('pages.role-management.list-permission');
    }

    public function getAllPermission()
    {
        $query = Permission::orderBy('updated_at', 'asc')->get();
        return DataTables::of($query)
            ->editColumn('type', function ($query) {
                return empty($query->type) ? 'Route' : 'Aksi';
            })
            ->editColumn('updated_at', function ($query) {
                return dateTimeIndo($query->updated_at);
            })
            ->addColumn('aksi', function ($query) {
                $btnContent = '';
                $btnContent .= '<a class="dropdown-item" href="javascript:void(0)" id="' . Crypt::encrypt($query->id) . '" onclick="editPermission(this)">
                                    ' . getSvgBold('icon-edit-sm') . '
                                    <span>Edit</span>
                                </a>';
                // if ($query->type == 'actions') {
                $btnContent .= '<a class="dropdown-item" href="javascript:void(0)" id="' . Crypt::encrypt($query->id) . '" onclick="deletePermission(this)">
                                        ' . getSvgBold('icon-trash-sm') . '
                                        <span>Delete</span>
                                    </a>';
                // }
                $btn = '<div class="dropdown">
                            <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0 waves-effect waves-float waves-light" data-bs-toggle="dropdown">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                            ' . $btnContent . '
                            </div>
                        </div>';
                return $btn;
            })
            ->rawColumns(['aksi'])
            ->addIndexColumn()
            ->make(true);
    }

    public function syncPermission()
    {
        Artisan::call("permission:route-update");
        return redirect()->back()->with('success', 'Permission route berhasil diupdate');
    }

    public function editPermission(Request $request)
    {
        $data['permission'] = Permission::find(Crypt::decrypt($request->id));
        $data['modal_view'] = view('pages.role-management.partial._modal_edit_permission', $data)->render();
        return response()->json($data);
    }

    public function updatePermission(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);
        abort_if($permission->name !== $request->name && (Route::has($permission->name) || Route::has($request->name)), 403);
        $permission->name = $request->name;
        $permission->alias = $request->alias;
        if (!empty($permission->type)) {
            $permission->type = 'actions';
        }
        $permission->save();

        return redirect()->back()->with('success', 'Permission berhasil diupdate');
    }

    public function storePermission(Request $request)
    {
        // validaion
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:permissions,name',
                'alias' => 'required',
            ],
            [
                'name.unique' => ' Nama permission sudah ada !',
                'alias.required' => 'Alias permission tidak boleh kosong',
            ]
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        } else {
            $permission = new Permission();
            $permission->name = $request->name;
            $permission->alias = $request->alias;
            $permission->type = 'actions';
            $permission->save();
            return redirect()->back()->with('success', 'Permission berhasil ditambahkan');
        }
    }

    public function deletePermission(Request $request)
    {
        $permission = Permission::findOrFail(Crypt::decrypt($request->id));
        abort_if(Route::has($permission->name) || $permission->roles()->exists() || $permission->users()->exists(), 403);
        RolePermission::where('permission_id', $permission->id)->delete();
        MenuPermission::where('permission_id', $permission->id)->delete();
        $permission->delete();
        return response()->json();
    }

    private function editableRoles()
    {
        return Role::where('guard_name', 'web')
            ->whereNotIn('name', array_merge(OperationalAccess::PROTECTED_ROLES, ['Umum']))
            ->whereNotIn('id', auth()->user()->roles->modelKeys());
    }

    private function accessOptions()
    {
        $permissions = OperationalAccess::permissions()->filter(fn ($p) =>
            !OperationalAccess::reserved($p->name) && auth()->user()->can($p->name)
        );
        return [$permissions, OperationalAccess::menus($permissions->pluck('name')->all())];
    }

    public function accessRights(Request $request)
    {
        $roles = $this->editableRoles()->orderBy('name')->get();
        $role = $roles->firstWhere('id', $request->query('role_id')) ?? $roles->first();
        [$permissions, $menus] = $this->accessOptions();
        $selected = $role ? $role->permissions->modelKeys() : [];
        $visible = $role ? MenuRole::where('role_id', $role->id)->pluck('menu_id')->all() : [];
        $revision = OperationalAccess::revision($selected, $visible);
        return view('pages.role-management.access-rights.index',
            compact('roles', 'role', 'permissions', 'menus', 'selected', 'visible', 'revision'));
    }

    public function updateAccessRights(Request $request, PermissionRegistrar $registrar)
    {
        $data = $request->validate([
            'role_id' => 'required|integer',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'integer|distinct',
            'menus' => 'sometimes|array',
            'menus.*' => 'integer|distinct',
            'revision' => 'required|string|size:64',
            'complete' => 'required|in:1',
        ]);
        $changes = DB::transaction(function () use ($data) {
            $role = $this->editableRoles()->lockForUpdate()->findOrFail($data['role_id']);
            [$permissions, $menus] = $this->accessOptions();
            $grants = array_map('intval', $data['permissions'] ?? []);
            $show = array_map('intval', $data['menus'] ?? []);
            abort_if(array_diff($grants, $permissions->modelKeys()) || array_diff($show, $menus->keys()->all()), 403);

            $before = $role->permissions->modelKeys();
            $visible = MenuRole::where('role_id', $role->id)->pluck('menu_id')->all();
            if (!hash_equals(OperationalAccess::revision($before, $visible), $data['revision'])) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'revision' => 'Hak akses berubah. Muat ulang halaman sebelum menyimpan.',
                ]);
            }
            $removed = array_diff(array_intersect($before, $permissions->modelKeys()), $grants);
            $added = array_diff($grants, $before);
            $hidden = array_diff(array_intersect($visible, $menus->keys()->all()), $show);
            $shown = array_diff($show, $visible);
            if ($removed) {
                $role->permissions()->detach($removed);
            }
            if ($added) {
                $role->permissions()->attach(array_values($added));
            }
            MenuRole::where('role_id', $role->id)->whereIn('menu_id', $hidden)->delete();
            foreach ($shown as $menu) {
                MenuRole::firstOrCreate(['role_id' => $role->id, 'menu_id' => $menu]);
            }
            return ['actor' => auth()->id(), 'role_id' => $role->id] + compact('added', 'removed', 'hidden', 'shown');
        });
        $registrar->forgetCachedPermissions();
        Log::info('pusdipres.access.updated', $changes);
        return redirect()->route('role-management.access-rights.index', ['role_id' => $data['role_id']])
            ->with('success', 'Hak akses role berhasil disimpan.');
    }
}
