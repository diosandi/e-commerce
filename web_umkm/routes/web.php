<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\ShippingController;


use App\Http\Controllers\Admin\PaymentManagementController;
use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\Customer\PaymentProofController;
use App\Http\Controllers\ReviewController;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[PelangganController::class,'index'])->name('menuhome');
Route::get('/products/{id}', [PelangganController::class, 'show'])->name('products.show');
Route::get('/product/{id}', [PelangganController::class, 'show'])->name('product.detail'); // Alias untuk konsistensi
Route::get('/shop', [PelangganController::class, 'shop'])->name('shop');
Route::get('/contact', [PelangganController::class, 'contact'])->name('contact');
Route::get('/search-suggestion', [PelangganController::class, 'searchSuggestion'])->name('search.suggestion');
Route::get('/payment-notification-count', [PelangganController::class, 'getPaymentNotificationCount'])->name('payment.notification.count')->middleware('auth');

Route::post('/add-to-compare/{id}', [PelangganController::class, 'addToCompare'])->name('addToCompare');
Route::delete('/remove-from-compare/{id}', [PelangganController::class, 'removeFromCompare'])->name('removeFromCompare');
Route::delete('/clear-compare', [PelangganController::class, 'clearCompare'])->name('clearCompare');
Route::get('/compare', [PelangganController::class, 'compare'])->name('compare');

// Route::get('/checkout', [PelangganController::class, 'checkout'])->name('checkout');
// Route::post('/checkout/proses/{id}', [PelangganController::class, 'checkoutProses'])->name('checkout.product');
// Route::post('/checkout', [PelangganController::class, 'simpanPembayaran'])->name('pembayaran.proses');
// Route::get('/pembayaran/{idTransaksi}', [PelangganController::class, 'showPembayaran'])->name('pembayaran.show');

Route::post('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('addToCart');
Route::get('/cart', [CartController::class, 'viewCart'])->name('viewCart');
// AJAX cart operations
Route::post('/cart/update-qty', [CartController::class, 'updateQty'])->name('cart.updateQty');
Route::delete('/cart/ajax-remove/{id}', [CartController::class, 'ajaxRemove'])->name('cart.ajaxRemove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout'); 
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store'); 

// Shipping API routes - move to API route file if not already
Route::get('/api/cekKota', [ShippingController::class, 'getKota'])->name('cekKota');
Route::post('/api/cekOngkir',[ShippingController::class,'cekOngkir'])->name('cekOngkir');
Route::get('/api/daftarKurir', [ShippingController::class, 'getCouriers'])->name('daftarKurir');

// Customer Payment Routes
Route::middleware('auth')->group(function () {


    // Midtrans Payment Routes
    Route::get('/midtrans/payment/{order_id}', [\App\Http\Controllers\MidtransController::class, 'showPayment'])->name('midtrans.payment');
    Route::post('/midtrans/update-payment-details/{order_id}', [\App\Http\Controllers\MidtransController::class, 'updatePaymentDetails'])->name('midtrans.update-payment-details');


    Route::get('/midtrans/retry/{order_id}', [\App\Http\Controllers\MidtransController::class, 'retryPayment'])->name('midtrans.retry');




    // Transaction routes
    Route::get('/transactions', [PaymentProofController::class, 'transaksiIndex'])->name('transaksi.index');
    Route::get('/transaction/{id}', [PaymentProofController::class, 'showTransaction'])->name('transaction.detail');
    Route::get('/transaction/{id}/check-status', [PaymentProofController::class, 'checkStatus'])->name('transaction.check-status');
    Route::post('/transaction/{id}/confirm-arrival', [PaymentProofController::class, 'confirmArrival'])->name('transaction.confirm-arrival');
    Route::post('/transaction/confirm-pickup/{id}', [PaymentProofController::class, 'confirmPickup'])->name('transaction.confirm-pickup');
});

// Midtrans Callback Routes (no auth required)
Route::post('/midtrans/notification', [\App\Http\Controllers\MidtransController::class, 'notification'])->name('midtrans.notification')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
Route::get('/payment/finish', [\App\Http\Controllers\MidtransController::class, 'finish'])->name('payment.finish');
Route::get('/payment/unfinish', [\App\Http\Controllers\MidtransController::class, 'unfinish'])->name('payment.unfinish');
Route::get('/payment/error', [\App\Http\Controllers\MidtransController::class, 'error'])->name('payment.error');

// Test/Debug routes - DISABLED for security (uncomment only for debugging)
// Route::get('/test-webhook/{orderId}', [\App\Http\Controllers\MidtransController::class, 'testWebhook'])->name('test.webhook');
// Route::get('/test-payment-success/{orderId}', [\App\Http\Controllers\MidtransController::class, 'testPaymentSuccess'])->name('test.payment.success');
// Route::get('/fix-payment/{orderId}', [\App\Http\Controllers\MidtransController::class, 'quickFixPayment'])->name('fix.payment');

// Additional Midtrans Routes (with auth)
Route::middleware('auth')->group(function () {
    Route::get('/midtrans/check-status/{order_id}', [\App\Http\Controllers\MidtransController::class, 'checkStatus']);
    Route::post('/midtrans/cancel/{order_id}', [\App\Http\Controllers\MidtransController::class, 'cancelOrder'])->name('midtrans.cancel');
});

// Admin/Cron Routes for Order Management - DISABLED for security
// Route::get('/admin/expire-old-orders', [\App\Http\Controllers\MidtransController::class, 'expireOldOrders'])->name('admin.expire-orders');

// Test/Debug Routes - ENABLED for development/testing
Route::post('/test/simulate-payment-success/{order_id}', [\App\Http\Controllers\MidtransController::class, 'simulatePaymentSuccess'])->name('test.simulate-payment-success')->middleware('auth');
Route::post('/midtrans/simulate-success/{order_id}', [\App\Http\Controllers\MidtransController::class, 'simulatePaymentSuccess'])->name('midtrans.simulate-success')->middleware('auth');
Route::post('/midtrans/simulate-pending/{order_id}', [\App\Http\Controllers\MidtransController::class, 'simulatePaymentPending'])->name('midtrans.simulate-pending')->middleware('auth');



// Admin routes group
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Banner management
    Route::get('/banners/index', [BannerController::class, 'index'])->name('banners.index');
    Route::post('/banners', [BannerController::class, 'store'])->name('banners.store');
    Route::get('/banners/create', [BannerController::class, 'create'])->name('banners.create');
    Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy');
    Route::get('/banners/{banner}/edit', [BannerController::class, 'edit'])->name('banners.edit');
    Route::put('/banners/{banner}', [BannerController::class, 'update'])->name('banners.update');
    
    // User management
    Route::get('/users', [AuthController::class, 'indexUsers'])->name('users.index');
    Route::get('/users/create', [AuthController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AuthController::class, 'storeUser'])->name('users.store');
    Route::delete('/users/{user}', [AuthController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/users/{user}/edit', [AuthController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AuthController::class, 'updateUser'])->name('users.update');
    
    // Admin Transaksi
    // Route::get('/transaksi', [AdminController::class, 'adminIndex'])->name('transaksi.index');
    

    
    // Payment Management
    Route::get('/payments', [PaymentManagementController::class, 'index'])->name('payments.index');
    Route::get('/payments/{id}', [PaymentManagementController::class, 'show'])->name('payments.show');
    Route::get('/payments/{id}/detail', [PaymentManagementController::class, 'show'])->name('payments.detail');
    Route::post('/payments/{id}/verify', [PaymentManagementController::class, 'verify'])->name('payments.verify');
    Route::post('/payments/{id}/reject', [PaymentManagementController::class, 'reject'])->name('payments.reject');
    Route::post('/payments/{id}/cancel', [PaymentManagementController::class, 'cancel'])->name('payments.cancel');


    
    // Order Management
    Route::get('/orders', [OrderManagementController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderManagementController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/detail', [OrderManagementController::class, 'show'])->name('orders.detail');
    Route::post('/orders/{id}/process', [OrderManagementController::class, 'processOrder'])->name('orders.process');
    Route::post('/orders/{id}/ship', [OrderManagementController::class, 'shipOrder'])->name('orders.ship');
    Route::post('/orders/{id}/deliver', [OrderManagementController::class, 'deliverOrder'])->name('orders.deliver');
    Route::post('/orders/{id}/cancel', [OrderManagementController::class, 'cancelOrder'])->name('orders.cancel');
    Route::put('/orders/{id}/update-status', [OrderManagementController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('/orders/{id}/ready-pickup', [OrderManagementController::class, 'readyForPickup'])->name('orders.ready-pickup');
    Route::post('/orders/{id}/picked-up', [OrderManagementController::class, 'pickedUp'])->name('orders.picked-up');
    Route::post('/orders/repair-totals', [\App\Http\Controllers\Admin\OrderManagementController::class, 'repairOrderTotals'])->name('orders.repair-totals');
   
    
    // Dashboard
    // Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    // Review Management
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/{id}', [ReviewController::class, 'show'])->name('reviews.show');
    Route::post('/reviews/{id}/reply', [ReviewController::class, 'reply'])->name('reviews.reply');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// Auth routes
Route::get('/validate-name', [AuthController::class, 'validateName']);
Route::get('/validate-email', [AuthController::class, 'validateEmail']);
Route::get('/validate-no_hp', [AuthController::class, 'validateNoHp']);

Route::get('/login',[AuthController::class,'login'])->name('login');
Route::post('/login',[AuthController::class,'storelogin'])->name('login.aksi');
Route::get('/register',[AuthController::class,'register'])->name('register');
Route::post('/register',[AuthController::class,'storeregister'])->name('register.simpan');
Route::get('/logout',[AuthController::class,'logout'])->name('logout');
Route::get('/admin/home', [AdminController::class, 'dashboard'])->name('admin.home')->middleware('auth');
Route::get('/admin/success-payments-count', [AdminController::class, 'getSuccessPaymentsCount'])->name('admin.success.payments.count')->middleware('auth');
Route::get('/admin/pending-payments-count', [AdminController::class, 'getPendingPaymentsCount'])->name('admin.pending.payments.count')->middleware('auth');

// Product management
Route::get('/admin/Product/index',[ProductController::class,'index'])->name('product')->middleware('auth');
Route::get('/addModal',[ProductController::class,'create'])->name('addModal')->middleware('auth');
Route::post('/addData',[ProductController::class,'store'])->name('addData')->middleware('auth');
Route::get('/editModal/{id}',[ProductController::class,'edit'])->name('editModal')->middleware('auth');
Route::get('/quickEditModal/{id}',[ProductController::class,'quickEdit'])->name('quickEditModal')->middleware('auth');
Route::put('/updateData/{id}',[ProductController::class,'update'])->name('updateData')->middleware('auth');
Route::put('/quickUpdateData/{id}',[ProductController::class,'quickUpdate'])->name('quickUpdateData')->middleware('auth');
Route::delete('/deleteData/{id}',[ProductController::class, 'destroy'])->name('deleteData')->middleware('auth');
Route::get('/showModal/{id}',[ProductController::class,'show'])->name('showModal')->middleware('auth');

// Legacy routes - commented out but kept for reference
// Route::get('/payment', [CheckoutController::class, 'showPayment'])->name('payment');
// Route::post('/payment', [CheckoutController::class, 'processPayment'])->name('payment.process');
// Route::post('/midtrans/notification', [CheckoutController::class, 'midtransNotification']);

// Route::get('/admin/transaksi', [AdminController::class, 'transaksiList'])->name('admin.transaksi.list');
// Route::get('/admin/orders', [AdminController::class, 'orderList'])->name('admin.orders');
// Route::put('/admin/orders/{id}/update-status', [AdminController::class, 'updateStatus'])->name('admin.updateStatus');
// Route::get('/admin/orders/{id}/detail', [AdminController::class, 'orderDetail'])->name('admin.orderDetail');
// Route::get('/admin/payments/{id}/detail', [AdminController::class, 'paymentDetail'])->name('admin.payment.detail');
// Route::get('/admin/midtrans-transactions', [AdminController::class, 'midtransTransactions'])->name('admin.midtrans');
// Review routes
Route::post('/review/store', [ReviewController::class, 'store'])->name('review.store')->middleware('auth');

use Illuminate\Support\Facades\Broadcast;

Route::post('/broadcasting/auth', function () {
    return Broadcast::auth(request());
})->middleware('auth');
