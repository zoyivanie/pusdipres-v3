<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresidenPediaSubMenuSub extends Model
{
    use HasFactory;

    protected $table = 'presidenpedia_sub_menu_sub';

    public function presiden()
    {
        return $this->belongsTo(PresidenPedia::class, 'presidenpedia_id', 'id');
    }

    public function timeline()
    {
        return $this->hasMany(PresidenpediaTimeline::class, 'menu_id', 'id')->where('jenis_submenu', 'submenu_sub')->orderBy('tanggal', 'asc');
    }

    public function presidenpedia()
    {
        return $this->belongsTo(PresidenPedia::class, 'presidenpedia_id');
    }

}
