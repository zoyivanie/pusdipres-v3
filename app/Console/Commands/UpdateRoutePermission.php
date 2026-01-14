<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;

class UpdateRoutePermission extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permission:route-update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Untuk mengupdate permission berdasarkan route yang ada';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $routes = Route::getRoutes()->getRoutes();
        // dd($route->getAction()['middleware']['0']);
        foreach ($routes as $route) {
            if ($route->getName() != '' && in_array("auth", $route->getAction()['middleware'])) {
                $permission = Permission::where('name', $route->getName())->first();
                if (is_null($permission)) {
                    Permission::UpdateOrCreate(
                        ['name' => $route->getName()]
                    );
                }
            }
        }

        $this->info('Permission berhasil diupdate');
    }
}
