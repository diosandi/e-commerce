@extends('admin.layouts.main')

@section('container')
<div class="content-wrapper">
  <div class="card" style="border-radius: 15px; border: none; box-shadow: 0 4px 20px rgba(233, 30, 99, 0.1);">
    <div class="card-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
      <h3 style="color: #AD1457; margin-bottom: 8px; font-weight: 700;">
        <i class="mdi mdi-receipt me-2"></i>Detail Pesanan #{{ $order->kode_transaksi }}
      </h3>
      <p class="text-subtitle" style="color: #AD1457; margin-bottom: 0; opacity: 0.8;">Informasi lengkap pesanan</p>
      <nav aria-label="breadcrumb" class="mt-2">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Pesanan</a></li>
          <li class="breadcrumb-item active" aria-current="page">Detail</li>
        </ol>
      </nav>
    </div>
    <div class="card-body">
      <!-- Main Info Row -->
      <div class="row mb-3">
        <div class="col-12">
          <div class="card bg-light">
            <div class="card-body py-3">
              <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                  <h5 class="mb-0">{{ $order->kode_transaksi }}</h5>
                  <div>{{ \Carbon\Carbon::parse($order->created_at)->setTimezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                  @php
                    // Semantic colors untuk status pesanan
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
                  <span class="badge" style="background: {{ $statusStyle['bg'] }}; color: {{ $statusStyle['color'] }}; padding: 8px 16px; border-radius: 15px; font-weight: 600; font-size: 14px;">
                    {{ $order->status_label }}
                  </span>
                  @if($order->payment)
                    @php
                      // Semantic colors untuk status pembayaran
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
                      ];
                      $paymentStyle = $paymentColors[$paymentStatus] ?? ['bg' => 'linear-gradient(135deg, #F5F5F5 0%, #EEEEEE 100%)', 'color' => '#757575'];
                    @endphp
                    <span class="badge" style="background: {{ $paymentStyle['bg'] }}; color: {{ $paymentStyle['color'] }}; padding: 8px 16px; border-radius: 15px; font-weight: 600; font-size: 14px;">
                      {{ $order->payment->status_label }}
                    </span>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
        
      <div class="row">
        <!-- Order Info -->
        <div class="col-lg-8">
          <div class="row">
            <!-- Detail Transaksi & Customer -->
            <div class="col-md-12 col-lg-6 mb-4">
              <div class="card h-100 border-left-primary">
                <div class="card-header bg-light py-3">
                  <h5 class="card-title mb-0">Informasi Pesanan</h5>
                </div>
                <div class="card-body">
                  <div class="d-flex justify-content-between mb-3">
                    <div class="fw-bold">Total Produk:</div>
                    <div>{{ $order->total_qty }} item</div>
                  </div>
                  @php
                    // Hitung subtotal dengan discount
                    $calculatedSubtotal = 0;
                    foreach ($order->items as $item) {
                      $harga = $item->harga;
                      $diskon = $item->variation ? $item->variation->discount : 0;
                      $hargaSetelahDiskon = $diskon > 0 ? $harga - ($harga * $diskon / 100) : $harga;
                      $calculatedSubtotal += $hargaSetelahDiskon * $item->qty;
                    }

                    $finalTotal = $order->payment && $order->payment->gross_amount > $order->total_harga
                      ? $order->payment->gross_amount
                      : $order->total_harga;
                    $tax = $finalTotal - ($calculatedSubtotal + $order->shipping_cost);
                  @endphp

                  <div class="d-flex justify-content-between mb-3">
                    <div class="fw-bold">Subtotal:</div>
                    <div>Rp {{ number_format($calculatedSubtotal, 0, ',', '.') }}</div>
                  </div>
                  <div class="d-flex justify-content-between mb-3">
                    <div class="fw-bold">Ongkos Kirim:</div>
                    <div>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</div>
                  </div>
                  @if($tax > 0)
                  <div class="d-flex justify-content-between mb-3">
                    <div class="fw-bold">Pajak & Biaya Admin:</div>
                    <div>Rp {{ number_format($tax, 0, ',', '.') }}</div>
                  </div>
                  @endif
                  <div class="d-flex justify-content-between mb-0">
                    <div class="fw-bold fs-5">Total Belanja:</div>
                    <div class="fw-bold fs-5">Rp {{ number_format($finalTotal, 0, ',', '.') }}</div>
                  </div>
                                
                  <hr>
                                
                  <h6 class="fw-bold mt-3 mb-2">Data Penerima:</h6>
                  <p class="mb-1"><strong>{{ $order->nama_customer }}</strong></p>
                  <p class="mb-1">{{ $order->no_hp }}</p>
                  <p class="mb-1">{{ $order->alamat }}</p>
                  <p class="mb-0">{{ $order->destination_city }}</p>
                </div>
              </div>
            </div>
                    
            <!-- Detail Pengiriman & Status -->
            <div class="col-md-12 col-lg-6 mb-4">
              <div class="card h-100 border-left-info">
                <div class="card-header bg-light py-3">
                  <h5 class="card-title mb-0">Pengiriman & Status</h5>
                </div>
                <div class="card-body">
                  <div class="shipping-info mb-3">
                    <h6 class="fw-bold mb-2">Informasi Pengiriman:</h6>
                    <div class="shipping-card bg-light rounded p-3 border mb-3">
                      <div class="d-flex justify-content-between mb-1">
                        <div class="fw-bold">Kurir:</div>
                        <div class="text-uppercase fw-semibold">{{ $order->courier }}</div>
                      </div>
                      <div class="d-flex justify-content-between mb-1">
                        <div class="fw-bold">Layanan:</div>
                        <div class="text-uppercase fw-semibold">{{ $order->shipping_service }}</div>
                      </div>
                      
                      @if($order->tracking_number)
                      <div class="d-flex justify-content-between mb-1">
                        <div class="fw-bold">No. Resi:</div>
                        <div class="fw-semibold">{{ $order->tracking_number }}</div>
                      </div>
                      @endif
                      
                      @if($order->estimated_delivery)
                      <div class="d-flex justify-content-between mb-1">
                        <div class="fw-bold">Estimasi Tiba:</div>
                        <div>{{ date('d M Y', strtotime($order->estimated_delivery)) }}</div>
                      </div>
                      @endif
                      
                      @if($order->tracking_number)
                      <div class="mt-3 pt-2 border-top">
                        <a href="{{ $order->courier === 'jne' ? 'https://www.jne.co.id/id/tracking/trace' : ($order->courier === 'jnt' ? 'https://www.jet.co.id/track' : 'https://cekresi.com') }}"
                           target="_blank" style="background: linear-gradient(135deg, #2196F3 0%, #42A5F5 100%); color: white; border: none; border-radius: 6px; padding: 8px 16px; font-weight: 600; box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3); transition: all 0.3s ease; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px;"
                           onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(33, 150, 243, 0.4)'"
                           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(33, 150, 243, 0.3)'">
                          <i class="bi bi-truck"></i>
                          <span>Lacak Pengiriman</span>
                          <i class="bi bi-box-arrow-up-right small"></i>
                        </a>
                      </div>
                      @endif
                    </div>
                  </div>
                  
                  @if($order->tracking_number && in_array($order->status, ['dikirim', 'sudah_tiba']))
                  <div class="shipment-status mb-3">
                    <h6 class="fw-bold mb-2">Status Pengiriman:</h6>
                    <div class="bg-light rounded p-3 border">
                      <div class="d-flex align-items-center mb-2">
                        <div class="shipping-icon bg-{{ $order->status == 'sudah_tiba' ? 'success' : 'primary' }} text-white rounded-circle p-1 me-2">
                          <i class="bi bi-{{ $order->status == 'sudah_tiba' ? 'check-circle' : 'truck' }}"></i>
                        </div>
                        <span class="fs-6 fw-semibold">{{ $order->status == 'sudah_tiba' ? 'Paket Telah Diterima' : 'Dalam Pengiriman' }}</span>
                      </div>
                      
                      <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar bg-{{ $order->status == 'sudah_tiba' ? 'success' : 'primary' }}" 
                             role="progressbar" style="width: {{ $order->status == 'sudah_tiba' ? '100' : '75' }}%;" 
                             aria-valuenow="{{ $order->status == 'sudah_tiba' ? '100' : '75' }}" 
                             aria-valuemin="0" aria-valuemax="100">
                        </div>
                      </div>
                      
                      @if($order->status == 'dikirim')
                      <div class="small text-muted">
                        <i class="bi bi-info-circle"></i> Paket sedang dalam perjalanan menuju alamat pengiriman
                      </div>
                      @elseif($order->status == 'sudah_tiba')
                      <div class="small text-success">
                        <i class="bi bi-check-circle"></i> Paket telah diterima oleh pelanggan
                      </div>
                      @endif
                    </div>
                  </div>
                  @endif
                  {{-- timeline-status --}}
                  <hr>
                  <h6 class="fw-bold mt-3 mb-2">Timeline Status:</h6>
                  <ul class="timeline-bullets">
                    <li class="timeline-item {{ $order->payment && $order->payment->isVerified() ? 'completed' : '' }}">
                      <div class="timeline-marker {{ $order->payment && $order->payment->isVerified() ? 'bg-success' : 'bg-secondary' }}"></div>
                      <div class="timeline-content">
                        <h6 class="mb-0">Pembayaran</h6>
                        @if($order->payment && $order->payment->isVerified())
                          <small class="text-muted">{{ $order->payment->verified_at ? \Carbon\Carbon::parse($order->payment->verified_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '' }}</small>
                        @elseif($order->payment && $order->payment->payment_status == 'uploaded')
                          <small class="text-warning">Menunggu Verifikasi</small>
                        @else
                          <small class="text-secondary">Belum Dibayar</small>
                        @endif
                      </div>
                    </li>
                    
                    <li class="timeline-item {{ in_array($order->status, ['diproses', 'dikirim', 'sudah_tiba','siap_diambil','sudah_diambil']) ? 'completed' : '' }}">
                      <div class="timeline-marker {{ in_array($order->status, ['diproses', 'dikirim', 'sudah_tiba','siap_diambil','sudah_diambil']) ? 'bg-success' : 'bg-secondary' }}"></div>
                      <div class="timeline-content">
                        <h6 class="mb-0">Diproses</h6>
                        @if(in_array($order->status, ['diproses', 'dikirim', 'sudah_tiba', 'siap_diambil', 'sudah_diambil']))
                          <small class="text-muted">{{ $order->processed_at ? \Carbon\Carbon::parse($order->processed_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '' }}</small>
                        @else
                          <small class="text-secondary">Belum Diproses</small>
                        @endif
                      </div>
                    </li>
                    
                    {{-- Timeline Dikirim (untuk pengiriman via kurir) --}}
                    @if(strtolower($order->shipping_service) !== 'pickup')
                    <li class="timeline-item {{ in_array($order->status, ['dikirim', 'sudah_tiba']) ? 'completed' : '' }}">
                      <div class="timeline-marker {{ in_array($order->status, ['dikirim', 'sudah_tiba']) ? 'bg-success' : 'bg-secondary' }}"></div>
                      <div class="timeline-content">
                        <h6 class="mb-0">Dikirim</h6>
                        @if(in_array($order->status, ['dikirim', 'sudah_tiba']))
                          <small class="text-muted">{{ $order->shipped_at ? \Carbon\Carbon::parse($order->shipped_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '' }}</small>
                        @else
                          <small class="text-secondary">Belum Dikirim</small>
                        @endif
                      </div>
                    </li>
                    @endif

                    {{-- Timeline Siap Diambil (untuk pickup di toko) --}}
                    @if(strtolower($order->shipping_service) === 'pickup')
                    <li class="timeline-item {{ in_array($order->status, ['siap_diambil', 'sudah_diambil']) ? 'completed' : '' }}">
                      <div class="timeline-marker {{ in_array($order->status, ['siap_diambil', 'sudah_diambil']) ? 'bg-success' : 'bg-secondary' }}"></div>
                      <div class="timeline-content">
                        <h6 class="mb-0">Siap Diambil</h6>
                        @if(in_array($order->status, ['siap_diambil', 'sudah_diambil']))
                          <small class="text-muted">{{ $order->ready_for_pickup_at ? \Carbon\Carbon::parse($order->ready_for_pickup_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '' }}</small>
                        @else
                          <small class="text-secondary">Belum Siap Diambil</small>
                        @endif
                      </div>
                    </li>
                    @endif
                    
                    {{-- Timeline Selesai --}}
                    <li class="timeline-item {{ in_array($order->status, ['sudah_tiba', 'sudah_diambil']) ? 'completed' : '' }}">
                      <div class="timeline-marker {{ in_array($order->status, ['sudah_tiba', 'sudah_diambil']) ? 'bg-success' : 'bg-secondary' }}"></div>
                      <div class="timeline-content">
                        <h6 class="mb-0">Selesai</h6>
                        @if($order->status == 'sudah_tiba')
                          <small class="text-muted">
                            {{ $order->delivered_at ? \Carbon\Carbon::parse($order->delivered_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '' }}
                          </small>
                        @elseif($order->status == 'sudah_diambil')
                          <small class="text-muted">
                            {{ $order->picked_up_at ? \Carbon\Carbon::parse($order->picked_up_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '' }}
                          </small>
                        @else
                          <small class="text-secondary">Belum Selesai</small>
                        @endif
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
                
          <!-- Delivery Location Map -->
          <div class="card mb-4">
            <div class="card-header bg-light py-3">
              <h5 class="card-title mb-0">Alamat Pengiriman</h5>
            </div>
            <div class="card-body">
              <div class="address-detail mb-3">
                <div class="d-flex align-items-start">
                  <div class="me-3 text-primary">
                    <i class="bi bi-geo-alt-fill fs-4"></i>
                  </div>
                  <div>
                    <h6 class="fw-bold mb-1">{{ $order->nama_customer }}</h6>
                    <p class="mb-1">{{ $order->no_hp }}</p>
                    <p class="mb-1">{{ $order->alamat }}</p>
                    <p class="mb-0">{{ $order->destination_city }}</p>
                  </div>
                </div>
              </div>
              
              <!-- Map placeholder - in a real implementation, you'd use Google Maps or leaflet.js here -->
              <div class="map-container border rounded mb-0" style="height: 200px; background-color: #e9ecef; position: relative;">
                <div class="d-flex align-items-center justify-content-center h-100">
                  <div class="text-center">
                    <i class="bi bi-map fs-1 text-secondary"></i>
                    <p class="mb-0 text-secondary">Peta lokasi pengiriman tidak tersedia</p>
                    <small class="text-muted">Koordinat penerima tidak tersedia</small>
                  </div>
                </div>
                <div class="map-overlay position-absolute top-0 end-0 m-2">
                  <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($order->alamat . ', ' . $order->destination_city) }}"
                     target="_blank" style="background: linear-gradient(135deg, #2196F3 0%, #42A5F5 100%); color: white; border: none; border-radius: 6px; padding: 6px 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3); transition: all 0.3s ease; text-decoration: none; font-size: 12px;"
                     onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(33, 150, 243, 0.4)'"
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(33, 150, 243, 0.3)'">
                    <i class="bi bi-google me-1"></i>Lihat di Google Maps
                  </a>
                </div>
              </div>
            </div>
          </div>
                
          <!-- Item List -->
          <div class="card mb-4">
            <div class="card-header bg-light py-3">
              <h5 class="card-title mb-0">Daftar Produk</h5>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover">
                  <thead class="table-light">
                    <tr>
                      <th>Produk</th>
                      <th>Variasi</th>
                      <th class="text-end">Harga</th>
                      <th class="text-center">Diskon</th>
                      <th class="text-center">Jumlah</th>
                      <th class="text-end">Subtotal</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($order->items as $item)
                    <tr>
                      <td>
                        <div class="d-flex align-items-center">
                          @php
                            $productImage = null;
                            if ($item->variation && isset($item->variation->foto)) {
                              $productImage = asset('storage/product/' . $item->variation->foto);
                            } elseif ($item->product && isset($item->product->foto)) {
                              $productImage = asset('storage/product/' . $item->product->foto);
                            }
                          @endphp
                          
                          @if($productImage)
                          <img src="{{ $productImage }}" alt="Product" 
                              class="rounded border me-3" style="width: 50px; height: 50px; object-fit: cover;">
                          @else
                          <div class="bg-light rounded border me-3 d-flex align-items-center justify-content-center"
                              style="width: 50px; height: 50px;">
                              <i class="bi bi-image text-secondary"></i>
                          </div>
                          @endif
                          
                          <div>
                            <h6 class="mb-0">{{ $item->product->nama_produk ?? 'Produk tidak ditemukan' }}</h6>
                            <span class="text-muted small">ID: {{ $item->product_id }}</span>
                          </div>
                        </div>
                      </td>
                      <td>{{ $item->variation->warna ?? '-' }}</td>
                      <td class="text-end">
                        @php
                          $harga = $item->harga;
                          $diskon = $item->variation ? $item->variation->discount : 0;
                          $hargaSetelahDiskon = $diskon > 0 ? $harga - ($harga * $diskon / 100) : $harga;
                        @endphp
                        @if($diskon > 0)
                          <span class="text-decoration-line-through text-muted">Rp {{ number_format($harga, 0, ',', '.') }}</span><br>
                          <span class="text-danger">Rp {{ number_format($hargaSetelahDiskon, 0, ',', '.') }}</span>
                        @else
                          Rp {{ number_format($harga, 0, ',', '.') }}
                        @endif
                      </td>
                      <td class="text-center">
                        @if($diskon > 0)
                          <span class="badge" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); color: #AD1457; padding: 4px 8px; border-radius: 12px; font-weight: 600; font-size: 11px;">{{ $diskon }}%</span>
                        @else
                          -
                        @endif
                      </td>
                      <td class="text-center">{{ $item->qty }}</td>
                      <td class="text-end">Rp {{ number_format($hargaSetelahDiskon * $item->qty, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                  </tbody>
                  <tfoot class="table-light">
                    <tr>
                      <td colspan="5" class="text-end fw-bold">Subtotal Produk</td>
                      <td class="text-end">Rp {{ number_format($order->total_harga - $order->shipping_cost, 0, ',', '.') }}</td>
                    </tr>
                    @if($order->shipping_method !== 'pickup')
                    <tr>
                      <td colspan="5" class="text-end fw-bold">Ongkos Kirim</td>
                      <td class="text-end">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    @php
                      $finalOrderTotal = $order->payment && $order->payment->gross_amount > $order->total_harga
                        ? $order->payment->gross_amount
                        : $order->total_harga;
                      $tax = $finalOrderTotal - $order->total_harga;
                    @endphp
                    @if($tax > 0)
                    <tr>
                      <td colspan="5" class="text-end fw-bold">Pajak & Biaya Admin</td>
                      <td class="text-end">Rp {{ number_format($tax, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    <tr>
                      <td colspan="5" class="text-end fw-bold fs-5">Total Belanja</td>
                      <td class="text-end fw-bold fs-5">Rp {{ number_format($finalOrderTotal, 0, ',', '.') }}</td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
            
        <!-- Action Card and Payment Info -->
        <div class="col-lg-4">
          @if(in_array($order->status, ['pending', 'completed', 'diproses', 'dikirim']))
          <!-- Order Actions -->
          <div class="card mb-4 border-left-success">
            <div class="card-header bg-light py-3">
              <h5 class="card-title mb-0">Tindakan</h5>
            </div>
            <div class="card-body">
              @if($order->status == 'completed' && $order->payment && $order->payment->isVerified())
              <form action="{{ route('admin.orders.process', $order->id) }}" method="POST" class="mb-3">
                @csrf
                <div class="d-grid">
                  <button type="submit" style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 8px; padding: 12px 20px; font-weight: 600; box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3); transition: all 0.3s ease; width: 100%;"
                          onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(233, 30, 99, 0.4)'"
                          onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(233, 30, 99, 0.3)'">
                    <i class="bi bi-box-seam me-2"></i>Proses Pesanan
                  </button>
                </div>
                <small class="text-muted">Pesanan akan ditandai sebagai sedang diproses.</small>
              </form>
              @endif
              
              @if($order->status == 'diproses')
                @if($order->shipping_service == 'Pickup')
                <form action="{{ route('admin.orders.ready-pickup', $order->id) }}" method="POST" class="mb-3">
                  @csrf
                  <div class="d-grid">
                    <button type="submit" style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 8px; padding: 15px 20px; font-weight: 600; box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3); transition: all 0.3s ease; width: 100%; font-size: 16px;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(233, 30, 99, 0.4)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(233, 30, 99, 0.3)'">
                      <i class="bi bi-shop me-2"></i>Siap Diambil
                    </button>
                  </div>
                  <small class="text-muted">Pesanan akan ditandai siap untuk diambil di toko.</small>
                </form>
                @else
                <form action="{{ route('admin.orders.ship', $order->id) }}" method="POST" class="mb-3">
                  @csrf
                  <div class="mb-3">
                    <label for="tracking_number" class="form-label fw-bold">Nomor Resi</label>
                    <input type="text" class="form-control form-control-lg @error('tracking_number') is-invalid @enderror" 
                        id="tracking_number" name="tracking_number" placeholder="Masukkan nomor resi pengiriman" required>
                    @error('tracking_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="d-grid">
                    <button type="submit" style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 8px; padding: 15px 20px; font-weight: 600; box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3); transition: all 0.3s ease; width: 100%; font-size: 16px;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(233, 30, 99, 0.4)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(233, 30, 99, 0.3)'">
                      <i class="bi bi-truck me-2"></i>Kirim Pesanan
                    </button>
                  </div>
                  <small class="text-muted">Pesanan akan ditandai sebagai sedang dikirim.</small>
                </form>
                @endif
              @endif
              
              @if($order->status == 'siap_diambil')
              <form action="{{ route('admin.orders.picked-up', $order->id) }}" method="POST" class="mb-3">
                @csrf
                <div class="d-grid">
                  <button type="submit" style="background: linear-gradient(135deg, #4CAF50 0%, #66BB6A 100%); color: white; border: none; border-radius: 8px; padding: 15px 20px; font-weight: 600; box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3); transition: all 0.3s ease; width: 100%; font-size: 16px;"
                          onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(76, 175, 80, 0.4)'"
                          onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(76, 175, 80, 0.3)'">
                    <i class="bi bi-check-circle me-2"></i>Konfirmasi Pengambilan
                  </button>
                </div>
                <small class="text-muted">Pesanan akan ditandai sebagai sudah diambil oleh pelanggan.</small>
              </form>
              @endif
              
              @if(in_array($order->status, ['pending', 'completed']))
              <div class="text-center my-3">--- ATAU ---</div>
              <div class="d-grid">
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelOrderModal">
                  <i class="bi bi-x-circle"></i> Batalkan Pesanan
                </button>
              </div>
              @endif
            </div>
          </div>
          @endif
          
          <!-- Payment Info -->
          @if($order->payment)
          <div class="card mb-4 border-left-warning">
            <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">Informasi Pembayaran</h5>
              <a href="{{ route('admin.payments.show', $order->payment->id) }}"
                 style="background: linear-gradient(135deg, #2196F3 0%, #42A5F5 100%); color: white; border: none; border-radius: 6px; padding: 6px 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3); transition: all 0.3s ease; text-decoration: none; font-size: 12px;"
                 onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(33, 150, 243, 0.4)'"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(33, 150, 243, 0.3)'">
                <i class="bi bi-eye me-1"></i>Detail
              </a>
            </div>
            <div class="card-body">
              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <h6 class="fw-bold mb-0">Status Pembayaran</h6>
                  @php
                    // Semantic colors untuk status pembayaran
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
                    ];
                    $paymentStyle = $paymentColors[$paymentStatus] ?? ['bg' => 'linear-gradient(135deg, #F5F5F5 0%, #EEEEEE 100%)', 'color' => '#757575'];
                  @endphp
                  <span class="badge" style="background: {{ $paymentStyle['bg'] }}; color: {{ $paymentStyle['color'] }}; padding: 6px 12px; border-radius: 15px; font-weight: 600; font-size: 12px;">
                    {{ $order->payment->status_label }}
                  </span>
                </div>
                
                @if($order->payment->isVerified())
                  <div class="small mt-1">
                    <i class="bi bi-check-circle-fill text-success"></i> 
                    Diverifikasi pada {{ \Carbon\Carbon::parse($order->payment->verified_at)->setTimezone('Asia/Jakarta')->format('d M Y H:i') }} WIB
                  </div>
                @endif
              </div>
              
              <hr>
              
              <div class="mb-3">
                <h6 class="fw-bold mb-2">Metode Pembayaran</h6>
                <div class="d-flex align-items-center bg-light rounded p-2 mb-2">
                  <div class="me-3">
                    <i class="bi bi-credit-card-2-front fs-4"></i>
                  </div>
                  <div>
                    <div class="fw-semibold">
                      @if($order->payment->payment_transaction_id)
                        <span class="badge me-2" style="background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%); color: #1565C0; padding: 4px 8px; border-radius: 12px; font-weight: 600; font-size: 11px;">Midtrans</span>
                        @if($order->payment->payment_type)
                          @php
                            $paymentTypeLabel = match($order->payment->payment_type) {
                              'bank_transfer' => 'Bank Transfer',
                              'credit_card' => 'Kartu Kredit',
                              'echannel' => 'E-Channel',
                              'gopay' => 'GoPay',
                              'shopeepay' => 'ShopeePay',
                              'qris' => 'QRIS',
                              'cstore' => 'Convenience Store',
                              'akulaku' => 'Akulaku',
                              default => ucfirst($order->payment->payment_type ?? 'N/A')
                            };
                          @endphp
                          {{ $paymentTypeLabel }}
                        @endif
                      @elseif($order->payment->paymentMethod)
                        <span class="badge me-2" style="background: linear-gradient(135deg, #F5F5F5 0%, #EEEEEE 100%); color: #757575; padding: 4px 8px; border-radius: 12px; font-weight: 600; font-size: 11px;">Manual</span>
                        {{ $order->payment->paymentMethod->name }}
                      @else
                        -
                      @endif
                    </div>

                    @if($order->payment->payment_method || $order->payment->bank_name)
                    <div class="small text-muted">
                      @php
                        $bankName = $order->payment->payment_method ?? $order->payment->bank_name;
                        $bankLabel = match($bankName) {
                          'bca' => 'BCA',
                          'bni' => 'BNI',
                          'bri' => 'BRI',
                          'mandiri' => 'Mandiri',
                          'permata' => 'Permata',
                          'cimb' => 'CIMB Niaga',
                          'danamon' => 'Danamon',
                          'maybank' => 'Maybank',
                          'gopay' => 'GoPay',
                          'shopeepay' => 'ShopeePay',
                          'qris' => 'QRIS',
                          'indomaret' => 'Indomaret',
                          'alfamart' => 'Alfamart',
                          'akulaku' => 'Akulaku',
                          default => strtoupper($bankName)
                        };
                      @endphp
                      Bank/Provider: {{ $bankLabel }}
                    </div>
                    @endif
                    
                    @if($order->payment->account_name)
                    <small class="d-block text-muted">
                      Pengirim: {{ $order->payment->account_name }}
                    </small>
                    @endif
                    
                    @if($order->payment->payment_date)
                    <small class="d-block text-muted">
                      Tanggal: {{ date('d M Y', strtotime($order->payment->payment_date)) }}
                    </small>
                    @endif
                  </div>
                </div>
              </div>
              
              @if($order->payment->payment_notes)
              <div class="mb-3">
                <h6 class="fw-bold mb-2">Catatan Pembayaran</h6>
                <div class="bg-light rounded p-2">
                  <small>{{ $order->payment->payment_notes }}</small>
                </div>
              </div>
              @endif
              
              @if($order->payment->proof_image)
              <div class="text-center mt-3">
                <h6 class="fw-bold mb-2">Bukti Pembayaran</h6>
                <div class="position-relative mb-2">
                  <img src="{{ $order->payment->proof_image_url }}" alt="Bukti Pembayaran" class="img-fluid border rounded shadow-sm" style="max-height: 200px;">
                  <a href="{{ $order->payment->proof_image_url }}" target="_blank" class="position-absolute top-0 end-0 bg-white rounded-circle m-2 p-1 shadow-sm">
                    <i class="bi bi-arrows-fullscreen"></i>
                  </a>
                </div>
                <a href="{{ $order->payment->proof_image_url }}" target="_blank"
                   style="background: linear-gradient(135deg, #2196F3 0%, #42A5F5 100%); color: white; border: none; border-radius: 6px; padding: 6px 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3); transition: all 0.3s ease; text-decoration: none; font-size: 12px;"
                   onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(33, 150, 243, 0.4)'"
                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(33, 150, 243, 0.3)'">
                  <i class="bi bi-arrows-fullscreen me-1"></i>Lihat Gambar Penuh
                </a>
              </div>
              @endif
            </div>
          </div>
          @else
          <div class="card mb-4">
            <div class="card-body">
              <div class="alert alert-warning mb-0">
                <h6 class="alert-heading">Belum Ada Pembayaran</h6>
                <p class="mb-0">Pesanan ini belum memiliki data pembayaran.</p>
              </div>
            </div>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Batalkan Pesanan -->
<div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-labelledby="cancelOrderModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cancelOrderModalLabel">Batalkan Pesanan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label for="reason">Alasan Pembatalan <span class="text-danger">*</span></label>
            <textarea class="form-control" id="reason" name="reason" rows="3" required></textarea>
            <small class="text-muted">Berikan alasan mengapa pesanan ini dibatalkan. Informasi ini akan ditampilkan kepada pelanggan.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Batalkan Pesanan</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@section('css')
<style>
  /* Content and card styling */
  .content-wrapper {
    padding: 20px;
  }

  .card {
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.05);
    margin-bottom: 20px;
  }

  .card-header {
    padding: 20px 20px 10px;
  }

  .card-header h3 {
    margin-bottom: 5px;
    font-weight: 600;
  }

  /* Responsive Design */
  @media (max-width: 768px) {
    .content-wrapper {
      padding: 10px;
    }

    .card-header h3 {
      font-size: 1.25rem;
    }

    .card-body {
      padding: 15px;
    }

    .d-flex.justify-content-between {
      flex-direction: column;
      align-items: flex-start !important;
    }

    .d-flex.justify-content-between > div:last-child {
      margin-top: 5px;
      font-weight: bold;
    }

    .table-responsive {
      font-size: 0.875rem;
    }

    .btn {
      width: 100%;
      margin-bottom: 10px;
    }

    .action-buttons .btn {
      width: auto;
      margin-bottom: 5px;
    }
  }

  @media (max-width: 576px) {
    .card-header {
      padding: 15px;
    }

    .card-body {
      padding: 10px;
    }

    .fs-5 {
      font-size: 1rem !important;
    }

    .table td, .table th {
      padding: 0.5rem;
      font-size: 0.8rem;
    }

    .breadcrumb {
      font-size: 0.875rem;
    }
  }
  
  /* Card Border Styles */
  .border-left-primary {
    border-left: 4px solid #4e73df;
  }
  .border-left-success {
    border-left: 4px solid #1cc88a;
  }
  .border-left-info {
    border-left: 4px solid #36b9cc;
  }
  .border-left-warning {
    border-left: 4px solid #f6c23e;
  }

  /* Timeline Style */
  .timeline-bullets {
    position: relative;
    padding-left: 0;
    list-style: none;
    margin-left: 15px;
  }

  .timeline-item {
    position: relative;
    padding-left: 30px;
    margin-bottom: 20px;
  }

  .timeline-marker {
    position: absolute;
    left: 0;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    background-color: #e0e0e0;
  }

  .timeline-marker::before {
    content: '';
    position: absolute;
    left: 7px;
    height: 100%;
    top: 15px;
    width: 1px;
    background-color: #e0e0e0;
  }

  .timeline-item:last-child .timeline-marker::before {
    display: none;
  }

  .timeline-item.completed .timeline-marker {
    background-color: #1cc88a;
  }

  .timeline-content {
    padding-bottom: 5px;
  }

  /* New styles for improved shipping display */
  .shipping-icon {
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .map-container {
    overflow: hidden;
  }

  .shipping-card {
    transition: all 0.3s ease;
  }

  .shipping-card:hover {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
  }

  /* Add subtle animations */
  @keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
  }

  .timeline-item.completed .timeline-marker {
    animation: pulse 2s infinite;
  }
</style>
@endsection 