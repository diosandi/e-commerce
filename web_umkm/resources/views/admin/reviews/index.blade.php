@extends('admin.layouts.main')

@section('css')
<style>
    /* Form styling */
    .form-control, .form-select {
        border: 2px solid #F8BBD9;
        border-radius: 8px;
        padding: 10px 15px;
        transition: all 0.3s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: #E91E63;
        box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25);
    }
    /* Star rating styling */
    .star-rating {
        color: #FFD700;
        font-size: 1.1rem;
    }
    .star-rating .text-secondary {
        color: #E0E0E0 !important;
    }
</style>
@endsection

@section('container')
<div class="content-wrapper">
    <div class="row">
        <div class="col-12">
            <div class="card" style="border-radius: 15px; border: none; box-shadow: 0 4px 20px rgba(233, 30, 99, 0.1);">
                <div class="card-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                    <h3 style="color: #AD1457; margin-bottom: 8px; font-weight: 700;">
                        <i class="mdi mdi-star-box me-2"></i>Review Management
                    </h3>
                    <p class="text-subtitle" style="color: #AD1457; margin-bottom: 0; opacity: 0.8;">Kelola semua review dan ulasan produk</p>
                </div>
                <div class="card-body" style="padding: 25px;">
                    <!-- Debug Info - Temporary -->
                    @if(app()->environment('local'))
                    <div class="alert alert-info">
                        <p>Debug Info:</p>
                        <p>Total Reviews: {{ $groupedReviews->total() }}</p>
                        <p>Current Page: {{ $groupedReviews->currentPage() }}</p>
                    </div>
                    @endif

                    <!-- Filter Section -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <form action="{{ route('admin.reviews.index') }}" method="GET">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label" style="color: #AD1457; font-weight: 600; margin-bottom: 8px;">
                                            <i class="mdi mdi-star me-1"></i>Filter Rating
                                        </label>
                                        <select name="rating" class="form-control">
                                            <option value="">Semua Rating</option>
                                            @for($i = 1; $i <= 5; $i++)
                                                <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>
                                                    {{ $i }} Bintang
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" style="color: #AD1457; font-weight: 600; margin-bottom: 8px;">
                                            <i class="mdi mdi-package-variant me-1"></i>Filter Produk
                                        </label>
                                        <select name="product_id" class="form-control">
                                            <option value="">Semua Produk</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                                    {{ $product->nama_produk }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="submit" class="btn w-100"
                                                style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 3px 10px rgba(233, 30, 99, 0.3);">
                                            <i class="mdi mdi-filter me-1"></i>Filter
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Reviews Table -->
                    <div class="table-responsive">
                        <table class="table table-striped" style="margin-bottom: 0;">
                            <thead style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%);">
                                <tr>
                                    <th style="color: white; font-weight: 600; padding: 15px; border: none;">Tanggal</th>
                                    <th style="color: white; font-weight: 600; padding: 15px; border: none;">Produk</th>
                                    <th style="color: white; font-weight: 600; padding: 15px; border: none;">Pelanggan</th>
                                    <th style="color: white; font-weight: 600; padding: 15px; border: none;">Rating</th>
                                    <th style="color: white; font-weight: 600; padding: 15px; border: none;">Review</th>
                                    <th style="color: white; font-weight: 600; padding: 15px; border: none;">Foto</th>
                                    <th style="color: white; font-weight: 600; padding: 15px; border: none;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                               @forelse($groupedReviews as $reviews)
                                @php
                                    $firstReview = $reviews->first();
                                    $allVariations = $reviews->map(function($review) {
                                        return $review->orderItem && $review->orderItem->variation ? $review->orderItem->variation->warna : null;
                                    })->filter()->unique()->values()->toArray();

                                    // Gabungkan semua foto dari semua review dalam group
                                    $allPhotos = $reviews->flatMap(function($review) {
                                        return $review->photos ?? [];
                                    })->unique()->values()->toArray();

                                    // Gabungkan semua review text (atau ambil salah satu, misal yang pertama)
                                    $allReviewTexts = $reviews->pluck('review')->filter()->unique()->values()->toArray();
                                    $reviewText = count($allReviewTexts) ? implode(' | ', $allReviewTexts) : '-';
                                @endphp
                                <tr style="border-bottom: 1px solid #F8BBD9;">
                                    <td style="padding: 15px; vertical-align: middle;">
                                        <span style="font-weight: 600;">{{ $firstReview->created_at->format('d M Y') }}</span><br>
                                        <small style="color: #757575;">{{ $firstReview->created_at->format('H:i') }}</small>
                                    </td>
                                    <td style="padding: 15px; vertical-align: middle;">
                                        <span style="font-weight: 600; color: #AD1457;">{{ optional($firstReview->product)->nama_produk ?? 'Produk tidak ditemukan' }}</span>
                                        @if(!empty($allVariations))
                                            <br>
                                            <small style="color: #757575;">
                                                <i class="mdi mdi-palette me-1"></i>Variasi: {{ implode(', ', $allVariations) }}
                                            </small>
                                        @endif
                                    </td>
                                    <td style="padding: 15px; vertical-align: middle;">
                                        <span style="font-weight: 600;">{{ optional($firstReview->user)->name ?? 'User tidak ditemukan' }}</span>
                                        @if($firstReview->order)
                                            <br>
                                            <small style="color: #757575;">
                                                <i class="mdi mdi-receipt me-1"></i>{{ $firstReview->order->kode_transaksi }}
                                            </small>
                                        @endif
                                    </td>
                                    <td style="padding: 15px; vertical-align: middle; text-align: center;">
                                        <div class="star-rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="mdi mdi-star {{ $i <= $firstReview->rating ? 'text-warning' : 'text-secondary' }}"></i>
                                            @endfor
                                        </div>
                                        <small style="color: #757575; font-weight: 600;">({{ $firstReview->rating }}/5)</small>
                                    </td>
                                    <td style="padding: 15px; vertical-align: middle;">
                                        <span style="color: #424242;">{{ Str::limit($reviewText, 60) }}</span>
                                    </td>
                                    <td style="padding: 15px; vertical-align: middle; text-align: center;">
                                        @if(!empty($allPhotos))
                                            <button class="btn btn-sm" data-bs-toggle="modal" data-bs-target="#photoModal{{ $firstReview->id }}"
                                                    style="background: linear-gradient(135deg, #9C27B0 0%, #BA68C8 100%); color: white; border: none; border-radius: 6px; padding: 6px 12px; font-weight: 600;">
                                                <i class="mdi mdi-image me-1"></i>{{ count($allPhotos) }} Foto
                                            </button>
                                        @else
                                            <span style="color: #BDBDBD;">-</span>
                                        @endif
                                    </td>
                                    <td style="padding: 15px; vertical-align: middle;">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.reviews.show', $firstReview->id) }}" class="btn btn-sm" title="Lihat Detail"
                                               style="background: linear-gradient(135deg, #2196F3 0%, #64B5F6 100%); color: white; border: none; border-radius: 6px; padding: 8px 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3); transition: all 0.3s ease;"
                                               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 15px rgba(33, 150, 243, 0.4)'"
                                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(33, 150, 243, 0.3)'">
                                                <i class="mdi mdi-eye me-1"></i>Detail
                                            </a>
                                            <form action="{{ route('admin.reviews.destroy', $firstReview->id) }}" method="POST" style="margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm" title="Hapus Review" onclick="return confirm('Yakin ingin menghapus review ini?')"
                                                        style="background: linear-gradient(135deg, #F44336 0%, #EF5350 100%); color: white; border: none; border-radius: 6px; padding: 8px 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(244, 67, 54, 0.3); transition: all 0.3s ease;"
                                                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 15px rgba(244, 67, 54, 0.4)'"
                                                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(244, 67, 54, 0.3)'">
                                                    <i class="mdi mdi-delete me-1"></i>Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Photo Modal -->
                                @if(!empty($allPhotos))
                                <div class="modal fade" id="photoModal{{ $firstReview->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(233, 30, 99, 0.2);">
                                            <div class="modal-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                                                <h5 class="modal-title" style="color: #AD1457; font-weight: 700; margin: 0;">
                                                    <i class="mdi mdi-image-multiple me-2"></i>Foto Review
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        style="background: none; border: none; font-size: 1.5rem; color: #AD1457; opacity: 0.8;"
                                                        onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'"></button>
                                            </div>
                                            <div class="modal-body" style="padding: 25px;">
                                                <div class="row">
                                                    @foreach($allPhotos as $photo)
                                                    <div class="col-md-4 mb-3">
                                                        <img src="{{ asset('storage/reviews/' . $photo) }}" class="img-fluid rounded" alt="Review Photo"
                                                             style="border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease;"
                                                             onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="7" style="padding: 40px; text-align: center; color: #757575;">
                                        <i class="mdi mdi-star-off" style="font-size: 3rem; color: #E0E0E0; margin-bottom: 15px; display: block;"></i>
                                        <span style="font-size: 1.1rem; font-weight: 600;">Tidak ada review yang ditemukan</span><br>
                                        <small>Belum ada review produk yang tersedia</small>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $groupedReviews->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 