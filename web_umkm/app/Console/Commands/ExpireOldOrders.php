<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class ExpireOldOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:expire-old {--hours=24 : Hours after which pending orders should be expired}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire old pending orders that have not been paid';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $hours = $this->option('hours');

        $this->info("Checking for pending orders older than {$hours} hours...");

        // Find orders that are pending for more than specified hours
        $expiredOrders = Order::where('status', 'pending')
                             ->where('created_at', '<', now()->subHours($hours))
                             ->get();

        if ($expiredOrders->isEmpty()) {
            $this->info('No orders to expire.');
            return 0;
        }

        $expiredCount = 0;
        $bar = $this->output->createProgressBar($expiredOrders->count());
        $bar->start();

        foreach ($expiredOrders as $order) {
            try {
                // Update order status to expired
                $order->update(['status' => 'expired']);

                // Update payment status if exists
                if ($order->payment) {
                    $order->payment->update([
                        'payment_status' => 'expired',
                        'status_message' => "Order expired after {$hours} hours"
                    ]);
                }

                // Try to cancel Midtrans transaction if exists
                if ($order->payment && $order->payment->payment_transaction_id) {
                    try {
                        \Midtrans\Transaction::cancel($order->kode_transaksi);
                        Log::info('Midtrans transaction canceled for expired order', [
                            'order_id' => $order->id,
                            'transaction_id' => $order->payment->payment_transaction_id
                        ]);
                    } catch (\Exception $e) {
                        Log::warning('Failed to cancel Midtrans transaction for expired order', [
                            'order_id' => $order->id,
                            'error' => $e->getMessage()
                        ]);
                    }
                }

                Log::info('Order expired automatically', [
                    'order_id' => $order->id,
                    'kode_transaksi' => $order->kode_transaksi,
                    'created_at' => $order->created_at,
                    'hours_old' => $order->created_at->diffInHours(now())
                ]);

                $expiredCount++;
                $bar->advance();

            } catch (\Exception $e) {
                Log::error('Error expiring order', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage()
                ]);
                $this->error("Failed to expire order {$order->id}: {$e->getMessage()}");
            }
        }

        $bar->finish();
        $this->newLine();
        $this->info("Successfully expired {$expiredCount} orders.");

        return 0;
    }
}
