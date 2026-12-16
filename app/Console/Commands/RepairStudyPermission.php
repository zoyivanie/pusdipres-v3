<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RepairStudyPermission extends Command
{
    protected $signature = 'pusdipres:izin-studi';

    protected $description = 'Aktifkan izin Setujui/Tolak Permintaan Studi untuk role Superadmin web';

    private const ACTION = 'layanan-publik.permintaan-studi.update-status';

    public function handle(PermissionRegistrar $registrar): int
    {
        $registrar->forgetCachedPermissions();

        $role = Role::where('guard_name', 'web')->where('name', 'Superadmin')->sole();

        if (!$role->permissions()->where('name', 'layanan-publik.permintaan-studi.index')
            ->where('guard_name', 'web')->exists()) {
            $this->error('Superadmin belum memiliki izin membuka Permintaan Studi. Periksa Manajemen Role.');
            return self::FAILURE;
        }

        DB::transaction(function () use ($role) {
            $permission = Permission::findOrCreate(self::ACTION, 'web');
            $role->givePermissionTo($permission);
        });

        $registrar->forgetCachedPermissions();

        if (!$role->fresh()->hasPermissionTo(self::ACTION, 'web')) {
            $this->error('Izin belum terverifikasi. Periksa konfigurasi role dan cache.');
            return self::FAILURE;
        }

        $this->info('Izin Setujui/Tolak Permintaan Studi aktif untuk Superadmin.');
        return self::SUCCESS;
    }
}
