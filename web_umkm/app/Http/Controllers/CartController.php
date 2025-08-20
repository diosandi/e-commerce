<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\Cart;
use App\Models\ProductVariation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class CartController extends Controller
{
    public function viewCart(Request $request)
    {
        if (!Auth::check()) {
            // Kembalikan partial blade khusus guest untuk cart drawer
            return view('pelanggan.page.partials.cart_drawer')->render();
        }

        if (Auth::user()->level !== 'User') {
            // Untuk admin, kembalikan cart drawer dengan pesan admin mode
            $cart = collect(); // Empty collection
            return view('pelanggan.page.partials.cart_drawer', ['cart' => $cart])->render();
        }

        $cart = Cart::with(['product', 'variation'])->where('id_user', Auth::id())->get();
        return view('pelanggan.page.partials.cart_drawer', ['cart' => $cart])->render();
    }

    public function addToCart(Request $request, $id)
{
    try {
        if (!Auth::check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda harus login terlebih dahulu'
                ]);
            }
            Alert::error('Anda harus login terlebih dahulu');
            return redirect()->route('login');
        }
        else if (Auth::user()->level !== 'User') {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin Mode: Fitur keranjang dinonaktifkan untuk menjaga integritas data.'
                ]);
            }
            Alert::info('Admin Mode', 'Anda sedang dalam mode admin. Fitur keranjang dinonaktifkan untuk menjaga integritas data.');
            return redirect()->back();
        }

        $product = Product::findOrFail($id);

        // Ambil varian produk berdasarkan variation_id atau warna
        if ($request->has('variation_id')) {
            $variation = $product->variations()->where('id', $request->variation_id)->first();
        } else {
            $variation = $product->variations()->where('warna', $request->warna)->first();
        }

        if (!$variation) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Variasi produk tidak ditemukan!'
                ]);
            }
            Alert::error('Gagal', 'Variasi produk tidak ditemukan!');
            return redirect()->back();
        }

        // Cek stok produk
        if ($variation->stock <= 0) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, stok produk tidak tersedia!'
                ]);
            }
            Alert::error('Gagal', 'Maaf, stok produk tidak tersedia!');
            return redirect()->back();
        }

        // Get quantity from request (support both 'qty' and 'quantity')
        $requestedQty = $request->qty ?? $request->quantity ?? 1;

        // Hitung harga satuan berdasarkan diskon variasi
    $hargaSatuan = $product->harga;
        if ($variation->discount > 0) {
            $hargaSatuan = $variation->getDiscountedPrice();
    }

    // Periksa apakah produk dengan varian ini sudah ada di keranjang
    $cart = Cart::where('id_user', Auth::id())
                ->where('id_produk', $id)
                ->where('id_variation', $variation->id)
                ->first();

    if ($cart) {
            // Jika produk sudah ada, cek apakah penambahan melebihi stok
            $newQty = $cart->qty + $requestedQty;
            if ($newQty > $variation->stock) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Jumlah yang diminta melebihi stok yang tersedia!'
                    ]);
                }
                Alert::error('Gagal', 'Jumlah yang diminta melebihi stok yang tersedia!');
                return redirect()->back();
            }
            $cart->qty = $newQty;
        $cart->save();
    } else {
        // Jika produk belum ada, tambahkan ke keranjang
        Cart::create([
            'id_user' => Auth::id(),
            'id_produk' => $id,
            'id_variation' => $variation->id,
            'qty' => $requestedQty,
                'harga' => $hargaSatuan,
        ]);
    }

    // Check if it's an AJAX request
    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'cart_count' => Cart::where('id_user', Auth::id())->sum('qty')
        ]);
    }

        Alert::success('Sukses', 'Produk berhasil ditambahkan ke keranjang!');
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');

    } catch (\Exception $e) {
        Log::error('Error adding to cart: ' . $e->getMessage(), [
            'product_id' => $id,
            'user_id' => Auth::id(),
            'request_data' => $request->all()
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem'
            ]);
        }

        Alert::error('Error', 'Terjadi kesalahan sistem');
        return redirect()->back();
    }
}



    // public function removeFromCart($id)
    // {
    //     try {
    //         $cart = Cart::where('id', $id)
    //                     ->where('id_user', Auth::id())
    //                     ->firstOrFail();
            
    //     $cart->delete();

    //         if (request()->ajax()) {
    //             return response()->json([
    //                 'success' => true,
    //                 'message' => 'Produk berhasil dihapus dari keranjang'
    //             ]);
    //         }

    //         Alert::success('Sukses', 'Produk berhasil dihapus dari keranjang');
    //         return back();
    //     } catch (\Exception $e) {
    //         if (request()->ajax()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Gagal menghapus produk dari keranjang'
    //             ]);
    //         }

    //         Alert::error('Error', 'Gagal menghapus produk dari keranjang');
    //         return back();
    //     }
    // }

    public function updateQty(Request $request)
    {
        $cart = Cart::where('id', $request->id)->where('id_user', Auth::id())->firstOrFail();
        $qty = (int) $request->qty;
        if ($qty <= 0) {
            $cart->delete();
        } else {
            $cart->qty = $qty;
            $cart->save();
        }
        $cart = Cart::with(['product', 'variation'])->where('id_user', Auth::id())->get();
        return view('pelanggan.page.partials.cart_drawer', ['cart' => $cart])->render();
    }

    public function ajaxRemove($id)
    {
        $cart = Cart::where('id', $id)->where('id_user', Auth::id())->firstOrFail();
        $cart->delete();
        $cart = Cart::with(['product', 'variation'])->where('id_user', Auth::id())->get();
        // Kembalikan partial view untuk drawer
        return view('pelanggan.page.partials.cart_drawer', ['cart' => $cart])->render();
    }
}