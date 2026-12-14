<?php

namespace App\Support;

use App\Models\AppMenu;
use Spatie\Permission\Models\Permission;

final class OperationalAccess
{
    public const PROTECTED_ROLES = ['Superadmin', 'Developer'];

    // Only named routes behind both auth and permission are candidates.
    public static function routes(): array
    {
        $names = [];
        foreach (app('router')->getRoutes() as $route) {
            $name = $route->getName();
            if ($name && !array_diff(['auth', 'permission'], $route->middleware())
                && self::operational($name)) {
                $names[] = $name;
            }
        }
        return array_values(array_unique($names));
    }

    public static function operational(string $name): bool
    {
        return (bool) preg_match('/^(dashboard|notification|profile|master|cms-management|menu-fe|arsip-kepresidenan|publikasi|pameran-arsip|presidenpedia|layanan-publik|kontribusi-masyarakat|role-management\.(list-role|access-rights))\./', $name);
    }

    public static function reserved(string $name): bool
    {
        return str_starts_with($name, 'role-management.') || str_starts_with($name, 'master.list-users.');
    }

    public static function permits($user, string $name): bool
    {
        if (self::reserved($name)) {
            $required = self::operational($name) ? 'Superadmin' : 'Developer';
            if (!$user->hasRole($required, 'web')) {
                return false;
            }
        }

        // Old installations may still have all permissions assigned to Developer.
        if ($user->hasRole('Developer', 'web') && !$user->hasRole('Superadmin', 'web')
            && !preg_match('/^(dashboard|profile|notification|role-management\.(list-menu|list-permissions))\./', $name)) {
            return false;
        }
        return $user->can($name);
    }

    public static function revision(array $permissions, array $menus): string
    {
        sort($permissions);
        sort($menus);
        return hash('sha256', json_encode([$permissions, $menus]));
    }

    public static function permissions()
    {
        return Permission::where('guard_name', 'web')
            ->where(fn ($q) => $q->whereNull('is_dev')->orWhere('is_dev', 0))
            ->whereIn('name', self::routes())->orderBy('name')->get();
    }

    public static function menus(array $names)
    {
        $menus = AppMenu::where('is_active', 1)->orderBy('sort')->get()->toBase()->keyBy('id');
        $ids = [];
        foreach ($menus as $menu) {
            if (!in_array($menu->route_name, $names, true)) {
                continue;
            }
            while ($menu && !isset($ids[$menu->id])) {
                $ids[$menu->id] = true;
                $menu = $menus->get($menu->parent_id);
            }
        }
        return $menus->only(array_keys($ids));
    }
}
