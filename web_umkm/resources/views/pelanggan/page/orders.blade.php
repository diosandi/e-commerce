@extends('pelanggan.layout.index')
@section('content')
<div class="container mt-5 mb-5">
    <h3>Daftar Pesanan Anda</h3>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Alamat</th>
                <th>Alamat Tujuan</th>
                <th>Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>{{ $order->kode_transaksi }}</td>
                <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>{{ $order->alamat }}</td>
                <td>{{ $order->destination_city }}</td>
                <td>
                    @if($order->status === 'pending')
                        <div class="mb-2">
                            <strong>Silakan transfer ke rekening berikut:</strong><br>
                            <img src="{{ asset('img/qr-bayar.png') }}" alt="QR Pembayaran" style="width:120px; height:120px; object-fit:contain; border:1px solid #eee;">
                            <div class="small text-muted mt-1">Scan QR untuk membayar</div>
                        </div>
                        <form action="{{ route('orders.upload_bukti', $order->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-2">
                                <input type="file" name="bukti_bayar" accept="image/*" required class="form-control form-control-sm">
                            </div>
                            <button type="submit" class="btn btn-sm btn-success">Upload Bukti Bayar</button>
                        </form>
                    @else
                        <span class="badge bg-success">Sudah Dibayar</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada pesanan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection 