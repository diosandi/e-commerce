<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Order;
use App\Models\ProductVariation;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ReleaseExpiredOrderStock implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Find orders that are pending for more than 24 hours
        $expiredOrders = Order::where('status', 'pending')
            ->where('created_at', '<', Carbon::now()->subHours(24))
            ->with('items')
            ->get();

        $releasedCount = 0;
        $totalOrders = $expiredOrders->count();

        foreach ($expiredOrders as $order) {
            try {
                // Release reserved stock for each item
                foreach ($order->items as $item) {
                    if ($item->variation_id) {
                        $variation = ProductVariation::find($item->variation_id);
                        if ($variation) {
                            $variation->releaseStock($item->qty);

                            Log::info('Auto-released expired order stock', [
                                'order_id' => $order->id,
                                'variation_id' => $item->variation_id,
                                'qty_released' => $item->qty,
                                'order_age_hours' => $order->created_at->diffInHours(Carbon::now())
                            ]);
                        }
                    }
                }

                // Update order status to expired
                $order->update(['status' => 'expired']);

                // Update payment status if exists
                if ($order->payment) {
                    $order->payment->update([
                        'payment_status' => 'expired',
                        'status_message' => 'Order expired after 24 hours'
                    ]);
                }

                $releasedCount++;

            } catch (\Exception $e) {
                Log::error('Failed to release expired order stock', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        if ($totalOrders > 0) {
            Log::info('Expired order stock release completed', [
                'total_orders_processed' => $totalOrders,
                'successfully_released' => $releasedCount,
                'failed_releases' => $totalOrders - $releasedCount
            ]);
        }
    }
}
