@extends('admin.layouts.main')

@section('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
    .dataTables_wrapper .dataTables_length {
        margin-bottom: 15px;
    }
    .table td {
        vertical-align: middle;
    }
    .badge {
        font-size: 0.875rem;
    }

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

    .table thead th {
        background: linear-gradient(135deg, #E91E63 0%, #AD1457 100%) !important;
        color: white !important;
        border: none;
        font-weight: 600;
    }
</style>
@endsection

@section('container')
<div class="content-wrapper">
  <div class="card" style="border-radius: 15px; border: none; box-shadow: 0 4px 20px rgba(233, 30, 99, 0.1);">
    <div class="card-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
      <div class="d-flex justify-content-between align-items-center">
        <div>
      <h3 style="color: #AD1457; margin-bottom: 8px; font-weight: 700;">
        <i class="mdi mdi-cash-multiple me-2"></i>Payment Management
      </h3>
      <p class="text-subtitle" style="color: #AD1457; margin-bottom: 15px; opacity: 0.8;">Kelola semua transaksi pembayaran</p>
        </div>
        <div class="d-flex gap-2">
          <select class="form-select" id="statusFilter" style="min-width: 180px;">
            <option value="">Semua Status</option>
            <option value="pending">Pending</option>
            <option value="success">Success</option>
            <option value="settlement">Settlement</option>
            <option value="capture">Capture</option>
            <option value="deny">Deny</option>
            <option value="cancel">Cancel</option>
            <option value="expire">Expire</option>
            <option value="failure">Failure</option>
          </select>
        </div>
      </div>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped" id="paymentsTable" style="border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <thead style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%);">
            <tr>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">No</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Kode Transaksi</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Pembeli / Penerima</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Gateway</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Metode</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Bank/Provider</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Jumlah</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Tanggal</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Status</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($payments as $payment)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1; font-weight: 600; color: #E91E63;">{{ $payment->order->kode_transaksi ?? 'N/A' }}</td>
              <td>
                @if($payment->order->user && $payment->order->user->name !== $payment->order->nama_customer)
                  <strong>{{ $payment->order->user->name ?? 'N/A' }}</strong>
                  @if($payment->order->user->no_hp)
                    <small class="text-muted">({{ $payment->order->user->no_hp }})</small>
                  @endif
                  <br><small class="text-muted">→ {{ $payment->order->nama_customer ?? 'N/A' }}</small>
                @else
                  <strong>{{ $payment->order->nama_customer ?? 'N/A' }}</strong>
                  @if($payment->order->user)
                    <br><small class="text-muted">{{ $payment->order->user->email ?? '' }}</small>
                    @if($payment->order->user->no_hp)
                      <br><small class="text-muted">📞 {{ $payment->order->user->no_hp }}</small>
                    @endif
                  @endif
                @endif
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
                @if($payment->payment_transaction_id)
                  <span class="badge" style="background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%); color: #1565C0; padding: 6px 12px; border-radius: 15px; font-weight: 600; font-size: 12px;">
                    <i class="mdi mdi-credit-card-outline me-1"></i>Midtrans
                  </span>
                @else
                  <span class="badge" style="background: linear-gradient(135deg, #F5F5F5 0%, #EEEEEE 100%); color: #757575; padding: 6px 12px; border-radius: 15px; font-weight: 600; font-size: 12px;">
                    <i class="mdi mdi-minus me-1"></i>
                  </span>
                @endif
              </td>
              <td>
                @php
                  // Prioritas: bank_name untuk menentukan metode yang tepat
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
                      'dana' => 'dana',
                      'linkaja' => 'linkaja',
                      'ovo' => 'ovo',
                      'qris' => 'qris',
                      'cstore' => 'convenience_store',
                      'akulaku' => 'akulaku',
                      'credit_card' => 'credit_card'
                    ];
                    $bankName = $paymentTypeToBankMap[$payment->payment_type] ?? $payment->payment_type;
                  }

                  $bankLabels = [
                    'bca' => 'BCA',
                    'bni' => 'BNI',
                    'bri' => 'BRI',
                    'mandiri' => 'Bank Mandiri',
                    'permata' => 'Bank Permata',
                    'cimb' => 'CIMB Niaga',
                    'danamon' => 'Bank Danamon',
                    'maybank' => 'Maybank',
                    'bank_transfer' => 'Bank Transfer',
                    'virtual_account' => 'Virtual Account',
                    'gopay' => 'GoPay',
                    'shopeepay' => 'ShopeePay',
                    'dana' => 'DANA',
                    'linkaja' => 'LinkAja',
                    'ovo' => 'OVO',
                    'qris' => 'QRIS',
                    'convenience_store' => 'Convenience Store',
                    'indomaret' => 'Indomaret',
                    'alfamart' => 'Alfamart',
                    'akulaku' => 'Akulaku',
                    'credit_card' => 'Kartu Kredit'
                  ];
                @endphp

                @if($bankName)
                  {{ $bankLabels[strtolower($bankName)] ?? ucfirst(str_replace('_', ' ', $bankName)) }}
                @else
                  -
                @endif
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
                <span style="color: #E91E63; font-weight: 700; font-size: 1rem;">
                  Rp {{ number_format($payment->amount_to_display, 0, ',', '.') }}
                </span>
              </td>
              <td>
                @php
                    // Ambil created_at jika payment_date kosong
                    $paymentDate = $payment->payment_date ?? $payment->transaction_time ?? $payment->created_at;
                    if ($paymentDate) {
                        // Parse dan set timezone, tampilkan hanya tanggal
                        $date = \Carbon\Carbon::parse($paymentDate)->setTimezone('Asia/Jakarta');
                        echo $date->format('d M Y');
                    } else {
                        echo '-';
                    }
                @endphp
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
                @php
                  // Semantic colors untuk status pembayaran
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
                <span class="badge" style="background: {{ $paymentStyle['bg'] }}; color: {{ $paymentStyle['color'] }}; padding: 6px 12px; border-radius: 15px; font-weight: 600; font-size: 12px;">
                  <i class="mdi {{ $paymentStyle['icon'] }} me-1"></i>{{ $payment->display_status }}
                </span>
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1; text-align: center; vertical-align: middle;">
                <div class="action-buttons">
                  <!-- Tombol Detail Pembayaran - Biru (Informational) -->
                  <a href="{{ route('admin.payments.show', $payment->id) }}" title="Detail Pembayaran"
                     style="background: linear-gradient(135deg, #2196F3 0%, #42A5F5 100%); color: white; border: none; border-radius: 6px; padding: 8px 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3); transition: all 0.3s ease; display: block; width: 100%; text-decoration: none; text-align: center;"
                     onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(33, 150, 243, 0.4)'"
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(33, 150, 243, 0.3)'">
                    <i class="mdi mdi-eye me-1"></i>Detail
                  </a>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="10" class="text-center">
                <div class="text-muted">
                  <i class="mdi mdi-credit-card-off" style="font-size: 3rem;"></i>
                  <h5>Belum Ada Data Pembayaran</h5>
                  <p>Pembayaran akan muncul di sini setelah customer melakukan transaksi</p>
                </div>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>


@endsection

@section('js')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let table;

    // Inisialisasi DataTable dengan pengecekan
    function initializeDataTable() {
        const tableElement = document.getElementById('paymentsTable');
        if (!tableElement) return;

        try {
            table = $('#paymentsTable').DataTable({
                language: {
                    "emptyTable": "Tidak ada data yang tersedia",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                    "infoFiltered": "(disaring dari _MAX_ total data)",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "loadingRecords": "Memuat...",
                    "processing": "Memproses...",
                    "search": "Cari:",
                    "zeroRecords": "Tidak ditemukan data yang sesuai",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                },
                pageLength: 10,
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
                order: [[7, 'desc']], // Sort by payment date
                columnDefs: [
                    { orderable: false, targets: [9] } // Disable sorting for action column
                ]
            });

            // Filter berdasarkan status
            const statusFilter = document.getElementById('statusFilter');
            if (statusFilter) {
                statusFilter.addEventListener('change', function() {
                    const status = this.value;
                    table.column(8).search(status).draw();
                });
            }
        } catch (error) {
            console.error('Error initializing DataTable:', error);
        }
    }

    // Event handlers untuk tombol-tombol aksi
    function initializeEventHandlers() {
        // No manual payment verification needed for Midtrans-only system
    }

    // Initialize everything
    initializeDataTable();
    initializeEventHandlers();
});
</script>
@endsection 