<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NaskahSumber extends Model
{
    use HasFactory;

    protected $table = 'naskah_sumber_arsip';

    public function foto()
    {
        return $this->hasMany(ArsipDigitalFoto::class, 'naskah_id', 'id');
    }

    public function dok()
    {
        return $this->hasMany(ArsipDigitalDokumen::class, 'naskah_id', 'id');
    }
}
