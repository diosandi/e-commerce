<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotifyAdminOfNewOrderCreated
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    /**
     * Handle the event.
     */
    public function handle(OrderCreated $event): void
    {
        // Kode untuk mengirim notifikasi ke admin
        // Misalnya: mengirim email, push notification, dll
    }
}
