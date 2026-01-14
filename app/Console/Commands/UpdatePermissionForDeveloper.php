<?php

namespace App\Console\Commands;

use App\Models\AppPermission;
use App\Models\MenuPermission;
use App\Models\RolePermission;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;

class UpdatePermissionForDeveloper extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permission:dev-update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $permission = Permission::all();
        RolePermission::where('role_id', 4)->delete();
        foreach($permission as $item){
            RolePermission::UpdateOrCreate(
                ['permission_id' => $item->id],
                ['role_id' => 4]
            );
        }
        $this->info('Permission berhasil diupdate gays');
    }
}
