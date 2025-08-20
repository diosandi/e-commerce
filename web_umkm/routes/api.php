<?php
use Illuminate\Http\Request;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\MidtransController;
use Illuminate\Support\Facades\Route;
use App\Models\Payment;

Route::get('/cekKota', [ShippingController::class, 'getKota'])->name('cekKota');
Route::post('/cekOngkir', [ShippingController::class, 'cekOngkir'])->name('cekOngkir');
Route::get('/daftarKurir', [ShippingController::class, 'getCouriers'])->name('daftarKurir');

// Midtrans webhook (no auth, no CSRF)
Route::post('/midtrans/notification', [MidtransController::class, 'notification'])->name('api.midtrans.notification');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/admin/pending-payments', function () {
        return Payment::where('payment_status', 'uploaded')->count();
    });
});