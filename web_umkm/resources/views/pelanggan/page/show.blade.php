@extends('pelanggan.layout.index')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-6">
            <!-- Image Gallery Section -->
            <div class="product-image-gallery">
                <!-- Main Image Display -->
                <div class="main-image-container position-relative mb-3">
                    <img id="productImage"
                         src="{{ asset('storage/product/'.$product->variations->first()->foto) }}"
                         class="img-fluid main-product-image"
                         alt="{{ $product->nama_produk }}"
                         style="width: 100%; height: auto; max-height: 500px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); cursor: zoom-in;"
                         onclick="openImageModal()"
                         title="Klik untuk memperbesar gambar">

                    <!-- Zoom Icon -->
                    <div class="zoom-icon position-absolute"
                         style="top: 15px; right: 15px; background: rgba(255,255,255,0.9); border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;"
                         onclick="openImageModal()">
                        <i class="mdi mdi-magnify" style="font-size: 20px; color: #AD1457;"></i>
                    </div>
                </div>

                <!-- Thumbnail Navigation -->
                <div class="image-thumbnails">
                    <div class="row g-2">
                        @foreach($product->variations as $index => $variation)
                            @if($variation->foto)
                                <div class="col-3">
                                    <img src="{{ asset('storage/product/'.$variation->foto) }}"
                                         class="img-fluid thumbnail-image {{ $index === 0 ? 'active' : '' }}"
                                         alt="{{ $product->nama_produk }} - {{ $variation->warna }}"
                                         data-main-image="{{ asset('storage/product/'.$variation->foto) }}"
                                         data-variation-id="{{ $variation->id }}"
                                         style="width: 100%; height: 80px; object-fit: cover; border-radius: 8px; cursor: pointer; border: 2px solid transparent; transition: all 0.3s ease;"
                                         onclick="changeMainImage(this)">
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mt-4">
            <h1>{{ $product->nama_produk }}</h1>
            
            <!-- Rating Section -->
            <div class="rating mb-3">
                {!! $product->rating_stars !!}
                @if($product->review_count > 0)
                    <span class="ms-2">({{ $product->average_rating }} / {{ $product->review_count }} ulasan)</span>
                @else
                    <span class="ms-2">(Belum ada ulasan)</span>
                @endif
            </div>

            <!-- Enhanced Price Display -->
            <div id="priceDisplay" class="mb-4">
                <div class="price-section">
                    @if ($product->variations->first()->discount > 0)
                        <span class="original-price text-muted" style="text-decoration: line-through; font-size: 16px;">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                        <span class="current-price h4 text-danger fw-bold ms-2">Rp {{ number_format($product->variations->first()->getDiscountedPrice(), 0, ',', '.') }}</span>
                        <span class="discount-badge badge bg-danger ms-2">{{ $product->variations->first()->discount }}% OFF</span>
                    @else
                        <span class="current-price h4 fw-bold" style="color: #AD1457;">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                    @endif
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info mb-4">
                <div class="row">
                    <div class="col-6">
                        <p class="mb-2"><strong>Kategori:</strong> {{ $product->kategori }}</p>
                    </div>
                    <div class="col-6">
                        <p class="mb-2"><strong>Model:</strong> {{ $product->model }}</p>
                    </div>
                </div>
            </div>
            <!-- Color Selection -->
            <div class="mb-4">
                <label class="form-label fw-bold" style="color: #424242; font-size: 16px;">
                    <i class="mdi mdi-palette me-2" style="color: #AD1457;"></i>Pilih Warna:
                </label>
                <div class="d-flex flex-wrap gap-2" id="warna-swatch-group">
                    @foreach($product->variations as $variation)
                    <input type="radio"
                        class="btn-check"
                        name="warna_swatch"
                        id="warna-{{ $variation->warna }}"
                        value="{{ $variation->warna }}"
                        data-variation-id="{{ $variation->id }}"
                        data-foto="{{ asset('storage/product/'.$variation->foto) }}"
                        data-stock="{{ $variation->available_stock }}"
                        data-price="{{ $variation->getDiscountedPrice() }}"
                        data-original-price="{{ $product->harga }}"
                        data-discount="{{ $variation->discount }}"
                        autocomplete="off"
                        {{ $loop->first ? 'checked' : '' }}
                        {{ $variation->available_stock <= 0 ? 'disabled' : '' }}>
                    <label class="d-flex align-items-center border rounded px-3 py-2 warna-swatch-label"
                        for="warna-{{ $variation->warna }}"
                        style="cursor:pointer; min-width:120px; background:#fff; transition: all 0.3s ease; border: 2px solid #ddd;">
                        <img src="{{ asset('storage/product/'.$variation->foto) }}"
                            alt="{{ $variation->warna }}"
                            style="width:28px; height:28px; object-fit:cover; border-radius:6px; border:2px solid #AD1457; margin-right:10px;">
                        <span style="font-weight: 500;">{{ ucfirst($variation->warna) }}</span>
                        @if($variation->available_stock <= 0)
                            <span class="ms-2 text-danger small fw-bold">Habis</span>
                        @endif
                    </label>
                    @endforeach
                </div>
                <div class="mt-2" id="swatch-info"></div>
            </div>

            <!-- Stock Display -->
            <div class="mb-4">
                <div class="stock-info d-flex align-items-center">
                    <span class="me-3">
                        <i class="mdi mdi-package-variant me-1" style="color: #AD1457;"></i>
                        <strong>Stok:</strong>
                    </span>
                    <span id="stockDisplay" class="badge fs-6 px-3 py-2" style="background-color: #e8f5e8; color: #2e7d32; border-radius: 20px;">
                        {{ $product->variations->first()->available_stock }} tersedia
                    </span>
                </div>
            </div>

            <!-- Quantity Selector -->
            <div class="mb-4">
                <label class="form-label fw-bold" style="color: #424242; font-size: 16px;">
                    <i class="mdi mdi-numeric me-2" style="color: #AD1457;"></i>Jumlah:
                </label>
                <div class="quantity-selector d-flex align-items-center" style="max-width: 150px;">
                    <button type="button" class="btn btn-outline-secondary quantity-btn"
                            id="decreaseQty"
                            style="border-radius: 8px 0 0 8px; border-right: none; width: 40px; height: 45px;"
                            onclick="changeQuantity(-1)">
                        <i class="mdi mdi-minus"></i>
                    </button>
                    <input type="number"
                           id="quantityInput"
                           class="form-control text-center"
                           value="1"
                           min="1"
                           max="{{ $product->variations->first()->available_stock }}"
                           style="border-radius: 0; border-left: none; border-right: none; height: 45px; font-weight: bold;"
                           onchange="validateQuantity()">
                    <button type="button" class="btn btn-outline-secondary quantity-btn"
                            id="increaseQty"
                            style="border-radius: 0 8px 8px 0; border-left: none; width: 40px; height: 45px;"
                            onclick="changeQuantity(1)">
                        <i class="mdi mdi-plus"></i>
                    </button>
                </div>
                <small class="text-muted mt-1 d-block">Maksimal <span id="maxQuantity">{{ $product->variations->first()->available_stock }}</span> item</small>
            </div>
            <!-- Enhanced Action Buttons -->
            <div class="action-buttons mt-4">
                @auth
                @if(in_array(auth()->user()->level, ['Admin', 'SuperAdmin']))
                    <!-- Admin Mode: Show Quick Edit Button -->
                    <div class="d-flex gap-3">
                        <button type="button" class="btn btn-warning px-4 py-2" onclick="openQuickEditModal({{ $product->id }})" title="Quick Edit Produk">
                            <i class="mdi mdi-pencil-box me-2"></i>Quick Edit
                        </button>
                        <button type="button" class="btn btn-secondary px-4 py-2" disabled title="Admin Mode: Keranjang dinonaktifkan">
                            <i class="mdi mdi-cart-off me-2"></i>Admin Mode
                        </button>
                    </div>
                @else
                    <!-- Customer Mode: Enhanced Cart & Compare -->
                    <div class="d-flex gap-3">
                        <form action="{{ route('addToCart', $product->id) }}" method="POST" class="flex-grow-1">
                            @csrf
                            <input type="hidden" name="warna" id="warna-hidden">
                            <input type="hidden" name="quantity" id="quantity-hidden" value="1">
                            <button type="submit" class="btn btn-primary w-100 py-3" id="addToCartBtn"
                                    style="background: linear-gradient(135deg, #AD1457 0%, #E91E63 100%); border: none; border-radius: 10px; font-weight: 600; font-size: 16px; transition: all 0.3s ease;"
                                    title="Tambah ke Keranjang">
                                <i class="mdi mdi-cart-plus me-2"></i>Tambah ke Keranjang
                            </button>
                        </form>
                        <form action="{{ route('addToCompare', $product->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="warna" id="warna-compare-hidden">
                            <button type="submit" class="btn btn-outline-secondary px-4 py-3"
                                    style="border-radius: 10px; border: 2px solid #ddd; transition: all 0.3s ease;"
                                    title="Tambah ke Perbandingan">
                                <i class="mdi mdi-compare"></i>
                            </button>
                        </form>
                    </div>
                @endif
                @else
                    <!-- Guest Mode: Enhanced Cart & Compare -->
                    <div class="d-flex gap-3">
                        <form action="{{ route('addToCart', $product->id) }}" method="POST" class="flex-grow-1">
                            @csrf
                            <input type="hidden" name="warna" id="warna-hidden">
                            <input type="hidden" name="quantity" id="quantity-hidden" value="1">
                            <button type="submit" class="btn btn-primary w-100 py-3" id="addToCartBtn"
                                    style="background: linear-gradient(135deg, #AD1457 0%, #E91E63 100%); border: none; border-radius: 10px; font-weight: 600; font-size: 16px; transition: all 0.3s ease;"
                                    title="Tambah ke Keranjang">
                                <i class="mdi mdi-cart-plus me-2"></i>Tambah ke Keranjang
                            </button>
                        </form>
                        <form action="{{ route('addToCompare', $product->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="warna" id="warna-compare-hidden">
                            <button type="submit" class="btn btn-outline-secondary px-4 py-3"
                                    style="border-radius: 10px; border: 2px solid #ddd; transition: all 0.3s ease;"
                                    title="Tambah ke Perbandingan">
                                <i class="mdi mdi-compare"></i>
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
            <br>
            <p>Deskripsi: {{ $product->deskripsi }}</p>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h3>Ulasan Produk</h3>
            <div class="rating-filter-wrapper mb-3" style="position:relative;">
                <label for="filterRating" class="form-label">Filter berdasarkan rating:</label>
                <div id="customRatingDropdown" class="custom-dropdown">
                    <div class="custom-dropdown-selected" tabindex="0">Semua Rating</div>
                    <ul class="custom-dropdown-list" style="display:none;">
                        <li data-value="all" class="active">Semua Rating</li>
                        <li data-value="5">5 Bintang</li>
                        <li data-value="4">4 Bintang</li>
                        <li data-value="3">3 Bintang</li>
                        <li data-value="2">2 Bintang</li>
                        <li data-value="1">1 Bintang</li>
                    </ul>
                </div>
            </div>
            <div id="noReviewMessage" class="alert alert-info" style="display:none;">
                Tidak ada penilaian untuk rating ini.
            </div>
            @if($product->reviews->count() > 0)
                @php
                    // Group reviews by order_id to prevent duplicates from same order
                    $groupedReviews = $product->reviews->groupBy('order_id');
                    // Sort groups by created_at of first review in descending order
                    $sortedReviewGroups = $groupedReviews->sortByDesc(function($reviews) {
                        return $reviews->first()->created_at;
                    });
                @endphp
                @foreach($sortedReviewGroups as $reviews)
                @php
                    $firstReview = $reviews->first();
                    // Combine all variations from all reviews in this group
                    $allVariations = $reviews->map(function($review) use ($product) {
                        if ($review->orderItem && $review->orderItem->order && $review->orderItem->order->orderItems) {
                            $orderItems = $review->orderItem->order->orderItems->where('product_id', $product->id);
                            return $orderItems->map(function($item) {
                                return $item->variation ? $item->variation->warna : null;
                            })->filter()->unique()->values()->toArray();
                        } elseif ($review->orderItem && $review->orderItem->variation) {
                            return [$review->orderItem->variation->warna];
                        }
                        return [];
                    })->flatten()->unique()->values()->toArray();
                @endphp
                <div class="card mb-3 review-card" data-rating="{{ $firstReview->rating }}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="mb-0">{{ $firstReview->user->name }}</h6>
                                <div class="rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="mdi mdi-star {{ $i <= $firstReview->rating ? 'text-warning' : 'text-secondary' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <small class="text-muted">{{ $firstReview->created_at->format('d M Y H:i') }}</small>
                        </div>
                        <p class="mt-3 mb-0">{{ $firstReview->review }}</p>
                        @if(!empty($firstReview->photos))
                        <div class="review-photos mt-3">
                            <div class="row">
                                @foreach($firstReview->photos as $photo)
                                <div class="col-md-2 col-4 mb-2">
                                    <img src="{{ asset('storage/reviews/' . $photo) }}" class="img-fluid rounded" alt="Review Photo">
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        @if(count($allVariations) > 0)
                        <div class="mt-2">
                            <small class="text-muted">
                                Variasi: {{ implode(', ', $allVariations) }}
                            </small>
                        </div>
                        @endif
                        @if($firstReview->reply)
                            <div class="alert alert-info mt-3 mb-0 p-2">
                                <b>Balasan Admin:</b><br>
                                {{ $firstReview->reply }}
                            </div>
                        @endif
                    </div>
                </div>
                @endforeach
            @else
                <div class="alert alert-info">
                    Belum ada ulasan untuk produk ini
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    // ===== GLOBAL FUNCTIONS (Available immediately) =====

    function openImageModal() {
        console.log('openImageModal called'); // Debug log
        const mainImage = document.getElementById('productImage');
        if (!mainImage) {
            console.log('Main image not found');
            return;
        }

        // Create modal overlay
        const modal = document.createElement('div');
        modal.className = 'image-zoom-modal';
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            cursor: zoom-out;
            animation: fadeIn 0.3s ease;
        `;

        // Create image container
        const imageContainer = document.createElement('div');
        imageContainer.style.cssText = `
            position: relative;
            max-width: 95%;
            max-height: 95%;
            display: flex;
            align-items: center;
            justify-content: center;
        `;

        // Create modal image
        const modalImage = document.createElement('img');
        modalImage.src = mainImage.src;
        modalImage.alt = mainImage.alt;
        modalImage.style.cssText = `
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
            transition: transform 0.3s ease;
            cursor: zoom-in;
        `;

        // Create close button
        const closeButton = document.createElement('button');
        closeButton.innerHTML = '×';
        closeButton.style.cssText = `
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255,255,255,0.9);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 30px;
            font-weight: bold;
            cursor: pointer;
            z-index: 10001;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
        `;

        // Create zoom controls
        const zoomControls = document.createElement('div');
        zoomControls.style.cssText = `
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            background: rgba(255,255,255,0.9);
            padding: 10px;
            border-radius: 25px;
            z-index: 10001;
        `;

        const zoomInBtn = document.createElement('button');
        zoomInBtn.innerHTML = '<i class="mdi mdi-plus"></i>';
        zoomInBtn.style.cssText = `
            background: #AD1457;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        `;

        const zoomOutBtn = document.createElement('button');
        zoomOutBtn.innerHTML = '<i class="mdi mdi-minus"></i>';
        zoomOutBtn.style.cssText = `
            background: #AD1457;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        `;

        const resetBtn = document.createElement('button');
        resetBtn.innerHTML = '<i class="mdi mdi-restore"></i>';
        resetBtn.style.cssText = `
            background: #666;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        `;

        // Zoom functionality
        let currentZoom = 1;
        const maxZoom = 3;
        const minZoom = 0.5;
        const zoomStep = 0.3;

        function updateZoom() {
            modalImage.style.transform = `scale(${currentZoom})`;
            modalImage.style.cursor = currentZoom >= maxZoom ? 'zoom-out' : 'zoom-in';
        }

        // Event listeners
        zoomInBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (currentZoom < maxZoom) {
                currentZoom += zoomStep;
                updateZoom();
            }
        });

        zoomOutBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (currentZoom > minZoom) {
                currentZoom -= zoomStep;
                updateZoom();
            }
        });

        resetBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            currentZoom = 1;
            updateZoom();
        });

        modalImage.addEventListener('click', (e) => {
            e.stopPropagation();
            if (currentZoom < maxZoom) {
                currentZoom += zoomStep;
                updateZoom();
            }
        });

        closeButton.addEventListener('click', closeModal);

        function closeModal() {
            modal.style.animation = 'fadeOut 0.3s ease';
            setTimeout(() => {
                if (document.body.contains(modal)) {
                    document.body.removeChild(modal);
                    document.body.style.overflow = '';
                }
            }, 300);
        }

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Keyboard support
        function escapeHandler(e) {
            if (e.key === 'Escape') {
                closeModal();
                document.removeEventListener('keydown', escapeHandler);
            }
        }
        document.addEventListener('keydown', escapeHandler);

        // Assemble modal
        zoomControls.appendChild(zoomOutBtn);
        zoomControls.appendChild(resetBtn);
        zoomControls.appendChild(zoomInBtn);

        imageContainer.appendChild(modalImage);
        modal.appendChild(imageContainer);
        modal.appendChild(closeButton);
        modal.appendChild(zoomControls);

        // Add to DOM
        document.body.appendChild(modal);

        // Prevent body scroll
        document.body.style.overflow = 'hidden';
    }

    function changeMainImage(thumbnail) {
        const mainImage = document.getElementById('productImage');
        const newImageSrc = thumbnail.getAttribute('data-main-image');
        const variationId = thumbnail.getAttribute('data-variation-id');

        // Update main image
        mainImage.src = newImageSrc;

        // Update active thumbnail
        document.querySelectorAll('.thumbnail-image').forEach(thumb => {
            thumb.classList.remove('active');
            thumb.style.border = '2px solid transparent';
        });

        thumbnail.classList.add('active');
        thumbnail.style.border = '2px solid #AD1457';

        // IMPORTANT: Update corresponding color swatch selection
        if (variationId) {
            // Find and select the corresponding color swatch
            const correspondingRadio = document.querySelector(`input[data-variation-id="${variationId}"]`);
            if (correspondingRadio) {
                // Uncheck all other radios
                document.querySelectorAll('input[name="warna_swatch"]').forEach(radio => {
                    radio.checked = false;
                });

                // Check the corresponding radio
                correspondingRadio.checked = true;

                // Trigger the swatch update to update price, stock, etc.
                updateSwatch();

                // Update visual feedback for swatch selection
                updateSwatchVisualFeedback();

                console.log(`Image gallery selection: Updated to variation ${variationId}`);
            }
        }
    }

    // ===== QUANTITY SELECTOR FUNCTIONS =====
    function changeQuantity(change) {
        const quantityInput = document.getElementById('quantityInput');
        const quantityHidden = document.getElementById('quantity-hidden');
        const currentValue = parseInt(quantityInput.value);
        const maxQuantity = parseInt(quantityInput.getAttribute('max'));
        const minQuantity = parseInt(quantityInput.getAttribute('min'));

        let newValue = currentValue + change;

        // Validate bounds
        if (newValue < minQuantity) newValue = minQuantity;
        if (newValue > maxQuantity) newValue = maxQuantity;

        // Update inputs
        quantityInput.value = newValue;
        quantityHidden.value = newValue;

        // Update button states
        updateQuantityButtons();
    }

    function validateQuantity() {
        const quantityInput = document.getElementById('quantityInput');
        const quantityHidden = document.getElementById('quantity-hidden');
        const maxQuantity = parseInt(quantityInput.getAttribute('max'));
        const minQuantity = parseInt(quantityInput.getAttribute('min'));

        let value = parseInt(quantityInput.value);

        if (isNaN(value) || value < minQuantity) value = minQuantity;
        if (value > maxQuantity) value = maxQuantity;

        quantityInput.value = value;
        quantityHidden.value = value;

        updateQuantityButtons();
    }

    function updateQuantityButtons() {
        const quantityInput = document.getElementById('quantityInput');
        const decreaseBtn = document.getElementById('decreaseQty');
        const increaseBtn = document.getElementById('increaseQty');
        const currentValue = parseInt(quantityInput.value);
        const maxQuantity = parseInt(quantityInput.getAttribute('max'));
        const minQuantity = parseInt(quantityInput.getAttribute('min'));

        // Update decrease button
        decreaseBtn.disabled = currentValue <= minQuantity;
        decreaseBtn.style.opacity = currentValue <= minQuantity ? '0.5' : '1';

        // Update increase button
        increaseBtn.disabled = currentValue >= maxQuantity;
        increaseBtn.style.opacity = currentValue >= maxQuantity ? '0.5' : '1';
    }

    // Make functions globally available
    window.openImageModal = openImageModal;
    window.changeMainImage = changeMainImage;
    window.changeQuantity = changeQuantity;
    window.validateQuantity = validateQuantity;
    window.updateQuantityButtons = updateQuantityButtons;

    // ===== DOM READY EVENT =====
    document.addEventListener('DOMContentLoaded', function() {
        const warnaRadios = document.querySelectorAll('input[name="warna_swatch"]');
        const addToCartBtn = document.getElementById('addToCartBtn');
        const priceDisplay = document.getElementById('priceDisplay');
        const warnaHidden = document.getElementById('warna-hidden');
        const warnaCompareHidden = document.getElementById('warna-compare-hidden');
        const swatchInfo = document.getElementById('swatch-info');
        const productImage = document.getElementById('productImage');
        // const filterRating = document.getElementById('filterRating');
        const reviewCards = document.querySelectorAll('.review-card');
        const dropdown = document.getElementById('customRatingDropdown');
        const selected = dropdown.querySelector('.custom-dropdown-selected');
        const list = dropdown.querySelector('.custom-dropdown-list');
        const items = list.querySelectorAll('li');

    // Toggle dropdown
    selected.addEventListener('click', function() {
        list.style.display = list.style.display === 'block' ? 'none' : 'block';
    });

    // Close dropdown on outside click
    document.addEventListener('click', function(e) {
        if (!dropdown.contains(e.target)) {
            list.style.display = 'none';
        }
    });

    // Keyboard accessibility
    selected.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            list.style.display = list.style.display === 'block' ? 'none' : 'block';
        }
    });

    // Select item
        items.forEach(item => {
            item.addEventListener('click', function() {
                items.forEach(i => i.classList.remove('active'));
                this.classList.add('active');
                selected.textContent = this.textContent;
                list.style.display = 'none';

                // Filter review cards
                const selectedValue = this.getAttribute('data-value');
                let visibleCount = 0;
                reviewCards.forEach(card => {
                    if (selectedValue === 'all' || card.getAttribute('data-rating') === selectedValue) {
                        card.style.display = '';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Tampilkan pesan jika tidak ada review yang tampil
                const noReviewMsg = document.getElementById('noReviewMessage');
                if (visibleCount === 0) {
                    noReviewMsg.style.display = '';
                } else {
                    noReviewMsg.style.display = 'none';
                }
            });
        });



        warnaRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                updateSwatch();
                updateSwatchVisualFeedback();
            });
        });
        updateSwatch(); // Initial
        updateSwatchVisualFeedback(); // Initial visual feedback
    });

    // Initialize quantity buttons on page load
    updateQuantityButtons();

    // Add hover effects to thumbnails
    document.querySelectorAll('.thumbnail-image').forEach(thumb => {
        thumb.addEventListener('mouseenter', function() {
            if (!this.classList.contains('active')) {
                this.style.border = '2px solid #E91E63';
            }
        });

        thumb.addEventListener('mouseleave', function() {
            if (!this.classList.contains('active')) {
                this.style.border = '2px solid transparent';
            }
        });
    });

    // Set initial active thumbnail
    const firstThumbnail = document.querySelector('.thumbnail-image');
    if (firstThumbnail) {
        firstThumbnail.classList.add('active');
        firstThumbnail.style.border = '2px solid #AD1457';
    }

    // ===== ENHANCED SWATCH UPDATE FUNCTION =====
    function updateSwatch() {
        let checked = document.querySelector('input[name="warna_swatch"]:checked');
        if (!checked) return;

        const warnaHidden = document.getElementById('warna-hidden');
        const warnaCompareHidden = document.getElementById('warna-compare-hidden');
        const productImage = document.getElementById('productImage');
        const swatchInfo = document.getElementById('swatch-info');
        const priceDisplay = document.getElementById('priceDisplay');
        const addToCartBtn = document.getElementById('addToCartBtn');
        const stockDisplay = document.getElementById('stockDisplay');
        const quantityInput = document.getElementById('quantityInput');
        const maxQuantitySpan = document.getElementById('maxQuantity');

        if (warnaHidden) warnaHidden.value = checked.value;
        if (warnaCompareHidden) warnaCompareHidden.value = checked.value;

        // Update main image
        if (checked.dataset.foto && productImage) {
            productImage.src = checked.dataset.foto;

            // Update thumbnail selector to match the selected color
            updateThumbnailSelector(checked.value);
        }

        // Get variation data
        let stock = parseInt(checked.getAttribute('data-stock'));
        let discount = parseInt(checked.getAttribute('data-discount'));
        let price = parseFloat(checked.getAttribute('data-price'));
        let originalPrice = parseFloat(checked.getAttribute('data-original-price'));

        // Update stock display
        if (stockDisplay) {
            if (stock > 0) {
                stockDisplay.innerHTML = `${stock} tersedia`;
                stockDisplay.style.backgroundColor = '#e8f5e8';
                stockDisplay.style.color = '#2e7d32';
            } else {
                stockDisplay.innerHTML = 'Stok habis';
                stockDisplay.style.backgroundColor = '#ffebee';
                stockDisplay.style.color = '#c62828';
            }
        }

        // Update quantity input max value
        if (quantityInput) {
            quantityInput.setAttribute('max', stock);
            if (parseInt(quantityInput.value) > stock) {
                quantityInput.value = Math.max(1, stock);
                document.getElementById('quantity-hidden').value = quantityInput.value;
            }
        }

        if (maxQuantitySpan) {
            maxQuantitySpan.textContent = stock;
        }

        // Update price display
        if (priceDisplay) {
            let priceHtml = '<div class="price-section">';
            if (discount > 0) {
                priceHtml += `<span class="original-price text-muted" style="text-decoration: line-through; font-size: 16px;">Rp ${originalPrice.toLocaleString('id-ID')}</span>`;
                priceHtml += `<span class="current-price h4 text-danger fw-bold ms-2">Rp ${price.toLocaleString('id-ID')}</span>`;
                priceHtml += `<span class="discount-badge badge bg-danger ms-2">${discount}% OFF</span>`;
            } else {
                priceHtml += `<span class="current-price h4 fw-bold" style="color: #AD1457;">Rp ${price.toLocaleString('id-ID')}</span>`;
            }
            priceHtml += '</div>';
            priceDisplay.innerHTML = priceHtml;
        }

        // Update button state
        if (addToCartBtn && !addToCartBtn.classList.contains('admin-mode')) {
            if (stock <= 0) {
                addToCartBtn.disabled = true;
                addToCartBtn.innerHTML = '<i class="mdi mdi-cart-off me-2"></i>Stok Habis';
                addToCartBtn.style.background = '#6c757d';
            } else {
                addToCartBtn.disabled = false;
                addToCartBtn.innerHTML = '<i class="mdi mdi-cart-plus me-2"></i>Tambah ke Keranjang';
                addToCartBtn.style.background = 'linear-gradient(135deg, #AD1457 0%, #E91E63 100%)';
            }
        }

        // Update quantity buttons
        updateQuantityButtons();
    }

    // ===== THUMBNAIL SELECTOR SYNC FUNCTION =====
    function updateThumbnailSelector(selectedVariationId) {
        // Remove active class from all thumbnails
        document.querySelectorAll('.thumbnail-image').forEach(thumb => {
            thumb.classList.remove('active');
            thumb.style.border = '2px solid transparent';
        });

        // Find and activate the thumbnail that matches the selected variation
        const matchingThumbnail = document.querySelector(`.thumbnail-image[data-variation-id="${selectedVariationId}"]`);
        if (matchingThumbnail) {
            matchingThumbnail.classList.add('active');
            matchingThumbnail.style.border = '2px solid #AD1457';
        }
    }

    // ===== SWATCH VISUAL FEEDBACK FUNCTION =====
    function updateSwatchVisualFeedback() {
        // Reset all swatch labels to default state
        document.querySelectorAll('.warna-swatch-label').forEach(label => {
            label.style.borderColor = '#ddd';
            label.style.backgroundColor = '#fff';
            label.style.transform = 'scale(1)';
            label.style.boxShadow = 'none';
        });

        // Find the checked radio and apply active styling to its label
        const checkedRadio = document.querySelector('input[name="warna_swatch"]:checked');
        if (checkedRadio) {
            const correspondingLabel = document.querySelector(`label[for="${checkedRadio.id}"]`);
            if (correspondingLabel) {
                correspondingLabel.style.borderColor = '#AD1457';
                correspondingLabel.style.backgroundColor = '#f8bbd9';
                correspondingLabel.style.transform = 'scale(1.05)';
                correspondingLabel.style.boxShadow = '0 4px 12px rgba(173, 20, 87, 0.3)';
            }
        }
    }

    // Quick Edit Modal Function
    function openQuickEditModal(productId) {
        $.ajax({
            url: `/quickEditModal/${productId}`,
            type: 'GET',
            success: function(response) {
                $('#quickEditModalContainer').html(response);
                $('#quickEditModal').modal('show');
            },
            error: function(xhr, status, error) {
                console.error('Error loading quick edit modal:', error);
                alert('Gagal memuat form edit. Silakan coba lagi.');
            }
        });
    }
</script>

<!-- Quick Edit Modal Container -->
<div id="quickEditModalContainer"></div>

<!-- Enhanced Styling for Image Gallery & Quantity Selector -->
<style>
/* ===== IMAGE GALLERY STYLING ===== */
.main-product-image {
    transition: all 0.3s ease;
    width: 100%;
    height: auto;
    max-width: 100%;
    object-fit: contain;
    object-position: center;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(173, 20, 87, 0.12);
}

.main-product-image:hover {
    transform: translateY(-3px) scale(1.01);
    box-shadow: 0 15px 35px rgba(173, 20, 87, 0.18);
}

/* ===== ZOOM-RESPONSIVE IMAGE CONTAINER ===== */
.product-image-container {
    position: relative;
    width: 100%;
    max-width: 480px;
    margin: 0 auto;
    overflow: hidden;
    border-radius: 16px;
    background: #f8f9fa;
    aspect-ratio: 1 / 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ===== MAIN IMAGE CONTAINER ===== */
.main-image-container {
    position: relative !important;
    display: inline-block;
    width: 100%;
    max-width: 480px;
    margin: 0 auto;
}

.zoom-icon:hover {
    background: rgba(173, 20, 87, 0.1) !important;
    transform: scale(1.1);
}

.thumbnail-image {
    transition: all 0.3s ease;
    opacity: 0.7;
}

.thumbnail-image:hover {
    opacity: 1;
    transform: scale(1.05);
}

.thumbnail-image.active {
    opacity: 1;
    box-shadow: 0 4px 12px rgba(173, 20, 87, 0.3);
}

/* ===== QUANTITY SELECTOR STYLING ===== */
.quantity-selector .btn {
    transition: all 0.3s ease;
}

.quantity-selector .btn:hover:not(:disabled) {
    background-color: #AD1457;
    border-color: #AD1457;
    color: white;
    transform: translateY(-1px);
}

.quantity-selector input[type="number"] {
    transition: all 0.3s ease;
}

.quantity-selector input[type="number"]:focus {
    border-color: #AD1457;
    box-shadow: 0 0 0 0.2rem rgba(173, 20, 87, 0.25);
}

/* ===== COLOR SWATCH STYLING ===== */
.warna-swatch-label {
    transition: all 0.3s ease !important;
    border: 2px solid #ddd !important;
    background-color: #fff !important;
}

.warna-swatch-label:hover {
    border-color: #E91E63 !important;
    background-color: #fce4ec !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(233, 30, 99, 0.2);
}

.btn-check:checked + .warna-swatch-label {
    border-color: #AD1457 !important;
    background-color: #f8bbd9 !important;
    box-shadow: 0 4px 15px rgba(173, 20, 87, 0.3);
}

/* ===== ACTION BUTTONS STYLING ===== */
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(173, 20, 87, 0.3);
}

.btn-outline-secondary:hover {
    border-color: #AD1457;
    background-color: #AD1457;
    color: white;
    transform: translateY(-2px);
}

/* ===== STOCK BADGE STYLING ===== */
.stock-info .badge {
    transition: all 0.3s ease;
}

/* ===== PRICE DISPLAY STYLING ===== */
.price-section {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.current-price {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.discount-badge {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* ===== PROPORTIONAL SIZE ADJUSTMENTS ===== */
/* Large screens - Optimal size for wide displays */
@media screen and (min-width: 1400px) {
    .product-image-container,
    .main-image-container {
        max-width: 450px;
    }
}

/* Medium-large screens - Standard desktop size */
@media screen and (min-width: 992px) and (max-width: 1399px) {
    .product-image-container,
    .main-image-container {
        max-width: 420px;
    }
}

/* Medium screens - Tablet landscape */
@media screen and (min-width: 768px) and (max-width: 991px) {
    .product-image-container,
    .main-image-container {
        max-width: 380px;
    }
}

/* ===== RESPONSIVE ADJUSTMENTS ===== */
@media (max-width: 768px) {
    .main-product-image {
        max-height: 300px;
    }

    .thumbnail-image {
        height: 60px;
    }

    .quantity-selector {
        max-width: 120px;
    }

    .action-buttons .d-flex {
        flex-direction: column;
        gap: 15px;
    }

    .price-section {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
}

/* ===== LOADING STATES ===== */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* ===== ENHANCED HOVER EFFECTS ===== */
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

/* ===== IMAGE ZOOM MODAL ANIMATIONS ===== */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes fadeOut {
    from {
        opacity: 1;
        transform: scale(1);
    }
    to {
        opacity: 0;
        transform: scale(0.9);
    }
}

.image-zoom-modal {
    animation: fadeIn 0.3s ease !important;
}

.image-zoom-modal.closing {
    animation: fadeOut 0.3s ease !important;
}

/* ===== ZOOM CONTROLS HOVER EFFECTS ===== */
.zoom-control-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(173, 20, 87, 0.4);
}

/* ===== SMOOTH TRANSITIONS ===== */
* {
    transition: all 0.3s ease;
}
</style>

@endsection
