<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KontenKontribusiMasyarakat extends Model
{
    use HasFactory;

    protected $table = 'konten_kontribusi_masyarakat';

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function user_approve()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function riwayat_status()
    {
        return $this->hasMany(KontenKontribusiMasyarakatStatus::class, 'konten_id');
    }
}
