<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpeedAvg extends Model
{
    use HasFactory;
    protected $table = 'speed_avg';

    public function user()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
