<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;

class PaymentProofController extends Controller
{

    public function transaksiIndex(Request $request)
    {
        // Get filter status, default to 'all' if not specified
        $status = $request->get('status', 'all');
        // $userId = auth()->id();
         $userId = Auth::id();
        
        // Log for debugging
        \Illuminate\Support\Facades\Log::info("Starting transaction list for user ID: {$userId}, status filter: {$status}");
        
        try {
            $query = Order::with(['items.product', 'items.variation', 'payment'])
                         ->where('user_id', $userId);

            if ($status !== 'all') {
                // Handle multiple status filters
                $statuses = explode(',', $status);
                if (count($statuses) > 1) {
                    $query->whereIn('status', $statuses);
                } else {
                    $query->where('status', $status);
                }
            }

            $orders = $query->orderBy('created_at', 'desc')->get();
            
            // Debug log
            \Illuminate\Support\Facades\Log::info("Loaded " . count($orders) . " orders");
            foreach ($orders as $order) {
                \Illuminate\Support\Facades\Log::info("Order #{$order->id}: {$order->kode_transaksi}, status: {$order->status}, customer: {$order->nama_customer}");
            }
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error fetching orders: ' . $e->getMessage());
            $orders = collect(); // Return empty collection on error
        }

        return view('pelanggan.page.transaksi', [
            'title' => 'transaksi', 
            'orders' => $orders, 
            'status' => $status
        ]);
    }
    /**
     * Show payment methods and form to upload payment proof.
     */
    public function showPaymentForm()
    {
        // Ambil pesanan terakhir dari pengguna yang masih pending
        $order = Order::where(function($query) {
                        $query->where('user_id', Auth::id())
                              ->orWhere(function($q) {
                                  $q->whereNull('user_id')
                                    ->where('nama_customer', Auth::user()->name);
                              });
                    })
                    ->where('status', 'pending')
                    ->latest()
                    ->first();

        if (!$order) {
            Alert::info('Informasi', 'Tidak ada pesanan yang membutuhkan pembayaran');
           return redirect()->route('transaksi.index');
        }

        // Redirect ke Midtrans payment sebagai default
        return redirect()->route('midtrans.payment', $order->id);
    }




    

    
    /**
     * Check transaction status.
     */
    public function checkStatus($orderId)
    {
        $order = Order::with('payment')->findOrFail($orderId);
        
        if ($order->user_id != Auth::id()) {
            Alert::error('Gagal', 'Pesanan tidak ditemukan');
            return redirect()->route('transaksi.index');
        }
        
        // Ambil status pembayaran
        $paymentStatus = $order->payment ? $order->payment->payment_status : 'pending';
        $paymentMessage = '';
        
        switch ($paymentStatus) {
            case 'success':
            case 'settlement':
            case 'capture':
                $paymentMessage = 'Pembayaran Anda telah berhasil. Pesanan sedang diproses.';
                break;
            case 'pending':
                $paymentMessage = 'Pembayaran Anda belum diterima. Silakan lanjutkan pembayaran melalui Midtrans.';
                break;
            case 'deny':
            case 'cancel':
            case 'expire':
            case 'failure':
                $paymentMessage = 'Pembayaran gagal atau dibatalkan. Silakan coba lagi.';
                break;
            default:
                $paymentMessage = 'Status pembayaran: ' . ucfirst($paymentStatus);
        }
        
        return response()->json([
            'status' => $paymentStatus,
            'message' => $paymentMessage
        ]);
    }
    
    /**
     * Show transaction details.
     */
    public function showTransaction($orderId)
    {
        $order = Order::with(['items.product', 'items.variation', 'payment'])
                     ->findOrFail($orderId);
        
        if ($order->user_id != Auth::id()) {
            Alert::error('Gagal', 'Pesanan tidak ditemukan');
            return redirect()->route('transaksi.index');
        }
        
        return view('pelanggan.page.transaction-detail', [
            'order' => $order
        ]);
    }
    
    /**
     * Mark an order as arrived/completed by customer.
     */
    public function confirmArrival($orderId)
    {
        $order = Order::findOrFail($orderId);
        
        if ($order->user_id != Auth::id()) {
            Alert::error('Gagal', 'Pesanan tidak ditemukan');
            return redirect()->route('transaksi.index');
        }
        
        if ($order->status != 'dikirim') {
            Alert::error('Gagal', 'Status pesanan harus dalam pengiriman untuk dapat dikonfirmasi');
            return redirect()->back();
        }
        
        // Update status pesanan
        $order->status = 'sudah_tiba';
        $order->delivered_at = now();
        $order->save();
        
        Log::info('Order confirmed as delivered by customer', [
            'order_id' => $order->id,
            'user_id' => Auth::id()
        ]);
        
        Alert::success('Berhasil', 'Terima kasih telah mengonfirmasi penerimaan pesanan Anda');
        return redirect()->route('transaksi.index');
    }
    






    /**
     * Mark an order as picked up by customer.
     */
    public function confirmPickup($orderId)
    {
        $order = Order::findOrFail($orderId);
        
        if ($order->user_id != Auth::id()) {
            Alert::error('Gagal', 'Pesanan tidak ditemukan');
            return redirect()->route('transaksi.index');
        }
        
        if ($order->status != 'siap_diambil') {
            Alert::error('Gagal', 'Status pesanan harus siap diambil untuk dapat dikonfirmasi');
            return redirect()->back();
        }
        
        // Update status pesanan
        $order->status = 'sudah_diambil';
        $order->picked_up_at = now();
        $order->save();
        
        Log::info('Order confirmed as picked up by customer', [
            'order_id' => $order->id,
            'user_id' => Auth::id()
        ]);
        
        Alert::success('Berhasil', 'Terima kasih telah mengonfirmasi pengambilan pesanan Anda');
        return redirect()->route('transaksi.index');
    }
} 