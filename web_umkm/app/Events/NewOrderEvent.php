<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class NewOrderEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;

    /**
     * Create a new event instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
        Log::info('NewOrderEvent created', ['order_id' => $order->id]);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        Log::info('Broadcasting to admin-orders channel');
        return [
            new Channel('admin-orders'),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        // Mengambil jumlah pending payments
        $pendingCount = \App\Models\Payment::where('payment_status', 'uploaded')
            ->whereHas('order', function ($query) {
                $query->whereNotIn('status', ['completed', 'diproses', 'dikirim', 'siap_diambil', 'sudah_tiba', 'sudah_diambil']);
            })
            ->count();

        $data = [
            'order' => $this->order->load(['user', 'items.product']),
            'pending_count' => $pendingCount,
        ];
        
        Log::info('Broadcasting data', [
            'data' => $data,
            'order_id' => $this->order->id,
            'timestamp' => now()
        ]);
        
        return $data;
    }
}
