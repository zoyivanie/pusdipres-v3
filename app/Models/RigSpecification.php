<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RigSpecification extends Model
{
    use HasFactory;

    protected $table = 'rig_specifications';
    protected $fillable = ['rig_id', 'specification'];

    const SPECIFICATIONS = ['WI', 'WS', 'WO'];
}
