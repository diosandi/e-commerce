<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Auth;

class OrderManagementController extends Controller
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
     * Display a listing of the orders.
     */
    public function index(Request $request)
    {
        if (!in_array(Auth::user()->level, ['Admin', 'SuperAdmin'])) {
            abort(403, 'Unauthorized');
        }
        $query = Order::with(['payment', 'items.product', 'items.variation']);
        
        // Filter by status if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by search terms if provided
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                  ->orWhere('nama_customer', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }
        
        // Filter by date range if provided
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }
        
        // Ambil semua data tanpa pagination Laravel (biarkan DataTables yang handle)
        $orders = $query->latest()->get();

        // Hitung status untuk dropdown counter
        $statusCounts = Order::selectRaw('
            status,
            COUNT(*) as count,
            CASE
                WHEN status = "pending" THEN "pending"
                WHEN status = "completed" THEN "Sudah Dibayar"
                WHEN status = "diproses" THEN "Diproses"
                WHEN status = "dikirim" THEN "Dikirim"
                WHEN status = "siap_diambil" THEN "Siap Diambil"
                WHEN status = "sudah_tiba" THEN "Sudah Tiba"
                WHEN status = "sudah_diambil" THEN "Sudah Diambil"
                WHEN status = "canceled" THEN "Dibatalkan"
                ELSE status
            END as display_status
        ')
        ->groupBy('status')
        ->get()
        ->keyBy('display_status');

        // Hitung status pembayaran untuk dropdown counter
        $paymentStatusCounts = Order::with('payment')
            ->get()
            ->groupBy(function($order) {
                if (!$order->payment) {
                    return 'Belum Ada Pembayaran';
                }
                return $order->payment->status_label;
            })
            ->map(function($group) {
                return $group->count();
            });

        return view('admin.orders.index', compact('orders', 'statusCounts', 'paymentStatusCounts'));
    }
    
    /**
     * Display the specified order.
     */
    public function show($id)
    {
        if (!in_array(Auth::user()->level, ['Admin', 'SuperAdmin'])) {
            abort(403, 'Unauthorized');
        }
        $order = Order::with([
            'items.product',
            'items.variation',
            'payment'
        ])->findOrFail($id);
        
        return view('admin.orders.show', compact('order'));
    }
    
    /**
     * Update order status to processing.
     */
    public function processOrder($id)
    {
        $order = Order::with('payment')->findOrFail($id);

        // Cek apakah pesanan sudah dibayar dan terverifikasi
        if ($order->status !== 'completed' || !($order->payment && $order->payment->isVerified())) {
            Alert::error('Gagal', 'Pesanan belum dibayar atau pembayaran belum diverifikasi');
            return redirect()->back();
        }

        // PASTIKAN STOCK SUDAH DI-CONFIRM SAAT PAYMENT COMPLETED
        // Jika belum, confirm sekarang (untuk backward compatibility)
        $this->ensureStockConfirmed($order);

        // Update status pesanan
        $order->status = 'diproses';
        $order->processed_at = now();
        $order->save();

        Log::info('Order status updated to processing', [
            'order_id' => $order->id,
            'kode_transaksi' => $order->kode_transaksi,
            'processed_by' => Auth::id(),
            'processed_at' => now()
        ]);

        Alert::success('Berhasil', 'Status pesanan berhasil diperbarui menjadi Diproses');
        return redirect()->back();
    }
    
    /**
     * Update order status to shipped.
     */
    public function shipOrder(Request $request, $id)
    {
        $request->validate([
            'tracking_number' => 'required|string|max:100'
        ]);
        
        $order = Order::findOrFail($id);
        
        // Cek apakah pesanan sudah dalam proses
        if ($order->status !== 'diproses') {
            Alert::error('Gagal', 'Pesanan belum diproses');
            return redirect()->back();
        }
        
        // Update status pesanan
        $order->status = 'dikirim';
        $order->tracking_number = $request->tracking_number;
        $order->shipped_at = now();
        $order->save();
        
        Log::info('Order status updated to shipped', [
            'order_id' => $order->id,
            'kode_transaksi' => $order->kode_transaksi,
            'tracking_number' => $request->tracking_number
        ]);
        
        Alert::success('Berhasil', 'Status pesanan berhasil diperbarui menjadi Dikirim');
        return redirect()->back();
    }
    
    /**
     * Update order status to delivered (manually by admin if needed).
     */
    public function deliverOrder($id)
    {
        $order = Order::findOrFail($id);
        
        // Cek apakah pesanan sudah dikirim
        if ($order->status !== 'dikirim') {
            Alert::error('Gagal', 'Pesanan belum dikirim');
            return redirect()->back();
        }
        
        // Update status pesanan
        $order->status = 'sudah_tiba';
        $order->delivered_at = now();
        $order->save();
        
        Log::info('Order status updated to delivered by admin', [
            'order_id' => $order->id,
            'kode_transaksi' => $order->kode_transaksi
        ]);
        
        Alert::success('Berhasil', 'Status pesanan berhasil diperbarui menjadi Sudah Tiba');
        return redirect()->back();
    }
    
    /**
     * Cancel an order.
     */
    public function cancelOrder(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:255'
        ]);
        
        $order = Order::with('payment')->findOrFail($id);
        
        // Cek apakah pesanan bisa dibatalkan (hanya pesanan yang belum dibayar atau dibayar tapi belum diproses)
        if (!in_array($order->status, ['pending', 'completed'])) {
            Alert::error('Gagal', 'Pesanan tidak dapat dibatalkan karena sudah dalam proses pengiriman');
            return redirect()->back();
        }
        
        // Update status pesanan
        $order->status = 'canceled';
        $order->save();

        // RELEASE RESERVED STOCK untuk canceled order
        $this->releaseOrderStock($order);

        // Jika ada pembayaran yang sudah diverifikasi, catat informasi pembatalan
        if ($order->payment && $order->payment->isVerified()) {
            $order->payment->status_message = 'Dibatalkan: ' . $request->reason;
            $order->payment->save();
        }
        
        Log::info('Order canceled', [
            'order_id' => $order->id,
            'kode_transaksi' => $order->kode_transaksi,
            'reason' => $request->reason
        ]);
        
        Alert::success('Berhasil', 'Pesanan berhasil dibatalkan');
        return redirect()->back();
    }

    /**
     * Update order status to ready for pickup.
     */
    public function readyForPickup($id)
    {
        $order = Order::findOrFail($id);
        
        // Cek apakah pesanan adalah tipe pickup dan sudah dibayar
        if ($order->shipping_service !== 'Pickup' || !($order->payment && $order->payment->isVerified())) {
            Alert::error('Gagal', 'Pesanan bukan tipe pengambilan di toko atau belum dibayar');
            return redirect()->back();
        }
        
        // Update status pesanan
        $order->status = 'siap_diambil';
        $order->ready_for_pickup_at = now();
        $order->save();
        
        Log::info('Order status updated to ready for pickup', [
            'order_id' => $order->id,
            'kode_transaksi' => $order->kode_transaksi,
            'processed_by' => Auth::id()
        ]);
        
        Alert::success('Berhasil', 'Status pesanan berhasil diperbarui menjadi Siap Diambil');
        return redirect()->back();
    }

    /**
     * Update order status to picked up.
     */
    public function pickedUp($id)
    {
        $order = Order::findOrFail($id);
        
        // Cek apakah pesanan siap diambil
        if ($order->status !== 'siap_diambil') {
            Alert::error('Gagal', 'Pesanan belum siap untuk diambil');
            return redirect()->back();
        }
        
        // Update status pesanan
        $order->status = 'sudah_diambil';
        $order->picked_up_at = now();
        $order->save();
        
        Log::info('Order status updated to picked up', [
            'order_id' => $order->id,
            'kode_transaksi' => $order->kode_transaksi
        ]);
        
        Alert::success('Berhasil', 'Status pesanan berhasil diperbarui menjadi Sudah Diambil');
        return redirect()->back();
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        // Validate the status - tambahkan status baru
        if (!in_array($request->status, ['dikirim', 'sudah_tiba', 'siap_diambil', 'sudah_diambil'])) {
            Alert::error('Gagal', 'Status tidak valid');
            return redirect()->back();
        }
        
        // Update status pesanan
        $order->status = $request->status;
        
        // Set timestamp based on status
        if ($request->status === 'dikirim') {
            $order->shipped_at = now();
        } elseif ($request->status === 'sudah_tiba') {
            $order->delivered_at = now();
        } elseif ($request->status === 'siap_diambil') {
            $order->ready_for_pickup_at = now();
        } elseif ($request->status === 'sudah_diambil') {
            $order->picked_up_at = now();
        }
        
        $order->save();
        
        Log::info('Order status updated', [
            'order_id' => $order->id,
            'kode_transaksi' => $order->kode_transaksi,
            'old_status' => $order->getOriginal('status'),
            'new_status' => $request->status,
            'updated_by' => Auth::id()
        ]);
        
        Alert::success('Berhasil', 'Status pesanan berhasil diperbarui');
        return redirect()->back();
    }

    /**
     * Ensure stock is confirmed for completed orders (backward compatibility)
     */
    private function ensureStockConfirmed(Order $order)
    {
        foreach ($order->items as $item) {
            if ($item->variation_id) {
                $variation = \App\Models\ProductVariation::find($item->variation_id);
                if ($variation && $variation->reserved_stock >= $item->qty) {
                    // Stock masih di-reserve, confirm sekarang
                    $variation->confirmStock($item->qty);

                    Log::info('Stock confirmed during order processing (backward compatibility)', [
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
     * Release reserved stock for canceled orders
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
                        'remaining_stock' => $variation->fresh()->stock,
                        'remaining_reserved' => $variation->fresh()->reserved_stock
                    ]);
                }
            }
        }
    }

    /**
     * Repair all order totals in the database (admin only).
     */
    public function repairOrderTotals()
    {
        $orders = \App\Models\Order::with('items')->get();
        $fixed = 0;
        foreach ($orders as $order) {
            $subtotal = 0;
            foreach ($order->items as $item) {
                $harga = $item->harga;
                $diskon = $item->discount ?? 0;
                $hargaSetelahDiskon = $diskon > 0 ? $harga - ($harga * $diskon / 100) : $harga;
                $subtotal += $hargaSetelahDiskon * $item->qty;
            }
            $oldTotal = $order->total_harga;
            $order->total_harga = $subtotal + $order->shipping_cost;
            if ($order->total_harga != $oldTotal) {
                $order->save();
                // Update payment jika ada
                if ($order->payment) {
                    $order->payment->gross_amount = $order->total_harga;
                    $order->payment->amount_paid = $order->total_harga;
                    $order->payment->save();
                }
                $fixed++;
            }
        }
        return response()->json(["message" => "Selesai. $fixed order diperbaiki."]);
    }
} 