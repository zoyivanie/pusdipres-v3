<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kurs extends Model
{
    use HasFactory;

    protected $table = 'kurs';

    public function user()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
