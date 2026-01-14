<?php

namespace App\Console\Commands;

use App\Models\Land;
use App\Models\LandTreatmentSchedule;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\User;
use DateTime;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class NotifCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notif:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        //cek notifikasi
        $listPanen = Land::where('harvest_date', '<=', date('Y-m-d'))->where('is_archive', NULL)->get();
        if (count($listPanen) > 0) {
            foreach ($listPanen as $row) {
                //cek apakah notifikasi data ini sudah dikirim

                $isSended = Notification::where(['ref_id' => $row->id, 'type' => 'HARVEST'])->first();
                if (!$isSended) {
                    $message = 'Sudah waktunya panen di ';
                    $message .= $row->block->name . ', ' . $row->area->name . ', ' . $row->region->name . '.';
                    $message .= " dalam waktu 30 hari,data akan terarsip secara otomatis";
                    $data = [
                        'ref_id'   => $row->id,
                        'message'   => $message,
                        'type'      => 'HARVEST'
                    ];
                    $notification_id = Notification::create($data);
                    $this->saveToUser($notification_id->id);
                }
            }
        }

        $listObat = LandTreatmentSchedule::query();
        $listObat->whereHas('land', function ($q) {
            $q->where('is_archive', NULL);
        });

        $resultObat = $listObat->get();
        if (count($resultObat) > 0) {
            foreach ($resultObat as $obat) {
                //apakah ada jadwal obat 2 hari lagi di hari ini
                $jadwalObat = DateTime::createFromFormat('Y-m-d', $obat->date)->modify('-2 day');
                if (date('Y-m-d') == $jadwalObat->format('Y-m-d')) {
                    //cek apakah notifikasi data ini sudah dikirim
                    $isSended = Notification::where(['ref_id' => $obat->id, 'type' => 'TREATMENT'])->first();
                    if (!$isSended) {
                        $message = 'Waktunya pengobatan ke- ' . $obat->drug_order . ' di :';
                        $message .= $obat->land->block->name . ', ' . $obat->land->area->name . ', ' . $obat->land->region->name;
                        $data = [
                            'ref_id'   => $obat->id,
                            'message'   => $message,
                            'type'      => 'TREATMENT'
                        ];
                        $notification_id = Notification::create($data);
                        $this->saveToUser($notification_id->id);
                    }
                }
            }
        }



        $afterPanen = date('Y-m-d', strtotime('+30 day'));
        $listArsip = Land::where('harvest_date', '<=', $afterPanen)->where('is_archive', NULL)->get();


        if (count($listArsip) > 0) {
            foreach ($listArsip as $row) {
                if ($row->harvest_date == $afterPanen) {
                    $land = $row;
                    $land->is_archive = '1';
                    $land->archive_date = date('Y-m-d');
                    $land->save();

                    //cek apakah notifikasi data ini sudah dikirim
                    $isSended = Notification::where(['ref_id' => $row->id, 'type' => 'ARCHIVE'])->first();
                    if (!$isSended) {
                        $message = 'Arsip data lahan  :';
                        $message .= $row->block->name . ', ' . $row->area->name . ', ' . $row->region->name . '.';
                        $data = [
                            'ref_id'   => $row->id,
                            'message'   => $message,
                            'type'      => 'ARCHIVE'
                        ];
                        $notification_id = Notification::create($data);
                        $this->saveToUser($notification_id->id);
                    }
                }
            }
        }

        // info
        $this->info('Notifikasi berhasil dikirim');
    }

    public function saveToUser($notification_id)
    {
        $penerimaNotif = DB::table('permissions')
            ->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id', 'right')
            ->where('permissions.name', 'Penerima Notif')->get();
        $dataRole = [4];
        foreach ($penerimaNotif as $row) {
            $dataRole[] = $row->role_id;
        }

        $listUser = User::whereHas('modelRole', function ($q)  use ($dataRole) {
            $q->whereHas('role', function ($qq) use ($dataRole) {
                $qq->where('id', $dataRole);
            });
        })->get();

        $data = [];
        foreach ($listUser as $row) {
            $data[] = [
                'notification_id' => $notification_id,
                'user_id' => $row->id,
                'is_read' => '0',
            ];
        }

        NotificationUser::insert($data);
    }
}
