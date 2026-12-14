<?php

namespace App\Console\Commands;

use App\Models\MenuRole;
use App\Support\OperationalAccess;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AuditOperationalAccess extends Command
{
    protected $signature = 'pusdipres:akses {--apply : Tambahkan akses operasional Superadmin}';
    protected $description = 'Audit role web dan izin operasional Pusdipres';

    public function handle(PermissionRegistrar $registrar): int
    {
        $roles = Role::where('guard_name', 'web')->with('permissions')->get();
        $this->table(['Role web', 'Total izin', 'Hak akses', 'Kelola akun', 'Putusan studi'], $roles->map(function ($role) {
            $names = $role->permissions->pluck('name');
            return [
                $role->name, $names->count(),
                $names->contains('role-management.access-rights.update') ? 'Ada' : '-',
                $names->contains('master.list-users.update') ? 'Ada' : '-',
                $names->contains('layanan-publik.permintaan-studi.update-status') ? 'Ada' : '-',
            ];
        })->all());
        $this->line('Tabel menunjukkan izin tersimpan per role, sebelum pembatasan middleware dan izin langsung akun.');
        $developer = $roles->firstWhere('name', 'Developer');
        if ($developer && !$developer->permissions->contains('name', 'dashboard.index')) {
            $this->warn('Role Developer tidak memiliki dashboard.index. Periksa akses teknis sebelum deploy.');
        }
        $role = $roles->whereStrict('name', 'Superadmin')->sole();
        $names = OperationalAccess::routes();
        $registered = Permission::where('guard_name', 'web')->whereIn('name', $names)->get();
        $technical = $registered->where('is_dev', 1)->pluck('name')->all();
        $missing = array_values(array_diff($names, $technical, $role->permissions->pluck('name')->all()));
        $menus = OperationalAccess::menus(array_diff($names, $technical));
        $menuIds = array_values(array_diff($menus->keys()->all(), MenuRole::where('role_id', $role->id)->pluck('menu_id')->all()));
        $this->info('Izin Superadmin yang akan ditambahkan: '.count($missing));
        foreach ($missing as $name) {
            $this->line($name);
        }
        $this->line('Menu tambahan: '.$menus->only($menuIds)->pluck('name')->implode(', '));
        if (!$this->option('apply') || (!$missing && !$menuIds)) {
            $this->info('Tidak ada perubahan.');
            return self::SUCCESS;
        }

        $registrar->forgetCachedPermissions();
        DB::transaction(function () use ($role, $missing, $menuIds) {
            $target = Role::where('guard_name', 'web')->where('name', 'Superadmin')->lockForUpdate()->findOrFail($role->id);
            $grants = [];
            foreach ($missing as $name) {
                $permission = Permission::findOrCreate($name, 'web');
                if ($permission->is_dev || $permission->name !== $name) {
                    throw new \RuntimeException('Periksa izin '.$name);
                }
                $grants[] = $permission;
            }
            if ($grants) {
                $target->givePermissionTo(...$grants);
            }
            foreach ($menuIds as $id) {
                MenuRole::firstOrCreate(['role_id' => $target->id, 'menu_id' => $id]);
            }
        });
        $registrar->forgetCachedPermissions();
        Log::info('pusdipres.access.cli', ['role_id' => $role->id, 'permissions' => $missing, 'menus' => $menuIds]);
        $this->info('Akses operasional Superadmin diperbarui.');
        return self::SUCCESS;
    }
}
