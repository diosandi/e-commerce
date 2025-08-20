<!-- filepath: c:\xampppbaru\htdocs\web_umkm\resources\views\pelanggan\page\home.blade.php -->
@extends('pelanggan.layout.index')

@section('content')

<div class="container mb-5">
    <!-- Payment Success Notification -->
    @auth
    @if($successPaymentsCount > 0)
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" id="payment-success-alert">
        <div class="d-flex align-items-center">
            <i class="mdi mdi-check-circle me-2 fs-4"></i>
            <div class="flex-grow-1">
                <strong>Pembayaran Berhasil!</strong>
                Anda memiliki <span id="success-count" class="fw-bold">{{ $successPaymentsCount }}</span> pesanan yang pembayarannya berhasil dan sedang menunggu diproses.
                <div class="mt-2">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-success btn-sm me-2">
                        <i class="mdi mdi-eye me-1"></i>Lihat Pesanan
                    </a>
                    <small class="text-muted">Pesanan akan segera diproses oleh admin.</small>
                </div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @endauth
    @if($banners->count() > 0)
    <div id="mainBabzonBannerCarousel" class="carousel slide mb-4 main-banner-carousel" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach($banners as $key => $banner)
            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
       <div class="main-babzon-banner position-relative d-flex flex-column justify-content-end"
         style="border-radius:32px; min-height:220px; overflow:hidden; background: #fff0f6;">
        <div class="banner-bg-mobile"
            style="background: url('{{ asset('storage/' . $banner->image) }}') center center/cover no-repeat;  position:absolute; inset:0; z-index:1;">
        </div>
        <div class="banner-content position-relative p-3 pb-4 text-center" style="z-index:2;">
            <div style="color:#ff69b4; font-weight:600; font-size:1.1rem;">{{ $banner->subtitle}}</div>
            <h1 style="font-size:1.5rem; font-weight:800; color:#222;">{{ $banner->title }}</h1>
            <p style="color:#555; font-size:1rem;">
                {{ $banner->description}}
            </p>
            @if(!empty($banner->anchor))
            <a href="{{ $banner->anchor }}" class="btn btn-primary mt-2"
               style="border-radius:24px; font-size:1.1rem; padding:0.7rem 2.2rem;">
                Shop Now
            </a>
            @endif
        </div>
    </div>
            </div>
            @endforeach
        </div>
        @if($banners->count() > 1)
        <div class="carousel-indicators custom-indicators banner-indicators">
            @foreach($banners as $key => $banner)
                <button type="button"
                    data-bs-target="#mainBabzonBannerCarousel"
                    data-bs-slide-to="{{ $key }}"
                    class="{{ $key == 0 ? 'active' : '' }}"
                    aria-current="{{ $key == 0 ? 'true' : 'false' }}"
                    aria-label="Slide {{ $key + 1 }}">
                </button>
            @endforeach
        </div>
        @endif
    </div>
    @endif

    @foreach ($products as $category => $items)
    <h3 id="kategori-{{ Str::slug($category) }}" class="mb-3">{{ $category }}</h3>
    <div class="product-scroll mb-5">
        @foreach ($items as $item)
        <div class="col-lg-3 col-md-4 col-sm-6 col-6 mb-4" style="min-width:260px; max-width:280px; flex:0 0 auto;">
            <a href="{{ route('products.show', $item->id) }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm" style="height:100%; width:100%;">
                    @if($item->variations->isNotEmpty())
                        <img src="{{ asset('storage/product/'.$item->variations->first()->foto)}}" class="card-img-top" alt="{{ $item->nama_produk }}" style="height: 200px; object-fit: cover;">
                    @else
                        <img src="/images/default.png" class="card-img-top" alt="{{ $item->nama_produk }}" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $item->nama_produk }}</h5>
                        <div class="rating mb-2">
                            {!! $item->rating_stars !!}
                            @if($item->review_count > 0)
                                <div class="text-muted small">({{ $item->average_rating }} / {{ $item->review_count }} ulasan)</div>
                            @else
                                <div class="text-muted small">(Belum ada ulasan)</div>
                            @endif
                        </div>
                        @if($item->variations->isNotEmpty() && $item->variations->first()->discount > 0)
                            <p>
                                <span style="text-decoration: line-through;">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                <span style="color: red;">Rp {{ number_format($item->variations->first()->getDiscountedPrice(), 0, ',', '.') }}</span>
                            </p>
                        @else
                            <p>Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                        @endif
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    @endforeach
</div>
@endsection

<style>
.carousel-indicators.custom-indicators {
    position: absolute;
    bottom: 20px;
    left: 0;
    right: 0;
    margin-left: auto;
    margin-right: auto;
    justify-content: center;
    z-index: 3;
}
.carousel-indicators.custom-indicators [data-bs-target] {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background-color:black;
    opacity: 0.6;
    border: none;
    margin: 0 6px;
    transition: opacity 0.2s, background 0.2s;
}
.carousel-indicators.custom-indicators .active {
    opacity: 1;
    background-color: #ff69b4;
    box-shadow: 0 0 0 2px #fff;
}
.main-babzon-banner {
    position: relative;
    min-height: 440px !important; /* dari 340px menjadi 440px */
    background-size: contain !important; /* ubah ke contain agar tidak terpotong */
    background-repeat: no-repeat !important;
    background-position: center center !important; /* tetap center center */
}
.banner-indicators {
    position: static !important;
    margin-top: 18px;
    margin-bottom: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 3;
}

.main-babzon-banner .banner-content h1,
.main-babzon-banner .banner-content div,
.main-babzon-banner .banner-content p {
    text-shadow: 0 2px 8px rgba(0,0,0,0.13), 0 1px 2px rgba(0,0,0,0.18);
}
@media (max-width: 991.98px) {
    .main-babzon-banner.responsive-banner {
        flex-direction: column !important;
        padding: 16px 6px !important;
        min-height: 220px !important;
        gap: 10px !important;
    }
    .main-babzon-banner .banner-text {
        max-width: 100% !important;
        text-align: center;
        margin-top: 10px;
    }
    .main-babzon-banner .banner-title {
        font-size: 1.3rem !important;
    }
    .main-babzon-banner .banner-image {
        max-width: 100% !important;
        min-width: 120px !important;
        margin-bottom: 10px;
    }
    .main-babzon-banner .banner-image img {
        min-height: 100px !important;
        max-height: 150px !important;
    }
    .main-babzon-banner {
        background: #fff0f6 !important; /* Hilangkan background-image di mobile */
        flex-direction: column !important;
        min-height: 220px !important;
        padding: 16px 6px !important;
        text-align: center;
    }
    .banner-image-mobile {
        display: block !important;
    }
}

@media (min-width: 992px) {
    .banner-image-mobile {
        display: none !important;
    }
    .main-babzon-banner {
        min-height: 440px;
        display: flex !important;
        flex-direction: row !important;
        align-items: center;
        background: #fff0f6;
        position: relative;
    }
    .banner-bg-mobile {
        opacity: 1;
        background-size: cover !important;
        background-position: center center !important;
    }
    .main-babzon-banner .banner-content {
        background: none;
        margin: 0 auto;
        text-align: center;
        max-width: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        min-height: 440px;
    }
}

@media (max-width: 575.98px) {
    .main-babzon-banner.responsive-banner {
        border-radius: 14px !important;
        padding: 6px 1px !important;
    }
    .main-babzon-banner .banner-title {
        font-size: 1rem !important;
    }
    .main-babzon-banner .banner-text {
        font-size: 0.93rem !important;
    }
    .main-babzon-banner .banner-image img {
        min-height: 80px !important;
        max-height: 110px !important;
    }
     .main-babzon-banner {
        flex-direction: column !important;
        text-align: center;
        padding: 20px 10px !important;
    }
    .main-babzon-banner .banner-text {
        margin-top: 16px;
        max-width: 100%;
        font-size: 1rem;
    }
    .main-babzon-banner img,
    .main-babzon-banner .banner-image img {
        max-width: 80vw;
        height: auto;
        margin: 0 auto;
        display: block;
    }
}

/* CSS tambahan untuk banner full ukuran */
.banner-bg-mobile {
    background-size: cover !important;
    background-position: center center !important;
    background-repeat: no-repeat !important;
}

/* Opsi alternatif jika ingin gambar memenuhi area tanpa terpotong */
.banner-bg-mobile.full-cover {
    background-size: 100% 100% !important;
}

/* Opsi untuk gambar dengan aspect ratio yang berbeda */
.banner-bg-mobile.fit-width {
    background-size: 100% auto !important;
}

.banner-bg-mobile.fit-height {
    background-size: auto 100% !important;
}

@media (min-width: 768px) {
    .main-babzon-banner {
        min-height: 440px;
        display: flex !important;
        flex-direction: row !important;
        align-items: center;
        background: #fff0f6;
    }
    .banner-bg-mobile {
        opacity: 1;
        background-size: cover !important;
        background-position: center center !important;
    }
    .main-babzon-banner .banner-content {
        background: none;
        margin: 0 40px;
        text-align: left;
        max-width: 50%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var carousel = document.getElementById('mainBabzonBannerCarousel');
    var startX = null;

    carousel.addEventListener('mousedown', function(e) {
        startX = e.clientX;
        carousel.style.cursor = 'grabbing';
    });
    carousel.addEventListener('mouseup', function(e) {
        if (startX !== null) {
            var diff = e.clientX - startX;
            if (diff > 50) {
                bootstrap.Carousel.getInstance(carousel).prev();
            } else if (diff < -50) {
                bootstrap.Carousel.getInstance(carousel).next();
            }
            startX = null;
            carousel.style.cursor = 'grab';
        }
    });
    carousel.addEventListener('mouseleave', function() {
        startX = null;
        carousel.style.cursor = 'grab';
    });
    carousel.addEventListener('mousemove', function(e) {
        if (startX !== null) {
            carousel.style.cursor = 'grabbing';
        }
    });
    // Set cursor to grab by default
    carousel.style.cursor = 'grab';
    // Touch events for mobile
    var touchStartX = null;
    carousel.addEventListener('touchstart', function(e) {
        touchStartX = e.touches[0].clientX;
    });
    carousel.addEventListener('touchend', function(e) {
        if (touchStartX !== null) {
            var touchEndX = e.changedTouches[0].clientX;
            var diff = touchEndX - touchStartX;
            if (diff > 50) {
                bootstrap.Carousel.getInstance(carousel).prev();
            } else if (diff < -50) {
                bootstrap.Carousel.getInstance(carousel).next();
            }
            touchStartX = null;
        }
    });

    document.querySelectorAll('.product-scroll').forEach(function(scrollRow) {
        let isDown = false;
        let startX, scrollLeft;
        scrollRow.addEventListener('mousedown', function(e) {
            isDown = true;
            scrollRow.classList.add('grabbing');
            startX = e.pageX - scrollRow.offsetLeft;
            scrollLeft = scrollRow.scrollLeft;
        });
        scrollRow.addEventListener('mouseleave', function() {
            isDown = false;
            scrollRow.classList.remove('grabbing');
        });
        scrollRow.addEventListener('mouseup', function() {
            isDown = false;
            scrollRow.classList.remove('grabbing');
        });
        scrollRow.addEventListener('mousemove', function(e) {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - scrollRow.offsetLeft;
            const walk = (x - startX) * 1.5;
            scrollRow.scrollLeft = scrollLeft - walk;
        });
        // Touch events for mobile
        let touchStartX = null;
        let touchScrollLeft = null;
        scrollRow.addEventListener('touchstart', function(e) {
            touchStartX = e.touches[0].clientX;
            touchScrollLeft = scrollRow.scrollLeft;
        });
        scrollRow.addEventListener('touchmove', function(e) {
            if (touchStartX === null) return;
            const x = e.touches[0].clientX;
            const walk = (x - touchStartX) * 1.5;
            scrollRow.scrollLeft = touchScrollLeft - walk;
        });
        scrollRow.addEventListener('touchend', function() {
            touchStartX = null;
        });
    });

    // Real-time notification update for payment success
    @auth
    function updatePaymentNotification() {
        fetch('{{ route("payment.notification.count") }}', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            const alert = document.getElementById('payment-success-alert');
            const countElement = document.getElementById('success-count');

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
            console.log('Error updating notification:', error);
        });
    }

    // Update notification every 30 seconds
    setInterval(updatePaymentNotification, 30000);

    // Update notification when page becomes visible (user switches back to tab)
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            updatePaymentNotification();
        }
    });
    @endauth
});
</script>