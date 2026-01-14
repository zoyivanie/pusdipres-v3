<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppPermission extends Model
{
    use HasFactory;

    protected $table = 'permissions';

    public function menuPermission()
    {
        return $this->hasMany(MenuPermission::class, 'permission_id', 'id');
    }
}
