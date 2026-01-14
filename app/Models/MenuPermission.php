<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;

class MenuPermission extends Model
{
    use HasFactory;

    protected $table = 'menu_permissions';
    protected $fillable = [
        'menu_id',
        'permission_id',
    ];

    public function menu()
    {
        return $this->belongsTo(AppMenu::class, 'menu_id', 'id');
    }

    public function permission()
    {
        return $this->belongsTo(Permission::class, 'permission_id', 'id');
    }
}
