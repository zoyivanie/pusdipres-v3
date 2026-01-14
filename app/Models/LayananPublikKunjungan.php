<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LayananPublikKunjungan extends Model
{
    use HasFactory;

    protected $table = 'layanan_publik_kunjungan';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tempat()
    {
        return $this->belongsTo(LayananPublikTempatKunjungan::class, 'tempat_id');
    }

    public function user_verifikasi()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
