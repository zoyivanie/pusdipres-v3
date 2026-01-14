<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublikasiJasaPresiden extends Model
{
    use HasFactory;

    protected $table = 'publikasi_jasa_presiden';

    public function fotos()
    {
        return $this->hasMany(PublikasiJasaPresidenFoto::class, 'publikasi_jasa_presiden_id', 'id');
    }
}
