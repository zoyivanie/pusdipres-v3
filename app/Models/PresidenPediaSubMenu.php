<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresidenPediaSubMenu extends Model
{
    use HasFactory;

    protected $table = 'presidenpedia_sub_menu';

    public function submenu()
    {
        return $this->hasMany(PresidenPediaSubMenuSub::class, 'submenu_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo(PresidenPedia::class, 'presidenpedia_id', 'id');
    }

    public function timeline()
    {
        return $this->hasMany(PresidenpediaTimeline::class, 'menu_id', 'id')->where('jenis_submenu', 'submenu')->orderBy('tanggal', 'asc');
    }

    public function tags()
    {
        return $this->hasMany(PublikasiTag::class, 'publikasi_id', 'id')->where('jenis_publikasi', 'presidenpedia_submenu');
    }

    public function presidenpedia()
    {
        return $this->belongsTo(PresidenPedia::class, 'presidenpedia_id');
    }
}
