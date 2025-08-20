<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MidtransService;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Show payment page with Midtrans Snap
     */
    public function showPayment($orderId)
    {
        $user = Auth::user();
        $order = Order::with(['items.product', 'items.variation', 'payment'])
                     ->where('id', $orderId)
                     ->where('user_id', $user->id)
                     ->first();

        if (!$order) {
            return redirect()->route('transaksi.index')
                           ->with('error', 'Pesanan tidak ditemukan.');
        }

        // Check if order is already paid and verified
        if ($order->payment && $order->payment->isVerified()) {
            return redirect()->route('transaksi.index')
                           ->with('info', 'Pesanan sudah dibayar dan diverifikasi.');
        }

        // Check if order is completed but payment is still pending (allow retry)
        if ($order->status === 'completed' && $order->payment && $order->payment->payment_status === 'pending') {
            // Allow retry payment
        }

        // Debug order data
        Log::info('Processing Midtrans payment for order', [
            'order_id' => $order->id,
            'kode_transaksi' => $order->kode_transaksi,
            'total_harga' => $order->total_harga,
            'items_count' => $order->items->count(),
            'user_id' => $order->user_id
        ]);

        $tax = 1000; // Tax amount
        $result = $this->midtransService->createSnapToken($order, $tax);

        if (!$result['success']) {
            Log::error('Failed to create Midtrans snap token', [
                'order_id' => $order->id,
                'error' => $result['error']
            ]);

            return redirect()->route('transaksi.index')
                           ->with('error', 'Gagal membuat token pembayaran: ' . $result['error']);
        }

        // Store order ID in session for callback fallback
        session(['last_order_id' => $order->kode_transaksi]);

        return view('pelanggan.page.payment-midtrans', [
            'title' => 'Lanjutkan Pembayaran',
            'order' => $order,
            'payment' => $result['payment'],
            'snapToken' => $result['snap_token'],
            'tax' => $tax,
            'total' => $order->total_harga + $tax
        ]);
    }

    /**
     * Update payment details from frontend callback
     */
    public function updatePaymentDetails(Request $request, $orderId)
    {
        try {
            // Log incoming request for debugging
            Log::info('=== PAYMENT UPDATE REQUEST RECEIVED ===', [
                'order_id' => $orderId,
                'request_data' => $request->all(),
                'user_id' => Auth::id()
            ]);

            $user = Auth::user();
            $order = Order::with(['payment'])
                         ->where('id', $orderId)
                         ->where('user_id', $user->id)
                         ->first();

            if (!$order) {
                Log::error('Order not found for payment update', [
                    'order_id' => $orderId,
                    'user_id' => $user->id
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            $payment = $order->payment;
            if (!$payment) {
                Log::error('Payment record not found', [
                    'order_id' => $order->id,
                    'order_code' => $order->kode_transaksi
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Payment record not found'
                ], 404);
            }

            // Log the incoming request for debugging
            Log::info('Payment details update request', [
                'order_id' => $order->id,
                'payment_type' => $request->input('payment_type'),
                'payment_status' => $request->input('payment_status'),
                'transaction_id' => $request->input('transaction_id'),
                'midtrans_response' => $request->input('midtrans_response')
            ]);

            // Extract bank name based on payment type and response
            $bankName = $this->extractBankNameFromRequest($request);

            Log::info('Extracted bank name for payment', [
                'order_id' => $order->id,
                'payment_type' => $request->input('payment_type'),
                'extracted_bank_name' => $bankName,
                'midtrans_response' => $request->input('midtrans_response')
            ]);

            // Extract payment details from request (only use existing columns)
            $paymentData = [
                'payment_transaction_id' => $request->input('transaction_id'),
                'payment_type' => $request->input('payment_type'),
                'bank_name' => $bankName,
                'payment_status' => $request->input('payment_status'),
                'transaction_time' => $request->input('transaction_time'),
                'status_code' => $request->input('status_code'),
                'status_message' => $request->input('status_message'),
                'fraud_status' => $request->input('fraud_status'),
                'midtrans_response' => $request->input('midtrans_response'),
                'midtrans_paid_at' => in_array($request->input('payment_status'), ['settlement', 'capture', 'success'])
                    ? now() : null,
            ];

            // Update payment record (filter out null values but keep important fields)
            $filteredData = [];
            foreach ($paymentData as $key => $value) {
                // Always include these critical fields even if empty
                if (in_array($key, ['payment_type', 'payment_status'])) {
                    $filteredData[$key] = $value;
                } else {
                    // For other fields, filter out null/empty values
                    if ($value !== null && $value !== '') {
                        $filteredData[$key] = $value;
                    }
                }
            }

            $payment->update($filteredData);

            // Update order status based on payment status
            $paymentStatus = $request->input('payment_status');
            $transactionStatus = $request->input('transaction_status');

            Log::info('Processing payment status update', [
                'order_id' => $order->id,
                'payment_status' => $paymentStatus,
                'transaction_status' => $transactionStatus,
                'request_data' => $request->all()
            ]);

            // Check if payment is successful (multiple possible success statuses)
            $successStatuses = ['settlement', 'capture', 'success'];
            $isPaymentSuccessful = in_array($paymentStatus, $successStatuses) ||
                                 in_array($transactionStatus, $successStatuses);

            if ($isPaymentSuccessful) {
                // Update payment status to success
                $payment->update(['payment_status' => 'success']);

                // Update order status to completed
                $order->update(['status' => 'completed']);

                // ❌ HAPUS DUPLIKASI: Stock reduction akan dilakukan via webhook atau confirmOrderStock
                // $this->reduceProductStock($order); // DIHAPUS untuk mencegah double reduction

                Log::info('Payment and order status updated to success/completed', [
                    'order_id' => $order->id,
                    'payment_status' => $paymentStatus,
                    'transaction_status' => $transactionStatus,
                    'kode_transaksi' => $order->kode_transaksi,
                    'note' => 'Stock reduction will be handled by webhook or confirmOrderStock'
                ]);
            } else {
                Log::info('Payment not successful - status not updated', [
                    'order_id' => $order->id,
                    'payment_status' => $paymentStatus,
                    'transaction_status' => $transactionStatus,
                    'kode_transaksi' => $order->kode_transaksi
                ]);
            }

            Log::info('Payment details updated from frontend', [
                'order_id' => $order->id,
                'payment_id' => $payment->id,
                'payment_type' => $request->input('payment_type'),
                'payment_status' => $request->input('payment_status'),
                'transaction_id' => $request->input('transaction_id')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment details updated successfully',
                'payment' => $payment->fresh()
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating payment details: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to update payment details'
            ], 500);
        }
    }

    /**
     * Handle Midtrans notification webhook
     */
    public function notification(Request $request)
    {
        $result = $this->midtransService->handleNotification();

        if ($result['success']) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => $result['message']
            ], 500);
        }
    }

    /**
     * Handle payment finish callback
     */
    public function finish(Request $request)
    {
        try {
            $orderId = $request->get('order_id');
            $transactionStatus = $request->get('transaction_status');

            Log::info('Midtrans Finish Callback', [
                'order_id' => $orderId,
                'transaction_status' => $transactionStatus,
                'all_params' => $request->all(),
                'url' => $request->fullUrl(),
                'user_agent' => $request->userAgent(),
                'method' => $request->method(),
                'headers' => $request->headers->all()
            ]);

            // If no order_id, try to get from URL or session
            if (!$orderId) {
                // Try to extract from URL path or other sources
                $orderId = $request->route('order_id') ?? session('last_order_id');
                Log::info('Trying to get order_id from alternative sources', [
                    'order_id' => $orderId,
                    'session_order_id' => session('last_order_id'),
                    'route_order_id' => $request->route('order_id')
                ]);
            }

            // Find order
            $order = null;
            if ($orderId) {
                $order = Order::where('kode_transaksi', $orderId)->first();
            }

            if (!$order) {
                Log::warning('Order not found in finish callback', [
                    'order_id' => $orderId,
                    'all_params' => $request->all()
                ]);

                // Redirect to transactions page with general message
                return redirect()->route('transaksi.index')
                               ->with('info', 'Pembayaran selesai. Silakan periksa status transaksi Anda.');
            }

            // Force check payment status from Midtrans API
            Log::info('Checking payment status in finish callback', [
                'order_id' => $order->id,
                'kode_transaksi' => $order->kode_transaksi,
                'received_transaction_status' => $transactionStatus
            ]);

            $statusResult = $this->midtransService->checkPaymentStatus($order->kode_transaksi);

            if ($statusResult['success']) {
                $payment = Payment::where('order_id', $order->id)->first();
                if ($payment) {
                    Log::info('Updating payment from Midtrans API response', [
                        'payment_id' => $payment->id,
                        'api_response' => $statusResult['data']
                    ]);

                    $payment->updateFromMidtransNotification($statusResult['data']);
                    $actualStatus = is_array($statusResult['data']) ? $statusResult['data']['transaction_status'] : $statusResult['data']->transaction_status;

                    try {
                        $this->updateOrderStatusFromPayment($order, $actualStatus);

                        Log::info('Payment status updated in finish callback', [
                            'payment_id' => $payment->id,
                            'new_status' => $actualStatus,
                            'order_status' => $order->fresh()->status
                        ]);
                    } catch (\Exception $e) {
                        Log::error('Payment processing failed due to stock validation', [
                            'order_id' => $order->id,
                            'payment_id' => $payment->id,
                            'error' => $e->getMessage()
                        ]);

                        return redirect()->route('transaksi.index')
                                       ->with('error', 'Pembayaran tidak dapat diproses: ' . $e->getMessage());
                    }

                    $transactionStatus = $actualStatus;
                } else {
                    Log::warning('Payment record not found for order', [
                        'order_id' => $order->id,
                        'kode_transaksi' => $order->kode_transaksi
                    ]);
                }
            } else {
                Log::warning('Failed to check payment status from Midtrans API', [
                    'order_id' => $order->id,
                    'error' => $statusResult['message'] ?? 'Unknown error'
                ]);

                // Fallback: Update order status if transaction status is provided
                if ($transactionStatus) {
                    try {
                        $this->updateOrderStatusFromPayment($order, $transactionStatus);
                    } catch (\Exception $e) {
                        Log::error('Fallback payment processing failed due to stock validation', [
                            'order_id' => $order->id,
                            'error' => $e->getMessage()
                        ]);

                        return redirect()->route('transaksi.index')
                                       ->with('error', 'Pembayaran tidak dapat diproses: ' . $e->getMessage());
                    }
                }
            }

            // Redirect based on transaction status
            switch ($transactionStatus) {
                case 'capture':
                case 'settlement':
                case 'success':
                    return redirect()->route('transaksi.index')
                                   ->with('success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
                case 'pending':
                    return redirect()->route('transaksi.index')
                                   ->with('info', 'Pembayaran sedang diproses. Silakan tunggu konfirmasi.');
                case 'deny':
                    return redirect()->route('transaksi.index')
                                   ->with('error', 'Pembayaran ditolak. Silakan coba lagi.');
                case 'expire':
                    return redirect()->route('transaksi.index')
                                   ->with('error', 'Pembayaran kadaluarsa. Silakan buat pesanan baru.');
                default:
                    return redirect()->route('transaksi.index')
                                   ->with('info', 'Pembayaran selesai. Status: ' . ($transactionStatus ?? 'Unknown'));
            }

        } catch (\Exception $e) {
            Log::error('Error in finish callback', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return redirect()->route('transaksi.index')
                           ->with('warning', 'Pembayaran selesai. Silakan periksa status transaksi Anda.');
        }
    }

    /**
     * Handle payment unfinish callback
     */
    public function unfinish(Request $request)
    {
        return redirect()->route('transaksi.index')
                       ->with('warning', 'Pembayaran belum selesai. Anda dapat melanjutkan pembayaran dari halaman transaksi.');
    }

    /**
     * Check payment status manually
     */
    public function checkStatus($orderId)
    {
        try {
            $user = Auth::user();
            $order = Order::with(['payment'])
                         ->where('id', $orderId)
                         ->where('user_id', $user->id)
                         ->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            $payment = $order->payment;
            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment record not found'
                ], 404);
            }

            Log::info('Manual status check requested', [
                'order_id' => $order->id,
                'kode_transaksi' => $order->kode_transaksi,
                'current_payment_status' => $payment->payment_status
            ]);

            // Check status from Midtrans API
            $statusResult = $this->midtransService->checkPaymentStatus($order->kode_transaksi);

            if ($statusResult['success']) {
                // Update payment with latest status
                $payment->updateFromMidtransNotification($statusResult['data']);
                $actualStatus = is_array($statusResult['data']) ? $statusResult['data']['transaction_status'] : $statusResult['data']->transaction_status;

                // Update order status if payment successful
                if (in_array($actualStatus, ['settlement', 'capture'])) {
                    $order->update(['status' => 'completed']);
                    // CONFIRM STOCK: Move from reserved to sold
                    $this->confirmOrderStock($order);
                }

                Log::info('Manual status check completed', [
                    'order_id' => $order->id,
                    'new_status' => $actualStatus,
                    'order_status' => $order->fresh()->status
                ]);

                return response()->json([
                    'success' => true,
                    'payment_status' => $actualStatus,
                    'order_status' => $order->fresh()->status,
                    'message' => 'Status updated successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to check payment status: ' . ($statusResult['message'] ?? 'Unknown error')
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Error in manual status check', [
                'order_id' => $orderId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Internal server error'
            ], 500);
        }
    }

    /**
     * Handle payment error callback
     */
    public function error(Request $request)
    {
        Log::error('Midtrans Payment Error', $request->all());

        return redirect()->route('transaksi.index')
                       ->with('error', 'Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
    }

    /**
     * Test webhook manually (for debugging)
     */
    public function testWebhook($orderId)
    {
        try {
            $order = Order::where('kode_transaksi', $orderId)->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            // Simulate successful payment notification
            $fakeNotification = (object) [
                'order_id' => $order->kode_transaksi,
                'transaction_status' => 'settlement',
                'payment_type' => 'credit_card',
                'transaction_id' => 'test-' . time(),
                'transaction_time' => date('Y-m-d H:i:s'),
                'gross_amount' => $order->total_harga,
                'fraud_status' => 'accept'
            ];

            Log::info('Testing webhook for order', [
                'order_id' => $order->kode_transaksi,
                'fake_notification' => $fakeNotification
            ]);

            // Find or create payment record
            $payment = Payment::where('order_id', $order->id)->first();

            if (!$payment) {
                $payment = Payment::create([
                    'order_id' => $order->id,
                    'payment_gateway' => 'midtrans',
                    'gross_amount' => $order->total_harga,
                    'payment_status' => 'pending',
                    'midtrans_order_id' => $order->kode_transaksi,
                ]);
            }

            // Update payment from fake notification
            $payment->updateFromMidtransNotification($fakeNotification);

            // Update order status
            $this->updateOrderStatusFromPayment($order, 'settlement');

            Log::info('Test webhook completed', [
                'payment_id' => $payment->id,
                'new_payment_status' => $payment->fresh()->payment_status,
                'new_order_status' => $order->fresh()->status
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Test webhook berhasil',
                'order_status' => $order->fresh()->status,
                'payment_status' => $payment->fresh()->payment_status
            ]);

        } catch (\Exception $e) {
            Log::error('Test webhook failed', [
                'order_id' => $orderId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Test webhook gagal: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test client-side payment success (simulate onSuccess callback)
     */
    public function testPaymentSuccess($orderId)
    {
        try {
            $order = Order::where('kode_transaksi', $orderId)->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            // Simulate successful payment result from Midtrans
            $fakeResult = [
                'transaction_id' => 'test-success-' . time(),
                'payment_type' => 'credit_card',
                'transaction_status' => 'settlement',
                'transaction_time' => date('Y-m-d H:i:s'),
                'status_code' => '200',
                'status_message' => 'Success, transaction is found',
                'fraud_status' => 'accept'
            ];

            Log::info('Testing client-side payment success', [
                'order_id' => $order->kode_transaksi,
                'fake_result' => $fakeResult
            ]);

            // Simulate the AJAX request that would be sent from JavaScript
            $request = new \Illuminate\Http\Request();
            $request->merge([
                'transaction_id' => $fakeResult['transaction_id'],
                'payment_type' => $fakeResult['payment_type'],
                'payment_status' => 'success',
                'transaction_status' => $fakeResult['transaction_status'],
                'transaction_time' => $fakeResult['transaction_time'],
                'status_code' => $fakeResult['status_code'],
                'status_message' => $fakeResult['status_message'],
                'fraud_status' => $fakeResult['fraud_status'],
                'bank' => 'credit_card',
                'midtrans_response' => $fakeResult
            ]);

            // Set the authenticated user (simulate being logged in as order owner)
            Auth::login($order->user);

            // Call the updatePaymentDetails method
            $response = $this->updatePaymentDetails($request, $order->id);
            $responseData = $response->getData(true);

            Log::info('Test payment success completed', [
                'order_id' => $order->kode_transaksi,
                'response' => $responseData,
                'new_order_status' => $order->fresh()->status,
                'new_payment_status' => $order->payment ? $order->payment->fresh()->payment_status : 'no payment record'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Test payment success berhasil',
                'order_status' => $order->fresh()->status,
                'payment_status' => $order->payment ? $order->payment->fresh()->payment_status : 'no payment record',
                'update_response' => $responseData
            ]);

        } catch (\Exception $e) {
            Log::error('Test payment success failed', [
                'order_id' => $orderId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Test payment success gagal: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Quick fix payment status (simple direct update)
     */
    public function quickFixPayment($orderId)
    {
        try {
            $order = Order::where('kode_transaksi', $orderId)->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            Log::info('Quick fix payment started', [
                'order_id' => $order->kode_transaksi,
                'current_order_status' => $order->status
            ]);

            // Find or create payment record
            $payment = Payment::where('order_id', $order->id)->first();

            if (!$payment) {
                $payment = Payment::create([
                    'order_id' => $order->id,
                    'payment_gateway' => 'midtrans',
                    'gross_amount' => $order->total_harga,
                    'payment_status' => 'success',
                    'midtrans_order_id' => $order->kode_transaksi,
                    'payment_transaction_id' => 'manual-fix-' . time(),
                    'payment_type' => 'manual_fix',
                    'status_code' => '200',
                    'status_message' => 'Payment fixed manually',
                    'midtrans_paid_at' => now(),
                ]);

                Log::info('Payment record created', ['payment_id' => $payment->id]);
            } else {
                // Update existing payment
                $payment->update([
                    'payment_status' => 'success',
                    'payment_transaction_id' => $payment->payment_transaction_id ?: 'manual-fix-' . time(),
                    'payment_type' => $payment->payment_type ?: 'manual_fix',
                    'status_code' => '200',
                    'status_message' => 'Payment fixed manually',
                    'midtrans_paid_at' => now(),
                ]);

                Log::info('Payment record updated', ['payment_id' => $payment->id]);
            }

            // Update order status to completed
            $order->update(['status' => 'completed']);

            // CONFIRM STOCK: Move from reserved to sold
            $this->confirmOrderStock($order);

            Log::info('Quick fix payment completed', [
                'order_id' => $order->kode_transaksi,
                'payment_id' => $payment->id,
                'new_order_status' => $order->fresh()->status,
                'new_payment_status' => $payment->fresh()->payment_status
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment berhasil diperbaiki!',
                'order_status' => $order->fresh()->status,
                'payment_status' => $payment->fresh()->payment_status
            ]);

        } catch (\Exception $e) {
            Log::error('Quick fix payment failed', [
                'order_id' => $orderId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Quick fix gagal: ' . $e->getMessage()
            ], 500);
        }
    }



    /**
     * Update order status from payment status
     */
    private function updateOrderStatusFromPayment(Order $order, $transactionStatus)
    {
        switch ($transactionStatus) {
            case 'capture':
            case 'settlement':
                // VALIDASI STOCK SEBELUM CONFIRM PAYMENT
                $stockValidation = $this->validateOrderStockBeforePayment($order);
                if (!$stockValidation['valid']) {
                    Log::error('Payment blocked due to insufficient stock', [
                        'order_id' => $order->id,
                        'validation_errors' => $stockValidation['errors']
                    ]);

                    // Cancel order dan release stock
                    $order->update(['status' => 'canceled']);
                    $this->releaseOrderStock($order);

                    // Update payment status
                    if ($order->payment) {
                        $order->payment->update([
                            'payment_status' => 'canceled',
                            'status_message' => 'Payment canceled due to insufficient stock: ' . implode(', ', $stockValidation['errors'])
                        ]);
                    }

                    throw new \Exception('Payment tidak dapat diproses karena stok tidak mencukupi: ' . implode(', ', $stockValidation['errors']));
                }

                $order->update(['status' => 'completed']);
                // CONFIRM STOCK: Move from reserved to sold
                $this->confirmOrderStock($order);
                break;
            case 'pending':
                $order->update(['status' => 'pending']);
                // Stock tetap reserved untuk pending payment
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

    /**
     * Validate order stock before processing payment
     */
    private function validateOrderStockBeforePayment(Order $order)
    {
        $errors = [];
        $valid = true;

        foreach ($order->items as $item) {
            if ($item->variation_id) {
                $variation = \App\Models\ProductVariation::find($item->variation_id);
                if ($variation) {
                    // Cek apakah stock masih mencukupi untuk qty yang dipesan
                    if ($variation->stock < $item->qty) {
                        $errors[] = "{$item->product->nama_produk} ({$variation->warna}): Stok tidak mencukupi. Tersedia: {$variation->stock}, Dipesan: {$item->qty}";
                        $valid = false;
                    }

                    // Cek apakah reserved stock masih sesuai
                    if ($variation->reserved_stock < $item->qty) {
                        Log::warning('Reserved stock mismatch detected', [
                            'order_id' => $order->id,
                            'variation_id' => $variation->id,
                            'reserved_stock' => $variation->reserved_stock,
                            'order_qty' => $item->qty
                        ]);
                    }
                }
            }
        }

        return [
            'valid' => $valid,
            'errors' => $errors
        ];
    }

    /**
     * Confirm stock for completed orders (move from reserved to sold)
     */
    private function confirmOrderStock(Order $order)
    {
        foreach ($order->items as $item) {
            if ($item->variation_id) {
                $variation = \App\Models\ProductVariation::find($item->variation_id);
                if ($variation) {
                    $variation->confirmStock($item->qty);

                    Log::info('Stock confirmed for completed order', [
                        'order_id' => $order->id,
                        'variation_id' => $item->variation_id,
                        'qty_confirmed' => $item->qty,
                        'remaining_stock' => $variation->fresh()->stock,
                        'remaining_reserved' => $variation->fresh()->reserved_stock
                    ]);
                }
            }
        }
    }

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

                    Log::info('Stock released for canceled order', [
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
     * Retry payment for existing order
     */
    public function retryPayment($orderId)
    {
        $user = Auth::user();
        $order = Order::where('id', $orderId)
                     ->where('user_id', $user->id)
                     ->first();

        if (!$order) {
            return redirect()->route('transaksi.index')
                           ->with('error', 'Pesanan tidak ditemukan.');
        }

        // Check if order can be retried
        if (!in_array($order->status, ['pending', 'canceled'])) {
            return redirect()->route('transaksi.index')
                           ->with('error', 'Pesanan tidak dapat dibayar ulang.');
        }

        // Reset order status to pending
        $order->update(['status' => 'pending']);

        // Redirect to payment page
        return redirect()->route('midtrans.payment', $order->id);
    }

    /**
     * Cancel order by user
     */
    public function cancelOrder($orderId)
    {
        try {
            Log::info('Cancel order request received', [
                'order_id' => $orderId,
                'user_id' => Auth::id(),
                'request_method' => request()->method(),
                'request_url' => request()->fullUrl()
            ]);

            $user = Auth::user();
            if (!$user) {
                Log::error('User not authenticated for cancel order');
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak terautentikasi.'
                ], 401);
            }

            $order = Order::where('id', $orderId)
                         ->where('user_id', $user->id)
                         ->first();

            if (!$order) {
                Log::error('Order not found for cancel', [
                    'order_id' => $orderId,
                    'user_id' => $user->id
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan.'
                ], 404);
            }

            Log::info('Order found for cancel', [
                'order_id' => $order->id,
                'order_status' => $order->status,
                'kode_transaksi' => $order->kode_transaksi
            ]);

            // Check if order can be canceled
            if (!in_array($order->status, ['pending'])) {
                Log::warning('Order cannot be canceled', [
                    'order_id' => $order->id,
                    'current_status' => $order->status
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak dapat dibatalkan. Status saat ini: ' . $order->status_label
                ], 400);
            }

            // Cancel the order
            $order->update(['status' => 'canceled']);
            Log::info('Order status updated to canceled', ['order_id' => $order->id]);

            // RELEASE RESERVED STOCK
            $this->releaseOrderStock($order);

            // Update payment status if exists
            if ($order->payment) {
                $order->payment->update([
                    'payment_status' => 'canceled',
                    'status_message' => 'Order canceled by user'
                ]);
                Log::info('Payment status updated to canceled', [
                    'order_id' => $order->id,
                    'payment_id' => $order->payment->id
                ]);
            }



            Log::info('Order canceled by user successfully', [
                'order_id' => $order->id,
                'kode_transaksi' => $order->kode_transaksi,
                'user_id' => $user->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibatalkan.',
                'order_id' => $order->id,
                'new_status' => 'canceled'
            ]);

        } catch (\Exception $e) {
            Log::error('Error canceling order', [
                'order_id' => $orderId,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Expire old pending orders (can be called via cron job)
     */
    public function expireOldOrders()
    {
        try {
            // Expire orders that are pending for more than 24 hours
            $expiredOrders = Order::where('status', 'pending')
                                 ->where('created_at', '<', now()->subHours(24))
                                 ->get();

            $expiredCount = 0;
            foreach ($expiredOrders as $order) {
                $order->update(['status' => 'expired']);

                if ($order->payment) {
                    $order->payment->update([
                        'payment_status' => 'expired',
                        'status_message' => 'Order expired after 24 hours'
                    ]);
                }

                Log::info('Order expired automatically', [
                    'order_id' => $order->id,
                    'kode_transaksi' => $order->kode_transaksi,
                    'created_at' => $order->created_at
                ]);

                $expiredCount++;
            }

            Log::info('Expired old orders', ['count' => $expiredCount]);

            return response()->json([
                'success' => true,
                'message' => "Expired {$expiredCount} old orders"
            ]);

        } catch (\Exception $e) {
            Log::error('Error expiring old orders: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to expire old orders'
            ], 500);
        }
    }

    /**
     * Extract bank name from request based on payment type
     */
    private function extractBankNameFromRequest($request)
    {
        $paymentType = $request->input('payment_type');
        $midtransResponse = $request->input('midtrans_response');

        // First try to get bank from direct input
        $bankFromInput = $request->input('bank');
        if ($bankFromInput) {
            return $bankFromInput;
        }

        // Try to extract from midtrans_response
        if ($midtransResponse && is_array($midtransResponse)) {
            // For bank transfer with VA numbers
            if (isset($midtransResponse['va_numbers']) && is_array($midtransResponse['va_numbers']) && count($midtransResponse['va_numbers']) > 0) {
                return $midtransResponse['va_numbers'][0]['bank'] ?? null;
            }

            // For other payment types, extract from payment_type
            if (isset($midtransResponse['payment_type'])) {
                $paymentType = $midtransResponse['payment_type'];
            }
        }

        // Map payment types to bank names (sesuai dengan enabled_payments)
        $paymentTypeToBankMap = [
            // Credit Card
            'credit_card' => 'credit_card',

            // Virtual Account / Bank Transfer
            'bank_transfer' => 'bank_transfer',
            'echannel' => 'mandiri',        // Mandiri VA
            'bca_va' => 'bca',              // BCA VA
            'cimb_va' => 'cimb',            // CIMB VA
            'danamon_va' => 'danamon',      // Danamon VA
            'permata' => 'permata',         // Permata VA (jika diaktifkan)
            'bni_va' => 'bni',              // BNI VA (jika diaktifkan)
            'bri_va' => 'bri',              // BRI VA (jika diaktifkan)
            'other_va' => 'other',          // Other VA

            // Convenience Store
            'cstore' => 'convenience_store', // Indomaret

            // E-Wallet
            'gopay' => 'gopay',             // GOPAY
            'shopeepay' => 'shopeepay',     // ShopeePay
            'dana' => 'dana',               // DANA (jika diaktifkan)
            'linkaja' => 'linkaja',         // LinkAja (jika diaktifkan)
            'ovo' => 'ovo',                 // OVO (jika diaktifkan)

            // QRIS
            'qris' => 'qris',               // Other QRIS

            // Installment (jika diaktifkan)
            'akulaku' => 'akulaku'          // Akulaku
        ];

        return $paymentTypeToBankMap[$paymentType] ?? $paymentType;
    }

    // ❌ METHOD DIHAPUS: reduceProductStock()
    // Stock reduction sekarang menggunakan confirmOrderStock() yang lebih aman
    // dan mencegah duplikasi pengurangan stock



    /**
     * Simulate payment success for testing (bypasses Midtrans API)
     */
    public function simulatePaymentSuccess($orderId)
    {
        try {
            $user = Auth::user();
            $order = Order::where('id', $orderId)
                         ->where('user_id', $user->id)
                         ->first();

            if (!$order) {
                Log::warning('Order not found for payment simulation', [
                    'order_id' => $orderId,
                    'user_id' => $user->id
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan.'
                ], 404);
            }

            Log::info('Simulating payment success', [
                'order_id' => $order->id,
                'kode_transaksi' => $order->kode_transaksi,
                'user_id' => $user->id
            ]);

            // Find or create payment record
            $payment = Payment::where('order_id', $order->id)->first();

            if (!$payment) {
                $payment = Payment::create([
                    'order_id' => $order->id,
                    'payment_gateway' => 'midtrans',
                    'gross_amount' => $order->total_harga,
                    'payment_status' => 'pending',
                    'midtrans_order_id' => $order->kode_transaksi,
                ]);
            }

            // Create fake notification data
            $fakeNotification = (object) [
                'transaction_time' => now()->format('Y-m-d H:i:s'),
                'transaction_status' => 'settlement',
                'transaction_id' => $order->kode_transaksi . '-simulated-' . time(),
                'status_message' => 'Simulated payment success',
                'status_code' => '200',
                'payment_type' => 'bank_transfer',
                'order_id' => $order->kode_transaksi,
                'merchant_id' => 'G734121137',
                'gross_amount' => $order->total_harga . '.00',
                'fraud_status' => 'accept',
                'currency' => 'IDR',
                'approval_code' => 'SIM' . time(),
                'va_numbers' => [
                    (object) [
                        'va_number' => '211370016123006220412011',
                        'bank' => 'bca'
                    ]
                ]
            ];

            // Update payment from fake notification
            $payment->updateFromMidtransNotification($fakeNotification);

            // Update order status
            $this->updateOrderStatusFromPayment($order, 'settlement');

            Log::info('Payment simulation completed', [
                'payment_id' => $payment->id,
                'new_payment_status' => $payment->fresh()->payment_status,
                'new_order_status' => $order->fresh()->status,
                'transaction_status' => 'settlement'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil disimulasikan',
                'status' => 'settlement',
                'order_status' => $order->fresh()->status,
                'payment_status' => $payment->fresh()->payment_status
            ]);

        } catch (\Exception $e) {
            Log::error('Exception in simulatePaymentSuccess', [
                'order_id' => $orderId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat simulasi pembayaran'
            ], 500);
        }
    }

    /**
     * Simulate payment pending for testing (bypasses Midtrans API)
     */
    public function simulatePaymentPending($orderId)
    {
        try {
            $user = Auth::user();
            $order = Order::where('id', $orderId)
                         ->where('user_id', $user->id)
                         ->first();

            if (!$order) {
                Log::warning('Order not found for payment pending simulation', [
                    'order_id' => $orderId,
                    'user_id' => $user->id
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan.'
                ], 404);
            }

            Log::info('Simulating payment pending', [
                'order_id' => $order->id,
                'kode_transaksi' => $order->kode_transaksi,
                'user_id' => $user->id
            ]);

            // Get or create payment record
            $payment = $order->payment;
            if (!$payment) {
                $payment = new Payment();
                $payment->order_id = $order->id;
                $payment->payment_method = 'bank_transfer';
                $payment->amount = $order->total_harga;
                $payment->payment_status = 'pending';
                $payment->save();
            }

            // Create fake notification data for pending status
            $fakeNotification = (object) [
                'transaction_time' => now()->format('Y-m-d H:i:s'),
                'transaction_status' => 'pending',
                'transaction_id' => $order->kode_transaksi . '-simulated-pending-' . time(),
                'status_message' => 'Simulated payment pending',
                'status_code' => '201',
                'payment_type' => 'bank_transfer',
                'order_id' => $order->kode_transaksi,
                'merchant_id' => 'G734121137',
                'gross_amount' => $order->total_harga . '.00',
                'fraud_status' => 'accept',
                'currency' => 'IDR',
                'va_numbers' => [
                    (object) [
                        'va_number' => '211370016123006220412011',
                        'bank' => 'bca'
                    ]
                ]
            ];

            // Update payment from fake notification
            $payment->updateFromMidtransNotification($fakeNotification);

            // Update order status to pending
            $this->updateOrderStatusFromPayment($order, 'pending');

            Log::info('Payment pending simulation completed', [
                'payment_id' => $payment->id,
                'new_payment_status' => $payment->fresh()->payment_status,
                'new_order_status' => $order->fresh()->status,
                'transaction_status' => 'pending'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil disimulasikan sebagai pending',
                'status' => 'pending',
                'order_status' => $order->fresh()->status,
                'payment_status' => $payment->fresh()->payment_status
            ]);

        } catch (\Exception $e) {
            Log::error('Error simulating payment pending', [
                'order_id' => $orderId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat simulasi pembayaran pending'
            ], 500);
        }
    }
}
