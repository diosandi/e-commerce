<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Support\Facades\Log; 
use App\Models\Product;
use App\Models\customer;
use App\models\pembayaran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\cart;
use App\Models\transaksi;
use App\Models\detailTransaksi;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PelangganController extends Controller
{

    public function index()
    {
        $products = Product::with(['variations' => function($query) {
            $query->orderBy('discount', 'desc');
        }, 'reviews'])->get()->groupBy('kategori');
        $banners = Banner::all();

        // Notifikasi untuk user yang login
        $successPaymentsCount = 0;
        if (Auth::check()) {
            // Hitung order user yang payment berhasil tapi status masih 'completed' (belum diproses)
            $successPaymentsCount = \App\Models\Order::where('user_id', Auth::id())
                ->where('status', 'completed') // Status order masih completed (belum diproses)
                ->whereHas('payment', function($q) {
                    $q->whereIn('payment_status', ['settlement', 'success', 'verified']);
                })
                ->count();
        }

        return view('pelanggan.page.home', [
            'title' => 'home',
            'products' => $products,
            'banners' => $banners,
            'successPaymentsCount' => $successPaymentsCount
        ]);
    }

    // Search
    public function searchSuggestion(Request $request)
    {
        $query = $request->get('q');
        $suggestions = [];

        if (strlen($query) >= 2) {
            // Cari berdasarkan nama produk
            $products = Product::where('nama_produk', 'like', '%' . $query . '%')
                ->limit(5)
                ->get(['id', 'nama_produk', 'kategori', 'model']);

            foreach ($products as $product) {
                $suggestions[] = [
                    'type' => 'product',
                    'id' => $product->id,
                    'text' => $product->nama_produk,
                    'category' => $product->kategori,
                    'model' => $product->model,
                    'url' => route('products.show', $product->id)
                ];
            }

            // Cari berdasarkan kategori
            $categories = Product::select('kategori')
                ->where('kategori', 'like', '%' . $query . '%')
                ->distinct()
                ->limit(3)
                ->pluck('kategori');

            foreach ($categories as $category) {
                $productCount = Product::where('kategori', $category)->count();
                $suggestions[] = [
                    'type' => 'category',
                    'text' => $category,
                    'count' => $productCount,
                    'url' => route('shop', ['kategori' => $category])
                ];
            }

            // Cari berdasarkan model
            $models = Product::select('model', 'kategori')
                ->where('model', 'like', '%' . $query . '%')
                ->distinct()
                ->limit(3)
                ->get();

            foreach ($models as $model) {
                $productCount = Product::where('model', $model->model)->count();
                $suggestions[] = [
                    'type' => 'model',
                    'text' => $model->model,
                    'category' => $model->kategori,
                    'count' => $productCount,
                    'url' => route('shop', ['model' => [$model->model]])
                ];
            }
        }

        return response()->json([
            'suggestions' => $suggestions,
            'query' => $query,
            'total' => count($suggestions)
        ]);
    }

    public function show($id)
    {
        $product = Product::with(['variations' => function($query) {
            $query->orderBy('discount', 'desc');
        }, 'reviews.user'])->findOrFail($id);
        return view('pelanggan.page.show', ['title' => 'Show Produk', 'product' => $product]);
    }

    public function shop(Request $request)
    {
        $query = Product::with(['variations' => function($query) {
            $query->orderBy('discount', 'desc');
        }, 'reviews']);

        // Simpan parameter pencarian untuk ditampilkan di view
        $searchTerm = null;
        $hasFilters = false;

        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
            $hasFilters = true;
        }

        if ($request->has('kategori') && !empty($request->kategori)) {
            $query->where('kategori', $request->kategori);
            $hasFilters = true;
        }

        if ($request->has('model') && !empty($request->model)) {
            $query->whereIn('model', $request->model);
            $hasFilters = true;
        }

        if ($request->has('harga_min') && !empty($request->harga_min)) {
            $query->where('harga', '>=', $request->harga_min);
            $hasFilters = true;
        }

        if ($request->has('harga_max') && !empty($request->harga_max)) {
            $query->where('harga', '<=', $request->harga_max);
            $hasFilters = true;
        }

        $data = $query->paginate(12);
        $categories = Product::select('kategori')->distinct()->pluck('kategori')->toArray();
        $models = Product::select('model', 'kategori')->distinct()->get();

        return view('pelanggan.page.shop', [
            'title' => 'Show Produk',
            'data' => $data,
            'categories' => $categories,
            'models' => $models,
            'searchTerm' => $searchTerm,
            'hasFilters' => $hasFilters
        ]);
    }

    public function contact()
    {
        return view('pelanggan.page.contact',['title'=>'contact',]);
    }

    /**
     * Get payment notification count for AJAX
     */
    public function getPaymentNotificationCount()
    {
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }

        // Hitung order user yang payment berhasil tapi status masih 'completed' (belum diproses)
        $count = \App\Models\Order::where('user_id', Auth::id())
            ->where('status', 'completed') // Status order masih completed (belum diproses)
            ->whereHas('payment', function($q) {
                $q->whereIn('payment_status', ['settlement', 'success', 'verified']);
            })
            ->count();

        return response()->json(['count' => $count]);
    }

    public function compare()
    {
        $compare = session()->get('compare', []);
        // Load variations relationship dan urutkan berdasarkan diskon tertinggi
        $compare = collect($compare)->map(function($product) {
            return Product::with(['variations' => function($query) {
                $query->orderBy('discount', 'desc');
            }])->find($product->id);
        })->take(2)->all();
        
        return view('pelanggan.page.compare', ['title' => 'Compare Produk', 'compare' => $compare]);
    }

    public function addToCompare($id)
    {
        $product = Product::with(['variations' => function($query) {
            $query->orderBy('discount', 'desc');
        }])->find($id);
        
        $compare = session()->get('compare', []);

        if (!in_array($product->id, array_column($compare, 'id'))) {
            $compare[] = $product;
            session()->put('compare', $compare);
        }

        Alert::success('Produk berhasil ditambahkan ke compare');
        return redirect()->route('compare');
    }

    public function removeFromCompare($id)
    {
        $compare = session()->get('compare', []);
        $compare = array_filter($compare, function($product) use ($id) {
            return $product->id != $id;
        });
        session()->put('compare', $compare);
        Alert::success('Produk berhasil dihapus dari compare');
        return redirect()->route('compare');
    }

    public function clearCompare()
    {
        session()->forget('compare');
        Alert::success('Semua produk berhasil dihapus dari compare');
        return redirect()->route('compare');
    }

};
   