<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrderItem;
use App\Models\ProductVariation;
use Illuminate\Support\Facades\Log;

class UpdateOrderItemsDiscountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "Updating order items discount...\n";
        
        // Ambil semua order items yang discount-nya 0 dan memiliki variation_id
        $orderItems = OrderItem::where('discount', 0)
                              ->whereNotNull('variation_id')
                              ->with(['variation'])
                              ->get();
        
        $updated = 0;
        $skipped = 0;
        
        foreach ($orderItems as $item) {
            if ($item->variation && $item->variation->discount > 0) {
                // Update discount berdasarkan variasi
                $discount = $item->variation->discount;
                $hargaAsli = $item->harga;
                $hargaSetelahDiskon = $hargaAsli - ($hargaAsli * $discount / 100);
                $subtotalBaru = $hargaSetelahDiskon * $item->qty;
                
                $item->discount = $discount;
                $item->subtotal = $subtotalBaru;
                $item->save();
                
                echo "Updated Order Item ID {$item->id}: discount {$discount}%, subtotal {$subtotalBaru}\n";
                $updated++;
            } else {
                $skipped++;
            }
        }
        
        echo "Update completed: {$updated} items updated, {$skipped} items skipped\n";
        
        // Log hasil update
        Log::info('Order items discount update completed', [
            'updated' => $updated,
            'skipped' => $skipped
        ]);
    }
}
