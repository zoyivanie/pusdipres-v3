<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KhazanahArsip extends Model
{
    use HasFactory;

    protected $table = 'khazanah_arsip';

    public function foto()
    {
        return $this->hasMany(KhazanahArsipFoto::class, 'khazanah_id', 'id');
    }

    public function dok()
    {
        return $this->hasMany(KhazanahArsipDokumen::class, 'khazanah_id', 'id');
    }    
}
