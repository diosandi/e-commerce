@extends('pelanggan.layout.index')

@section('content')
<style>
.transaksi-card {
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    background: #fff;
    margin-bottom: 24px;
    padding: 24px 20px;
    position: relative;
}
.transaksi-card .badge {
    font-size: 1rem;
    padding: 6px 16px;
    border-radius: 8px;
}
.transaksi-card .btn {
    border-radius: 8px;
}
.transaksi-card .transaksi-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 12px;
}
.transaksi-card .transaksi-header .fa {
    font-size: 1.5rem;
    color: #d63384;
}
.transaksi-card .transaksi-body {
    display: flex;
    gap: 16px;
    align-items: flex-start;
}
.transaksi-card .transaksi-info {
    flex: 1;
}
.transaksi-card .transaksi-total {
    min-width: 160px;
    text-align: right;
}
.transaksi-card .transaksi-actions {
    margin-top: 16px;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}
.transaksi-status-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background:#fadadd;
    color: #fff;
    border-radius: 12px;
    padding: 18px 12px 10px 12px;
    margin-bottom: 32px;
    overflow-x: auto;
}
.transaksi-status-bar a {
    flex: 1;
    text-align: center;
    color:black;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
    padding: 0 6px;
}
.transaksi-status-bar a.active, .transaksi-status-bar a:hover {
    color: #d63384;
}
.transaksi-status-bar .icon-status {
    display: block;
    font-size: 2.1rem;
    margin-bottom: 4px;
}
.transaksi-status-bar .icon-status-bayar { color: #d63384; }
.transaksi-status-bar .icon-status-diproses { color: #a259c6; }
.transaksi-status-bar .icon-status-dikirim { color: #00bcd4; }
.transaksi-status-bar .icon-status-sudah-tiba { color: #4caf50; }
.transaksi-status-bar .icon-status-ulasan { color: #ffc107; }

.payment-status {
    padding: 10px 15px;
    border-radius: 8px;
    background-color: #f8f9fa;
    margin-bottom: 15px;
    font-size: 0.95rem;
}
.payment-status.uploaded {
    background-color: #e3f2fd;
    border-left: 4px solid #2196f3;
}
.payment-status.verified {
    background-color: #e8f5e9;
    border-left: 4px solid #4caf50;
}
.payment-status.pending {
    background-color: #fff8e1;
    border-left: 4px solid #ffc107;
}
.tracking-info {
    padding: 15px;
    border-radius: 8px;
    background-color: #e3f2fd;
    margin-top: 15px;
}

.rating-stars {
    display: flex;
    gap: 10px;
}

.rating-stars .form-check {
    margin: 0;
}

.rating-stars .form-check-input {
    margin-top: 0.2rem;
}

.rating-stars .mdi-star {
    font-size: 1.2rem;
}

/* Enhanced Rating Stars Styling */
.rating-star-label:hover {
    transform: translateY(-2px) scale(1.05);
    border-color: #E91E63 !important;
    background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%) !important;
    box-shadow: 0 4px 12px rgba(233, 30, 99, 0.2) !important;
}

.rating-star-label:hover .mdi-star {
    color: #FFD700 !important;
    transform: scale(1.1);
}

.rating-stars input[type="radio"]:checked + .rating-star-label {
    border-color: #E91E63 !important;
    background: linear-gradient(135deg, #E91E63 0%, #AD1457 100%) !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(233, 30, 99, 0.3) !important;
}

.rating-stars input[type="radio"]:checked + .rating-star-label .mdi-star {
    color: #FFD700 !important;
    transform: scale(1.2);
    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.rating-stars input[type="radio"]:checked + .rating-star-label span {
    color: white !important;
    font-weight: 700 !important;
}

/* Animasi untuk bintang rating */
.rating-stars .form-check:hover .mdi-star,
.rating-stars .form-check-input:checked ~ .form-check-label .mdi-star {
    transform: scale(1.2);
    transition: transform 0.2s;
}

.badge.bg-pickup {
    background-color: #9c27b0;
}
.badge.bg-pickup-ready {
    background-color: #673ab7;
}
.badge.bg-pickup-complete {
    background-color: #4caf50;
}

.icon-status-pickup {
    color: #9c27b0;
}

.pickup-info {
    padding: 15px;
    border-radius: 8px;
    background-color: #f3e5f5;
    margin-top: 15px;
    border-left: 4px solid #9c27b0;
}

/* Responsive Rating Stars */
@media (max-width: 768px) {
    .rating-stars-container {
        padding: 12px !important;
    }

    .rating-stars {
        gap: 6px !important;
    }

    .rating-star-label {
        padding: 6px 8px !important;
        min-width: 50px !important;
    }

    .rating-star-icon {
        font-size: 1.5rem !important;
    }

    .rating-star-number {
        font-size: 0.7rem !important;
    }

    .rating-instruction {
        font-size: 0.8rem !important;
    }
}

@media (max-width: 576px) {
    .transaksi-status-bar {
        /* flex-direction: column; */  /* HAPUS atau KOMENTARI baris ini */
        gap: 8px;
        padding: 10px 4px 4px 4px;
        font-size: 0.95rem;
        overflow-x: auto; /* Pastikan ini ada agar bisa scroll ke samping */
    }
    .transaksi-status-bar a {
        padding: 6px 0;
        font-size: 0.98rem;
        min-width: 90px; /* Tambahkan agar tiap menu tidak terlalu sempit */
    }
    .transaksi-card {
        padding: 14px 8px;
    }
    .transaksi-card .transaksi-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
        font-size: 0.98rem;
    }
    .transaksi-card .transaksi-body {
        flex-direction: column;
        gap: 8px;
        align-items: stretch;
    }
    .transaksi-card .transaksi-total {
        text-align: left;
        margin-top: 8px;
    }
    .transaksi-actions {
        flex-direction: column;
        gap: 8px;
    }
    .tracking-info, .pickup-info {
        font-size: 0.98rem;
        padding: 10px;
    }
    .modal-dialog {
        max-width: 98vw;
        margin: 0.5rem auto;
    }
    .modal-content {
        font-size: 0.98rem;
    }
    .transaksi-card img {
        width: 60px !important;
        height: 60px !important;
    }

    /* Enhanced mobile rating stars */
    .rating-stars-container {
        padding: 10px !important;
    }

    .rating-stars {
        gap: 4px !important;
        justify-content: space-between !important;
    }

    .rating-item {
        flex: 1;
        max-width: 18%;
    }

    .rating-star-label {
        padding: 6px 4px !important;
        min-width: auto !important;
        width: 100%;
    }

    .rating-star-icon {
        font-size: 1.3rem !important;
    }

    .rating-star-number {
        font-size: 0.65rem !important;
        margin-top: 2px !important;
    }

    .rating-instruction {
        font-size: 0.75rem !important;
        margin-top: 6px !important;
    }
}

@media (max-width: 480px) {
    /* Extra small screens - compact rating */
    .rating-stars-container {
        padding: 8px !important;
    }

    .rating-stars {
        gap: 2px !important;
    }

    .rating-item {
        flex: 1;
        max-width: 19%;
    }

    .rating-star-label {
        padding: 4px 2px !important;
        border-radius: 6px !important;
    }

    .rating-star-icon {
        font-size: 1.1rem !important;
    }

    .rating-star-number {
        font-size: 0.6rem !important;
        margin-top: 1px !important;
    }

    .rating-instruction {
        font-size: 0.7rem !important;
        margin-top: 4px !important;
    }

    /* Compact modal body for small screens */
    .modal-body {
        padding: 15px !important;
    }

    .card-body {
        padding: 15px !important;
    }

    .product-image-container img {
        width: 70px !important;
        height: 70px !important;
    }
}

/* Perbaikan agar gambar tidak keluar dari card */
.transaksi-card img {
    max-width: 100%;
    height: auto;
}
</style>

<div class="container mt-5">
    <h4 class="mb-4">Transaksi</h4>
    
    <div class="transaksi-status-bar mb-4">
        <a href="{{ route('transaksi.index', ['status' => 'all']) }}" class="{{ request('status') == 'all' || !request('status') ? 'active' : '' }}">
            <span class="icon-status mdi mdi-view-list"></span>
            Semua
        </a>
        <a href="{{ route('transaksi.index', ['status' => 'pending']) }}" class="{{ request('status') == 'pending' ? 'active' : '' }}">
            <span class="icon-status icon-status-bayar mdi mdi-cash-multiple"></span>
            Bayar
        </a>
        <a href="{{ route('transaksi.index', ['status' => 'completed']) }}" class="{{ request('status') == 'completed' ? 'active' : '' }}">
            <span class="icon-status icon-status-bayar mdi mdi-check-circle-outline"></span>
            Sudah Bayar
        </a>
        <a href="{{ route('transaksi.index', ['status' => 'diproses']) }}" class="{{ request('status') == 'diproses' ? 'active' : '' }}">
            <span class="icon-status icon-status-diproses mdi mdi-package-variant-closed"></span>
            Diproses
        </a>
        <a href="{{ route('transaksi.index', ['status' => 'dikirim,siap_diambil']) }}" 
           class="{{ in_array(request('status'), ['dikirim', 'siap_diambil']) || request('status') == 'dikirim,siap_diambil' ? 'active' : '' }}">
            <span class="icon-status icon-status-dikirim mdi mdi-truck-fast"></span>
            <div>Dikirim/<br>Siap Diambil</div>
        </a>
        <a href="{{ route('transaksi.index', ['status' => 'sudah_tiba,sudah_diambil']) }}"
           class="{{ in_array(request('status'), ['sudah_tiba', 'sudah_diambil']) || request('status') == 'sudah_tiba,sudah_diambil' ? 'active' : '' }}">
            <span class="icon-status icon-status-sudah-tiba mdi mdi-package-variant"></span>
            Selesai
        </a>
        <a href="{{ route('transaksi.index', ['status' => 'canceled,expired']) }}"
           class="{{ in_array(request('status'), ['canceled', 'expired']) || request('status') == 'canceled,expired' ? 'active' : '' }}">
            <span class="icon-status mdi mdi-close-circle" style="color: #dc3545;"></span>
            Dibatalkan
        </a>
    </div>
    
    @if($orders->isEmpty())
        <div class="alert alert-info">Tidak ada transaksi pada status ini.</div>
    @else
        @foreach($orders as $order)
        <div class="transaksi-card">
            <div class="transaksi-header">
                <i class="fa fa-shopping-bag"></i>
                <span class="fw-bold">Belanja</span>
                @php
                    $date = \Carbon\Carbon::parse($order->payment->created_at)->setTimezone('Asia/Jakarta');
                @endphp
                <span>{{ $date->format('d M Y') }}</span>
                @php
                    // Semantic colors untuk status pesanan - konsisten dengan admin
                    $statusColors = [
                        'pending' => ['bg' => 'linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%)', 'color' => '#E65100'],
                        'completed' => ['bg' => 'linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%)', 'color' => '#1565C0'],
                        'diproses' => ['bg' => 'linear-gradient(135deg, #F3E5F5 0%, #E1BEE7 100%)', 'color' => '#7B1FA2'],
                        'dikirim' => ['bg' => 'linear-gradient(135deg, #E0F2F1 0%, #B2DFDB 100%)', 'color' => '#00695C'],
                        'siap_diambil' => ['bg' => 'linear-gradient(135deg, #E8EAF6 0%, #C5CAE9 100%)', 'color' => '#303F9F'],
                        'sudah_tiba' => ['bg' => 'linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%)', 'color' => '#2E7D32'],
                        'sudah_diambil' => ['bg' => 'linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%)', 'color' => '#2E7D32'],
                        'canceled' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828'],
                        'expired' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828'],
                    ];
                    $statusStyle = $statusColors[$order->status] ?? $statusColors['pending'];
                @endphp
                <span class="badge" style="background: {{ $statusStyle['bg'] }}; color: {{ $statusStyle['color'] }}; padding: 6px 12px; border-radius: 15px; font-weight: 600; font-size: 12px; border: none;">
                    {{ $order->status_label }}
                </span>
                @if($order->shipping_service == 'Pickup')
                    <span class="badge bg-pickup ms-2">
                        <i class="mdi mdi-store-outline me-1"></i>Ambil di Toko
                    </span>
                @endif
                <span class="ms-auto text-muted" style="font-size:0.95rem;">{{ $order->kode_transaksi }}</span>
            </div>
            <div class="mb-2">
                <strong>Nama Penerima:</strong> {{ $order->nama_customer }}
            </div>

            @if($order->payment)
            <div class="payment-status {{ $order->payment->payment_status }}">
                <strong>Status Pembayaran:</strong>
                @php
                    // Semantic colors untuk status pembayaran - konsisten dengan admin
                    $paymentStatus = $order->payment->payment_status;
                    $paymentColors = [
                        'pending' => ['bg' => 'linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%)', 'color' => '#E65100'],
                        'success' => ['bg' => 'linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%)', 'color' => '#2E7D32'],
                        'settlement' => ['bg' => 'linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%)', 'color' => '#2E7D32'],
                        'capture' => ['bg' => 'linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%)', 'color' => '#2E7D32'],
                        'deny' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828'],
                        'denied' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828'],
                        'expire' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828'],
                        'failure' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828'],
                        'uploaded' => ['bg' => 'linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%)', 'color' => '#1565C0'],
                    ];
                    $paymentStyle = $paymentColors[$paymentStatus] ?? ['bg' => 'linear-gradient(135deg, #F5F5F5 0%, #EEEEEE 100%)', 'color' => '#757575'];
                @endphp
                <span class="badge" style="background: {{ $paymentStyle['bg'] }}; color: {{ $paymentStyle['color'] }}; padding: 6px 12px; border-radius: 15px; font-weight: 600; font-size: 12px; border: none;">{{ $order->payment->status_label }}</span>
                
                @if($order->payment->payment_status == 'uploaded')
                    <div class="mt-1">Bukti pembayaran Anda sedang diverifikasi oleh admin.</div>
                @elseif($order->payment->payment_status == 'pending')
                    <div class="mt-1">Silakan lanjutkan pembayaran untuk pesanan ini.</div>
                @elseif($order->payment->payment_status == 'denied')
                    <div class="mt-1">Pembayaran ditolak: {{ $order->payment->status_message }}</div>
                @endif
            </div>
            @endif

            @if($order->status == 'dikirim' && $order->tracking_number)
            <div class="tracking-info">
                <strong>Informasi Pengiriman:</strong>
                <p class="mb-0">Nomor Resi: <span class="fw-bold">{{ $order->tracking_number }}</span></p>
                <p class="mb-0">Kurir: <span class="fw-bold">{{ strtoupper($order->courier) }} {{ $order->shipping_service }}</span></p>
                <p class="mb-1">Tanggal Pengiriman: <span class="fw-bold">{{ $order->shipped_at ? \Carbon\Carbon::parse($order->shipped_at)->locale('id')->isoFormat('DD MMMM YYYY') : '-' }}</span></p>
                <div class="mt-2">
                    <a href="https://cekresi.com/?noresi={{ $order->tracking_number }}" target="_blank"
                       class="btn text-white"
                       style="background: linear-gradient(135deg, #9C27B0 0%, #673AB7 100%); border: none; padding: 8px 16px; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(156, 39, 176, 0.3);"
                       onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(156, 39, 176, 0.4)';"
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(156, 39, 176, 0.3)';">
                        <i class="mdi mdi-truck-tracking"></i> Lacak Pengiriman
                    </a>
                </div>
            </div>
            @endif

            @if($order->status == 'siap_diambil')
                <div class="pickup-info mt-2">
                    <i class="mdi mdi-store me-2"></i>
                    <strong>Pesanan Siap Diambil</strong>
                    <p class="mb-0 mt-2">
                        Pesanan Anda sudah siap untuk diambil di toko. Silakan tunjukkan kode transaksi ini saat pengambilan:
                        <br>
                        <span class="fw-bold">{{ $order->kode_transaksi }}</span>
                    </p>
                    @if($order->ready_for_pickup_at)
                        <small class="text-muted d-block mt-1">
                            Siap diambil sejak: {{ \Carbon\Carbon::parse($order->ready_for_pickup_at)->locale('id')->isoFormat('DD MMMM YYYY, HH:mm') }} WIB
                        </small>
                    @endif
                </div>
            @endif

            @if($order->status == 'sudah_diambil')
                <div class="pickup-info mt-2" style="border-left-color: #4caf50; background-color: #e8f5e9;">
                    <i class="mdi mdi-check-circle me-2 text-success"></i>
                    <strong>Pesanan Sudah Diambil</strong>
                    @if($order->picked_up_at)
                        <small class="text-muted d-block mt-1">
                            Diambil pada: {{ \Carbon\Carbon::parse($order->picked_up_at)->locale('id')->isoFormat('DD MMMM YYYY, HH:mm') }} WIB
                        </small>
                    @endif
                </div>
            @endif

            <div class="transaksi-body">
                <img src="{{
                    $order->items->first() && $order->items->first()->variation && $order->items->first()->variation->foto
                        ? asset('storage/product/' . $order->items->first()->variation->foto)
                        : ($order->items->first() && $order->items->first()->product && $order->items->first()->product->foto
                            ? asset('storage/product/' . $order->items->first()->product->foto)
                            : asset('img/no-image.png'))
                }}" style="width:70px; height:70px; object-fit:cover; border-radius:8px;">
                <div class="transaksi-info">
                    <div class="fw-bold" style="font-size:1.1rem;">
                        {{ $order->items->first()->product->nama_produk ?? '-' }} {{ $order->items->first()->variation->warna ?? '-' }}
                        @if($order->items->count() > 1)
                            dan {{ $order->items->count() - 1 }} produk lain
                        @endif
                    </div>
                    <div class="text-muted" style="font-size:0.95rem;">
                        @php
                            $item = $order->items->first();
                            $harga = ($item && isset($item->harga)) ? $item->harga : 0;
                            $diskon = ($item && $item->variation && isset($item->variation->discount)) ? $item->variation->discount : 0;
                            $hargaSetelahDiskon = ($harga && $diskon > 0) ? $harga - ($harga * $diskon / 100) : $harga;
                        @endphp
                        {{ $order->items->sum('qty') }} barang
                        @if($item && $diskon > 0 && $harga > 0)
                            <span class="text-decoration-line-through">Rp{{ number_format($harga, 0, ',', '.') }}</span>
                            <span class="text-danger">-{{ $diskon }}%</span>
                        @endif
                        x Rp{{ number_format($hargaSetelahDiskon, 0, ',', '.') }}
                    </div>
                </div>
                <div class="transaksi-total">
                    <div class="text-muted" style="font-size:0.95rem;">Total Belanja</div>
                    @php
                        $displayTotal = $order->payment && $order->payment->gross_amount > $order->total_harga
                            ? $order->payment->gross_amount
                            : $order->total_harga;
                    @endphp
                    <div class="fw-bold" style="font-size:1.2rem;">Rp {{ number_format($displayTotal, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="transaksi-actions">
                <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalDetailTransaksi{{ $order->id }}">Lihat Detail Transaksi</button>
                
                @if($order->status == 'pending')
                    @if(!$order->payment || $order->payment->payment_status == 'pending')
                        @php
                            // Cek apakah ada item yang stocknya 0 atau tidak mencukupi
                            // PENTING: Untuk order milik user sendiri, stock sudah direserve jadi harus dihitung berbeda
                            $hasStockIssue = false;
                            $stockErrors = [];

                            foreach($order->items as $item) {
                                if($item->variation_id) {
                                    $variation = $item->variation;

                                    // Untuk order milik user sendiri, hitung stock + reserved stock untuk order ini
                                    // Karena stock sudah direserve untuk order ini
                                    $effectiveStock = $variation->stock; // Total stock

                                    // Jika ini bukan order milik user yang sedang login, gunakan available stock
                                    if($order->user_id != Auth::id()) {
                                        $effectiveStock = $variation->available_stock;
                                    }

                                    if($effectiveStock <= 0) {
                                        $hasStockIssue = true;
                                        $stockErrors[] = "{$item->product->nama_produk} ({$variation->warna}): Stok habis";
                                    } elseif($item->qty > $effectiveStock) {
                                        $hasStockIssue = true;
                                        $stockErrors[] = "{$item->product->nama_produk} ({$variation->warna}): Stok tidak mencukupi (Tersedia: {$effectiveStock}, Dipesan: {$item->qty})";
                                    }
                                }
                            }
                        @endphp

                        @if($hasStockIssue)
                            <button class="btn btn-secondary disabled" disabled title="{{ implode(', ', $stockErrors) }}">
                                <i class="mdi mdi-alert-circle"></i> Stok Tidak Tersedia
                            </button>
                            <div class="mt-1">
                                <small class="text-danger">
                                    <i class="mdi mdi-information"></i>
                                    Beberapa produk dalam pesanan ini sudah tidak tersedia atau stok tidak mencukupi.
                                </small>
                            </div>
                        @else
                            <a href="{{ route('midtrans.payment', $order->id) }}" class="btn btn-primary">Lanjutkan Pembayaran</a>
                        @endif
                    @endif

                    <button class="btn text-white cancel-order"
                            data-order-id="{{ $order->id }}"
                            data-order-code="{{ $order->kode_transaksi }}"
                            style="background: linear-gradient(135deg, #F44336 0%, #D32F2F 100%); border: none; margin-left: 10px; padding: 8px 16px; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(244, 67, 54, 0.3);"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(244, 67, 54, 0.4)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(244, 67, 54, 0.3)';"
                            onclick="cancelOrder({{ $order->id }}, '{{ $order->kode_transaksi }}')">
                        <i class="mdi mdi-close"></i> Batalkan Pesanan
                    </button>
                @endif
                
                @if($order->status == 'dikirim')
                    <form action="{{ route('transaction.confirm-arrival', $order->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn text-white confirm-arrival"
                                style="background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%); border: none; padding: 8px 16px; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(76, 175, 80, 0.3);"
                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(76, 175, 80, 0.4)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(76, 175, 80, 0.3)';">
                            Konfirmasi Penerimaan
                        </button>
                    </form>
                @endif

                @if($order->status == 'siap_diambil')
                    <form action="{{ route('transaction.confirm-pickup', $order->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn text-white confirm-pickup"
                                style="background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%); border: none; padding: 8px 16px; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(76, 175, 80, 0.3);"
                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(76, 175, 80, 0.4)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(76, 175, 80, 0.3)';">
                            Konfirmasi Pengambilan
                        </button>
                    </form>
                @endif

                @if(in_array($order->status, ['sudah_tiba', 'sudah_diambil']) && !$order->is_reviewed)
                    <button class="btn text-white"
                            data-bs-toggle="modal"
                            data-bs-target="#modalReview{{ $order->id }}"
                            style="background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%); border: none; padding: 8px 16px; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(255, 152, 0, 0.3);"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(255, 152, 0, 0.4)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(255, 152, 0, 0.3)';">
                        <i class="mdi mdi-star"></i> Berikan Ulasan
                    </button>
                @endif
            </div>
        </div>

        <!-- Modal Detail Transaksi -->
        <div class="modal fade" id="modalDetailTransaksi{{ $order->id }}" tabindex="-1" aria-labelledby="modalDetailTransaksiLabel{{ $order->id }}" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(233, 30, 99, 0.2);">
              <!-- Header dengan gradient pink soft matching admin design -->
              <div class="modal-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                <h5 class="modal-title" id="modalDetailTransaksiLabel{{ $order->id }}" style="color: #AD1457; font-weight: 700; margin: 0;">
                  <i class="mdi mdi-receipt me-2"></i>Detail Transaksi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        style="background: none; border: none; font-size: 1.5rem; color: #AD1457; opacity: 0.8;"
                        onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'"></button>
              </div>
              <div class="modal-body" style="padding: 25px; background: #fafafa;">
                <!-- Informasi Transaksi -->
                <div class="card mb-4" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                  <div class="card-body" style="padding: 20px;">
                    <h6 style="color: #AD1457; font-weight: 600; margin-bottom: 15px; font-size: 1.1rem;">
                      <i class="mdi mdi-information-outline me-2"></i>Informasi Transaksi
                    </h6>
                    <div class="row">
                      <div class="col-md-6 mb-2">
                        <span style="color: #666; font-size: 0.9rem;">Kode Transaksi:</span><br>
                        <span style="font-weight: 600; color: #333;">{{ $order->kode_transaksi }}</span>
                      </div>
                      <div class="col-md-6 mb-2">
                        <span style="color: #666; font-size: 0.9rem;">Tanggal:</span><br>
                        <span style="font-weight: 600; color: #333;">{{ \Carbon\Carbon::parse($order->payment->created_at)->setTimezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                      </div>
                      <div class="col-12 mt-2">
                        <span style="color: #666; font-size: 0.9rem;">Status:</span><br>
                    @php
                        // Semantic colors untuk status pesanan - konsisten dengan admin
                        $statusColors = [
                            'pending' => ['bg' => 'linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%)', 'color' => '#E65100'],
                            'completed' => ['bg' => 'linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%)', 'color' => '#1565C0'],
                            'diproses' => ['bg' => 'linear-gradient(135deg, #F3E5F5 0%, #E1BEE7 100%)', 'color' => '#7B1FA2'],
                            'dikirim' => ['bg' => 'linear-gradient(135deg, #E0F2F1 0%, #B2DFDB 100%)', 'color' => '#00695C'],
                            'siap_diambil' => ['bg' => 'linear-gradient(135deg, #E8EAF6 0%, #C5CAE9 100%)', 'color' => '#303F9F'],
                            'sudah_tiba' => ['bg' => 'linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%)', 'color' => '#2E7D32'],
                            'sudah_diambil' => ['bg' => 'linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%)', 'color' => '#2E7D32'],
                            'canceled' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828'],
                            'expired' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828'],
                        ];
                        $statusStyle = $statusColors[$order->status] ?? $statusColors['pending'];
                    @endphp
                        <span class="badge" style="background: {{ $statusStyle['bg'] }}; color: {{ $statusStyle['color'] }}; padding: 8px 16px; border-radius: 20px; font-weight: 600; font-size: 0.85rem; border: none;">{{ $order->status_label }}</span>
                      </div>
                    </div>
                  </div>
                </div>

                @if($order->payment)
                <!-- Informasi Pembayaran -->
                <div class="card mb-4" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                  <div class="card-body" style="padding: 20px;">
                    <h6 style="color: #AD1457; font-weight: 600; margin-bottom: 15px; font-size: 1.1rem;">
                      <i class="mdi mdi-credit-card-outline me-2"></i>Informasi Pembayaran
                    </h6>
                    <div class="row">
                      <div class="col-md-6 mb-2">
                        <span style="color: #666; font-size: 0.9rem;">Status:</span><br>
                    @php
                        // Semantic colors untuk status pembayaran - konsisten dengan admin
                        $paymentStatus = $order->payment->payment_status;
                        $paymentColors = [
                            'pending' => ['bg' => 'linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%)', 'color' => '#E65100'],
                            'success' => ['bg' => 'linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%)', 'color' => '#2E7D32'],
                            'settlement' => ['bg' => 'linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%)', 'color' => '#2E7D32'],
                            'capture' => ['bg' => 'linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%)', 'color' => '#2E7D32'],
                            'deny' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828'],
                            'denied' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828'],
                            'expire' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828'],
                            'failure' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828'],
                            'uploaded' => ['bg' => 'linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%)', 'color' => '#1565C0'],
                        ];
                        $paymentStyle = $paymentColors[$paymentStatus] ?? ['bg' => 'linear-gradient(135deg, #F5F5F5 0%, #EEEEEE 100%)', 'color' => '#757575'];
                    @endphp
                        <span class="badge" style="background: {{ $paymentStyle['bg'] }}; color: {{ $paymentStyle['color'] }}; padding: 8px 16px; border-radius: 20px; font-weight: 600; font-size: 0.85rem; border: none;">{{ $order->payment->status_label }}</span>
                      </div>
                      <div class="col-md-6 mb-2">
                        <span style="color: #666; font-size: 0.9rem;">Gateway:</span><br>
                        <span class="badge" style="background: {{ $order->payment->payment_gateway == 'midtrans' ? 'linear-gradient(135deg, #2196F3 0%, #1976D2 100%)' : 'linear-gradient(135deg, #9E9E9E 0%, #757575 100%)' }}; color: white; padding: 6px 12px; border-radius: 15px; font-weight: 600; font-size: 0.8rem;">{{ $order->payment->payment_gateway_display }}</span>
                      </div>

                    @if($order->payment->payment_type)
                        @php
                            $paymentTypeLabels = [
                                'bank_transfer' => 'Transfer Bank / Virtual Account',
                                'credit_card' => 'Kartu Kredit/Debit',
                                'echannel' => 'Mandiri Bill Payment',
                                'gopay' => 'GoPay',
                                'shopeepay' => 'ShopeePay',
                                'qris' => 'QRIS',
                                'cstore' => 'Convenience Store'
                            ];
                        @endphp
                      <div class="col-md-6 mb-2">
                        <span style="color: #666; font-size: 0.9rem;">Jenis:</span><br>
                        <span style="font-weight: 600; color: #333;">{{ $paymentTypeLabels[$order->payment->payment_type] ?? ucfirst(str_replace('_', ' ', $order->payment->payment_type)) }}</span>
                      </div>
                    @endif

                    @php
                        // Prioritas: bank_name langsung dari database > fallback dari payment_type
                        $bankName = $order->payment->bank_name ?? null;

                        // Jika tidak ada bank_name, coba extract dari payment_type
                        if (!$bankName && $order->payment->payment_type) {
                          $paymentTypeToBankMap = [
                            'bank_transfer' => 'Bank Transfer',
                            'echannel' => 'Mandiri',
                            'permata' => 'Permata',
                            'bca_va' => 'BCA',
                            'bni_va' => 'BNI',
                            'bri_va' => 'BRI',
                            'other_va' => 'Virtual Account',
                            'gopay' => 'GoPay',
                            'shopeepay' => 'ShopeePay',
                            'qris' => 'QRIS',
                            'cstore' => 'Convenience Store',
                            'akulaku' => 'Akulaku'
                          ];
                          $bankName = $paymentTypeToBankMap[$order->payment->payment_type] ?? $order->payment->payment_type;
                        }

                        $bankLabels = [
                            'bca' => 'BCA',
                            'bni' => 'BNI',
                            'bri' => 'BRI',
                            'mandiri' => 'Mandiri',
                            'permata' => 'Permata',
                            'indomaret' => 'Indomaret',
                            'alfamart' => 'Alfamart',
                            'gopay' => 'GoPay',
                            'shopeepay' => 'ShopeePay',
                            'qris' => 'QRIS',
                            'akulaku' => 'Akulaku'
                        ];
                    @endphp

                    @if($bankName)
                      <div class="col-md-6 mb-2">
                        <span style="color: #666; font-size: 0.9rem;">Bank/E-Wallet:</span><br>
                        <span style="font-weight: 600; color: #333;">{{ $bankLabels[strtolower($bankName)] ?? ucfirst($bankName) }}</span>
                      </div>
                    @endif

                    @if($order->payment->payment_transaction_id)
                      <div class="col-md-6 mb-2">
                        <span style="color: #666; font-size: 0.9rem;">Transaction ID:</span><br>
                        <span style="font-weight: 600; color: #333; font-family: monospace; font-size: 0.85rem;">{{ $order->payment->payment_transaction_id }}</span>
                      </div>
                    @endif

                    @if($order->payment->transaction_time)
                      <div class="col-md-6 mb-2">
                        <span style="color: #666; font-size: 0.9rem;">Waktu Transaksi:</span><br>
                        <span style="font-weight: 600; color: #333;">{{ \Carbon\Carbon::parse($order->payment->transaction_time)->setTimezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                      </div>
                    @elseif($order->payment->payment_date)
                      <div class="col-md-6 mb-2">
                        <span style="color: #666; font-size: 0.9rem;">Tanggal Pembayaran:</span><br>
                        <span style="font-weight: 600; color: #333;">{{ \Carbon\Carbon::parse($order->payment->payment_date)->locale('id')->isoFormat('DD MMMM YYYY') }}</span>
                      </div>
                    @endif
                    </div>
                  </div>
                </div>
                @endif

                <!-- Detail Produk -->
                <div class="card mb-4" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                  <div class="card-body" style="padding: 20px;">
                    <h6 style="color: #AD1457; font-weight: 600; margin-bottom: 15px; font-size: 1.1rem;">
                      <i class="mdi mdi-package-variant me-2"></i>Detail Produk
                    </h6>
                    <div class="row">
                        @foreach($order->items as $item)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-3" style="background: #f8f9fa; border-radius: 10px; border-left: 4px solid #E91E63;">
                                <img src="{{ asset('storage/product/' . ($item->variation->foto ?? $item->product->foto ?? 'no-image.jpg')) }}" class="me-3 rounded" style="width: 60px; height: 60px; object-fit: cover; border: 2px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                <div style="flex: 1;">
                                    <div style="font-weight: 600; color: #333; margin-bottom: 4px;">{{ $item->product->nama_produk ?? '-' }}</div>
                                    @if($item->variation->warna)
                                    <div style="color: #666; font-size: 0.85rem; background: #F8BBD9; padding: 2px 8px; border-radius: 10px; display: inline-block; margin-bottom: 6px;">
                                      <i class="mdi mdi-palette me-1"></i>{{ $item->variation->warna }}
                                    </div>
                                    @endif
                                    <div style="font-size: 0.9rem;">
                                        <span style="color: #666;">{{ $item->qty ?? '-' }} x </span>
                                        @php
                                            $harga = $item->harga ?? ($item->product->harga ?? 0);
                                            $diskon = $item->variation->discount ?? 0;
                                            $hargaSetelahDiskon = ($harga && $diskon > 0) ? $harga - ($harga * $diskon / 100) : $harga;
                                        @endphp
                                        @if($harga > 0)
                                            @if($diskon > 0)
                                                <span class="text-decoration-line-through" style="color: #999; font-size: 0.8rem;">Rp{{ number_format($harga, 0, ',', '.') }}</span>
                                                <span class="text-danger" style="font-size: 0.8rem; font-weight: 600;">-{{ $diskon }}%</span><br>
                                                <span style="font-weight: 600; color: #E91E63;">Rp{{ number_format($hargaSetelahDiskon, 0, ',', '.') }}</span>
                                            @else
                                                <span style="font-weight: 600; color: #333;">Rp{{ number_format($harga, 0, ',', '.') }}</span>
                                            @endif
                                        @else
                                            <span style="color: #999;">-</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                  </div>
                </div>
                <!-- Info Pengiriman -->
                <div class="card mb-4" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                  <div class="card-body" style="padding: 20px;">
                    <h6 style="color: #AD1457; font-weight: 600; margin-bottom: 15px; font-size: 1.1rem;">
                      <i class="mdi mdi-truck-delivery me-2"></i>Info Pengiriman
                    </h6>
                    <div class="row">
                      <div class="col-md-6 mb-2">
                        <span style="color: #666; font-size: 0.9rem;">Kurir:</span><br>
                        <span style="font-weight: 600; color: #333;">{{ strtoupper($order->courier) }} {{ strtoupper($order->shipping_service) }}</span>
                      </div>
                      @if($order->tracking_number)
                      <div class="col-md-6 mb-2">
                        <span style="color: #666; font-size: 0.9rem;">Nomor Resi:</span><br>
                        <span style="font-weight: 600; color: #333; font-family: monospace;">{{ $order->tracking_number }}</span>
                      </div>
                      @endif
                      <div class="col-md-6 mb-2">
                        <span style="color: #666; font-size: 0.9rem;">Alamat:</span><br>
                        <span style="font-weight: 600; color: #333;">{{ $order->alamat }}</span>
                      </div>
                      <div class="col-md-6 mb-2">
                        <span style="color: #666; font-size: 0.9rem;">Kota Tujuan:</span><br>
                        <span style="font-weight: 600; color: #333;">{{ $order->destination_city }}</span>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Rincian Pembayaran -->
                <div class="card mb-4" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                  <div class="card-body" style="padding: 20px;">
                    <h6 style="color: #AD1457; font-weight: 600; margin-bottom: 15px; font-size: 1.1rem;">
                      <i class="mdi mdi-calculator me-2"></i>Rincian Pembayaran
                    </h6>
                    @php
                        $subtotalProduk = $order->total_harga - $order->shipping_cost;
                        $tax = 0;
                        if($order->payment && $order->payment->gross_amount > $order->total_harga) {
                            $tax = $order->payment->gross_amount - $order->total_harga;
                        }
                    @endphp
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 10px;">
                      <div class="d-flex justify-content-between mb-2">
                        <span style="color: #666;">Subtotal Produk:</span>
                        <span style="font-weight: 600; color: #333;">Rp {{ number_format($subtotalProduk, 0, ',', '.') }}</span>
                      </div>
                      <div class="d-flex justify-content-between mb-2">
                        <span style="color: #666;">Ongkir:</span>
                        <span style="font-weight: 600; color: #333;">Rp {{ number_format($order->shipping_cost ?? 0, 0, ',', '.') }}</span>
                      </div>
                      @if($tax > 0)
                      <div class="d-flex justify-content-between mb-2">
                        <span style="color: #666;">Pajak & Biaya Admin:</span>
                        <span style="font-weight: 600; color: #333;">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                      </div>
                      @endif
                      <hr style="margin: 10px 0; border-color: #ddd;">
                      @php
                          $finalTotal = $order->payment && $order->payment->gross_amount > $order->total_harga
                              ? $order->payment->gross_amount
                              : $order->total_harga;
                      @endphp
                      <div class="d-flex justify-content-between">
                        <span style="font-weight: 700; color: #AD1457; font-size: 1.1rem;">Total Belanja:</span>
                        <span style="font-weight: 700; color: #AD1457; font-size: 1.1rem;">Rp {{ number_format($finalTotal, 0, ',', '.') }}</span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Nama Penerima -->
                <div class="card mb-4" style="border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                  <div class="card-body" style="padding: 20px;">
                    <h6 style="color: #AD1457; font-weight: 600; margin-bottom: 15px; font-size: 1.1rem;">
                      <i class="mdi mdi-account me-2"></i>Nama Penerima
                    </h6>
                    <span style="font-weight: 600; color: #333; font-size: 1rem;">{{ $order->nama_customer }}</span>
                  </div>
                </div>
              </div>
              <div class="modal-footer" style="border: none; padding: 20px 25px; background: #fafafa; border-radius: 0 0 15px 15px;">
                <button type="button" class="btn" data-bs-dismiss="modal"
                        style="background: linear-gradient(135deg, #9E9E9E 0%, #757575 100%); color: white; border: none; border-radius: 10px; padding: 10px 20px; font-weight: 600; transition: all 0.3s ease;"
                        onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 8px rgba(158, 158, 158, 0.3)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                  <i class="mdi mdi-close me-2"></i>Tutup
                </button>
                @if($order->status == 'pending' && (!$order->payment || $order->payment->payment_status == 'pending'))
                    @php
                        // Cek apakah ada item yang stocknya 0 atau tidak mencukupi (untuk modal)
                        // PENTING: Untuk order milik user sendiri, stock sudah direserve jadi harus dihitung berbeda
                        $hasStockIssueModal = false;
                        $stockErrorsModal = [];

                        foreach($order->items as $item) {
                            if($item->variation_id) {
                                $variation = $item->variation;

                                // Untuk order milik user sendiri, hitung stock + reserved stock untuk order ini
                                // Karena stock sudah direserve untuk order ini
                                $effectiveStock = $variation->stock; // Total stock

                                // Jika ini bukan order milik user yang sedang login, gunakan available stock
                                if($order->user_id != Auth::id()) {
                                    $effectiveStock = $variation->available_stock;
                                }

                                if($effectiveStock <= 0) {
                                    $hasStockIssueModal = true;
                                    $stockErrorsModal[] = "{$item->product->nama_produk} ({$variation->warna}): Stok habis";
                                } elseif($item->qty > $effectiveStock) {
                                    $hasStockIssueModal = true;
                                    $stockErrorsModal[] = "{$item->product->nama_produk} ({$variation->warna}): Stok tidak mencukupi";
                                }
                            }
                        }
                    @endphp

                    @if($hasStockIssueModal)
                        <button class="btn disabled" disabled title="{{ implode(', ', $stockErrorsModal) }}"
                                style="background: linear-gradient(135deg, #FFCDD2 0%, #FFEBEE 100%); color: #C62828; border: none; border-radius: 10px; padding: 10px 20px; font-weight: 600;">
                            <i class="mdi mdi-alert-circle me-2"></i>Stok Tidak Tersedia
                        </button>
                    @else
                        <a href="{{ route('midtrans.payment', $order->id) }}" class="btn"
                           style="background: linear-gradient(135deg, #E91E63 0%, #AD1457 100%); color: white; border: none; border-radius: 10px; padding: 10px 20px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;"
                           onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 8px rgba(233, 30, 99, 0.3)'"
                           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                          <i class="mdi mdi-credit-card me-2"></i>Lanjutkan Pembayaran
                        </a>
                    @endif
                @endif
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Review -->
        @if(in_array($order->status, ['sudah_tiba', 'sudah_diambil']) && !$order->is_reviewed)
        <div class="modal fade" id="modalReview{{ $order->id }}" tabindex="-1" aria-labelledby="modalReviewLabel{{ $order->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(233, 30, 99, 0.2);">
                    <!-- Header dengan gradient pink soft matching admin design -->
                    <div class="modal-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                        <h5 class="modal-title" id="modalReviewLabel{{ $order->id }}" style="color: #AD1457; font-weight: 700; margin: 0;">
                            <i class="mdi mdi-star-circle me-2"></i>Berikan Ulasan Produk
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                style="background: none; border: none; font-size: 1.5rem; color: #AD1457; opacity: 0.8;"
                                onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'"></button>
                    </div>
                    <form action="{{ route('review.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        
                        <div class="modal-body" style="padding: 25px; background: #fafafa;">
                            <div class="row">
                                @php
                                    // Group items by product_id
                                    $groupedItems = $order->items->groupBy('product_id');
                                @endphp

                                @foreach($groupedItems as $productId => $items)
                                @php
                                    // Get the first item from the group
                                    $item = $items->first();
                                    // Get all variations for this product
                                    $variations = $items->pluck('variation.warna')->filter()->implode(', ');
                                @endphp
                                <div class="col-12 mb-4">
                                    <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); background: white;">
                                        <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 12px 12px 0 0; border: none; padding: 15px 20px;">
                                            <h6 class="mb-0" style="color: #AD1457; font-weight: 700;">
                                                <i class="mdi mdi-package-variant me-2"></i>{{ $item->product->nama_produk }}
                                            </h6>
                                        </div>
                                        <div class="card-body" style="padding: 20px;">
                                            <div class="d-flex mb-4" style="align-items: center;">
                                                <div class="product-image-container" style="position: relative; margin-right: 20px;">
                                                    <img src="{{ asset('storage/product/' . ($item->variation->foto ?? $item->product->foto ?? 'no-image.jpg')) }}"
                                                         class="rounded" style="width: 90px; height: 90px; object-fit: cover; border: 3px solid #F8BBD9; box-shadow: 0 4px 12px rgba(233, 30, 99, 0.15);">
                                                    <div style="position: absolute; top: -8px; right: -8px; background: linear-gradient(135deg, #E91E63 0%, #AD1457 100%); color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; box-shadow: 0 2px 6px rgba(233, 30, 99, 0.3);">
                                                        <i class="mdi mdi-star" style="font-size: 14px;"></i>
                                                    </div>
                                                </div>
                                                <div style="flex: 1;">
                                                    <h6 class="mb-2" style="color: #AD1457; font-weight: 700; font-size: 1.1rem;">{{ $item->product->nama_produk }}</h6>
                                                    @if($variations)
                                                    <p class="mb-1" style="color: #666; font-size: 0.95rem; background: #F8BBD9; padding: 4px 12px; border-radius: 20px; display: inline-block;">
                                                        <i class="mdi mdi-palette me-1"></i>Variasi: {{ $variations }}
                                                    </p>
                                                    @endif
                                                    <p class="mb-0" style="color: #999; font-size: 0.9rem; margin-top: 8px;">
                                                        <i class="mdi mdi-information-outline me-1"></i>Berikan penilaian dan ulasan untuk produk ini
                                                    </p>
                                                </div>
                                            </div>
                                            
                                            <input type="hidden" name="items[{{ $productId }}][product_id]" value="{{ $productId }}">
                                            <input type="hidden" name="items[{{ $productId }}][order_item_ids]" value="{{ $items->pluck('id')->join(',') }}">
                                            
                                            <div class="mb-4">
                                                <label class="form-label" style="color: #AD1457; font-weight: 600; font-size: 1rem; margin-bottom: 12px;">
                                                    <i class="mdi mdi-star-outline me-2"></i>Rating Produk
                                                </label>
                                                <div class="rating-stars-container" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); padding: 15px; border-radius: 12px; border: 2px solid #F8BBD9;">
                                                    <div class="rating-stars mb-2 d-flex justify-content-center flex-wrap" style="gap: 8px;">
                                                        @for($i = 5; $i >= 1; $i--)
                                                        <div class="form-check rating-item">
                                                            <input class="form-check-input d-none" type="radio"
                                                                   name="items[{{ $productId }}][rating]"
                                                                   id="rating{{ $productId }}_{{ $i }}"
                                                                   value="{{ $i }}" required>
                                                            <label class="form-check-label rating-star-label" for="rating{{ $productId }}_{{ $i }}"
                                                                   style="cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; padding: 8px 10px; border-radius: 8px; background: white; border: 2px solid #E0E0E0; min-width: 60px;">
                                                                <i class="mdi mdi-star rating-star-icon" style="font-size: 1.8rem; color: #E0E0E0; transition: all 0.3s ease;"></i>
                                                                <span class="rating-star-number" style="font-size: 0.75rem; color: #666; margin-top: 4px; font-weight: 600;">{{ $i }}</span>
                                                            </label>
                                                        </div>
                                                        @endfor
                                                    </div>
                                                    <p class="text-center mb-0 rating-instruction" style="color: #666; font-size: 0.85rem; margin-top: 8px;">
                                                        <i class="mdi mdi-information-outline me-1"></i>Klik bintang untuk memberikan rating
                                                    </p>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-4">
                                                <label class="form-label" style="color: #AD1457; font-weight: 600; font-size: 1rem; margin-bottom: 12px;">
                                                    <i class="mdi mdi-comment-text-outline me-2"></i>Ulasan Produk
                                                </label>
                                                <textarea class="form-control"
                                                          name="items[{{ $productId }}][review]"
                                                          rows="4"
                                                          placeholder="Ceritakan pengalaman Anda dengan produk ini... Bagaimana kualitas, kenyamanan, dan kepuasan Anda?"
                                                          style="border: 2px solid #F8BBD9; border-radius: 12px; padding: 15px; font-size: 0.95rem; resize: vertical; transition: all 0.3s ease;"
                                                          onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                                          onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'"></textarea>
                                                <small style="color: #666; font-size: 0.85rem; margin-top: 8px; display: block;">
                                                    <i class="mdi mdi-lightbulb-outline me-1"></i>Ulasan yang detail akan membantu pembeli lain dalam memilih produk
                                                </small>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label" style="color: #AD1457; font-weight: 600; font-size: 1rem; margin-bottom: 12px;">
                                                    <i class="mdi mdi-camera-outline me-2"></i>Foto Produk (Opsional)
                                                </label>
                                                <div style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); padding: 20px; border-radius: 12px; border: 2px dashed #E91E63;">
                                                    <input type="file" class="form-control"
                                                           name="items[{{ $productId }}][photos][]"
                                                           accept="image/*" multiple
                                                           style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; background: white;">
                                                    <div class="mt-3 text-center">
                                                        <i class="mdi mdi-cloud-upload" style="font-size: 2rem; color: #E91E63; margin-bottom: 8px;"></i>
                                                        <p style="color: #666; font-size: 0.9rem; margin: 0;">
                                                            <strong>Dapat mengunggah beberapa foto (maksimal 3)</strong><br>
                                                            Format: JPG, PNG, JPEG | Ukuran maksimal: 2MB per foto
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="modal-footer" style="background: #fafafa; border-radius: 0 0 15px 15px; border: none; padding: 20px 25px;">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal"
                                    style="border: 2px solid #E0E0E0; border-radius: 10px; padding: 10px 20px; font-weight: 600; color: #666;">
                                <i class="mdi mdi-close me-2"></i>Batal
                            </button>
                            <button type="submit" class="btn"
                                    style="background: linear-gradient(135deg, #E91E63 0%, #AD1457 100%); color: white; border: none; border-radius: 10px; padding: 10px 25px; font-weight: 600; box-shadow: 0 4px 12px rgba(233, 30, 99, 0.3); transition: all 0.3s ease;"
                                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(233, 30, 99, 0.4)'"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(233, 30, 99, 0.3)'">
                                <i class="mdi mdi-send me-2"></i>Kirim Ulasan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    @endif
</div>

<!-- Inline debugging script -->
<script>
console.log('🚀 INLINE SCRIPT LOADED');
console.log('SweetAlert2 available:', typeof Swal !== 'undefined');

// Global cancel order function
function cancelOrder(orderId, orderCode) {
    console.log('🔥 cancelOrder function called!', { orderId, orderCode });

    // Test alert first - comment this after testing
    // alert(`Cancel Order Called!\nOrder ID: ${orderId}\nOrder Code: ${orderCode}`);

    // Check if SweetAlert2 is available
    if (typeof Swal === 'undefined') {
        console.error('SweetAlert2 not available, using confirm');
        if (confirm(`Apakah Anda yakin ingin membatalkan pesanan ${orderCode}?`)) {
            performCancel(orderId);
        }
        return;
    }

    // Use SweetAlert2
    Swal.fire({
        title: 'Batalkan Pesanan?',
        text: `Apakah Anda yakin ingin membatalkan pesanan ${orderCode}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Batalkan',
        cancelButtonText: 'Tidak'
    }).then((result) => {
        if (result.isConfirmed) {
            performCancel(orderId);
        }
    });
}

// Function to perform actual cancel
function performCancel(orderId) {
    console.log('Performing cancel for order:', orderId);

    // Show loading
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Membatalkan pesanan...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }

    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        console.error('CSRF token not found');
        alert('CSRF token tidak ditemukan.');
        return;
    }

    // Send cancel request
    fetch(`/midtrans/cancel/${orderId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);

        if (!response.ok) {
            return response.text().then(text => {
                console.error('Error response:', text);
                throw new Error(`HTTP ${response.status}: ${text}`);
            });
        }

        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);

        if (data.success) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Berhasil!',
                    text: data.message,
                    icon: 'success',
                    confirmButtonColor: '#4caf50'
                }).then(() => {
                    window.location.reload();
                });
            } else {
                alert('Pesanan berhasil dibatalkan!');
                window.location.reload();
            }
        } else {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Gagal!',
                    text: data.message || 'Terjadi kesalahan',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
            } else {
                alert('Gagal membatalkan pesanan: ' + (data.message || 'Terjadi kesalahan'));
            }
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Error!',
                text: `Terjadi kesalahan: ${error.message}`,
                icon: 'error',
                confirmButtonColor: '#dc3545'
            });
        } else {
            alert('Terjadi kesalahan: ' + error.message);
        }
    });
}

// Test basic button detection
setTimeout(function() {
    const cancelButtons = document.querySelectorAll('.cancel-order');
    console.log('🔍 Found cancel buttons:', cancelButtons.length);

    if (cancelButtons.length > 0) {
        console.log('✅ Cancel buttons found, setting up click handlers...');

        cancelButtons.forEach((button, index) => {
            console.log(`Button ${index}:`, {
                id: button.getAttribute('data-order-id'),
                code: button.getAttribute('data-order-code')
            });

            // Add simple click handler
            button.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('🔥 BUTTON CLICKED!');
                alert('Cancel button clicked! Order: ' + this.getAttribute('data-order-id'));
            });
        });
    } else {
        console.log('❌ No cancel buttons found');
    }
}, 1000);
</script>

@endsection

@section('scripts')
<script>
console.log('📜 SCRIPTS SECTION LOADED');

// Simple immediate execution
(function() {
    console.log('🔧 Setting up cancel functionality...');

    // Check if SweetAlert2 is loaded
    if (typeof Swal === 'undefined') {
        console.error('❌ SweetAlert2 is not loaded!');
    } else {
        console.log('✅ SweetAlert2 is loaded successfully');
    }

    // Confirmation for order arrival
    document.querySelectorAll('.confirm-arrival').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            
            Swal.fire({
                title: 'Konfirmasi Penerimaan',
                text: "Apakah Anda yakin telah menerima pesanan ini?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4caf50',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Saya Sudah Terima',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Confirmation for pickup
    document.querySelectorAll('.confirm-pickup').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            
            Swal.fire({
                title: 'Konfirmasi Pengambilan',
                text: "Apakah Anda yakin telah mengambil pesanan ini di toko?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4caf50',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Saya Sudah Ambil',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Preview foto yang akan diupload
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            if (this.files.length > 3) {
                alert('Maksimal 3 foto yang dapat diunggah');
                this.value = '';
                return;
            }
            
            // Validasi ukuran file (maksimal 2MB per file)
            for (let file of this.files) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file tidak boleh lebih dari 2MB');
                    this.value = '';
                    return;
                }
            }
        });
    });

    // Konfirmasi sebelum submit review
    document.querySelectorAll('form[action="{{ route('review.store') }}"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            const ratings = this.querySelectorAll('input[type="radio"]:checked');
            const ratingInputs = this.querySelectorAll('.rating-stars');
            let isValid = true;
            let message = '';

            // Pastikan setiap produk diberi rating
            if (ratings.length !== ratingInputs.length) {
                isValid = false;
                message = 'Mohon berikan rating untuk semua produk';
            }

            // Tidak perlu validasi ulasan minimal karakter, ulasan opsional
            // Tidak perlu validasi foto, sudah dicek di event change input file

            if (!isValid) {
                e.preventDefault();
                alert(message);
            }
        });
    });

    // Cancel Order functionality
    console.log('Setting up cancel order functionality');
    const cancelButtons = document.querySelectorAll('.cancel-order');
    console.log('Found cancel buttons:', cancelButtons.length);

    cancelButtons.forEach((button, index) => {
        console.log(`Setting up event listener for button ${index}:`, button);

        button.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('🔥 CANCEL BUTTON CLICKED! 🔥');

            const orderId = this.getAttribute('data-order-id');
            const orderCode = this.getAttribute('data-order-code');

            console.log('Cancel button clicked', { orderId, orderCode });

            // Test alert first - comment this after testing
            // alert(`Cancel button clicked! Order ID: ${orderId}, Code: ${orderCode}`);

            // SweetAlert functionality

            Swal.fire({
                title: 'Batalkan Pesanan?',
                text: `Apakah Anda yakin ingin membatalkan pesanan ${orderCode}? Tindakan ini tidak dapat dibatalkan.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Batalkan',
                cancelButtonText: 'Tidak',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    console.log('User confirmed cancel');

                    // Show loading
                    Swal.fire({
                        title: 'Membatalkan pesanan...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Get CSRF token
                    const csrfToken = document.querySelector('meta[name="csrf-token"]');
                    if (!csrfToken) {
                        console.error('CSRF token not found');
                        Swal.fire({
                            title: 'Error!',
                            text: 'CSRF token tidak ditemukan.',
                            icon: 'error',
                            confirmButtonColor: '#dc3545'
                        });
                        return;
                    }

                    const cancelUrl = `/midtrans/cancel/${orderId}`;
                    console.log('Sending cancel request to:', cancelUrl);

                    // Send cancel request
                    fetch(cancelUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        console.log('Response ok:', response.ok);

                        if (!response.ok) {
                            return response.text().then(text => {
                                console.error('Error response text:', text);
                                throw new Error(`HTTP ${response.status}: ${text}`);
                            });
                        }

                        return response.json();
                    })
                    .then(data => {
                        console.log('Response data:', data);

                        if (data.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: data.message,
                                icon: 'success',
                                confirmButtonColor: '#4caf50'
                            }).then(() => {
                                // Reload page to show updated status
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Gagal!',
                                text: data.message || 'Terjadi kesalahan',
                                icon: 'error',
                                confirmButtonColor: '#dc3545'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Fetch error:', error);
                        Swal.fire({
                            title: 'Error!',
                            text: `Terjadi kesalahan saat membatalkan pesanan: ${error.message}`,
                            icon: 'error',
                            confirmButtonColor: '#dc3545'
                        });
                    });
                } else {
                    console.log('User canceled the action');
                }
            });
        });
    });





})(); // End immediate function
</script>
@endsection
