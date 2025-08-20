<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class PaymentManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Middleware untuk method admin
        $this->middleware(function ($request, $next) {
            if (Auth::user()->level !== 'SuperAdmin' && Auth::user()->level !== 'Admin') {
                Alert::error('Akses Ditolak', 'Anda tidak memiliki akses ke halaman ini');
                return redirect()->back();
            }
            return $next($request);
        })->only(['index', 'show', 'destroy']);
    }
    /**
     * Display a listing of the payments.
     */
    public function index()
    {
        if (!in_array(Auth::user()->level, ['Admin', 'SuperAdmin'])) {
            abort(403, 'Unauthorized');
        }
        $payments = Payment::with(['order'])
            ->select('payments.*')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($payment) {
                // Mapping status untuk tampilan yang konsisten
                $payment->display_status = match($payment->payment_status) {
                    'success', 'settlement', 'capture' => 'Success',

                    'pending' => 'Pending',

                    'deny', 'denied' => 'Denied',
                    'cancel' => 'Cancelled',
                    'expire' => 'Expired',
                    'failure' => 'Failed',
                    default => ucfirst($payment->payment_status ?? 'Unknown')
                };

                // Gunakan gross_amount asli yang sudah termasuk tax/admin fee
                // Jangan override dengan order.total_harga karena akan menghilangkan tax
                $payment->amount_to_display = $payment->gross_amount;
                
                return $payment;
            });
            
        return view('admin.payments.index', compact('payments'));
    }
    
    /**
     * Show payment details.
     */
    public function show($id)
    {        
        if (!in_array(Auth::user()->level, ['Admin', 'SuperAdmin'])) {
            abort(403, 'Unauthorized');
        }
        $payment = Payment::with(['order.items.product', 'order.items.variation'])->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Verify a manual payment.
     */
    public function verify($id)
    {
        $payment = Payment::with('order')->findOrFail($id);

        // Hanya bisa verifikasi pembayaran manual yang uploaded
        if ($payment->payment_status !== 'uploaded') {
            Alert::error('Gagal', 'Pembayaran ini tidak dapat diverifikasi');
            return redirect()->back();
        }

        try {
            // Update payment status
            $payment->update([
                'payment_status' => 'success',
                'verified_at' => now(),
                'status_message' => 'Pembayaran diverifikasi oleh admin'
            ]);

            // Update order status
            if ($payment->order) {
                $payment->order->update(['status' => 'completed']);
            }

            Log::info('Payment verified by admin', [
                'payment_id' => $payment->id,
                'order_id' => $payment->order_id,
                'admin_id' => Auth::id()
            ]);

            Alert::success('Berhasil', 'Pembayaran berhasil diverifikasi');

        } catch (\Exception $e) {
            Log::error('Error verifying payment: ' . $e->getMessage(), [
                'payment_id' => $payment->id,
                'admin_id' => Auth::id()
            ]);

            Alert::error('Gagal', 'Terjadi kesalahan saat memverifikasi pembayaran');
        }

        return redirect()->back();
    }

    /**
     * Reject a manual payment.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        $payment = Payment::with('order')->findOrFail($id);

        // Hanya bisa reject pembayaran manual yang uploaded
        if ($payment->payment_status !== 'uploaded') {
            Alert::error('Gagal', 'Pembayaran ini tidak dapat ditolak');
            return redirect()->back();
        }

        try {
            // Update payment status
            $payment->update([
                'payment_status' => 'denied',
                'status_message' => $request->reason,
                'verified_at' => now()
            ]);

            // Update order status back to pending
            if ($payment->order) {
                $payment->order->update(['status' => 'pending']);
            }

            Log::info('Payment rejected by admin', [
                'payment_id' => $payment->id,
                'order_id' => $payment->order_id,
                'reason' => $request->reason,
                'admin_id' => Auth::id()
            ]);

            Alert::success('Berhasil', 'Pembayaran berhasil ditolak');

        } catch (\Exception $e) {
            Log::error('Error rejecting payment: ' . $e->getMessage(), [
                'payment_id' => $payment->id,
                'admin_id' => Auth::id()
            ]);

            Alert::error('Gagal', 'Terjadi kesalahan saat menolak pembayaran');
        }

        return redirect()->back();
    }

    /**
     * Cancel a pending payment.
     */
    public function cancel(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        try {
            $payment = Payment::with('order')->findOrFail($id);

            // Hanya bisa cancel pembayaran yang pending
            if (!in_array($payment->payment_status, ['pending', 'uploaded'])) {
                Alert::error('Gagal', 'Hanya pembayaran dengan status pending atau uploaded yang bisa dibatalkan.');
                return redirect()->back();
            }

            // Jangan cancel jika sudah berhasil
            if (in_array($payment->payment_status, ['settlement', 'capture', 'success', 'verified'])) {
                Alert::error('Gagal', 'Pembayaran yang sudah berhasil tidak bisa dibatalkan.');
                return redirect()->back();
            }

            Log::info('Payment cancel attempt by admin', [
                'payment_id' => $payment->id,
                'order_id' => $payment->order_id,
                'admin_id' => Auth::id(),
                'reason' => $request->reason,
                'previous_status' => $payment->payment_status
            ]);

            // Update payment status
            $payment->update([
                'payment_status' => 'cancelled',
                'cancelled_at' => now(),
                'cancelled_by' => Auth::id()
            ]);

            // Follow EXACT customer cancel pattern (which works)
            // 1. Cancel the order first
            $order = $payment->order;
            if ($order) {
                $order->update(['status' => 'canceled']);

                // RELEASE RESERVED STOCK untuk canceled order
                $this->releaseOrderStock($order);

                Log::info('Order status updated to canceled', [
                    'order_id' => $order->id,
                    'kode_transaksi' => $order->kode_transaksi
                ]);
            }

            // 2. Update payment status (EXACTLY like customer cancel)
            $payment->update([
                'payment_status' => 'canceled',
                'status_message' => 'Dibatalkan oleh admin: ' . $request->reason
            ]);
            Log::info('Payment status updated to canceled', [
                'order_id' => $order->id,
                'payment_id' => $payment->id
            ]);

            Log::info('Payment cancelled successfully by admin', [
                'payment_id' => $payment->id,
                'order_id' => $payment->order_id,
                'admin_id' => Auth::id()
            ]);

            Alert::success('Berhasil', 'Pembayaran berhasil dibatalkan.');
            return redirect()->back();

        } catch (\Exception $e) {
            Log::error('Error cancelling payment: ' . $e->getMessage(), [
                'payment_id' => $id,
                'admin_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            Alert::error('Gagal', 'Terjadi kesalahan saat membatalkan pembayaran: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Release reserved stock for canceled orders
     */
    private function releaseOrderStock(Order $order)
    {
        foreach ($order->items as $item) {
            if ($item->variation_id) {
                $variation = \App\Models\ProductVariation::find($item->variation_id);
                if ($variation) {
                    $variation->releaseStock($item->qty);

                    Log::info('Stock released for admin-canceled payment', [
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
}