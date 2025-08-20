<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Midtrans\Snap;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class CheckoutController extends Controller
{
    public function index()
    {
        if (Auth::user()->level !== 'User') {
            Alert::info('Admin Mode', 'Anda sedang dalam mode admin. Fitur checkout dinonaktifkan untuk menjaga integritas data.');
            return redirect()->route('menuhome');
        }
        $user = Auth::user();

        $cart = \App\Models\Cart::with(['product', 'variation'])
            ->where('id_user', $user->id)
            ->get();

        if ($cart->isEmpty()) {
            return redirect()->route('viewCart')->with('error', 'Keranjang belanja Anda kosong.');
        }

        // VALIDASI STOCK SEBELUM CHECKOUT
        $stockErrors = [];
        foreach ($cart as $item) {
            $availableStock = $item->variation->available_stock;

            if ($availableStock <= 0) {
                $stockErrors[] = "{$item->product->nama_produk} ({$item->variation->warna}): Stok habis";
            } elseif ($item->qty > $availableStock) {
                $stockErrors[] = "{$item->product->nama_produk} ({$item->variation->warna}): Stok tidak mencukupi (Tersedia: {$availableStock}, Dipesan: {$item->qty})";
            }
        }

        if (!empty($stockErrors)) {
            return redirect()->route('viewCart')->with('error',
                'Tidak dapat melanjutkan checkout karena masalah stok:<br>' .
                implode('<br>', $stockErrors)
            );
        }

        $addresses = $user->addresses ?? collect();

        return view('pelanggan.page.checkout', [
            'title' => 'Checkout',
            'cart' => $cart,
            'addresses' => $addresses,
        ]);
    }
    
    public function store(Request $request)
    {
        // Validasi dasar untuk semua metode pengiriman
        $baseValidation = [
            'nama_customer' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15',
            'shipping_method' => 'required|in:courier,pickup',
        ];

        // Validasi tambahan berdasarkan metode pengiriman
        if ($request->shipping_method === 'courier') {
            $additionalValidation = [
                'alamat' => 'required|string|max:255',
                'city_id' => 'required',
                'city_name' => 'required',
                'province' => 'required',
                'subdistrict' => 'required',
                'postal_code' => 'required',
                'courier' => 'required|string|max:20',
                'shipping_cost' => 'required|numeric',
                'shipping_service' => 'required|string|max:100',
            ];
        } else {
            // Untuk pickup, tidak perlu validasi alamat dan kurir
            $additionalValidation = [];
        }

        $request->validate(array_merge($baseValidation, $additionalValidation));

        $user = Auth::user();

        $cart = \App\Models\Cart::with(['product', 'variation'])
            ->where('id_user', $user->id)
            ->get();

        if ($cart->isEmpty()) {
            return redirect()->route('viewCart')->with('error', 'Keranjang belanja Anda kosong.');
        }

        if ($request->shipping_method === 'courier') {
            // Cek apakah alamat sudah ada (berdasarkan user_id, alamat, dan city_id)
            $existing = Address::where('user_id', $user->id)
                ->where('alamat', $request->alamat)
                ->where('city_id', $request->city_id)
                ->first();

            if (!$existing) {
                Address::create([
                    'user_id' => $user->id,
                    'nama_penerima' => $request->nama_customer,
                    'no_hp' => $request->no_hp,
                    'alamat' => $request->alamat,
                    'city_name' => $request->city_name,
                    'city_id' => $request->city_id,
                    'province' => $request->province,
                    'subdistrict' => $request->subdistrict,
                    'postal_code' => $request->postal_code,
                    'is_default' => false,
                ]);
            }
        }

        try {
            // VALIDASI STOK SEBELUM CHECKOUT
            foreach ($cart as $item) {
                $variation = $item->variation;
                if (!$variation) {
                    return back()->with('error', 'Variasi produk tidak ditemukan untuk: ' . $item->product->nama_produk);
                }

                // Cek available stock (stock - reserved_stock)
                if ($item->qty > $variation->available_stock) {
                    return back()->with('error',
                        "Stok tidak mencukupi untuk {$item->product->nama_produk} ({$variation->warna}). " .
                        "Tersedia: {$variation->available_stock}, Diminta: {$item->qty}"
                    );
                }
            }

            // Buat kode transaksi unik
            $kode_transaksi = 'TRX-' . time() . '-' . $user->id . '-' . substr(md5(rand()), 0, 6);
            
            // Hitung total harga dengan discount variasi
            $subtotal = $cart->sum(function($item) {
                $hargaAsli = $item->product->harga;
                $diskon = $item->variation ? ($item->variation->discount ?? 0) : ($item->product->discount ?? 0);
                $hargaSetelahDiskon = $diskon > 0 ? $hargaAsli - ($hargaAsli * $diskon / 100) : $hargaAsli;
                return $hargaSetelahDiskon * $item->qty;
            });
            
            // Set shipping cost berdasarkan metode pengiriman
            $shipping_cost = $request->shipping_method === 'courier' ? $request->shipping_cost : 0;
            $total_harga = $subtotal + $shipping_cost;

            // Siapkan data alamat berdasarkan metode pengiriman
            if ($request->shipping_method === 'courier') {
                $destination_city = implode(', ', [
                    $request->city_id,
                    $request->city_name,
                    $request->province,
                    $request->subdistrict,
                    $request->postal_code
                ]);
                $alamat = $request->alamat;
            } else {
                $destination_city = 'Pickup di Toko';
                $alamat = 'Pickup di Toko';
            }
            
            // Simpan data order dalam session
            $orderData = [
                'kode_transaksi' => $kode_transaksi,
                'total_qty' => $cart->sum('qty'),
                'subtotal' => $subtotal,
                'total_harga' => $total_harga,
                'shipping_cost' => $shipping_cost,
                'shipping_method' => $request->shipping_method,
                'courier' => $request->shipping_method === 'courier' ? $request->courier : null,
                'shipping_service' => $request->shipping_method === 'courier' ? $request->shipping_service : 'Pickup',
                'nama_customer' => $request->nama_customer,
                'alamat' => $alamat,
                'no_hp' => $request->no_hp,
                'destination_city' => $destination_city,
                'user_id' => $user->id,
                'items' => $cart->map(function($item) {
                    $hargaAsli = $item->product->harga;
                    $diskon = $item->variation ? ($item->variation->discount ?? 0) : ($item->product->discount ?? 0);
                    $hargaSetelahDiskon = $diskon > 0 ? $hargaAsli - ($hargaAsli * $diskon / 100) : $hargaAsli;
                    return [
                        'product_id' => $item->id_produk,
                        'variation_id' => $item->id_variation,
                        'qty' => $item->qty,
                        'harga' => $hargaAsli,
                        'discount' => $diskon,
                        'harga_setelah_diskon' => $hargaSetelahDiskon,
                        'subtotal' => $hargaSetelahDiskon * $item->qty,
                        'product_name' => $item->product->nama_produk,
                        'variation_name' => $item->variation ? $item->variation->nama_variasi : null
                    ];
                })->toArray()
            ];
            
            // Simpan data order di session
            session(['pending_order' => $orderData]);
            
            // Buat order di database terlebih dahulu
            $order = Order::create([
                'kode_transaksi' => $kode_transaksi,
                'total_qty' => $orderData['total_qty'],
                'total_harga' => $orderData['total_harga'],
                'shipping_cost' => $orderData['shipping_cost'],
                'shipping_method' => $orderData['shipping_method'],
                'courier' => $orderData['courier'],
                'shipping_service' => $orderData['shipping_service'],
                'nama_customer' => $orderData['nama_customer'],
                'alamat' => $orderData['alamat'],
                'no_hp' => $orderData['no_hp'],
                'destination_city' => $orderData['destination_city'],
                'user_id' => $orderData['user_id'],
                'status' => 'pending'
            ]);

            // Simpan order items dengan logging dan reserve stock
            foreach ($orderData['items'] as $itemData) {
                $orderItem = \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $itemData['product_id'],
                    'variation_id' => $itemData['variation_id'],
                    'qty' => $itemData['qty'],
                    'harga' => $itemData['harga'],
                    'discount' => $itemData['discount'], // Persentase discount dari variasi
                    'subtotal' => $itemData['subtotal'] // Subtotal setelah discount
                ]);

                // RESERVE STOCK untuk pending order
                $variation = \App\Models\ProductVariation::find($itemData['variation_id']);
                if ($variation) {
                    $success = $variation->reserveStock($itemData['qty']);
                    if (!$success) {
                        // Rollback jika gagal reserve stock
                        $order->delete();
                        return back()->with('error',
                            "Gagal mereservasi stok untuk {$itemData['product_name']}. " .
                            "Stok mungkin sudah habis saat proses checkout."
                        );
                    }

                    Log::info('Stock reserved', [
                        'order_id' => $order->id,
                        'variation_id' => $itemData['variation_id'],
                        'qty_reserved' => $itemData['qty'],
                        'available_stock_after' => $variation->fresh()->available_stock
                    ]);
                }

                Log::info('Order item created', [
                    'order_id' => $order->id,
                    'product_id' => $itemData['product_id'],
                    'variation_id' => $itemData['variation_id'],
                    'harga_asli' => $itemData['harga'],
                    'discount' => $itemData['discount'],
                    'subtotal' => $itemData['subtotal']
                ]);
            }

            // Hapus cart setelah order berhasil dibuat
            \App\Models\Cart::where('id_user', $user->id)->delete();

            // Redirect langsung ke halaman pembayaran Midtrans
            return redirect()->route('midtrans.payment', $order->id);

        } catch (\Exception $e) {
            Log::error('Checkout error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memproses checkout: ' . $e->getMessage());
        }
    }

    public function ordersIndex()
    {
        $user = Auth::user();
        $orders = Order::with(['items', 'payment'])
                 ->where('user_id', $user->id)
                 ->orderBy('created_at', 'desc')
                 ->get();
        return view('pelanggan.page.orders', ['title' => 'orders', 'orders' => $orders]);
    }

}
