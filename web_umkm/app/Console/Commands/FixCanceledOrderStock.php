<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariation;
use Illuminate\Support\Facades\Log;

class FixCanceledOrderStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:fix-canceled {--dry-run : Show what would be fixed without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix stock issues for canceled orders that still have reserved stock';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        
        $this->info('🔍 Checking for stock issues from canceled orders...');
        
        if ($isDryRun) {
            $this->warn('🧪 DRY RUN MODE - No changes will be made');
        }
        
        $fixedCount = 0;
        $totalExcessStock = 0;
        
        // Get all variations with reserved stock
        $variationsWithReserved = ProductVariation::where('reserved_stock', '>', 0)->get();
        
        $this->info("Found {$variationsWithReserved->count()} variations with reserved stock");
        
        foreach ($variationsWithReserved as $variation) {
            // Calculate actual pending orders
            $actualPendingQty = OrderItem::where('variation_id', $variation->id)
                ->whereHas('order', function($query) {
                    $query->where('status', 'pending');
                })
                ->sum('qty');
            
            $excessReserved = $variation->reserved_stock - $actualPendingQty;
            
            if ($excessReserved > 0) {
                $product = $variation->product;
                
                $this->warn("❌ Issue found:");
                $this->line("   Product: {$product->nama_produk}");
                $this->line("   Variation: {$variation->warna}");
                $this->line("   Current Reserved: {$variation->reserved_stock}");
                $this->line("   Actual Pending: {$actualPendingQty}");
                $this->line("   Excess Reserved: {$excessReserved}");
                
                // Find canceled orders for this variation
                $canceledOrders = OrderItem::where('variation_id', $variation->id)
                    ->whereHas('order', function($query) {
                        $query->where('status', 'canceled');
                    })
                    ->with('order')
                    ->get();
                
                if ($canceledOrders->count() > 0) {
                    $this->line("   Canceled orders:");
                    foreach ($canceledOrders as $item) {
                        $this->line("     - {$item->order->kode_transaksi}: {$item->qty} units");
                    }
                }
                
                if (!$isDryRun) {
                    // Fix the issue
                    $variation->decrement('reserved_stock', $excessReserved);
                    
                    Log::info('Fixed excess reserved stock', [
                        'variation_id' => $variation->id,
                        'product_name' => $product->nama_produk,
                        'variation_color' => $variation->warna,
                        'excess_released' => $excessReserved,
                        'new_reserved_stock' => $variation->fresh()->reserved_stock,
                        'new_available_stock' => $variation->fresh()->available_stock
                    ]);
                    
                    $this->info("   ✅ Fixed! Released {$excessReserved} excess reserved stock");
                    $this->line("   New Available Stock: " . $variation->fresh()->available_stock);
                } else {
                    $this->info("   🔧 Would release {$excessReserved} excess reserved stock");
                }
                
                $fixedCount++;
                $totalExcessStock += $excessReserved;
                $this->line("");
            }
        }
        
        if ($fixedCount > 0) {
            if (!$isDryRun) {
                $this->info("✅ Fixed {$fixedCount} stock issues, released {$totalExcessStock} total excess stock");
            } else {
                $this->info("🔧 Found {$fixedCount} stock issues that would release {$totalExcessStock} total excess stock");
                $this->line("Run without --dry-run to apply fixes");
            }
        } else {
            $this->info("✅ No stock issues found - all reserved stock is properly allocated");
        }
        
        return 0;
    }
}
