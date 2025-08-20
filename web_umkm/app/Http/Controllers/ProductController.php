<?php

namespace App\Http\Controllers;

use App\Models\Product;
// use Illuminate\Console\View\Components\Alert;
use Illuminate\Http\Request;
use App\Models\ProductVariation;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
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
        });
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!in_array(Auth::user()->level, ['Admin', 'SuperAdmin'])) {
            abort(403, 'Unauthorized');
        }
        
        $query = Product::with('variations');
        

        // Filter pencarian
        $query->when($request->filled('search'), function ($query) use ($request) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%')
                  ->orWhere('kategori', 'like', '%' . $request->search . '%')
                  ->orWhere('model', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
        });

        // Filter kategori
        $query->when($request->filled('kategori'), function ($query) use ($request) {
            $query->where('kategori', $request->kategori);
        });

        // Ambil per_page dari request, default 10
        $perPage = $request->input('per_page', 10);

        $products = $query->paginate($perPage)->appends($request->all());

        // Ambil daftar kategori unik
        $categories = Product::select('kategori')->distinct()->pluck('kategori');

        return view('admin.product.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.product.addModal',['title'=>'Tambah Data Produk']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'model' => 'required|string|max:255',
            'berat' => 'required|numeric',
            'deskripsi' => 'required|string',
            'warna.*' => 'required|string|max:255',
            'foto.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'stock.*' => 'required|integer|min:0',
            'discount.*' => 'required|integer|min:0|max:100',
        ], [
            'kategori.required' => 'Kategori wajib dipilih!',
            'stock.*.required' => 'Status wajib dipilih!',
            'foto.*.image' => 'Foto harus berupa file gambar (jpeg, png, jpg)!',
            'foto.*.max' => 'Foto harus berukuran maksimal 2MB!',
            'discount.*.required' => 'Diskon wajib diisi!',
            'discount.*.min' => 'Diskon minimal 0%',
            'discount.*.max' => 'Diskon maksimal 100%',
        ]);

        // Penyimpanan data produk utama
        $product = new Product();
        $product->nama_produk  = $request->nama_produk;
        $product->kategori     = $request->kategori;
        $product->harga        = $request->harga;
        $product->model        = $request->model;
        $product->berat        = $request->berat;
        $product->deskripsi    = $request->deskripsi;
        $product->save();

        // Penyimpanan data variasi produk
        foreach ($request->warna as $index => $warna) {
            $variation = new ProductVariation();
            $variation->product_id = $product->id;
            $variation->warna = $warna;
            $variation->stock = $request->stock[$index];
            $variation->discount = $request->discount[$index];

            if ($request->hasFile('foto') && isset($request->foto[$index])) {
                $photo = $request->foto[$index];
                $filename = date('ymd') . '_' . $photo->getClientOriginalName();
                $photo->move(public_path('storage/product'), $filename);
                $variation->foto = $filename;
            }

            $variation->save();
        }

        Alert::success('Data berhasil disimpan', 'success');
        return redirect()->route('product');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product, $id)
    {
        $products= product::findOrFail($id);
        return view('admin.product.showModal',['title'=>'Show Data Produk',
        'data' =>$products])->render();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product, $id)
    {
        $product = Product::with('variations')->findOrFail($id);
        return view('admin.product.editModal',
        ['title' => 'Edit Produk', 'data' => $product]);
    }

    /**
     * Show the quick edit modal for customer view.
     */
    public function quickEdit($id)
    {
        // Check if user is admin/superadmin
        if (!in_array(Auth::user()->level, ['Admin', 'SuperAdmin'])) {
            abort(403, 'Unauthorized');
        }

        $product = Product::with('variations')->findOrFail($id);
        return view('pelanggan.partials.quickEditModal',
        ['title' => 'Quick Edit Produk', 'data' => $product])->render();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'model' => 'required|string|max:255',
            'berat' => 'required|numeric',
            'deskripsi' => 'required|string',
            'warna.*' => 'required|string|max:255',
            'foto.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'stock.*' => 'required|integer| min:0',
            'discount.*' => 'required|integer|min:0|max:100',
        ], [
            'kategori.required' => 'Kategori wajib dipilih!',
            'stock.*.required' => 'Status wajib dipilih!',
            'foto.*.image' => 'Foto harus berupa file gambar (jpeg, png, jpg)!',
            'foto.*.max' => 'Foto harus berukuran maksimal 2MB!',
            'discount.*.required' => 'Diskon wajib diisi!',
            'discount.*.min' => 'Diskon minimal 0%',
            'discount.*.max' => 'Diskon maksimal 100%',
        ]);

        // Update data produk utama
        $product = Product::findOrFail($id);
        $product->nama_produk  = $request->nama_produk;
        $product->kategori     = $request->kategori;
        $product->harga        = $request->harga;
        $product->model        = $request->model;
        $product->berat        = $request->berat;
        $product->deskripsi    = $request->deskripsi;
        $product->save();

        // Simpan informasi variasi lama (by warna dan id)
        $existingVariations = $product->variations->keyBy('id');
        $usedVariationIds = [];

        // Update atau tambah variasi
        foreach ($request->warna as $index => $warna) {
                $variationId = $request->variation_id[$index] ?? null;
                $variation = $variationId ? $existingVariations[$variationId] ?? null : null;
            if ($variation) {
                // Update variasi lama
                $variation->warna = $warna;
                $variation->stock = $request->stock[$index];
                $variation->discount = $request->discount[$index];

                // === FOTO: upload baru atau pakai lama ===
                if ($request->hasFile('foto.' . $index)) {
                    $photo = $request->file('foto.' . $index);
                    $filename = date('ymd') . '_' . $photo->getClientOriginalName();
                    $photo->move(public_path('storage/product'), $filename);
                    $variation->foto = $filename;
                } else {
                    // Pakai foto lama dari input hidden
                    if (isset($request->foto_lama[$index])) {
                        $variation->foto = $request->foto_lama[$index];
                    }
                }

                $variation->save();
                $usedVariationIds[] = $variation->id;
            } else {
                // Tambah variasi baru
                $variation = new ProductVariation();
                $variation->product_id = $product->id;
                $variation->warna = $warna;
                $variation->stock = $request->stock[$index];
                $variation->discount = $request->discount[$index];

                // === FOTO: variasi baru WAJIB upload foto ===
                if ($request->hasFile('foto.' . $index)) {
                    $photo = $request->file('foto.' . $index);
                    $filename = date('ymd') . '_' . $photo->getClientOriginalName();
                    $photo->move(public_path('storage/product'), $filename);
                    $variation->foto = $filename;
                } else {
                    // Jika tidak upload foto pada variasi baru, bisa return error/validasi
                    return back()->withErrors(['foto.' . $index => 'Foto variasi baru wajib diupload!']);
                }

                $variation->save();
                $usedVariationIds[] = $variation->id;
            }
        }

        // Hapus variasi yang tidak ada di input, tapi hanya jika belum pernah dipakai di order item
        $toDelete = $product->variations->whereNotIn('id', $usedVariationIds);
        foreach ($toDelete as $variation) {
            $orderItemCount = \App\Models\OrderItem::where('variation_id', $variation->id)->count();
            if ($orderItemCount == 0) {
                $variation->delete();
            }
        }

        Alert::success('Data berhasil diperbarui', 'success');
        return redirect()->route('product');
    }

    /**
     * Quick update for customer view modal.
     */
    public function quickUpdate(Request $request, $id)
    {
        // Check if user is admin/superadmin
        if (!in_array(Auth::user()->level, ['Admin', 'SuperAdmin'])) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'deskripsi' => 'required|string',
            'warna.*' => 'required|string|max:255',
            'stock.*' => 'required|integer|min:0',
            'discount.*' => 'required|integer|min:0|max:100',
        ]);

        // Update data produk utama
        $product = Product::findOrFail($id);
        $product->nama_produk = $request->nama_produk;
        $product->kategori = $request->kategori;
        $product->harga = $request->harga;
        $product->deskripsi = $request->deskripsi;
        $product->save();

        // Update variasi yang ada
        if ($request->has('variation_id')) {
            foreach ($request->variation_id as $index => $variationId) {
                $variation = ProductVariation::find($variationId);
                if ($variation && $variation->product_id == $product->id) {
                    $variation->warna = $request->warna[$index];
                    $variation->stock = $request->stock[$index];
                    $variation->discount = $request->discount[$index];
                    $variation->save();
                }
            }
        }

        Alert::success('Produk berhasil diperbarui!', 'success');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product, $id)
    {
     $products = Product::findOrFail($id);
     $products->delete();
     Alert::success('Data berhasil dihapus', 'success');
     return redirect()->route('product')->with('success', 'Struktur item was deletd successfully!');
    }
 
}
