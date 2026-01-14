<?php

namespace App\Http\Controllers;

use App\Models\NotificationUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class NotifController extends Controller
{
    public function readNotif($notif)
    {
        $notif = NotificationUser::find(Crypt::decrypt($notif));
        $notif->is_read = '1';
        $notif->save();
        $id = Crypt::encrypt($notif->notification->ref_id);
        if ($notif->notification->type == 'TREATMENT') {
            $id = Crypt::encrypt($notif->notification->treatment->land_id);
        }
        return redirect()->route('agrobisnis.detail', $id);
    }

    public function readAllNotif()
    {
        $user = auth()->user()->id;
        $listNotif = NotificationUser::where(['user_id' => $user, 'is_read' => '0'])->get();
        foreach ($listNotif as $notif) {
            $notif->is_read = '1';
            $notif->save();
        }
        return redirect()->back();
    }
}
