@extends('admin.layouts.main')

@section('css')
<style>
    /* Star rating styling */
    .star-rating {
        color: #FFD700;
        font-size: 1.2rem;
    }
    .star-rating .text-secondary {
        color: #E0E0E0 !important;
    }
    /* Form styling */
    .form-control {
        border: 2px solid #F8BBD9;
        border-radius: 8px;
        padding: 12px;
        transition: all 0.3s ease;
    }
    .form-control:focus {
        border-color: #E91E63;
        box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25);
    }
</style>
@endsection

@section('container')
<div class="content-wrapper">
    <div class="row">
        <div class="col-12">
            <div class="card" style="border-radius: 15px; border: none; box-shadow: 0 4px 20px rgba(233, 30, 99, 0.1);">
                <div class="card-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 style="color: #AD1457; margin-bottom: 8px; font-weight: 700;">
                                <i class="mdi mdi-star-box me-2"></i>Detail Review
                            </h3>
                            <p class="text-subtitle" style="color: #AD1457; margin-bottom: 0; opacity: 0.8;">Informasi lengkap review produk</p>
                        </div>
                        <a href="{{ route('admin.reviews.index') }}" class="btn"
                           style="background: linear-gradient(135deg, #757575 0%, #9E9E9E 100%); color: white; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 3px 10px rgba(117, 117, 117, 0.3);">
                            <i class="mdi mdi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body" style="padding: 25px;">
                    @if(app()->environment('local'))
                    <div class="alert alert-info">
                        <p>Debug Info:</p>
                        <p>Order ID: {{ $groupedReviews->first()->order_id }}</p>
                        <p>Product ID: {{ $groupedReviews->first()->product_id }}</p>
                        <p>Jumlah Review dalam Group: {{ $groupedReviews->count() }}</p>
                    </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card" style="border: 2px solid #F8BBD9; border-radius: 12px; background: #FAFAFA;">
                                <div class="card-header" style="background: linear-gradient(135deg, #F8BBD9 0%, #FCE4EC 100%); border-radius: 10px 10px 0 0; border: none; padding: 15px 20px;">
                                    <h5 style="color: #AD1457; font-weight: 700; margin: 0;">
                                        <i class="mdi mdi-information me-2"></i>Informasi Review
                                    </h5>
                                </div>
                                <div class="card-body" style="padding: 20px;">
                                    <table class="table table-borderless" style="margin-bottom: 0;">
                                        <tr>
                                            <th style="width: 140px; color: #AD1457; font-weight: 600; padding: 12px 0; border-bottom: 1px solid #F8BBD9;">
                                                <i class="mdi mdi-calendar me-1"></i>Tanggal
                                            </th>
                                            <td style="padding: 12px 0; border-bottom: 1px solid #F8BBD9; font-weight: 600;">
                                                {{ $groupedReviews->first()->created_at->format('d M Y H:i') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="color: #AD1457; font-weight: 600; padding: 12px 0; border-bottom: 1px solid #F8BBD9;">
                                                <i class="mdi mdi-package-variant me-1"></i>Produk
                                            </th>
                                            <td style="padding: 12px 0; border-bottom: 1px solid #F8BBD9; font-weight: 600; color: #E91E63;">
                                                {{ optional($groupedReviews->first()->product)->nama_produk ?? 'Produk tidak ditemukan' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="color: #AD1457; font-weight: 600; padding: 12px 0; border-bottom: 1px solid #F8BBD9;">
                                                <i class="mdi mdi-palette me-1"></i>Variasi
                                            </th>
                                            <td style="padding: 12px 0; border-bottom: 1px solid #F8BBD9;">
                                                {{ $groupedReviews->map(function($r) {
                                                    return $r->orderItem && $r->orderItem->variation ? $r->orderItem->variation->warna : null;
                                                })->filter()->unique()->implode(', ') ?: '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="color: #AD1457; font-weight: 600; padding: 12px 0; border-bottom: 1px solid #F8BBD9;">
                                                <i class="mdi mdi-account me-1"></i>Pelanggan
                                            </th>
                                            <td style="padding: 12px 0; border-bottom: 1px solid #F8BBD9; font-weight: 600;">
                                                {{ optional($groupedReviews->first()->user)->name ?? 'User tidak ditemukan' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="color: #AD1457; font-weight: 600; padding: 12px 0;">
                                                <i class="mdi mdi-star me-1"></i>Rating
                                            </th>
                                            <td style="padding: 12px 0;">
                                                @php $rating = $groupedReviews->first()->rating; @endphp
                                                <div class="star-rating d-inline-block">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="mdi mdi-star {{ $i <= $rating ? 'text-warning' : 'text-secondary' }}"></i>
                                                    @endfor
                                                </div>
                                                <span style="font-weight: 600; color: #757575; margin-left: 8px;">({{ $rating }}/5)</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="card mt-4" style="border: 2px solid #F8BBD9; border-radius: 12px; background: #FAFAFA;">
                                <div class="card-header" style="background: linear-gradient(135deg, #F8BBD9 0%, #FCE4EC 100%); border-radius: 10px 10px 0 0; border: none; padding: 15px 20px;">
                                    <h5 style="color: #AD1457; font-weight: 700; margin: 0;">
                                        <i class="mdi mdi-comment-text me-2"></i>Isi Review
                                    </h5>
                                </div>
                                <div class="card-body" style="padding: 20px;">
                                    @foreach($groupedReviews as $review)
                                        <div class="mb-3 p-3" style="background: white; border-radius: 8px; border-left: 4px solid #E91E63;">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <span style="font-weight: 600; color: #AD1457;">
                                                    <i class="mdi mdi-palette me-1"></i>{{ $review->orderItem && $review->orderItem->variation ? $review->orderItem->variation->warna : 'Variasi tidak tersedia' }}
                                                </span>
                                            </div>
                                            <p style="margin: 0; color: #424242; line-height: 1.6;">
                                                {{ $review->review ?? 'Tidak ada review tertulis' }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card" style="border: 2px solid #F8BBD9; border-radius: 12px; background: #FAFAFA;">
                                <div class="card-header" style="background: linear-gradient(135deg, #F8BBD9 0%, #FCE4EC 100%); border-radius: 10px 10px 0 0; border: none; padding: 15px 20px;">
                                    <h5 style="color: #AD1457; font-weight: 700; margin: 0;">
                                        <i class="mdi mdi-image-multiple me-2"></i>Foto Review
                                    </h5>
                                </div>
                                <div class="card-body" style="padding: 20px;">
                                    @php
                                        $allPhotos = $groupedReviews->flatMap(function($review) {
                                            return $review->photos ?? [];
                                        })->unique();
                                    @endphp
                                    @forelse($allPhotos as $photo)
                                        <div class="mb-3">
                                            @if(file_exists(public_path('storage/reviews/' . $photo)))
                                                <img src="{{ asset('storage/reviews/' . $photo) }}" class="img-fluid rounded" alt="Review Photo"
                                                     style="border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease; width: 100%;"
                                                     onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                            @else
                                                <div class="alert alert-warning" style="border-radius: 8px; border: none; background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%); color: #E65100;">
                                                    <i class="mdi mdi-alert me-2"></i>Foto tidak ditemukan
                                                </div>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="text-center" style="padding: 40px 20px; color: #757575;">
                                            <i class="mdi mdi-image-off" style="font-size: 3rem; color: #E0E0E0; margin-bottom: 15px; display: block;"></i>
                                            <span style="font-size: 1.1rem; font-weight: 600;">Tidak ada foto review</span><br>
                                            <small>Customer tidak menyertakan foto dalam review ini</small>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card" style="border: 2px solid #F8BBD9; border-radius: 12px; background: #FAFAFA;">
                                <div class="card-header" style="background: linear-gradient(135deg, #F8BBD9 0%, #FCE4EC 100%); border-radius: 10px 10px 0 0; border: none; padding: 15px 20px;">
                                    <h5 style="color: #AD1457; font-weight: 700; margin: 0;">
                                        <i class="mdi mdi-reply me-2"></i>Balas Ulasan Customer
                                    </h5>
                                </div>
                                <div class="card-body" style="padding: 20px;">
                                    @if(session('success'))
                                        <div class="alert alert-success" style="border-radius: 8px; border: none; background: linear-gradient(135deg, #E8F5E8 0%, #C8E6C9 100%); color: #2E7D32;">
                                            <i class="mdi mdi-check-circle me-2"></i>{{ session('success') }}
                                        </div>
                                    @endif

                                    @if($groupedReviews->first()->reply)
                                        <div class="alert alert-info mb-3" style="border-radius: 8px; border: none; background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%); color: #1565C0;">
                                            <h6 style="color: #1565C0; font-weight: 700; margin-bottom: 8px;">
                                                <i class="mdi mdi-account-tie me-1"></i>Balasan Admin Saat Ini:
                                            </h6>
                                            <p style="margin: 0; line-height: 1.6;">{{ $groupedReviews->first()->reply }}</p>
                                        </div>
                                    @endif

                                    <form action="{{ route('admin.reviews.reply', $groupedReviews->first()->id) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label" style="color: #AD1457; font-weight: 600;">
                                                <i class="mdi mdi-message-text me-1"></i>{{ $groupedReviews->first()->reply ? 'Edit Balasan' : 'Tulis Balasan' }}
                                            </label>
                                            <textarea name="reply" class="form-control" autocomplete="reply" rows="4"
                                                      placeholder="Tulis balasan untuk customer..."
                                                      style="resize: vertical;">{{ $groupedReviews->first()->reply }}</textarea>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn"
                                                    style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 3px 10px rgba(233, 30, 99, 0.3);">
                                                <i class="mdi mdi-send me-1"></i>{{ $groupedReviews->first()->reply ? 'Update Balasan' : 'Kirim Balasan' }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card" style="border: 2px solid #FFCDD2; border-radius: 12px; background: #FAFAFA;">
                                <div class="card-header" style="background: linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%); border-radius: 10px 10px 0 0; border: none; padding: 15px 20px;">
                                    <h5 style="color: #C62828; font-weight: 700; margin: 0;">
                                        <i class="mdi mdi-delete-alert me-2"></i>Zona Berbahaya
                                    </h5>
                                </div>
                                <div class="card-body" style="padding: 20px;">
                                    <p style="color: #757575; margin-bottom: 15px;">
                                        <i class="mdi mdi-alert-circle me-1"></i>
                                        Tindakan ini akan menghapus review secara permanen dan tidak dapat dibatalkan.
                                    </p>
                                    <form action="{{ route('admin.reviews.destroy', $groupedReviews->first()->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn" onclick="return confirm('Yakin ingin menghapus review ini? Tindakan ini tidak dapat dibatalkan!')"
                                                style="background: linear-gradient(135deg, #F44336 0%, #EF5350 100%); color: white; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 3px 10px rgba(244, 67, 54, 0.3);">
                                            <i class="mdi mdi-delete me-1"></i>Hapus Review
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection