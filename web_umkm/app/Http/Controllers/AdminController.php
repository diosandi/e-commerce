<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\cart;
use App\Models\transaksi;
use App\Models\detailTransaksi;
use App\models\pembayaran;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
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

    public function dashboard(Request $request)
    {
        if (!in_array(Auth::user()->level, ['Admin', 'SuperAdmin'])) {
            abort(403, 'Unauthorized');
        }

        // KPI Cards - hanya hitung order dengan payment berhasil
        $totalProduct = \App\Models\Product::count();
        $totalUser = \App\Models\User::count();

        // Total transaksi hanya yang payment-nya berhasil (settlement/success)
        $totalTransaksi = \App\Models\Order::whereHas('payment', function($q) {
            $q->whereIn('payment_status', ['settlement', 'success', 'verified']);
        })->count();

        // Hitung total profit dari order dengan payment berhasil (TIDAK termasuk pajak)
        // Profit = Revenue - Shipping Cost (pajak/admin fee sudah termasuk dalam selisih gross_amount vs total_harga)
        $totalProfit = \App\Models\Order::whereHas('payment', function($q) {
            $q->whereIn('payment_status', ['settlement', 'success', 'verified']);
        })->selectRaw('SUM(total_harga - shipping_cost) as total_profit')
        ->value('total_profit') ?? 0;

        // --- FILTER GRAFIK ---
        $selectedYear = $request->input('year', date('Y'));
        $selectedMonth = $request->input('month', date('m'));
        $selectedKategori = $request->input('kategori', '');
        $viewType = $request->input('view_type', 'monthly');

        // Inisialisasi years dan categories
        $years = \App\Models\Order::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        if (empty($years)) {
            $currentYear = (int)date('Y');
            $years = range($currentYear - 2, $currentYear);
        }

        $categories = \App\Models\Product::select('kategori')
            ->distinct()
            ->whereNotNull('kategori')
            ->pluck('kategori')
            ->toArray();

        // Base Query untuk data penjualan - hanya order dengan payment berhasil
        $query = \App\Models\Order::query()
            ->whereHas('payment', function($q) {
                $q->whereIn('payment_status', ['settlement', 'success', 'verified']);
            });

        if ($selectedKategori) {
            $query->whereHas('items.product', function($q) use ($selectedKategori) {
                $q->where('kategori', $selectedKategori);
            });
        }

        // Inisialisasi array data grafik
        switch($viewType) {
            case 'daily':
                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $selectedMonth, $selectedYear);
                $labels = range(1, $daysInMonth);
                $chartPenjualan = [
                    'labels' => $labels,
                    'total_orders' => array_fill(0, $daysInMonth, 0),
                    'total_sales' => array_fill(0, $daysInMonth, 0)
                ];

                $salesData = $query->whereYear('orders.created_at', $selectedYear)
                    ->whereMonth('orders.created_at', $selectedMonth)
                    ->selectRaw('
                        DAY(orders.created_at) as period,
                        COUNT(*) as total_orders,
                        COALESCE(SUM(orders.total_harga - orders.shipping_cost), 0) as total_sales
                    ')
                    ->groupBy('period')
                    ->get();
                break;

            case 'monthly':
                $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                $chartPenjualan = [
                    'labels' => $labels,
                    'total_orders' => array_fill(0, 12, 0),
                    'total_sales' => array_fill(0, 12, 0)
                ];

                $salesData = $query->whereYear('orders.created_at', $selectedYear)
                    ->selectRaw('
                        MONTH(orders.created_at) as period,
                        COUNT(*) as total_orders,
                        COALESCE(SUM(orders.total_harga - orders.shipping_cost), 0) as total_sales
                    ')
                    ->groupBy('period')
                    ->get();
                break;

            case 'yearly':
            default:
                $minYear = min($years);
                $maxYear = max($years);
                $labels = range($minYear, $maxYear);
                $chartPenjualan = [
                    'labels' => $labels,
                    'total_orders' => array_fill(0, count($labels), 0),
                    'total_sales' => array_fill(0, count($labels), 0)
                ];

                $salesData = $query->selectRaw('
                        YEAR(orders.created_at) as period,
                        COUNT(*) as total_orders,
                        COALESCE(SUM(orders.total_harga - orders.shipping_cost), 0) as total_sales
                    ')
                    ->groupBy('period')
                    ->get();
                break;
        }

        // Debug informasi
        \Illuminate\Support\Facades\Log::info('Chart Configuration:', [
            'viewType' => $viewType,
            'selectedYear' => $selectedYear,
            'selectedMonth' => $selectedMonth,
            'selectedKategori' => $selectedKategori,
            'salesData' => $salesData->toArray()
        ]);

        // Mengisi data ke array
        foreach ($salesData as $data) {
            $index = match($viewType) {
                'daily' => $data->period - 1,
                'monthly' => $data->period - 1,
                'yearly' => array_search($data->period, $labels),
                default => 0
            };

            if ($index !== false && isset($chartPenjualan['total_orders'][$index])) {
                $chartPenjualan['total_orders'][$index] = (int)$data->total_orders;
                $chartPenjualan['total_sales'][$index] = (float)$data->total_sales;
            }
        }

        // Transaksi Terbaru - hanya yang payment berhasil
        $recentTransaksi = \App\Models\Order::with(['payment'])
            ->whereHas('payment', function($q) {
                $q->whereIn('payment_status', ['settlement', 'success', 'verified']);
            })
            ->latest()
            ->take(5)
            ->get();

        // Produk Terlaris - hanya dari order dengan payment berhasil
        $bestProducts = \App\Models\OrderItem::selectRaw('product_id, SUM(qty) as total_qty')
            ->whereHas('order.payment', function($q) {
                $q->whereIn('payment_status', ['settlement', 'success', 'verified']);
            })
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->with('product')
            ->take(5)
            ->get();

        // Notifikasi pembayaran berhasil yang menunggu diproses
        $successPaymentsToProcess = \App\Models\Order::where('status', 'completed') // Status order masih completed (belum diproses)
            ->whereHas('payment', function($q) {
                $q->whereIn('payment_status', ['settlement', 'success', 'verified']);
            })
            ->count();

        // Notifikasi transaksi menunggu verifikasi (untuk manual payment)
        $pendingVerif = \App\Models\Payment::where('payment_status', 'uploaded')->count();

        // Notifikasi pembayaran pending (belum dibayar)
        $pendingPayments = \App\Models\Payment::where('payment_status', 'pending')
            ->whereHas('order', function($q) {
                $q->where('status', 'pending'); // Order masih pending
            })
            ->count();

        // Notifikasi Stok Menipis
        $lowStockProducts = \App\Models\ProductVariation::with('product')
            ->where('stock', '<=', 3)
            ->orderBy('stock', 'asc')
            ->get();

        $months = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
            '04' => 'April', '05' => 'Mei', '06' => 'Juni',
            '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        return view('admin.home', compact(
            'totalProduct', 'totalUser', 'totalTransaksi', 'totalProfit',
            'chartPenjualan', 'recentTransaksi', 'bestProducts', 'pendingVerif', 'successPaymentsToProcess',
            'pendingPayments', 'lowStockProducts', 'years', 'selectedYear', 'categories', 'selectedKategori',
            'viewType', 'months', 'selectedMonth'
        ));
    }

    /**
     * Get success payments count for AJAX
     */
    public function getSuccessPaymentsCount()
    {
        if (!in_array(\Illuminate\Support\Facades\Auth::user()->level, ['Admin', 'SuperAdmin'])) {
            return response()->json(['count' => 0]);
        }

        // Hitung order yang payment berhasil tapi status masih 'completed' (belum diproses)
        $count = \App\Models\Order::where('status', 'completed')
            ->whereHas('payment', function($q) {
                $q->whereIn('payment_status', ['settlement', 'success', 'verified']);
            })
            ->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Get pending payments count for AJAX
     */
    public function getPendingPaymentsCount()
    {
        if (!in_array(\Illuminate\Support\Facades\Auth::user()->level, ['Admin', 'SuperAdmin'])) {
            return response()->json(['count' => 0]);
        }

        // Hitung payment yang masih pending
        $count = \App\Models\Payment::where('payment_status', 'pending')
            ->whereHas('order', function($q) {
                $q->where('status', 'pending');
            })
            ->count();

        return response()->json(['count' => $count]);
    }


    // public function adminIndex(Request $request)
    // {
    //     $status = $request->get('status', 'all');
    //     $query = Order::with(['items', 'payment']);
        
    //     if ($status != 'all') {
    //         $query->where('status', $status);
    //     }
        
    //     $orders = $query->orderBy('created_at', 'desc')->get();
        
    //     return view('admin.transaksi.index', [
    //         'orders' => $orders,
    //         'status' => $status
    //     ]);
    // }
}
