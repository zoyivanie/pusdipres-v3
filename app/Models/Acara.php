<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Acara extends Model
{
    use HasFactory;

    protected $table = 'publikasi_acara';

    public function tags()
    {
        return $this->hasMany(PublikasiTag::class, 'publikasi_id', 'id')->where('jenis_publikasi', 'event');
    }
}
