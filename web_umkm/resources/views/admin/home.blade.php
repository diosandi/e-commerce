@extends('admin.layouts.main')

@section('css')
<style>
/* Badge styling */
.badge.bg-pickup {
    background: linear-gradient(135deg, #9C27B0 0%, #BA68C8 100%);
}
.badge.bg-pickup-ready {
    background: linear-gradient(135deg, #673AB7 0%, #9575CD 100%);
}
.badge.bg-pickup-complete {
    background: linear-gradient(135deg, #4CAF50 0%, #81C784 100%);
}

/* Enhanced KPI Cards with individual color themes */
.kpi-card {
    border-radius: 20px;
    border: none;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    overflow: hidden;
    position: relative;
    background: white;
}

/* Individual card color themes */
.kpi-card.product-card {
    box-shadow: 0 8px 32px rgba(33, 150, 243, 0.12), 0 2px 8px rgba(33, 150, 243, 0.08);
}
.kpi-card.product-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #2196F3 0%, #64B5F6 50%, #2196F3 100%);
    background-size: 200% 100%;
    animation: shimmer 3s ease-in-out infinite;
}

.kpi-card.user-card {
    box-shadow: 0 8px 32px rgba(76, 175, 80, 0.12), 0 2px 8px rgba(76, 175, 80, 0.08);
}
.kpi-card.user-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #4CAF50 0%, #81C784 50%, #4CAF50 100%);
    background-size: 200% 100%;
    animation: shimmer 3s ease-in-out infinite;
}

.kpi-card.transaction-card {
    box-shadow: 0 8px 32px rgba(255, 152, 0, 0.12), 0 2px 8px rgba(255, 152, 0, 0.08);
}
.kpi-card.transaction-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #FF9800 0%, #FFB74D 50%, #FF9800 100%);
    background-size: 200% 100%;
    animation: shimmer 3s ease-in-out infinite;
}

.kpi-card.profit-card {
    box-shadow: 0 8px 32px rgba(255, 193, 7, 0.12), 0 2px 8px rgba(255, 193, 7, 0.08);
}
.kpi-card.profit-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #FFC107 0%, #FFD54F 50%, #FFC107 100%);
    background-size: 200% 100%;
    animation: shimmer 3s ease-in-out infinite;
}
@keyframes shimmer {
    0%, 100% { background-position: 200% 0; }
    50% { background-position: -200% 0; }
}
/* Individual hover effects for each card type */
.kpi-card.product-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 16px 48px rgba(33, 150, 243, 0.2), 0 8px 16px rgba(33, 150, 243, 0.15);
}
.kpi-card.user-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 16px 48px rgba(76, 175, 80, 0.2), 0 8px 16px rgba(76, 175, 80, 0.15);
}
.kpi-card.transaction-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 16px 48px rgba(255, 152, 0, 0.2), 0 8px 16px rgba(255, 152, 0, 0.15);
}
.kpi-card.profit-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 16px 48px rgba(255, 193, 7, 0.2), 0 8px 16px rgba(255, 193, 7, 0.15);
}

.kpi-card-body {
    padding: 30px 25px;
    text-align: center;
    position: relative;
}

/* Enhanced card backgrounds with more vibrant colors - FORCED STYLING */
.kpi-card.product-card {
    background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 50%, #E3F2FD 100%) !important;
    border: 2px solid rgba(33, 150, 243, 0.2) !important;
}
.kpi-card.product-card .kpi-card-body {
    background: linear-gradient(135deg, rgba(33, 150, 243, 0.15) 0%, rgba(100, 181, 246, 0.25) 50%, rgba(33, 150, 243, 0.12) 100%) !important;
    position: relative;
}
.kpi-card.product-card .kpi-card-body::after {
    content: '';
    position: absolute;
    top: 15px;
    right: 15px;
    width: 80px;
    height: 80px;
    background: radial-gradient(circle, rgba(33, 150, 243, 0.15) 0%, rgba(100, 181, 246, 0.08) 70%, transparent 100%);
    border-radius: 50%;
    z-index: 0;
}
.kpi-card.product-card .kpi-card-body::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image:
        radial-gradient(circle at 20% 80%, rgba(33, 150, 243, 0.03) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(100, 181, 246, 0.03) 0%, transparent 50%);
    z-index: 0;
}

.kpi-card.user-card {
    background: linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 50%, #E8F5E8 100%) !important;
    border: 2px solid rgba(76, 175, 80, 0.2) !important;
}
.kpi-card.user-card .kpi-card-body {
    background: linear-gradient(135deg, rgba(76, 175, 80, 0.15) 0%, rgba(129, 199, 132, 0.25) 50%, rgba(76, 175, 80, 0.12) 100%) !important;
    position: relative;
}
.kpi-card.user-card .kpi-card-body::after {
    content: '';
    position: absolute;
    top: 15px;
    right: 15px;
    width: 80px;
    height: 80px;
    background: radial-gradient(circle, rgba(76, 175, 80, 0.15) 0%, rgba(129, 199, 132, 0.08) 70%, transparent 100%);
    border-radius: 50%;
    z-index: 0;
}
.kpi-card.user-card .kpi-card-body::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image:
        radial-gradient(circle at 20% 80%, rgba(76, 175, 80, 0.03) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(129, 199, 132, 0.03) 0%, transparent 50%);
    z-index: 0;
}

.kpi-card.transaction-card {
    background: linear-gradient(135deg, #FFF3E0 0%, #FFCC80 50%, #FFF3E0 100%) !important;
    border: 2px solid rgba(255, 152, 0, 0.2) !important;
}
.kpi-card.transaction-card .kpi-card-body {
    background: linear-gradient(135deg, rgba(255, 152, 0, 0.15) 0%, rgba(255, 183, 77, 0.25) 50%, rgba(255, 152, 0, 0.12) 100%) !important;
    position: relative;
}
.kpi-card.transaction-card .kpi-card-body::after {
    content: '';
    position: absolute;
    top: 15px;
    right: 15px;
    width: 80px;
    height: 80px;
    background: radial-gradient(circle, rgba(255, 152, 0, 0.15) 0%, rgba(255, 183, 77, 0.08) 70%, transparent 100%);
    border-radius: 50%;
    z-index: 0;
}
.kpi-card.transaction-card .kpi-card-body::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image:
        radial-gradient(circle at 20% 80%, rgba(255, 152, 0, 0.03) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 183, 77, 0.03) 0%, transparent 50%);
    z-index: 0;
}

.kpi-card.profit-card {
    background: linear-gradient(135deg, #FFFDE7 0%, #FFF176 50%, #FFFDE7 100%) !important;
    border: 2px solid rgba(255, 193, 7, 0.2) !important;
}
.kpi-card.profit-card .kpi-card-body {
    background: linear-gradient(135deg, rgba(255, 193, 7, 0.15) 0%, rgba(255, 213, 79, 0.25) 50%, rgba(255, 193, 7, 0.12) 100%) !important;
    position: relative;
}
.kpi-card.profit-card .kpi-card-body::after {
    content: '';
    position: absolute;
    top: 15px;
    right: 15px;
    width: 80px;
    height: 80px;
    background: radial-gradient(circle, rgba(255, 193, 7, 0.15) 0%, rgba(255, 213, 79, 0.08) 70%, transparent 100%);
    border-radius: 50%;
    z-index: 0;
}
.kpi-card.profit-card .kpi-card-body::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image:
        radial-gradient(circle at 20% 80%, rgba(255, 193, 7, 0.03) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 213, 79, 0.03) 0%, transparent 50%);
    z-index: 0;
}

/* Individual footer colors */
.kpi-card.product-card .kpi-card-footer {
    background: linear-gradient(135deg, #2196F3 0%, #64B5F6 100%);
    color: white;
    font-weight: 700;
    padding: 18px 25px;
    text-align: center;
    border: none;
    position: relative;
    overflow: hidden;
}

.kpi-card.user-card .kpi-card-footer {
    background: linear-gradient(135deg, #4CAF50 0%, #81C784 100%);
    color: white;
    font-weight: 700;
    padding: 18px 25px;
    text-align: center;
    border: none;
    position: relative;
    overflow: hidden;
}

.kpi-card.transaction-card .kpi-card-footer {
    background: linear-gradient(135deg, #FF9800 0%, #FFB74D 100%);
    color: white;
    font-weight: 700;
    padding: 18px 25px;
    text-align: center;
    border: none;
    position: relative;
    overflow: hidden;
}

.kpi-card.profit-card .kpi-card-footer {
    background: linear-gradient(135deg, #FFC107 0%, #FFD54F 100%);
    color: white;
    font-weight: 700;
    padding: 18px 25px;
    text-align: center;
    border: none;
    position: relative;
    overflow: hidden;
}
.kpi-card-footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}
.kpi-card:hover .kpi-card-footer::before {
    left: 100%;
}

/* Individual icon colors */
.kpi-card.product-card .kpi-icon {
    font-size: 3.5rem;
    background: linear-gradient(135deg, #2196F3 0%, #64B5F6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 20px;
    display: block;
    position: relative;
    z-index: 1;
    filter: drop-shadow(0 2px 4px rgba(33, 150, 243, 0.3));
}

.kpi-card.user-card .kpi-icon {
    font-size: 3.5rem;
    background: linear-gradient(135deg, #4CAF50 0%, #81C784 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 20px;
    display: block;
    position: relative;
    z-index: 1;
    filter: drop-shadow(0 2px 4px rgba(76, 175, 80, 0.3));
}

.kpi-card.transaction-card .kpi-icon {
    font-size: 3.5rem;
    background: linear-gradient(135deg, #FF9800 0%, #FFB74D 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 20px;
    display: block;
    position: relative;
    z-index: 1;
    filter: drop-shadow(0 2px 4px rgba(255, 152, 0, 0.3));
}

.kpi-card.profit-card .kpi-icon {
    font-size: 3.5rem;
    background: linear-gradient(135deg, #FFC107 0%, #FFD54F 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 20px;
    display: block;
    position: relative;
    z-index: 1;
    filter: drop-shadow(0 2px 4px rgba(255, 193, 7, 0.3));
}

/* Individual value colors */
.kpi-card.product-card .kpi-value {
    font-size: 2.8rem;
    font-weight: 800;
    background: linear-gradient(135deg, #1976D2 0%, #2196F3 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
    position: relative;
    z-index: 1;
}

.kpi-card.user-card .kpi-value {
    font-size: 2.8rem;
    font-weight: 800;
    background: linear-gradient(135deg, #388E3C 0%, #4CAF50 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
    position: relative;
    z-index: 1;
}

.kpi-card.transaction-card .kpi-value {
    font-size: 2.8rem;
    font-weight: 800;
    background: linear-gradient(135deg, #F57C00 0%, #FF9800 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
    position: relative;
    z-index: 1;
}

.kpi-card.profit-card .kpi-value {
    font-size: 2.8rem;
    font-weight: 800;
    background: linear-gradient(135deg, #F9A825 0%, #FFC107 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
    position: relative;
    z-index: 1;
}
.kpi-subtitle {
    color: #666;
    font-size: 0.9rem;
    font-weight: 500;
    margin: 0;
    position: relative;
    z-index: 1;
    opacity: 0.8;
}

/* Alert styling */
.custom-alert {
    border-radius: 12px;
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}
.alert-success.custom-alert {
    background: linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%);
    color: #2E7D32;
    border-left: 4px solid #4CAF50;
}
.alert-warning.custom-alert {
    background: linear-gradient(135deg, #FFF8E1 0%, #FFECB3 100%);
    color: #E65100;
    border-left: 4px solid #FF9800;
}
.alert-danger.custom-alert {
    background: linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%);
    color: #C62828;
    border-left: 4px solid #F44336;
}

/* Enhanced Chart card with better visual hierarchy */
.chart-card {
    border-radius: 20px;
    border: none;
    box-shadow: 0 12px 40px rgba(233, 30, 99, 0.15), 0 4px 12px rgba(233, 30, 99, 0.1);
    background: white;
    overflow: hidden;
    position: relative;
}
.chart-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #E91E63 0%, #F06292 50%, #AD1457 100%);
}
.chart-card-header {
    background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%);
    border-radius: 20px 20px 0 0;
    border: none;
    padding: 25px 30px;
    position: relative;
    overflow: hidden;
}
.chart-card-header::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    pointer-events: none;
}
.chart-title {
    color: #AD1457;
    font-weight: 800;
    margin: 0;
    font-size: 1.4rem;
    text-shadow: 0 1px 2px rgba(173, 20, 87, 0.1);
}
.chart-subtitle {
    color: #AD1457;
    opacity: 0.85;
    margin: 8px 0 0 0;
    font-size: 0.95rem;
    font-weight: 500;
}

/* Enhanced Form controls with better interactivity */
.form-select, .btn {
    border-radius: 12px;
    border: 2px solid #F8BBD9;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-weight: 600;
    background: white;
}
.form-select {
    padding: 12px 16px;
    font-size: 0.9rem;
    box-shadow: 0 2px 8px rgba(233, 30, 99, 0.08);
}
.form-select:focus {
    border-color: #E91E63;
    box-shadow: 0 0 0 0.25rem rgba(233, 30, 99, 0.15), 0 4px 12px rgba(233, 30, 99, 0.2);
    transform: translateY(-1px);
}
.form-select:hover {
    border-color: #F06292;
    box-shadow: 0 4px 12px rgba(233, 30, 99, 0.15);
}
.btn-primary {
    background: linear-gradient(135deg, #E91E63 0%, #F06292 100%);
    border: none;
    color: white;
    font-weight: 700;
    padding: 12px 24px;
    box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3);
    position: relative;
    overflow: hidden;
}
.btn-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(233, 30, 99, 0.4);
}
.btn-primary:hover::before {
    left: 100%;
}
.btn-primary:active {
    transform: translateY(0);
}

/* Enhanced Table styling with better visual depth */
.table-card {
    border-radius: 20px;
    border: none;
    box-shadow: 0 8px 32px rgba(233, 30, 99, 0.12), 0 2px 8px rgba(233, 30, 99, 0.08);
    height: 100%;
    background: white;
    overflow: hidden;
    transition: all 0.3s ease;
}
.table-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 40px rgba(233, 30, 99, 0.15), 0 4px 12px rgba(233, 30, 99, 0.1);
}
.table-card-header {
    background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%);
    border-radius: 20px 20px 0 0;
    border: none;
    padding: 25px 30px;
    position: relative;
    overflow: hidden;
}
.table-card-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #E91E63 0%, #F06292 100%);
}
.table-card-title {
    color: #AD1457;
    font-weight: 800;
    margin: 0;
    font-size: 1.2rem;
    text-shadow: 0 1px 2px rgba(173, 20, 87, 0.1);
}
.table-card-subtitle {
    color: #AD1457;
    opacity: 0.85;
    font-size: 0.9rem;
    font-weight: 500;
    margin: 6px 0 0 0;
}
/* Enhanced table rows */
.table-hover tbody tr {
    transition: all 0.2s ease;
}
.table-hover tbody tr:hover {
    background-color: rgba(233, 30, 99, 0.04);
    transform: scale(1.01);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .kpi-cards-container {
        gap: 15px !important;
    }
    .kpi-card {
        min-width: calc(50% - 7.5px);
        max-width: calc(50% - 7.5px);
    }
    .kpi-icon {
        font-size: 2.5rem;
    }
    .kpi-value {
        font-size: 2rem;
    }
    .chart-filters {
        flex-direction: column;
        gap: 10px;
    }
    .chart-filters .form-select,
    .chart-filters .btn {
        width: 100%;
    }
}

@media (max-width: 576px) {
    .kpi-card {
        min-width: 100%;
        max-width: 100%;
    }
    .kpi-card-body {
        padding: 20px 15px;
    }
    .kpi-value {
        font-size: 1.8rem;
    }
}
</style>
@endsection

@section('container')
<div class="content-wrapper">
  <!-- Dashboard Header -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card" style="border-radius: 15px; border: none; box-shadow: 0 4px 20px rgba(233, 30, 99, 0.1);">
        <div class="card-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
          <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
              <h3 style="color: #AD1457; margin-bottom: 8px; font-weight: 700;">
                <i class="mdi mdi-view-dashboard me-2"></i>Dashboard Admin
              </h3>
              <p class="text-subtitle" style="color: #AD1457; margin-bottom: 0; opacity: 0.8;">Ringkasan aktivitas dan performa toko</p>
            </div>
            <div class="text-end">
              <span style="color: #AD1457; font-weight: 600;">{{ now()->format('d M Y, H:i') }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Payment Notification Alerts -->
  <div class="row mb-4">
    <div class="col-12 payment-notification-container">
      @if($successPaymentsToProcess > 0)
      <div class="alert alert-success custom-alert d-flex align-items-center" role="alert" id="success-payments-alert">
        <i class="mdi mdi-check-circle me-3" style="font-size: 1.5rem;"></i>
        <div class="flex-grow-1">
          <div style="font-weight: 700; margin-bottom: 5px;">
            <i class="mdi mdi-party-popper me-1"></i>Selamat! Pembayaran Berhasil
          </div>
          <div>
            Ada <strong id="success-payments-count">{{ $successPaymentsToProcess }}</strong> pembayaran berhasil yang perlu diproses.
            <a href="{{ route('admin.orders.index') }}?status=completed" class="alert-link ms-2" style="font-weight: 600; text-decoration: underline;">
              <i class="mdi mdi-arrow-right me-1"></i>Proses sekarang
            </a>
          </div>
        </div>
      </div>
      @endif

      @if($pendingVerif > 0)
      <div class="alert alert-warning custom-alert d-flex align-items-center" role="alert">
        <i class="mdi mdi-alert me-3" style="font-size: 1.5rem;"></i>
        <div class="flex-grow-1">
          <div style="font-weight: 700; margin-bottom: 5px;">
            <i class="mdi mdi-clock-check me-1"></i>Perhatian! Verifikasi Diperlukan
          </div>
          <div>
            Ada <strong class="pending-count">{{ $pendingVerif }}</strong> pembayaran manual yang menunggu verifikasi.
            <a href="{{ route('admin.payments.index') }}?status=uploaded" class="alert-link ms-2" style="font-weight: 600; text-decoration: underline;">
              <i class="mdi mdi-arrow-right me-1"></i>Verifikasi sekarang
            </a>
          </div>
        </div>
      </div>
      @endif

      @if($pendingPayments > 0)
      <div class="alert alert-danger custom-alert d-flex align-items-center" role="alert" id="pending-payments-alert">
        <i class="mdi mdi-clock-alert me-3" style="font-size: 1.5rem;"></i>
        <div class="flex-grow-1">
          <div style="font-weight: 700; margin-bottom: 5px;">
            <i class="mdi mdi-alert-octagon me-1"></i>Urgent! Pembayaran Tertunda
          </div>
          <div>
            Ada <strong id="pending-payments-count">{{ $pendingPayments }}</strong> pembayaran yang belum dibayar dan menunggu customer.
            <a href="{{ route('admin.payments.index') }}?status=pending" class="alert-link ms-2" style="font-weight: 600; text-decoration: underline;">
              <i class="mdi mdi-arrow-right me-1"></i>Lihat detail
            </a>
            <br><small style="opacity: 0.8;">Customer mungkin memerlukan bantuan untuk menyelesaikan pembayaran.</small>
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>

  <!-- Include JavaScript file -->
  <script type="module" src="{{ Vite::asset('resources/js/payment-notification.js') }}"></script>

  <!-- KPI Cards Section -->
  <div class="row mb-4">

    <div class="col-12">
      <div class="d-flex flex-wrap kpi-cards-container" style="gap: 20px;">
        <!-- Total Produk Card -->
        <div class="kpi-card product-card flex-fill" style="background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 50%, #E3F2FD 100%) !important; border: 2px solid rgba(33, 150, 243, 0.3) !important;">
          <div class="kpi-card-body" style="background: linear-gradient(135deg, rgba(33, 150, 243, 0.15) 0%, rgba(100, 181, 246, 0.25) 50%, rgba(33, 150, 243, 0.12) 100%) !important;">
            <div class="kpi-value">{{ number_format($totalProduct) }}</div>
            <p class="kpi-subtitle">Produk aktif</p>
          </div>
          <div class="kpi-card-footer">
            <i class="mdi mdi-archive me-2"></i>Total Produk
          </div>
        </div>

        <!-- Total User Card -->
        <div class="kpi-card user-card flex-fill" style="background: linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 50%, #E8F5E8 100%) !important; border: 2px solid rgba(76, 175, 80, 0.3) !important;">
          <div class="kpi-card-body" style="background: linear-gradient(135deg, rgba(76, 175, 80, 0.15) 0%, rgba(129, 199, 132, 0.25) 50%, rgba(76, 175, 80, 0.12) 100%) !important;">
            <div class="kpi-value">{{ number_format($totalUser) }}</div>
            <p class="kpi-subtitle">Pengguna terdaftar</p>
          </div>
          <div class="kpi-card-footer">
            <i class="mdi mdi-account me-2"></i>Total User
          </div>
        </div>

        <!-- Total Transaksi Card -->
        <div class="kpi-card transaction-card flex-fill" style="background: linear-gradient(135deg, #FFF3E0 0%, #FFCC80 50%, #FFF3E0 100%) !important; border: 2px solid rgba(255, 152, 0, 0.3) !important;">
          <div class="kpi-card-body" style="background: linear-gradient(135deg, rgba(255, 152, 0, 0.15) 0%, rgba(255, 183, 77, 0.25) 50%, rgba(255, 152, 0, 0.12) 100%) !important;">
            <div class="kpi-value">{{ number_format($totalTransaksi) }}</div>
            <p class="kpi-subtitle">Pembayaran berhasil</p>
          </div>
          <div class="kpi-card-footer">
            <i class="mdi mdi-cart me-2"></i>Total Transaksi
          </div>
        </div>

        <!-- Total Profit Card -->
        <div class="kpi-card profit-card flex-fill" style="background: linear-gradient(135deg, #FFFDE7 0%, #FFF176 50%, #FFFDE7 100%) !important; border: 2px solid rgba(255, 193, 7, 0.3) !important;">
          <div class="kpi-card-body" style="background: linear-gradient(135deg, rgba(255, 193, 7, 0.15) 0%, rgba(255, 213, 79, 0.25) 50%, rgba(255, 193, 7, 0.12) 100%) !important;">
            <div class="kpi-value">Rp {{ number_format($totalProfit,0,',','.') }}</div>
            <p class="kpi-subtitle">Setelah dikurangi ongkir & pajak</p>
          </div>
          <div class="kpi-card-footer">
            <i class="mdi mdi-wallet me-2"></i>Total Profit
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Sales Chart Section -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card chart-card">
        <div class="card-header chart-card-header">
          <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
              <h5 class="chart-title">
                <i class="mdi mdi-chart-line me-2" style="font-size: 1.3rem;"></i>Grafik Penjualan {{ $viewType == 'daily' ? 'Harian' : ($viewType == 'monthly' ? 'Bulanan' : 'Tahunan') }} {{ $selectedYear }}
              </h5>
              <p class="chart-subtitle">
                <i class="mdi mdi-trending-up me-1"></i>Analisis trend penjualan dan performa transaksi
              </p>
            </div>
            <form method="GET" class="d-flex gap-2 chart-filters mt-3 mt-md-0">
              <select name="view_type" id="view_type" class="form-select form-select-sm">
                <option value="daily" {{ $viewType == 'daily' ? 'selected' : '' }}>
                  <i class="mdi mdi-calendar-today"></i> Harian
                </option>
                <option value="monthly" {{ $viewType == 'monthly' ? 'selected' : '' }}>
                  <i class="mdi mdi-calendar-month"></i> Bulanan
                </option>
                <option value="yearly" {{ $viewType == 'yearly' ? 'selected' : '' }}>
                  <i class="mdi mdi-calendar"></i> Tahunan
                </option>
              </select>
              @if($viewType == 'daily')
              <select name="month" id="month" class="form-select form-select-sm">
                @foreach($months as $key => $month)
                  <option value="{{ $key }}" {{ $selectedMonth == $key ? 'selected' : '' }}>{{ $month }}</option>
                @endforeach
              </select>
              @endif
              @if($viewType != 'yearly')
              <select name="year" id="year" class="form-select form-select-sm">
                @foreach($years as $year)
                  <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                @endforeach
              </select>
              @endif
              <select name="kategori" id="kategori" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat }}" {{ $selectedKategori == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
              </select>
              <button type="submit" class="btn btn-primary btn-sm">
                <i class="mdi mdi-filter me-1"></i>Filter
              </button>
            </form>
          </div>
        </div>
        <div class="card-body" style="padding: 30px; background: linear-gradient(135deg, #FEFEFE 0%, #F8F9FA 100%);">
          <div style="height: 450px; position: relative; background: white; border-radius: 15px; padding: 20px; box-shadow: inset 0 2px 8px rgba(233, 30, 99, 0.05);">
            <canvas id="chartPenjualan"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Data Tables Section -->
  <div class="row mb-4">
    <div class="col-md-6 mb-4">
      <div class="card table-card">
        <div class="card-header table-card-header">
          <h5 class="table-card-title">
            <i class="mdi mdi-receipt me-2"></i>Transaksi Terbaru
          </h5>
          <p class="table-card-subtitle">Pembayaran berhasil terkini</p>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white;">
                <tr>
                  <th style="border: none; padding: 15px; font-weight: 600;">Kode</th>
                  <th style="border: none; padding: 15px; font-weight: 600;">Tanggal</th>
                  <th style="border: none; padding: 15px; font-weight: 600;">Status</th>
                  <th style="border: none; padding: 15px; font-weight: 600;">Total</th>
                  <th style="border: none; padding: 15px; font-weight: 600; text-align: center;">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($recentTransaksi as $trx)
                <tr style="border-bottom: 1px solid #F8BBD9;">
                  <td style="padding: 15px; font-weight: 600; color: #E91E63;">
                    {{ $trx->kode_transaksi }}
                  </td>
                  <td style="padding: 15px;">
                    {{ $trx->created_at->format('d M Y') }}
                    <small class="text-muted d-block">{{ $trx->created_at->format('H:i') }}</small>
                  </td>
                  <td style="padding: 15px;">
                    <span class="badge bg-{{ $trx->status_badge_class }}" style="border-radius: 6px; padding: 6px 12px;">
                      {{ $trx->status_label }}
                    </span>
                    @if($trx->shipping_service == 'Pickup')
                      <span class="badge bg-pickup ms-1" style="border-radius: 6px; padding: 6px 12px;">
                        <i class="mdi mdi-store-outline me-1"></i>Ambil di Toko
                      </span>
                    @endif
                  </td>
                  <td style="padding: 15px;">
                    <div style="font-weight: 600; color: #2E7D32;">
                      @if($trx->payment && $trx->payment->gross_amount)
                        Rp {{ number_format($trx->payment->gross_amount,0,',','.') }}
                        <small class="text-muted d-block">(termasuk pajak)</small>
                      @else
                        Rp {{ number_format($trx->total_harga,0,',','.') }}
                      @endif
                    </div>
                  </td>
                  <td style="padding: 15px; text-align: center;">
                    <a href="{{ route('admin.orders.show', $trx->id) }}" class="btn btn-sm" title="Detail Transaksi"
                       style="background: linear-gradient(135deg, #2196F3 0%, #64B5F6 100%); color: white; border: none; border-radius: 6px; padding: 8px 12px; font-weight: 600;">
                      <i class="mdi mdi-eye"></i>
                    </a>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="5" style="padding: 40px; text-align: center; color: #757575;">
                    <i class="mdi mdi-receipt-text-outline" style="font-size: 3rem; color: #E0E0E0; margin-bottom: 15px; display: block;"></i>
                    <span style="font-size: 1.1rem; font-weight: 600;">Belum ada transaksi</span><br>
                    <small>Transaksi akan muncul setelah ada pembayaran berhasil</small>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6 mb-4">
      <div class="card table-card">
        <div class="card-header table-card-header">
          <h5 class="table-card-title">
            <i class="mdi mdi-trophy me-2"></i>Produk Terlaris
          </h5>
          <p class="table-card-subtitle">Berdasarkan pembayaran berhasil</p>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white;">
                <tr>
                  <th style="border: none; padding: 15px; font-weight: 600;">Produk</th>
                  <th style="border: none; padding: 15px; font-weight: 600; text-align: center;">Qty Terjual</th>
                </tr>
              </thead>
              <tbody>
                @forelse($bestProducts as $item)
                <tr style="border-bottom: 1px solid #F8BBD9;">
                  <td style="padding: 15px;">
                    <div style="font-weight: 600; color: #424242;">
                      {{ $item->product->nama_produk ?? '-' }}
                    </div>
                  </td>
                  <td style="padding: 15px; text-align: center;">
                    <span class="badge" style="background: linear-gradient(135deg, #4CAF50 0%, #81C784 100%); color: white; border-radius: 6px; padding: 8px 15px; font-weight: 600; font-size: 0.9rem;">
                      {{ number_format($item->total_qty) }} pcs
                    </span>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="2" style="padding: 40px; text-align: center; color: #757575;">
                    <i class="mdi mdi-package-variant-closed" style="font-size: 3rem; color: #E0E0E0; margin-bottom: 15px; display: block;"></i>
                    <span style="font-size: 1.1rem; font-weight: 600;">Belum ada data penjualan</span><br>
                    <small>Data akan muncul setelah ada transaksi berhasil</small>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Low Stock Alert Section -->
  @if(count($lowStockProducts) > 0)
  <div class="row mb-4">
    <div class="col-12">
      <div class="card" style="border-radius: 15px; border: 2px solid #FFCDD2; box-shadow: 0 4px 20px rgba(244, 67, 54, 0.1);">
        <div class="card-header" style="background: linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%); border-radius: 13px 13px 0 0; border: none; padding: 20px 25px;">
          <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div class="d-flex align-items-center">
              <i class="mdi mdi-alert-circle me-3" style="font-size: 2rem; color: #C62828;"></i>
              <div>
                <h5 style="color: #C62828; font-weight: 700; margin: 0;">
                  Peringatan Stok Menipis
                </h5>
                <p style="color: #C62828; opacity: 0.8; margin: 5px 0 0 0; font-size: 0.9rem;">
                  {{ count($lowStockProducts) }} produk memerlukan restok segera
                </p>
              </div>
            </div>
            <div class="badge" style="background: linear-gradient(135deg, #F44336 0%, #EF5350 100%); color: white; border-radius: 8px; padding: 10px 15px; font-weight: 600; font-size: 0.9rem;">
              <i class="mdi mdi-alert me-1"></i>{{ count($lowStockProducts) }} Item
            </div>
          </div>
        </div>
        <div class="card-body" style="padding: 25px;">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead style="background: linear-gradient(135deg, #F44336 0%, #EF5350 100%); color: white;">
                <tr>
                  <th style="border: none; padding: 15px; font-weight: 600;">
                    <i class="mdi mdi-package-variant me-1"></i>Nama Produk
                  </th>
                  <th style="border: none; padding: 15px; font-weight: 600;">
                    <i class="mdi mdi-palette me-1"></i>Variasi
                  </th>
                  <th style="border: none; padding: 15px; font-weight: 600; text-align: center;">
                    <i class="mdi mdi-cube-outline me-1"></i>Stok
                  </th>
                  <th style="border: none; padding: 15px; font-weight: 600; text-align: center;">
                    <i class="mdi mdi-cog me-1"></i>Aksi
                  </th>
                </tr>
              </thead>
              <tbody>
                @foreach($lowStockProducts as $item)
                <tr style="border-bottom: 1px solid #FFCDD2;">
                  <td style="padding: 15px;">
                    <div style="font-weight: 600; color: #424242;">
                      {{ $item->product->nama_produk }}
                    </div>
                  </td>
                  <td style="padding: 15px;">
                    <span class="badge" style="background: linear-gradient(135deg, #9C27B0 0%, #BA68C8 100%); color: white; border-radius: 6px; padding: 8px 12px; font-weight: 600;">
                      {{ $item->warna }}
                    </span>
                  </td>
                  <td style="padding: 15px; text-align: center;">
                    <span class="badge" style="background: linear-gradient(135deg, #F44336 0%, #EF5350 100%); color: white; border-radius: 6px; padding: 8px 15px; font-weight: 600; font-size: 0.9rem;">
                      <i class="mdi mdi-alert me-1"></i>{{ $item->stock }} pcs
                    </span>
                  </td>
                  <td style="padding: 15px; text-align: center;">
                    <button type="button" class="btn" title="Edit Stok Produk" onclick="openEditModal({{ $item->product->id }})"
                       style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 8px; padding: 10px 15px; font-weight: 600; box-shadow: 0 3px 10px rgba(233, 30, 99, 0.3);">
                      <i class="mdi mdi-pencil me-1"></i>Edit Stok
                    </button>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  @endif
</div>

<!-- Edit Modal Container -->
<div id="editModalContainer"></div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chartPenjualanData = @json($chartPenjualan);
    const viewType = '{{ $viewType }}';
    
    console.log('View Type:', viewType);
    console.log('Chart Data:', chartPenjualanData);

    const ctx = document.getElementById('chartPenjualan');
    if (!ctx) {
        console.error('Canvas element not found!');
        return;
    }

    // Destroy existing chart if it exists
    if (window.myChart instanceof Chart) {
        window.myChart.destroy();
    }

    try {
        window.myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartPenjualanData.labels,
                datasets: [
                    {
                        label: 'Total Transaksi',
                        data: chartPenjualanData.total_orders,
                        backgroundColor: 'rgba(255, 99, 132, 0.5)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1,
                        order: 2,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Total Penjualan (Rp)',
                        data: chartPenjualanData.total_sales,
                        type: 'line',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        backgroundColor: 'rgba(54, 162, 235, 0.1)',
                        fill: true,
                        tension: 0.4,
                        yAxisID: 'y1',
                        order: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: viewType === 'daily' ? 'Tanggal' : (viewType === 'monthly' ? 'Bulan' : 'Tahun')
                        },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah Transaksi'
                        },
                        ticks: {
                            precision: 0
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Total Penjualan (Rp)'
                        },
                        grid: {
                            drawOnChartArea: false
                        },
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR',
                                    minimumFractionDigits: 0,
                                    maximumFractionDigits: 0
                                }).format(value);
                            }
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Trend Penjualan dan Total Transaksi',
                        font: {
                            size: 16
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.dataset.yAxisID === 'y1') {
                                    label += new Intl.NumberFormat('id-ID', {
                                        style: 'currency',
                                        currency: 'IDR',
                                        minimumFractionDigits: 0,
                                        maximumFractionDigits: 0
                                    }).format(context.parsed.y);
                                } else {
                                    label += context.parsed.y;
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });

        console.log('Chart created successfully:', window.myChart);
    } catch (error) {
        console.error('Error creating chart:', error);
    }

    // Handle view type change
    const viewTypeSelect = document.getElementById('view_type');
    if (viewTypeSelect) {
        viewTypeSelect.addEventListener('change', function() {
            const monthSelect = document.getElementById('month');
            const yearSelect = document.getElementById('year');
            
            if (this.value === 'daily') {
                if (monthSelect) monthSelect.style.display = 'block';
                if (yearSelect) yearSelect.style.display = 'block';
            } else if (this.value === 'monthly') {
                if (monthSelect) monthSelect.style.display = 'none';
                if (yearSelect) yearSelect.style.display = 'block';
            } else {
                if (monthSelect) monthSelect.style.display = 'none';
                if (yearSelect) yearSelect.style.display = 'none';
            }
            
            this.form.submit();
        });
    }

    // Real-time notification update for success payments
    function updateSuccessPaymentsNotification() {
        fetch('{{ route("admin.success.payments.count") }}', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            const alert = document.getElementById('success-payments-alert');
            const countElement = document.getElementById('success-payments-count');

            if (data.count > 0) {
                if (countElement) {
                    countElement.textContent = data.count;
                }
                if (alert && alert.style.display === 'none') {
                    alert.style.display = 'block';
                    alert.classList.add('show');
                }
            } else {
                if (alert) {
                    alert.style.display = 'none';
                    alert.classList.remove('show');
                }
            }
        })
        .catch(error => {
            console.log('Error updating success payments notification:', error);
        });
    }

    // Real-time notification update for pending payments
    function updatePendingPaymentsNotification() {
        fetch('{{ route("admin.pending.payments.count") }}', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            const alert = document.getElementById('pending-payments-alert');
            const countElement = document.getElementById('pending-payments-count');

            if (data.count > 0) {
                if (countElement) {
                    countElement.textContent = data.count;
                }
                if (alert && alert.style.display === 'none') {
                    alert.style.display = 'block';
                    alert.classList.add('show');
                }
            } else {
                if (alert) {
                    alert.style.display = 'none';
                    alert.classList.remove('show');
                }
            }
        })
        .catch(error => console.error('Error updating pending payments notification:', error));
    }

    // Update notifications every 15 seconds for admin
    setInterval(() => {
        updateSuccessPaymentsNotification();
        updatePendingPaymentsNotification();
    }, 15000);

    // Update notifications when page becomes visible
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            updateSuccessPaymentsNotification();
            updatePendingPaymentsNotification();
        }
    });

    // Initial load
    updateSuccessPaymentsNotification();
    updatePendingPaymentsNotification();
});

// ===== EDIT PRODUCT MODAL FUNCTION =====
function openEditModal(productId) {
    // Use AJAX to load the edit modal using the correct route
    $.ajax({
        url: `/editModal/${productId}`,
        type: 'GET',
        success: function(response) {
            // Create modal container if it doesn't exist
            let modalContainer = document.getElementById('editModalContainer');
            if (!modalContainer) {
                modalContainer = document.createElement('div');
                modalContainer.id = 'editModalContainer';
                document.body.appendChild(modalContainer);
            }

            // Insert the modal HTML
            modalContainer.innerHTML = response;

            // Show the modal
            const modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();

            console.log(`Edit modal opened for product ID: ${productId}`);
        },
        error: function(xhr, status, error) {
            console.error('Error loading edit modal:', error);

            // Fallback: redirect to product page with highlight
            if (xhr.status === 404) {
                // If edit modal route doesn't exist, redirect to product page
                window.location.href = `/admin/Product/index?highlight=${productId}`;
            } else {
                alert('Gagal memuat form edit. Silakan coba lagi.');
            }
        }
    });
}
</script>
@endsection