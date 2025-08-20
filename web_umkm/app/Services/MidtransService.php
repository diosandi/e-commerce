<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class MidtransService
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('midtrans.serverKey');
        Config::$isProduction = config('midtrans.isProduction');
        Config::$isSanitized = config('midtrans.isSanitized');
        Config::$is3ds = config('midtrans.is3ds');
    }

    /**
     * Create Snap Token for payment
     */
    public function createSnapToken(Order $order, $tax = 0)
    {
        try {
            // Validation
            if (!$order || !$order->kode_transaksi) {
                throw new \Exception('Order atau kode transaksi tidak valid');
            }

            if (!$order->items || $order->items->count() == 0) {
                throw new \Exception('Order tidak memiliki item');
            }

            // Calculate total amount
            $subtotal = $order->total_harga - ($order->shipping_cost ?? 0);
            $total = $order->total_harga + $tax;

            // Ensure minimum amount (Midtrans minimum is 1000)
            if ($total < 1000) {
                throw new \Exception('Total pembayaran minimal Rp 1.000');
            }

            // Prepare item details first to validate
            $itemDetails = $this->prepareItemDetails($order, $tax);

            if (empty($itemDetails)) {
                throw new \Exception('Tidak ada item yang valid untuk pembayaran');
            }

            // Prepare transaction details
            $params = [
                'transaction_details' => [
                    'order_id' => $order->kode_transaksi,
                    'gross_amount' => (int) $total,
                ],
                'customer_details' => [
                    'first_name' => $order->nama_customer ?? 'Customer',
                    'email' => $order->user->email ?? 'customer@example.com',
                    'phone' => $order->no_hp ?? '081234567890',
                ],
                'item_details' => $itemDetails,
                'callbacks' => [
                    'finish' => config('app.url') . '/payment/finish',
                    'unfinish' => config('app.url') . '/payment/unfinish',
                    'error' => config('app.url') . '/payment/error',
                ],
                'enabled_payments' => $this->getEnabledPaymentMethods(),
                'credit_card' => [
                    'secure' => true,
                    'save_card' => false,
                ],
            ];

            Log::info('Creating Midtrans Snap Token', [
                'order_id' => $order->kode_transaksi,
                'total_amount' => $total,
                'items_count' => count($itemDetails),
                'callback_urls' => [
                    'finish' => env('APP_URL') . '/payment/finish',
                    'unfinish' => env('APP_URL') . '/payment/unfinish',
                    'error' => env('APP_URL') . '/payment/error',
                ]
            ]);

            // Get Snap Token
            $snapToken = Snap::getSnapToken($params);

            // Create or update payment record
            $payment = Payment::where('order_id', $order->id)->first();
            
            if (!$payment) {
                $payment = Payment::createMidtransPayment($order, $snapToken, $total);
            } else {
                $payment->update([
                    'snap_token' => $snapToken,
                    'gross_amount' => $total,
                    'payment_gateway' => 'midtrans',
                    'midtrans_order_id' => $order->kode_transaksi,
                ]);
            }

            return [
                'success' => true,
                'snap_token' => $snapToken,
                'payment' => $payment
            ];

        } catch (\Exception $e) {
            Log::error('Midtrans Snap Token Error', [
                'order_id' => $order->kode_transaksi ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Handle specific Midtrans errors
            $errorMessage = $e->getMessage();

            if (strpos($errorMessage, 'has already been taken') !== false) {
                return $this->handleDuplicateOrderId($order, $tax);
            }

            if (strpos($errorMessage, 'transaction_details.gross_amount') !== false) {
                return [
                    'success' => false,
                    'error' => 'Total pembayaran tidak valid. Silakan coba lagi.'
                ];
            }

            if (strpos($errorMessage, 'item_details') !== false) {
                return [
                    'success' => false,
                    'error' => 'Data produk tidak valid. Silakan hubungi customer service.'
                ];
            }

            return [
                'success' => false,
                'error' => 'Gagal membuat token pembayaran: ' . $errorMessage
            ];
        }
    }

    /**
     * Handle duplicate order ID by creating new unique ID
     */
    private function handleDuplicateOrderId(Order $order, $tax = 0)
    {
        try {
            // Create shorter unique order ID to avoid database length limit
            $timestamp = substr(time(), -6); // Last 6 digits of timestamp
            $random = substr(md5(rand()), 0, 4); // 4 character random
            $newOrderId = 'TRX-' . $order->id . '-' . $timestamp . '-' . $random;

            // Ensure it's not too long (max 50 characters for most databases)
            if (strlen($newOrderId) > 50) {
                $newOrderId = 'TRX-' . $order->id . '-' . $random;
            }

            Log::info('Creating new order ID for duplicate', [
                'old_order_id' => $order->kode_transaksi,
                'new_order_id' => $newOrderId,
                'length' => strlen($newOrderId)
            ]);

            // Update order with new ID
            $order->update(['kode_transaksi' => $newOrderId]);

            // Retry creating snap token
            return $this->createSnapToken($order, $tax);

        } catch (\Exception $e) {
            Log::error('Midtrans Duplicate Order ID Handling Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Gagal membuat token pembayaran: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Prepare item details for Midtrans
     */
    private function prepareItemDetails(Order $order, $tax = 0)
    {
        $items = [];

        // Validation
        if (!$order->items || $order->items->count() == 0) {
            Log::error('Order has no items', ['order_id' => $order->id]);
            return $items;
        }

        // Add order items
        foreach ($order->items as $item) {
            try {
                // Validation untuk setiap item
                if (!$item->harga || $item->harga <= 0) {
                    Log::warning('Item has invalid price', ['item_id' => $item->id, 'price' => $item->harga]);
                    continue;
                }

                if (!$item->qty || $item->qty <= 0) {
                    Log::warning('Item has invalid quantity', ['item_id' => $item->id, 'qty' => $item->qty]);
                    continue;
                }

                $harga = $item->harga; // Harga asli

                // Ambil discount dari variasi jika ada, atau dari item discount
                $diskon = 0;
                if ($item->variation_id && $item->variation) {
                    $diskon = $item->variation->discount ?? 0;
                } else {
                    $diskon = $item->discount ?? 0;
                }

                $hargaSetelahDiskon = $diskon > 0 ? $harga - ($harga * $diskon / 100) : $harga;

                // Ensure price is at least 1
                $finalPrice = max(1, (int) $hargaSetelahDiskon);

                $productName = 'Product';
                if ($item->product && $item->product->nama_produk) {
                    $productName = $item->product->nama_produk;
                } else {
                    Log::warning('Item has no product name', ['item_id' => $item->id]);
                }

                $items[] = [
                    'id' => 'ITEM-' . $item->id,
                    'price' => $finalPrice,
                    'quantity' => (int) $item->qty,
                    'name' => substr($productName, 0, 50), // Limit name length
                ];

                Log::info('Item processed for Midtrans', [
                    'item_id' => $item->id,
                    'product_name' => $productName,
                    'harga_asli' => $harga,
                    'discount' => $diskon,
                    'harga_setelah_diskon' => $hargaSetelahDiskon,
                    'final_price' => $finalPrice,
                    'quantity' => $item->qty
                ]);

            } catch (\Exception $e) {
                Log::error('Error processing item for Midtrans', [
                    'item_id' => $item->id,
                    'error' => $e->getMessage()
                ]);
                continue;
            }
        }

        // Add shipping cost if exists
        if (isset($order->shipping_cost) && $order->shipping_cost > 0) {
            $shippingName = 'Biaya Pengiriman';
            if ($order->courier && $order->shipping_service) {
                $shippingName = 'Biaya Pengiriman (' . $order->courier . ' - ' . $order->shipping_service . ')';
            }

            $items[] = [
                'id' => 'SHIPPING',
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => substr($shippingName, 0, 50),
            ];
        }

        // Add tax if exists
        if ($tax > 0) {
            $items[] = [
                'id' => 'TAX',
                'price' => (int) $tax,
                'quantity' => 1,
                'name' => 'Pajak',
            ];
        }

        Log::info('Prepared item details for Midtrans', [
            'order_id' => $order->id,
            'items_count' => count($items),
            'total_items' => $order->items->count()
        ]);

        return $items;
    }

    /**
     * Handle Midtrans notification
     */
    public function handleNotification()
    {
        try {
            $notification = new Notification();
            
            Log::info('Midtrans Notification Received', [
                'order_id' => $notification->order_id,
                'transaction_status' => $notification->transaction_status,
                'payment_type' => $notification->payment_type,
                'fraud_status' => $notification->fraud_status ?? null
            ]);

            // Find order by transaction ID
            $order = Order::where('kode_transaksi', $notification->order_id)->first();
            
            if (!$order) {
                Log::error('Order not found for Midtrans notification', ['order_id' => $notification->order_id]);
                return ['success' => false, 'message' => 'Order not found'];
            }

            // Find or create payment record
            $payment = Payment::where('order_id', $order->id)->first();
            
            if (!$payment) {
                $payment = Payment::create([
                    'order_id' => $order->id,
                    'payment_gateway' => 'midtrans',
                    'gross_amount' => $order->total_harga,
                    'payment_status' => 'pending',
                    'midtrans_order_id' => $notification->order_id,
                ]);
            }

            // Update payment from notification
            $payment->updateFromMidtransNotification($notification);

            // Update order status based on payment status
            $this->updateOrderStatus($order, $notification->transaction_status);

            return ['success' => true, 'message' => 'Notification processed successfully'];

        } catch (\Exception $e) {
            Log::error('Midtrans Notification Error: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Update order status based on payment status
     */
    private function updateOrderStatus(Order $order, $transactionStatus)
    {
        switch ($transactionStatus) {
            case 'capture':
            case 'settlement':
                $order->update(['status' => 'completed']);
                // ❌ HAPUS DUPLIKASI: Stock sudah dihandle oleh MidtransController::confirmOrderStock
                // $this->updateProductStock($order); // DIHAPUS untuk mencegah double reduction

                Log::info('Order status updated via webhook', [
                    'order_id' => $order->id,
                    'status' => 'completed',
                    'note' => 'Stock reduction handled by MidtransController::confirmOrderStock'
                ]);
                break;
            case 'pending':
                $order->update(['status' => 'pending']);
                break;
            case 'deny':
            case 'cancel':
            case 'expire':
                $order->update(['status' => 'canceled']);
                // RELEASE STOCK: Return reserved stock to available
                $this->releaseOrderStock($order);
                break;
        }
    }

    // ❌ METHOD DIHAPUS: updateProductStock()
    // Stock reduction sekarang dihandle oleh MidtransController::confirmOrderStock()
    // untuk mencegah duplikasi pengurangan stock

    /**
     * Release reserved stock for canceled/expired orders
     */
    private function releaseOrderStock(Order $order)
    {
        foreach ($order->items as $item) {
            if ($item->variation_id) {
                $variation = \App\Models\ProductVariation::find($item->variation_id);
                if ($variation) {
                    $variation->releaseStock($item->qty);

                    Log::info('Stock released for canceled order via webhook', [
                        'order_id' => $order->id,
                        'variation_id' => $item->variation_id,
                        'qty_released' => $item->qty,
                        'available_stock_after' => $variation->fresh()->available_stock,
                        'reserved_stock_after' => $variation->fresh()->reserved_stock
                    ]);
                }
            }
        }
    }

    /**
     * Check payment status from Midtrans with retry mechanism
     */
    public function checkPaymentStatus($orderId, $retryCount = 0)
    {
        $maxRetries = 3;

        try {
            Log::info('Checking Midtrans payment status', [
                'order_id' => $orderId,
                'retry_count' => $retryCount,
                'max_retries' => $maxRetries
            ]);

            $status = \Midtrans\Transaction::status($orderId);

            // Ensure $status is an object
            if (is_array($status)) {
                $status = (object) $status;
            }
            Log::info('Midtrans status check successful', [
                'order_id' => $orderId,
                'transaction_status' => $status->transaction_status ?? null,
                'payment_type' => $status->payment_type ?? null,
                'gross_amount' => $status->gross_amount ?? null
            ]);

            return [
                'success' => true,
                'data' => $status
            ];
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();

            Log::error('Midtrans Status Check Error', [
                'order_id' => $orderId,
                'retry_count' => $retryCount,
                'error' => $errorMessage,
                'error_code' => $e->getCode()
            ]);

            // Check if it's a temporary server error (500) and we can retry
            if ($retryCount < $maxRetries &&
                (strpos($errorMessage, '500') !== false ||
                 strpos($errorMessage, 'unexpected issues') !== false ||
                 strpos($errorMessage, 'timeout') !== false)) {

                Log::info('Retrying Midtrans status check', [
                    'order_id' => $orderId,
                    'retry_count' => $retryCount + 1
                ]);

                // Wait a bit before retrying (exponential backoff)
                sleep(pow(2, $retryCount));

                return $this->checkPaymentStatus($orderId, $retryCount + 1);
            }

            return [
                'success' => false,
                'error' => $errorMessage,
                'retry_count' => $retryCount
            ];
        }
    }

    /**
     * Get enabled payment methods for Midtrans popup
     * Customize this array to show only specific payment methods
     */
    private function getEnabledPaymentMethods()
    {
        // Berdasarkan gambar yang Anda kirim, metode yang di-checklist:
        return [
            // Credit Card
            'credit_card',

            // Virtual Account / Bank Transfer
            'echannel',         // Mandiri VA (Mandiri e-channel)
            'bca_va',           // BCA VA
            'cimb_va',          // CIMB VA (Other VA)
            'danamon_va',       // Danamon VA

            // Convenience Store
            'cstore',           // Indomaret

            // E-Wallet
            'gopay',            // GOPAY
            'shopeepay',        // ShopeePay

            // QRIS
            'qris',             // Other QRIS
        ];

        // Jika ingin menampilkan semua metode pembayaran, gunakan array kosong:
        // return [];

        // Atau jika ingin menampilkan metode tertentu saja, sesuaikan array di atas
    }
}
