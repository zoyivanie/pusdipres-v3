<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PameranArsipHariIni extends Model
{
    use HasFactory;

    protected $table = 'pameran_arsip_hari_ini';

    public function foto()
    {
        return $this->hasMany(PameranArsipHariIniFoto::class, 'parent_id', 'id');
    }
}
