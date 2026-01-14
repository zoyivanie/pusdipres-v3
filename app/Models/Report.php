<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $table = "report";
    

    public function unit()
    {
        return $this->belongsTo(Item::class, 'unit_id', 'id');
    }

    public function attachment()
    {
        return $this->hasMany(ReportAttachment::class, 'report_id', 'id');
    }
}
