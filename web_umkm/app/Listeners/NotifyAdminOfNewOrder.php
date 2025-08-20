<?php

namespace App\Listeners;

use App\Events\NewOrderEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotifyAdminOfNewOrder
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    /**
     * Handle the event.
     */
    public function handle(NewOrderEvent $event): void
    {
        // Kode untuk mengirim notifikasi ke admin
        // Misalnya: mengirim email, push notification, dll
    }
}
