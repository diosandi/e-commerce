@extends('admin.layouts.main')

@section('css')
<style>
    /* Pink theme konsisten dengan Order Management */
    .content-wrapper {
        background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%);
        min-height: 100vh;
        padding: 20px;
    }

    .card-header {
        background: linear-gradient(135deg, #E91E63 0%, #AD1457 100%);
        color: white;
        border-radius: 15px 15px 0 0;
    }

    .card-header h4 {
        color: white !important;
        font-weight: 600;
        margin: 0;
    }

    .card-header p {
        color: rgba(255, 255, 255, 0.8) !important;
        margin: 5px 0 0 0;
    }

    .breadcrumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        padding: 8px 12px;
        margin-top: 10px;
    }

    .breadcrumb-item a {
        color: white;
        text-decoration: none;
    }

    .breadcrumb-item.active {
        color: rgba(255, 255, 255, 0.8);
    }

    .border-left-warning {
        border-left: 4px solid #e91e63 !important;
    }

    .table-borderless td {
        padding: 8px 0;
        border: none;
        color: #333;
    }

    .table-borderless td:first-child {
        font-weight: 500;
        color: #6c757d;
    }

    .fw-bold {
        color: #e91e63 !important;
    }
</style>
@endsection

@section('container')
<div class="content-wrapper">
  <div class="card" style="border-radius: 15px; border: none; box-shadow: 0 4px 20px rgba(233, 30, 99, 0.1);">
    <div class="card-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
      <h3 style="color: #AD1457; margin-bottom: 8px; font-weight: 700;">
        <i class="mdi mdi-credit-card me-2"></i>Detail Pembayaran #{{ $payment->kode_transaksi }}
      </h3>
      <p class="text-subtitle" style="color: #AD1457; margin-bottom: 0; opacity: 0.8;">Informasi lengkap transaksi pembayaran</p>
      <nav aria-label="breadcrumb" class="mt-2">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.payments.index') }}">Pembayaran</a></li>
          <li class="breadcrumb-item active" aria-current="page">Detail</li>
        </ol>
      </nav>
    </div>
    <div class="card-body">
      <div class="row">
        <!-- Payment Info -->
        <div class="col-lg-{{ $payment->proof_image ? '7' : '12' }} col-md-12 mb-4">
          <div class="card border-left-warning h-100">
            <div class="card-header bg-light py-3">
              <h5 class="card-title mb-0">Informasi Pembayaran</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <h6 class="fw-bold mb-2">Status Pembayaran</h6>
                    @php
                      // Semantic colors untuk status pembayaran - konsisten dengan index
                      $paymentStatus = $payment->payment_status;
                      $paymentColors = [
                        'pending' => ['bg' => 'linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%)', 'color' => '#E65100', 'icon' => 'mdi-clock-outline'],
                        'success' => ['bg' => 'linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%)', 'color' => '#2E7D32', 'icon' => 'mdi-check-circle-outline'],
                        'settlement' => ['bg' => 'linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%)', 'color' => '#2E7D32', 'icon' => 'mdi-check-circle-outline'],
                        'capture' => ['bg' => 'linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%)', 'color' => '#2E7D32', 'icon' => 'mdi-check-circle-outline'],
                        'deny' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828', 'icon' => 'mdi-close-circle-outline'],
                        'denied' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828', 'icon' => 'mdi-close-circle-outline'],
                        'expire' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828', 'icon' => 'mdi-timer-off-outline'],
                        'failure' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828', 'icon' => 'mdi-alert-circle-outline'],
                        'cancel' => ['bg' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)', 'color' => '#C62828', 'icon' => 'mdi-cancel'],
                      ];
                      $paymentStyle = $paymentColors[$paymentStatus] ?? ['bg' => 'linear-gradient(135deg, #F5F5F5 0%, #EEEEEE 100%)', 'color' => '#757575', 'icon' => 'mdi-help-circle-outline'];
                    @endphp
                    <span class="badge mb-3" style="background: {{ $paymentStyle['bg'] }}; color: {{ $paymentStyle['color'] }}; padding: 8px 16px; border-radius: 15px; font-weight: 600; font-size: 14px;">
                      <i class="mdi {{ $paymentStyle['icon'] }} me-1"></i>{{ $payment->status_label }}
                    </span>
                    
                    @if($payment->verified_at)
                    <div>
                        Diverifikasi pada {{ \Carbon\Carbon::parse($payment->verified_at)->setTimezone('Asia/Jakarta')->format('d M Y H:i') }} WIB
                    </div>
                    @endif

                    @if($payment->payment_status == 'denied' && $payment->status_message)
                      <div class="small text-danger mt-1">
                        <i class="bi bi-x-circle-fill"></i>
                        Alasan penolakan: {{ $payment->status_message }}
                      </div>
                    @elseif($payment->payment_status == 'cancel' && $payment->status_message)
                      <div class="small text-warning mt-1">
                        <i class="bi bi-x-octagon-fill"></i>
                        Alasan pembatalan: {{ $payment->status_message }}
                      </div>
                    @endif
                  </div>
                  
                  <div class="mb-3">
                    <h6 class="fw-bold mb-2">Detail Transaksi</h6>
                    <table class="table table-sm table-borderless">
                      <tr>
                        <td width="40%">Kode Transaksi</td>
                        <td width="5%">:</td>
                        <td>{{ $payment->order->kode_transaksi ?? 'N/A' }}</td>
                      </tr>
                      <tr>
                        <td>Pembeli (Akun)</td>
                        <td>:</td>
                        <td>
                          @if($payment->order->user)
                            <strong>{{ $payment->order->user->name }}</strong>
                            <br><small class="text-muted">📧 {{ $payment->order->user->email }}</small>
                            @if($payment->order->user->no_hp)
                              <br><small class="text-muted">📞 {{ $payment->order->user->no_hp }}</small>
                            @endif
                          @else
                            <span class="text-muted">N/A</span>
                          @endif
                        </td>
                      </tr>
                      <tr>
                        <td>Penerima Barang</td>
                        <td>:</td>
                        <td>
                          <strong>{{ $payment->order->nama_customer ?? 'N/A' }}</strong>
                          @if($payment->order->no_hp)
                            <br><small class="text-muted">{{ $payment->order->no_hp }}</small>
                          @endif
                        </td>
                      </tr>
                      <tr>
                        <td>Tanggal</td>
                        <td>:</td>
                        <td>{{ \Carbon\Carbon::parse($payment->created_at)->setTimezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</td>
                      </tr>
                      <tr>
                        <td>Gateway Pembayaran</td>
                        <td>:</td>
                        <td>
                          @if($payment->payment_transaction_id)
                            <span class="badge" style="background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%); color: #1565C0; padding: 6px 12px; border-radius: 12px; font-weight: 600; font-size: 12px;">
                              <i class="mdi mdi-credit-card-outline me-1"></i>Midtrans
                            </span>
                          @elseif($payment->payment_gateway === 'manual')
                            <span class="badge" style="background: linear-gradient(135deg, #F5F5F5 0%, #EEEEEE 100%); color: #757575; padding: 6px 12px; border-radius: 12px; font-weight: 600; font-size: 12px;">
                              <i class="mdi mdi-bank-transfer me-1"></i>Manual Transfer
                            </span>
                          @else
                            <span class="badge" style="background: linear-gradient(135deg, #F5F5F5 0%, #EEEEEE 100%); color: #757575; padding: 6px 12px; border-radius: 12px; font-weight: 600; font-size: 12px;">
                              <i class="mdi mdi-minus me-1"></i>-
                            </span>
                          @endif
                        </td>
                      </tr>
                      <tr>
                        <td>Metode Pembayaran</td>
                        <td>:</td>
                        <td>
                          @php
                            // Konsistensi dengan tampilan index - gunakan logika yang sama
                            $methodDisplay = '';

                            if ($payment->payment_type && $payment->payment_gateway === 'midtrans') {
                              // Untuk Midtrans, gunakan kombinasi payment_type dan bank_name
                              switch($payment->payment_type) {
                                case 'bank_transfer':
                                  if ($payment->bank_name) {
                                    $bankLabels = [
                                      'bca' => 'BCA Virtual Account',
                                      'bni' => 'BNI Virtual Account',
                                      'bri' => 'BRI Virtual Account',
                                      'permata' => 'Permata Virtual Account',
                                      'other' => 'Virtual Account'
                                    ];
                                    $methodDisplay = $bankLabels[$payment->bank_name] ?? 'Virtual Account';
                                  } else {
                                    $methodDisplay = 'Bank Transfer';
                                  }
                                  break;
                                case 'echannel':
                                  $methodDisplay = 'Mandiri Bill Payment';
                                  break;
                                case 'credit_card':
                                  $methodDisplay = 'Kartu Kredit';
                                  break;
                                case 'gopay':
                                  $methodDisplay = 'GoPay';
                                  break;
                                case 'shopeepay':
                                  $methodDisplay = 'ShopeePay';
                                  break;
                                case 'qris':
                                  $methodDisplay = 'QRIS';
                                  break;
                                case 'cstore':
                                  $methodDisplay = 'Convenience Store';
                                  break;
                                case 'akulaku':
                                  $methodDisplay = 'Akulaku';
                                  break;
                                default:
                                  $methodDisplay = ucfirst($payment->payment_type);
                              }
                            } else {
                              $methodDisplay = '-';
                            }
                          @endphp
                          {{ $methodDisplay }}
                        </td>
                      </tr>
                      <tr>
                        <td>Bank/Provider</td>
                        <td>:</td>
                        <td>
                          @php
                            $bankName = null;

                            // Prioritas 1: Coba dari midtrans_response untuk mendapatkan bank spesifik
                            if ($payment->midtrans_response) {
                              $response = is_array($payment->midtrans_response) ? $payment->midtrans_response : json_decode($payment->midtrans_response, true);
                              if (isset($response['va_numbers']) && is_array($response['va_numbers']) && count($response['va_numbers']) > 0) {
                                $bankName = $response['va_numbers'][0]['bank'] ?? null;
                              }
                            }

                            // Prioritas 2: Jika tidak ada dari VA, gunakan payment_type
                            if (!$bankName && $payment->payment_type) {
                              $paymentTypeToBankMap = [
                                'bank_transfer' => 'bank_transfer', // akan dicek lagi di VA
                                'echannel' => 'mandiri',
                                'permata' => 'permata',
                                'bca_va' => 'bca',
                                'bni_va' => 'bni',
                                'bri_va' => 'bri',
                                'other_va' => 'virtual_account',
                                'gopay' => 'gopay',
                                'shopeepay' => 'shopeepay',
                                'qris' => 'qris',
                                'cstore' => 'convenience_store',
                                'akulaku' => 'akulaku',
                                'credit_card' => 'credit_card'
                              ];
                              $bankName = $paymentTypeToBankMap[$payment->payment_type] ?? $payment->payment_type;
                            }

                            $bankLabels = [
                              'bca' => 'BCA (Bank Central Asia)',
                              'bni' => 'BNI (Bank Negara Indonesia)',
                              'bri' => 'BRI (Bank Rakyat Indonesia)',
                              'mandiri' => 'Bank Mandiri',
                              'permata' => 'Bank Permata',
                              'cimb' => 'CIMB Niaga',
                              'danamon' => 'Bank Danamon',
                              'maybank' => 'Maybank',
                              'mega' => 'Bank Mega',
                              'bii' => 'Bank Internasional Indonesia',
                              'panin' => 'Panin Bank',
                              'indomaret' => 'Indomaret',
                              'alfamart' => 'Alfamart',
                              'gopay' => 'GoPay',
                              'shopeepay' => 'ShopeePay',
                              'qris' => 'QRIS',
                              'akulaku' => 'Akulaku'
                            ];
                          @endphp

                          @if($bankName)
                            {{ $bankLabels[strtolower($bankName)] ?? ucfirst($bankName) }}
                          @else
                            -
                          @endif
                        </td>
                      </tr>
                      @if($payment->payment_transaction_id)
                      <tr>
                        <td>Transaction ID</td>
                        <td>:</td>
                        <td>{{ $payment->payment_transaction_id }}</td>
                      </tr>
                      @endif
                    </table>
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="mb-3">
                    <h6 class="fw-bold mb-2">Detail Pembayaran</h6>
                    <table class="table table-sm table-borderless">
                      <tr>
                        <td width="40%">Jumlah</td>
                        <td width="5%">:</td>
                        <td class="fw-bold">
                          Rp {{ number_format($payment->gross_amount, 0, ',', '.') }}
                        </td>
                      </tr>
                      <tr>
                        <td>Tanggal Pembayaran</td>
                        <td>:</td>
                        <td>{{ \Carbon\Carbon::parse($payment->order->created_at)->setTimezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</td>
                      </tr>
                      @if($payment->bank_name)
                      <tr>
                        <td>Bank/E-Wallet</td>
                        <td>:</td>
                        <td>{{ $payment->bank_name }}</td>
                      </tr>
                      @endif
                      @if($payment->account_number)
                      <tr>
                        <td>Nomor Rekening</td>
                        <td>:</td>
                        <td>{{ $payment->account_number }}</td>
                      </tr>
                      @endif
                      @if($payment->account_name)
                      <tr>
                        <td>Nama Pemilik</td>
                        <td>:</td>
                        <td>{{ $payment->account_name }}</td>
                      </tr>
                      @endif
                      @if($payment->transaction_time)
                      <tr>
                        <td>Waktu Transaksi</td>
                        <td>:</td>
                        <td>{{ \Carbon\Carbon::parse($payment->transaction_time)->setTimezone('Asia/Jakarta')->format('d M Y H:i:s') }} WIB</td>
                      </tr>
                      @endif
                    </table>
                  </div>
                  
                  @if($payment->payment_notes)
                  <div class="mb-3">
                    <h6 class="fw-bold mb-2">Catatan Pembayaran</h6>
                    <div class="bg-light rounded p-2 border">
                      <p class="mb-0">{{ $payment->payment_notes }}</p>
                    </div>
                  </div>
                  @endif
                </div>
              </div>
              
              @if($payment->payment_status == 'uploaded' && !$payment->isVerified())
              <div class="d-flex justify-content-end mt-4">
                <button type="button" class="btn btn-danger me-2" data-bs-toggle="modal" data-bs-target="#rejectModal">
                  <i class="bi bi-x-circle"></i> Tolak Pembayaran
                </button>
                <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST">
                  @csrf
                  <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Verifikasi Pembayaran
                  </button>
                </form>
              </div>
              @elseif(in_array($payment->payment_status, ['pending', 'uploaded']) && !$payment->isVerified())
              <div class="d-flex justify-content-end mt-4">
                <button type="button" class="btn btn-warning me-2" data-bs-toggle="modal" data-bs-target="#cancelModal">
                  <i class="bi bi-x-octagon"></i> Batalkan Pembayaran
                </button>
                @if($payment->payment_status == 'uploaded')
                <button type="button" class="btn btn-danger me-2" data-bs-toggle="modal" data-bs-target="#rejectModal">
                  <i class="bi bi-x-circle"></i> Tolak Pembayaran
                </button>
                <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST">
                  @csrf
                  <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Verifikasi Pembayaran
                  </button>
                </form>
                @endif
              </div>
              @endif
            </div>
          </div>
        </div>
                
        <!-- Bukti Pembayaran -->
        @if($payment->proof_image)
        <div class="col-lg-5 col-md-12 mb-4">
          <div class="card border-left-info h-100">
            <div class="card-header bg-light py-3">
              <h5 class="card-title mb-0">Bukti Pembayaran</h5>
            </div>
            <div class="card-body">
              <div class="text-center">
                <div class="position-relative mb-3">
                  <img src="{{ $payment->proof_image_url }}" alt="Bukti Pembayaran" class="img-fluid border rounded shadow-sm" style="max-height: 350px;">
                  <a href="{{ $payment->proof_image_url }}" target="_blank" class="position-absolute top-0 end-0 bg-white rounded-circle m-2 p-1 shadow-sm">
                    <i class="bi bi-arrows-fullscreen"></i>
                  </a>
                </div>
                <a href="{{ $payment->proof_image_url }}" target="_blank" class="btn btn-primary">
                  <i class="bi bi-arrows-fullscreen"></i> Lihat Gambar Penuh
                </a>
                <p class="text-muted small mt-2">Klik gambar untuk melihat ukuran penuh</p>
              </div>
            </div>
          </div>
        </div>
        @endif
      </div>
      
      <!-- Order Info -->
      <div class="row mt-4">
        <div class="col-12">
          <div class="card border-left-primary">
            <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">Detail Pesanan</h5>
              <a href="{{ route('admin.orders.show', $payment->order->id) }}" title="Lihat Detail Pesanan"
                 style="background: linear-gradient(135deg, #2196F3 0%, #42A5F5 100%); color: white; border: none; border-radius: 6px; padding: 8px 16px; font-weight: 600; box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3); transition: all 0.3s ease; text-decoration: none;"
                 onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(33, 150, 243, 0.4)'"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(33, 150, 243, 0.3)'">
                <i class="mdi mdi-eye me-1"></i>Lihat Detail Pesanan
              </a>
            </div>
            <div class="card-body">
              <div class="mb-3">
                <h6 class="fw-bold mb-2">Status Pesanan</h6>
                @php
                  // Semantic colors untuk status pesanan - konsisten dengan order management
                  $orderStatus = $payment->order->status;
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
                  $statusStyle = $statusColors[$orderStatus] ?? $statusColors['pending'];
                @endphp
                <span class="badge" style="background: {{ $statusStyle['bg'] }}; color: {{ $statusStyle['color'] }}; padding: 8px 16px; border-radius: 15px; font-weight: 600; font-size: 14px;">
                  {{ $payment->order->status_label }}
                </span>
              </div>
              
              <div class="table-responsive">
                <table class="table table-bordered table-hover">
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
                    @foreach($payment->order->items as $item)
                    <tr>
                      <td>{{ $item->product->nama_produk ?? 'N/A' }}</td>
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
                          <span class="badge bg-danger">{{ $diskon }}%</span>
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
                    @php
                      // Hitung subtotal dengan discount
                      $calculatedSubtotal = 0;
                      foreach ($payment->order->items as $item) {
                        $harga = $item->harga;
                        $diskon = $item->variation ? $item->variation->discount : 0;
                        $hargaSetelahDiskon = $diskon > 0 ? $harga - ($harga * $diskon / 100) : $harga;
                        $calculatedSubtotal += $hargaSetelahDiskon * $item->qty;
                      }
                      $tax = $payment->gross_amount - ($calculatedSubtotal + $payment->order->shipping_cost);
                    @endphp
                    <tr>
                      <td colspan="5" class="text-end fw-bold">Subtotal Produk</td>
                      <td class="text-end">Rp {{ number_format($calculatedSubtotal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                      <td colspan="5" class="text-end fw-bold">Ongkos Kirim</td>
                      <td class="text-end">Rp {{ number_format($payment->order->shipping_cost, 0, ',', '.') }}</td>
                    </tr>
                    @if($tax > 0)
                    <tr>
                      <td colspan="5" class="text-end fw-bold">Pajak & Biaya Admin</td>
                      <td class="text-end">Rp {{ number_format($tax, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    <tr>
                      <td colspan="5" class="text-end fw-bold fs-5">Total Pembayaran</td>
                      <td class="text-end fw-bold fs-5">Rp {{ number_format($payment->gross_amount, 0, ',', '.') }}</td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tolak Pembayaran -->
@if($payment->payment_status == 'uploaded' && !$payment->isVerified())
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="rejectModalLabel">Tolak Pembayaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('admin.payments.reject', $payment->id) }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label for="reason">Alasan Penolakan <span class="text-danger">*</span></label>
            <textarea class="form-control" id="reason" name="reason" rows="3" required></textarea>
            <small class="text-muted">Alasan ini akan ditampilkan kepada pelanggan.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Tolak Pembayaran</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif

<!-- Modal Batalkan Pembayaran -->
@if(in_array($payment->payment_status, ['pending', 'uploaded']) && !$payment->isVerified())
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cancelModalLabel">Batalkan Pembayaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/admin/payments/{{ $payment->id }}/cancel" method="POST">
        @csrf
        <div class="modal-body">
          <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <strong>Perhatian!</strong> Tindakan ini akan:
            <ul class="mb-0 mt-2">
              <li>Membatalkan pembayaran dan pesanan</li>
              <li>Mengembalikan stok produk ke inventory</li>
              <li>Tidak dapat dibatalkan setelah dikonfirmasi</li>
            </ul>
          </div>

          <div class="form-group">
            <p><strong>Apakah Anda yakin ingin membatalkan pembayaran ini?</strong></p>
            <p class="text-muted">Tindakan ini tidak dapat dibatalkan.</p>
            <input type="hidden" name="reason" value="Dibatalkan oleh admin">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-warning">
            <i class="bi bi-x-octagon"></i> Batalkan Pembayaran
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif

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

    .row {
      margin: 0;
    }

    .col-md-7, .col-md-5 {
      padding: 0 5px;
      margin-bottom: 20px;
    }

    .table-responsive {
      font-size: 0.875rem;
    }

    .table-sm td, .table-sm th {
      padding: 0.5rem 0.25rem;
    }

    .btn {
      width: 100%;
      margin-bottom: 10px;
    }
  }

  @media (max-width: 576px) {
    .card-header {
      padding: 15px;
    }

    .card-body {
      padding: 10px;
    }

    .table td, .table th {
      padding: 0.5rem;
      font-size: 0.8rem;
    }

    .table-sm td {
      padding: 0.25rem;
      font-size: 0.75rem;
    }

    .breadcrumb {
      font-size: 0.875rem;
    }

    .fs-5 {
      font-size: 1rem !important;
    }
  }
  
  .table td, .table th {
    vertical-align: middle;
  }
</style>
@endsection 