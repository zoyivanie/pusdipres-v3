<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    protected $table = 'notifications';
    protected $fillable = [
        'ref_id', 'message', 'type'
    ];


    public function notificationUser()
    {
        return $this->hasMany(NotificationUser::class, 'notification_id', 'id');
    }


    public function treatment()
    {
        return $this->hasOne(LandTreatmentSchedule::class, 'id', 'ref_id');
    }
}
