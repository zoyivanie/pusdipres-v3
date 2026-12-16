<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LayananPublikKunjungan extends Model
{
    use HasFactory;

    protected $table = 'layanan_publik_kunjungan';

    public function referensi(): string
    {
        return 'KJG-'.str_pad((string) $this->getKey(), 4, '0', STR_PAD_LEFT);
    }

    public function waktuKeputusan(): string
    {
        if (!$this->diputuskan_pada) {
            return $this->status === 'pending' ? '' : 'Urutan lama (perkiraan)';
        }
        return \Carbon\Carbon::parse($this->diputuskan_pada, 'Asia/Jakarta')->format('d/m/Y H:i').' WIB';
    }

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
