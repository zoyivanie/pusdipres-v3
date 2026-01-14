<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KontenKontribusiMasyarakatStatus extends Model
{
    use HasFactory;

    protected $table = 'konten_kontribusi_masyarakat_status';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


}
