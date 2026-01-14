<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sumur extends Model
{
    use HasFactory;

    protected $table = 'sumur';
    protected $fillable = ['well_name', 'struktur_id', 'field_id', 'x', 'y', 'latitude', 'longitude', 'is_active'];

    public function field()
    {
        return $this->belongsTo(Field::class, 'field_id', 'id');
    }

    public function struktur()
    {
        return $this->belongsTo(Struktur::class, 'struktur_id', 'id');
    }
    

    // get image path for sumur
    public function getImagePathAttribute()
    {
        return getIconMarker('well');
    }
}
