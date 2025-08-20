<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;

class ReviewController extends Controller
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

    // Method untuk admin melihat semua review
    public function index(Request $request)
    {
       try {
            $query = Review::with(['product', 'user', 'order', 'orderItem.variation'])
                ->orderBy('created_at', 'desc');

            if ($request->filled('rating')) {
                $query->where('rating', $request->rating);
            }
            if ($request->filled('product_id')) {
                $query->where('product_id', $request->product_id);
            }

            // Ambil semua review (tanpa paginate dulu)
            $allReviews = $query->get();

            // Group by order_id + product_id
            $grouped = $allReviews->groupBy(function($item) {
                return $item->order_id . '-' . $item->product_id;
            });

            // Untuk pagination manual (opsional, bisa pakai LengthAwarePaginator jika mau)
            $groupedReviews = $grouped->values();
            $page = request()->get('page', 1);
            $perPage = 10;
            $pagedData = $groupedReviews->slice(($page - 1) * $perPage, $perPage)->values();
            $paginated = new LengthAwarePaginator(
                $pagedData,
                $groupedReviews->count(),
                $perPage,
                $page,
                ['path' => request()->url(), 'query' => request()->query()]
            );

            $products = Product::all();

            return view('admin.reviews.index', [
                'groupedReviews' => $paginated,
                'products' => $products,
            ]);
        } catch (\Exception $e) {
            Alert::error('Error', 'Terjadi kesalahan saat memuat data review');
            return redirect()->back();
        }
    }

    // Method untuk admin melihat detail review
    public function show($id)
    {
        try {
            Log::info('Accessing review show for ID: ' . $id);

            // Ambil satu review
            $review = Review::with(['product', 'user', 'order', 'orderItem.variation'])
                        ->findOrFail($id);

            // Ambil semua review dalam group (order_id + product_id sama)
            $groupedReviews = Review::with(['product', 'user', 'order', 'orderItem.variation'])
                ->where('order_id', $review->order_id)
                ->where('product_id', $review->product_id)
                ->get();

            Log::info('Grouped reviews found: ' . $groupedReviews->count());

            return view('admin.reviews.show', compact('groupedReviews'));
        } catch (\Exception $e) {
            Log::error('Error in review show: ' . $e->getMessage());
            Alert::error('Error', 'Review tidak ditemukan');
            return redirect()->route('admin.reviews.index');
        }
    }

    // Method untuk admin membalas review
    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string|max:1000',
        ]);

        $review = Review::findOrFail($id);
        $review->reply = $request->reply;
        $review->save();

        return redirect()->back()->with('success', 'Balasan berhasil dikirim!');
    }

    // Method untuk admin menghapus review yang tidak pantas
    public function destroy($id)
    {
        try {
            Log::info('Attempting to delete review: ' . $id);
            
            $review = Review::findOrFail($id);
            
            // Hapus foto review jika ada
            if (!empty($review->photos)) {
                foreach ($review->photos as $photo) {
                    $photoPath = public_path('storage/reviews/' . $photo);
                    if (file_exists($photoPath)) {
                        unlink($photoPath);
                        Log::info('Deleted photo: ' . $photoPath);
                    }
                }
            }
            
            $review->delete();
            Log::info('Review deleted successfully');
            
            Alert::success('Berhasil', 'Review berhasil dihapus');
            return redirect()->route('admin.reviews.index');
            
        } catch (\Exception $e) {
            Log::error('Error deleting review: ' . $e->getMessage());
            Alert::error('Gagal', 'Terjadi kesalahan saat menghapus review');
            return redirect()->back();
        }
    }

    //review pelanggan
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            Log::info('Starting review store process');

            $order = Order::with(['items.product', 'items.variation'])->findOrFail($request->order_id);
            
            // Pastikan order milik user yang login
            if ($order->user_id !== Auth::id()) {
                throw new \Exception('User tidak memiliki akses ke order ini');
            }

            // Pastikan order sudah diterima/diambil dan belum diulas
            if (!in_array($order->status, ['sudah_tiba', 'sudah_diambil']) || $order->is_reviewed) {
                throw new \Exception('Order tidak dapat diulas');
            }

            // Validasi request
            $request->validate([
                'order_id' => 'required|exists:orders,id',
                'items.*.product_id' => 'required|exists:Product,id',
                'items.*.order_item_ids' => 'required|string',
                'items.*.rating' => 'required|integer|min:1|max:5',
                'items.*.review' => 'nullable|string',
                'items.*.photos.*' => 'nullable|image|mimes:jpeg,jpg,png|max:2048'
            ]);

            // Pastikan semua item yang diulas adalah bagian dari order ini
            $orderItemIds = $order->items->pluck('id')->toArray();
            
            foreach ($request->items as $productId => $reviewData) {
                $itemIds = explode(',', $reviewData['order_item_ids']);
                foreach ($itemIds as $itemId) {
                    if (!in_array($itemId, $orderItemIds)) {
                        throw new \Exception('Invalid order item');
                    }
                }
                
                $photos = [];
                // Upload foto jika ada
                if (!empty($reviewData['photos']) && is_array($reviewData['photos'])) {
                    foreach ($reviewData['photos'] as $photo) {
                        if (is_object($photo) && method_exists($photo, 'isValid') && $photo->isValid()) {
                            $filename = time() . '_' . $productId . '_' . $photo->getClientOriginalName();
                            $photo->move(public_path('storage/reviews'), $filename);
                            $photos[] = $filename;
                            Log::info('Uploaded photo: ' . $filename);
                        }
                    }
                }

                // Simpan review untuk setiap item dari produk yang sama
                foreach ($itemIds as $itemId) {
                    $reviewText = isset($reviewData['review']) && trim($reviewData['review']) !== '' ? $reviewData['review'] : null;
                    $review = Review::create([
                        'order_id' => $request->order_id,
                        'product_id' => $reviewData['product_id'],
                        'order_item_id' => $itemId,
                        'user_id' => Auth::id(),
                        'rating' => $reviewData['rating'],
                        'review' => $reviewText,
                        'photos' => $photos
                    ]);

                    Log::info('Created review:', $review->toArray());
                }
            }

            // Update status review order
            $order->is_reviewed = true;
            $order->save();
            Log::info('Updated order review status');

            DB::commit();
            Log::info('Review store process completed successfully');

            Alert::success('Berhasil', 'Terima kasih telah memberikan ulasan');
            return redirect()->route('transaksi.index');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in review store: ' . $e->getMessage());
            Alert::error('Gagal', 'Terjadi kesalahan saat menyimpan ulasan');
            return redirect()->back();
        }
    }
}
