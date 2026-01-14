<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasi';

    public function sumur()
    {
        return $this->belongsTo(Sumur::class, 'sumur_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rig()
    {
        return $this->belongsTo(Rig::class, 'rig_id');
    }

    public function rute()
    {
        return $this->hasOne(RuteReservasi::class, 'reservasi_id');
    }

    public function jarak()
    {
        return $this->hasOne(JarakReservasi::class, 'reservasi_id');
    }
}
