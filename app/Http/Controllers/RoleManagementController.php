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
use App\Models\Role as RoleModel;
use App\Models\RolePermission;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class RoleManagementController extends Controller
{
    public function index()
    {
        if (auth()->user()->hasRole('Developer')) {
            $arrayRole = ['Developer'];
        } else {
            $arrayRole = ['Superadmin', 'Developer'];
        }
        $roles = Role::whereNotIn('name', $arrayRole)->get();
        $data['roles'] = $roles;
        // dd($data);
        return view('pages.role-management.role-index', $data);
    }

    public function storeRole(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:roles,name',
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

        return redirect()->back()->with('success', 'Role berhasil ditambahkan');
    }

    public function editRole(Request $request)
    {
        $role = Role::find(Crypt::decrypt($request->id));
        $data['html'] = view('pages.role-management.partial._modal_edit_role', compact('role'))->render();
        return response()->json($data);
    }

    public function updateRole(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:roles,name,' . $id,
        ], [
            'name.required' => 'Nama Role tidak boleh kosong',
            'name.unique' => 'Role sudah ada',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $role = Role::findOrFail($id);
        $role->name = $request->name;
        $role->save();

        return redirect()->back()->with('success', 'Role berhasil diubah');
    }

    public function destroyRole($id)
    {
        $role = Role::findOrFail(Crypt::decrypt($id));

        MenuRole::where('role_id', $role->id)->delete();
        RolePermission::where('role_id', $role->id)->delete();

        $role->delete();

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

    public function assignPermission(Request $request, $roleId)
    {
        if (is_array($request->permission)) {
            $role = Role::find($roleId);
            $role->syncPermissions($request->permission);
        } else {
            $role = Role::find($roleId);
            $role->syncPermissions([$request->permission]);
        }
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

            if (auth()->user()->hasRole('Developer')) {
                $role = Role::where('name', 'Developer')->get();

                if ($request->jenis_menu == 'menu-sub' || $request->jenis_menu == 'single-menu') {
                    Permission::updateOrCreate(
                        ['name' => $menu->route_name]
                    );

                    if ($request->jenis_menu == 'menu-sub') {
                        $user = auth()->user();
                        $user->givePermissionTo($request->route_name);
                    }
                }

                foreach ($role as $key => $value) {
                    $menuRole = new MenuRole();
                    $menuRole->role_id = $value->id;
                    $menuRole->menu_id = $menu->id;
                    $menuRole->save();
                }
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

            if (auth()->user()->hasRole('Developer')) {
                // Permission::where('name', $menu->route_name)->delete();
                // MenuPermission::where('menu_id', $id)->delete();
                // MenuRole::where('menu_id', $id)->delete();
                $role = Role::where('name', 'Developer')->get();

                if ($request->jenis_menu == 'menu-sub' || $request->jenis_menu == 'single-menu') {
                    Permission::updateOrCreate(
                        ['name' => $menu->route_name]
                    );

                    if ($request->jenis_menu == 'menu-sub') {
                        $user = auth()->user();
                        $user->givePermissionTo($request->route_name);
                    }
                }

                foreach ($role as $key => $value) {
                    $menuRole = new MenuRole();
                    $menuRole->role_id = $value->id;
                    $menuRole->menu_id = $menu->id;
                    $menuRole->save();
                }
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
        RolePermission::where('permission_id', $permission->id)->delete();
        MenuPermission::where('permission_id', $permission->id)->delete();
        $permission->delete();
        return response()->json();
    }

    public function accessRights()
    {
        if (auth()->user()->hasRole('Developer')) {
            $arrayRole = ['Developer'];
        } else {
            $arrayRole = ['Superadmin', 'Developer'];
        }

        $data['roles'] = RoleModel::whereNotIn('name', $arrayRole)->with(['menus'])->get();
        $data['menus'] = AppMenu::whereNull('parent_id')->orderBy('sort', 'asc')->get();

        $menuPermission = MenuPermission::pluck('permission_id')->toArray();
        $data['other_permissions'] = Permission::whereNotIn('id', $menuPermission)->get();
        return view('pages.role-management.access-rights.index', $data);
    }

    public function updateAccessRights(Request $request)
    {
        // dd($request->all());

        if (empty($request->menuRole)) {
            if (auth()->user()->hasRole('Superadmin')) {
                MenuRole::where('role_id', '!=', 1)->where('role_id', $request->role_id)->delete();
            } else {
                MenuRole::where('role_id', $request->role_id)->delete();
            }
        }
        if (empty($request->rolePermission)) {
            if (auth()->user()->hasRole('Superadmin')) {
                RolePermission::where('role_id', '!=', 1)->where('role_id', $request->role_id)->delete();
            } else {
                RolePermission::where('role_id', $request->role_id)->delete();
            }
        }

        if (isset($request->menuRole)) {
            foreach ($request->menuRole as $key => $value) {
                foreach ($value as $menuId) {
                    MenuRole::updateOrCreate(
                        ['role_id' => $key, 'menu_id' => $menuId],
                    );
                }
                if (auth()->user()->hasRole('Superadmin')) {
                    MenuRole::whereNotIn('menu_id', $value)->where('role_id', '!=', 1)->where('role_id', $key)->delete();
                } else {
                    MenuRole::whereNotIn('menu_id', $value)->where('role_id', $key)->delete();
                }
            }
        }

        if (isset($request->rolePermission)) {
            $arrRole = [];
            foreach ($request->rolePermission as $roleId => $value) {
                $arrPermission = [];
                $arrRole[] = $roleId;
                foreach ($value as $permissionId => $v) {
                    $permission = Permission::find($permissionId);
                    $arrPermission[] = $permission->name;
                }
                $role = Role::find($roleId);
                $role->syncPermissions($arrPermission);
                if (auth()->user()->hasRole('Superadmin')) {
                    RolePermission::whereNotIn('role_id', $arrRole)->where('role_id', '!=', 1)->delete();
                } else {
                    RolePermission::whereNotIn('role_id', $arrRole)->delete();
                }
            }
        }

        // die();
        return redirect()->back()->with('success', 'Akses berhasil diupdate');
    }
}
