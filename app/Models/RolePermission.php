<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    use HasFactory;

    protected $table = 'role_has_permissions';
    protected $fillable = ['role_id','permission_id'];
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    public function role()
    {
        return $this->belongsTo(Role::class, 'id', 'role_id');
    }
}
