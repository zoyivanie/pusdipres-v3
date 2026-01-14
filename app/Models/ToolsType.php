<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ToolsType extends Model
{
    use HasFactory;

    protected $table = 'tools_type';
    public $timestamps = false;


    public function rig_tools($rig_id)
    {
        return $this->hasMany(RigTools::class, 'tools_id', 'id')->where('rig_id', $rig_id)->get();
    }
}
