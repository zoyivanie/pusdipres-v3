<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresidenPedia extends Model
{
    use HasFactory;

    protected $table = 'presidenpedia';

    public function submenu()
    {
        return $this->hasMany(PresidenPediaSubMenu::class, 'presidenpedia_id', 'id')
                ->where('is_active', 1);
    }
}
