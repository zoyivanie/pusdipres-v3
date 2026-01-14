<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermintaanStudi extends Model
{
    use HasFactory;

    protected $table = 'permintaan_studi';
    protected $fillable = [
        'user_id',
        'keperluan_studi',
        'status',
        'catatan_penolakan',
        'approved_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
