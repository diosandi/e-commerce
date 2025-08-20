<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class UpdateOrderTotalsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "Updating order totals based on updated item subtotals...\n";
        
        // Ambil semua order yang memiliki items
        $orders = Order::with('items')->get();
        
        $updated = 0;
        
        foreach ($orders as $order) {
            // Hitung ulang total berdasarkan subtotal items
            $itemsTotal = $order->items->sum('subtotal');
            $newTotal = $itemsTotal + $order->shipping_cost;
            
            if ($order->total_harga != $newTotal) {
                $oldTotal = $order->total_harga;
                $order->total_harga = $newTotal;
                $order->save();
                
                echo "Updated Order ID {$order->id}: {$oldTotal} -> {$newTotal} (items: {$itemsTotal}, shipping: {$order->shipping_cost})\n";
                $updated++;
            }
        }
        
        echo "Update completed: {$updated} orders updated\n";
        
        // Log hasil update
        Log::info('Order totals update completed', [
            'updated' => $updated
        ]);
    }
}
