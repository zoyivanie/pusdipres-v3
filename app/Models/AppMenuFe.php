<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppMenuFe extends Model
{
    use HasFactory;

    protected $table = 'app_menu_fe';

    public function submenu()
    {
        return $this->hasMany(AppMenuFe::class, 'parent_id', 'id')->orderBy('sort', 'asc');
    }
}
