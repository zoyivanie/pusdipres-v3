<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    public $data = [];
    public $message = '';
    public function __construct($data, $message)
    {
        $this->data = $data;
        $this->message = $message;
    }


    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        sendNotifWa($this->data['nomor'], $this->message);
        $email = $this->data['user']->email;
        $user = $this->data['user'];
        
        Mail::send('email.notif', $this->data, function ($message) use ($email, $user) {
            $message->to($email, $user->name)->subject('Notifikasi Reservasi Baru');
        });
    }
}
