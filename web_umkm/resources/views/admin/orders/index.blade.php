@extends('admin.layouts.main')

@section('css')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
<style>
    .dataTables_wrapper .dataTables_length {
        margin-bottom: 15px;
    }
    .dataTables_wrapper .dataTables_length select {
        min-width: 80px;
    }
    .dataTables_wrapper .dataTables_info {
        padding-top: 8px;
    }
    .dataTables_wrapper .dataTables_paginate {
        padding-top: 8px;
    }
    .table td {
        vertical-align: middle;
    }
    .badge {
        font-size: 0.875rem;
    }
    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        align-items: center;
    }
    .action-btn {
        width: 32px;
        height: 32px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
    }
    /* Ensure DataTables controls are visible */
    .dataTables_wrapper .row {
        margin: 0;
    }
    .dataTables_wrapper .col-sm-12.col-md-6 {
        padding: 0;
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
            <i class="mdi mdi-clipboard-outline me-2"></i>Order Management
          </h3>
          <p class="text-subtitle" style="color: #AD1457; margin-bottom: 15px; opacity: 0.8;">Kelola semua pesanan pelanggan</p>
          {{-- <div id="activeFilters" class="mt-2" style="display: none;">
            <small class="text-muted">Filter aktif: </small>
            <span id="statusFilterBadge" class="badge bg-primary me-2" style="display: none;"></span>
            <span id="paymentFilterBadge" class="badge bg-info me-2" style="display: none;"></span>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="clearFilters">
              <i class="mdi mdi-filter-remove"></i> Hapus Filter
            </button>
          </div> --}}
        </div>
        <div class="d-flex gap-2">
          <select class="form-select" id="statusFilter" style="min-width: 180px;">
            <option value="">Semua Status Pesanan ({{ $orders->count() }})</option>
            <option value="pending">Pending {{ isset($statusCounts['pending']) ? '(' . $statusCounts['pending']->count . ')' : '(0)' }}</option>
            <option value="Sudah Dibayar">Sudah Dibayar {{ isset($statusCounts['Sudah Dibayar']) ? '(' . $statusCounts['Sudah Dibayar']->count . ')' : '(0)' }}</option>
            <option value="Diproses">Diproses {{ isset($statusCounts['Diproses']) ? '(' . $statusCounts['Diproses']->count . ')' : '(0)' }}</option>
            <option value="Dikirim">Dikirim {{ isset($statusCounts['Dikirim']) ? '(' . $statusCounts['Dikirim']->count . ')' : '(0)' }}</option>
            <option value="Siap Diambil">Siap Diambil {{ isset($statusCounts['Siap Diambil']) ? '(' . $statusCounts['Siap Diambil']->count . ')' : '(0)' }}</option>
            <option value="Sudah Tiba">Sudah Tiba {{ isset($statusCounts['Sudah Tiba']) ? '(' . $statusCounts['Sudah Tiba']->count . ')' : '(0)' }}</option>
            <option value="Sudah Diambil">Sudah Diambil {{ isset($statusCounts['Sudah Diambil']) ? '(' . $statusCounts['Sudah Diambil']->count . ')' : '(0)' }}</option>
            <option value="Dibatalkan">Dibatalkan {{ isset($statusCounts['Dibatalkan']) ? '(' . $statusCounts['Dibatalkan']->count . ')' : '(0)' }}</option>
          </select>
          <select class="form-select" id="paymentStatusFilter" style="min-width: 180px;">
            <option value="">Semua Status Pembayaran ({{ $orders->count() }})</option>
            @foreach(['Menunggu Pembayaran', 'Berhasil', 'Ditolak', 'Dibatalkan', 'Kadaluarsa', 'Gagal', 'Belum Ada Pembayaran'] as $status)
            <option value="{{ $status }}">{{ $status }} ({{ $paymentStatusCounts[$status] ?? 0 }})</option>
            @endforeach
          </select>
        </div>
      </div>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped" id="ordersTable" style="border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <thead style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%);">
            <tr>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">No</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Kode Transaksi</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Pembeli / Penerima</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Tanggal</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Total</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Status Pesanan</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Status Pembayaran</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($orders as $order)
            <tr style="background: white; transition: all 0.3s ease;"
                onmouseover="this.style.background='#fce4ec'"
                onmouseout="this.style.background='white'">
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1; font-weight: 600;">{{ $loop->iteration }}</td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1; font-weight: 600; color: #E91E63;">{{ $order->kode_transaksi }}</td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
                @if($order->user && $order->user->name !== $order->nama_customer)
                  <strong style="color: #424242;">{{ $order->user->name ?? 'N/A' }}</strong>
                  @if($order->user->no_hp)
                    <small class="text-muted">({{ $order->user->no_hp }})</small>
                  @endif
                  <br><small class="text-muted">→ {{ $order->nama_customer }}</small>
                  <br><small>📞 {{ $order->no_hp }}</small>
                @else
                  <strong style="color: #424242;">{{ $order->nama_customer }}</strong>
                  <br><small>📞 {{ $order->no_hp }}</small>
                  @if($order->user)
                    <br><small class="text-muted">{{ $order->user->email ?? '' }}</small>
                    @if($order->user->no_hp)
                      <br><small class="text-muted">📞 {{ $order->user->no_hp }}</small>
                    @endif
                  @endif
                @endif
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
                @php
                    // Gunakan payment->created_at jika ada, jika tidak gunakan order->created_at
                    $date = $order->payment ?
                        \Carbon\Carbon::parse($order->payment->created_at)->setTimezone('Asia/Jakarta') :
                        \Carbon\Carbon::parse($order->created_at)->setTimezone('Asia/Jakarta');
                @endphp
                <span style="color: #666;">{{ $date->format('d M Y') }}</span>
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1; font-weight: 600; color: #E91E63;">
                @php
                  // Tampilkan total yang benar-benar dibayar (termasuk pajak jika ada)
                  $displayTotal = $order->payment && $order->payment->gross_amount > $order->total_harga
                    ? $order->payment->gross_amount
                    : $order->total_harga;
                @endphp
                Rp {{ number_format($displayTotal, 0, ',', '.') }}
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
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
                <span class="badge" style="background: {{ $statusStyle['bg'] }}; color: {{ $statusStyle['color'] }}; padding: 6px 12px; border-radius: 15px; font-weight: 600; font-size: 12px;">
                  {{ $order->status_label }}
                </span>
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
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
                    $paymentStyle = $paymentColors[$paymentStatus] ?? ['bg' => '#F5F5F5', 'color' => '#757575'];
                  @endphp
                  <span class="badge" style="background: {{ $paymentStyle['bg'] }}; color: {{ $paymentStyle['color'] }}; padding: 6px 12px; border-radius: 15px; font-weight: 600; font-size: 12px;">
                    {{ $order->payment_status_label ?? $order->payment->status_label }}
                  </span>
                @else
                  <span class="badge" style="background: linear-gradient(135deg, #F5F5F5 0%, #EEEEEE 100%); color: #757575; padding: 6px 12px; border-radius: 15px; font-weight: 600; font-size: 12px;">Belum Ada</span>
                @endif
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1; text-align: center; vertical-align: middle;">
                <div class="action-buttons">
                  <!-- Tombol Detail Pesanan - Biru (Informational) -->
                  <a href="{{ route('admin.orders.show', $order->id) }}" title="Detail Pesanan"
                     style="background: linear-gradient(135deg, #2196F3 0%, #42A5F5 100%); color: white; border: none; border-radius: 6px; padding: 8px 12px; margin-bottom: 8px; font-weight: 600; box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3); transition: all 0.3s ease; display: block; width: 100%; text-decoration: none; text-align: center;"
                     onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(33, 150, 243, 0.4)'"
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(33, 150, 243, 0.3)'">
                    <i class="mdi mdi-eye me-1"></i>Detail
                  </a>

                  @if($order->payment)
                  <!-- Tombol Detail Pembayaran - Pink (Brand) -->
                  <a href="{{ route('admin.payments.show', $order->payment->id) }}" title="Detail Pembayaran"
                     style="background: linear-gradient(135deg, #6c1ee9 0%, #b562f0 100%); color: white; border: none; border-radius: 6px; padding: 8px 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(233, 30, 99, 0.3); transition: all 0.3s ease; display: block; width: 100%; text-decoration: none; text-align: center;"
                     onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(233, 30, 99, 0.4)'"
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(233, 30, 99, 0.3)'">
                    <i class="mdi mdi-credit-card me-1"></i>Bayar
                  </a>
                  @endif
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="8" class="text-center">Tidak ada data pesanan</td>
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
<!-- Load DataTables after main jQuery -->
<script>
// Wait for all scripts to load
window.addEventListener('load', function() {
    // Load DataTables dynamically to avoid conflicts
    if (typeof $.fn.DataTable === 'undefined') {
        // Load DataTables JS
        var script1 = document.createElement('script');
        script1.src = 'https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js';
        script1.onload = function() {
            var script2 = document.createElement('script');
            script2.src = 'https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js';
            script2.onload = function() {
                initializeOrdersTable();
            };
            document.head.appendChild(script2);
        };
        document.head.appendChild(script1);
    } else {
        initializeOrdersTable();
    }
});

function initializeOrdersTable() {
    console.log('Initializing Orders DataTable...');

    try {
        // Destroy existing DataTable if exists
        if ($.fn.DataTable.isDataTable('#ordersTable')) {
            $('#ordersTable').DataTable().destroy();
        }

        // Initialize DataTable with robust configuration
        var table = $('#ordersTable').DataTable({
            "processing": false,
            "serverSide": false,
            "responsive": true,
            "autoWidth": false,
            "deferRender": true,
            "language": {
                "emptyTable": "Tidak ada data pesanan",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ pesanan",
                "infoEmpty": "Menampilkan 0 sampai 0 dari 0 pesanan",
                "infoFiltered": "(disaring dari _MAX_ total pesanan)",
                "lengthMenu": "Tampilkan _MENU_ pesanan per halaman",
                "loadingRecords": "Memuat data...",
                "processing": "Memproses...",
                "search": "Cari:",
                "searchPlaceholder": "Cari kode transaksi, nama, atau nomor HP...",
                "zeroRecords": "Tidak ditemukan pesanan yang sesuai",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            },
            "pageLength": 10,
            "lengthMenu": [
                [5, 10, 25, 50, 100, -1],
                [5, 10, 25, 50, 100, "Semua"]
            ],
            "order": [[3, 'desc']], // Sort by date column (descending)
            "columnDefs": [
                {
                    "orderable": false,
                    "targets": [0, 7], // Disable sorting for No and Action columns
                    "className": "text-center"
                },
                {
                    "targets": [4], // Total column
                    "className": "text-end"
                },
                {
                    "targets": [5, 6], // Status columns
                    "className": "text-center"
                }
            ],
            "dom": '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                   '<"row"<"col-sm-12"tr>>' +
                   '<"row mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            "drawCallback": function(settings) {
                // Re-initialize tooltips after each draw
                $('[title]').tooltip();
            },
            "initComplete": function(settings, json) {
                console.log('DataTable initialized successfully');
                console.log('Total records:', this.api().data().length);

                // Add custom styling to search input
                $('#ordersTable_filter input').addClass('form-control').attr('placeholder', 'Cari kode transaksi, nama, atau nomor HP...');

                // Add custom styling to length select
                $('#ordersTable_length select').addClass('form-select');
            }
        });

        // Set initial filter from URL parameter
        var urlParams = new URLSearchParams(window.location.search);
        var statusParam = urlParams.get('status');
        if (statusParam) {
            // Map URL status to display status
            var statusMapping = {
                'pending': 'pending',
                'completed': 'Sudah Dibayar',
                'diproses': 'Diproses',
                'dikirim': 'Dikirim',
                'siap_diambil': 'Siap Diambil',
                'sudah_tiba': 'Sudah Tiba',
                'sudah_diambil': 'Sudah Diambil',
                'canceled': 'Dibatalkan'
            };

            var displayStatus = statusMapping[statusParam] || statusParam;
            $('#statusFilter').val(displayStatus);
            table.column(5).search(displayStatus).draw();
        }

        // Filter berdasarkan status pesanan
        $('#statusFilter').on('change', function() {
            var status = this.value;
            console.log('Filtering by order status:', status);
            table.column(5).search(status).draw();

            // Update URL without page reload
            if (status) {
                var reverseMapping = {
                    'pending': 'pending',
                    'Sudah Dibayar': 'completed',
                    'Diproses': 'diproses',
                    'Dikirim': 'dikirim',
                    'Siap Diambil': 'siap_diambil',
                    'Sudah Tiba': 'sudah_tiba',
                    'Sudah Diambil': 'sudah_diambil',
                    'Dibatalkan': 'canceled'
                };
                var urlStatus = reverseMapping[status] || status;
                var newUrl = window.location.pathname + '?status=' + urlStatus;
                window.history.replaceState({}, '', newUrl);
            } else {
                window.history.replaceState({}, '', window.location.pathname);
            }
        });

        // Filter berdasarkan status pembayaran
        $('#paymentStatusFilter').on('change', function() {
            var status = this.value;
            console.log('Filtering by payment status:', status);
            table.column(6).search(status).draw();
        });

        // Initialize tooltips
        $('[title]').tooltip();

        // Clear filters functionality
        $('#clearFilters').on('click', function() {
            $('#statusFilter').val('');
            $('#paymentStatusFilter').val('');
            table.columns().search('').draw();
            updateFilterBadges();
            window.history.replaceState({}, '', window.location.pathname);
        });

        // Update filter badges
        function updateFilterBadges() {
            var statusFilter = $('#statusFilter').val();
            var paymentFilter = $('#paymentStatusFilter').val();
            var hasFilters = statusFilter || paymentFilter;

            $('#activeFilters').toggle(hasFilters);

            if (statusFilter) {
                $('#statusFilterBadge').text('Status: ' + statusFilter).show();
            } else {
                $('#statusFilterBadge').hide();
            }

            if (paymentFilter) {
                $('#paymentFilterBadge').text('Pembayaran: ' + paymentFilter).show();
            } else {
                $('#paymentFilterBadge').hide();
            }
        }

        // Update badges on filter change
        $('#statusFilter, #paymentStatusFilter').on('change', updateFilterBadges);

        // Initial badge update
        updateFilterBadges();

        console.log('DataTable setup completed successfully');

    } catch (error) {
        console.error('Error initializing DataTable:', error);

        // Fallback: show basic table without DataTables
        $('#ordersTable').show();

        // Show user-friendly error message
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Fitur pencarian dan pagination tidak dapat dimuat. Tabel tetap dapat digunakan.',
                confirmButtonText: 'OK'
            });
        } else {
            alert('Fitur pencarian dan pagination tidak dapat dimuat. Tabel tetap dapat digunakan.');
        }
    }
}

// Debug function to check DataTable status
function checkDataTableStatus() {
    console.log('=== DataTable Status Check ===');
    console.log('jQuery version:', $.fn.jquery);
    console.log('DataTables available:', typeof $.fn.DataTable !== 'undefined');

    if ($.fn.DataTable.isDataTable('#ordersTable')) {
        var table = $('#ordersTable').DataTable();
        console.log('DataTable is active');
        console.log('Current page length:', table.page.len());
        console.log('Total records:', table.data().length);
        console.log('Filtered records:', table.rows({search: 'applied'}).count());
        console.log('Available length options:', table.page.len.options);
    } else {
        console.log('DataTable is not initialized on #ordersTable');
    }
    console.log('=== End Status Check ===');
}

// Call debug function after initialization
setTimeout(function() {
    checkDataTableStatus();
}, 3000);
</script>
@endsection