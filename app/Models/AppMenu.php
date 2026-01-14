<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppMenu extends Model
{
    use HasFactory;

    protected $table = 'app_menu';

    public function menuRole()
    {
        return $this->hasMany(MenuRole::class, 'menu_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo(AppMenu::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(AppMenu::class, 'parent_id');
    }

    //children with check has menurole
    public function childrenWithMenuRole()
    {
        return $this->hasMany(AppMenu::class, 'parent_id')->whereHas('menuRole', function ($query) {
            $query->where('role_id', auth()->user()->roles[0]->id);
        });
    }

    public function menuPermission()
    {
        return $this->hasMany(MenuPermission::class, 'menu_id', 'id')->whereHas('permission', function ($query) {
            $query->orderBy('type', 'asc');
        });
    }
}
