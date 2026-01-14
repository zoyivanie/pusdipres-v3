<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rig extends Model
{
    use HasFactory;

    protected $table = 'rig';

    public function field()
    {
        return $this->belongsTo(Field::class, 'field_id');
    }

    public function pos_history()
    {
        return $this->hasMany(RigPosition::class, 'rig_id')->orderBy('created_at', 'desc');
    }

    public function latest_pos()
    {
        return $this->hasOne(RigPosition::class, 'rig_id')->latest()->limit(1);
    }

    public function specs()
    {
        return $this->hasMany(RigSpecification::class, 'rig_id');
    }

    public function tools()
    {
        return $this->hasMany(RigTools::class, 'rig_id');
    }

    public function getPhoto()
    {
        return url('rig/' . $this->photo);
    }

    public function pengawasanComan()
    {
        return $this->hasMany(RigComan::class, 'rig_id');
    }
}
