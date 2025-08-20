@extends('pelanggan.layout.index')

@section('content')
<div class="container mt-5 mb-5">
    <h1>Perbandingan Produk</h1>
    @if (empty($compare))
    <p>Tidak ada product yang di compare.</p>
    @else
    <div class="row">
        @foreach($compare as $product)
        <div class="col-lg-6 col-md-6 col-sm-6 col-6 mb-4">
            <div class="card h-100 position-relative">
                <form action="{{ route('removeFromCompare', $product->id) }}" method="POST" class="position-absolute top-0 end-0 m-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-close btn-lg p-1" style="border-radius: 50%;">
                    </button>
                </form>
                @if($product->variations->isNotEmpty())
                <a href="{{ route('product.detail', $product->id) }}" class="text-decoration-none">
                    <img src="{{ asset('storage/product/'.$product->variations->first()->foto) }}" class="card-img-top img-fluid" alt="{{ $product->nama_produk }}" style="height: auto; max-height: 400px; object-fit: cover; cursor: pointer;">
                </a>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $product->nama_produk }}</h5>
                    <p class="card-text">Kategori: {{ $product->kategori }}</p>
                    <p class="card-text">Model: {{ $product->model }}</p>

                    <!-- Informasi Stok per Variasi -->
                    @php
                        $firstVariation = $product->variations->first();
                    @endphp
                    <p class="card-text">
                        <strong>Stok tersisa:</strong>
                        <span class="stock-info">
                            @if($firstVariation && $firstVariation->stock > 0)
                                <span class="text-success">{{ $firstVariation->stock }} item</span>
                            @else
                                <span class="text-danger">Habis</span>
                            @endif
                        </span>
                    </p>
                    
                    <form action="{{ route('addToCart', $product->id) }}" method="POST" class="d-inline-block add-to-cart-form" data-product-id="{{ $product->id }}">
                        @csrf
                        <input type="hidden" name="variation_id" id="variation_id_{{ $product->id }}" value="{{ $product->variations->first()->id ?? '' }}">
                        <div class="mb-3">
                            <label for="warna_{{ $product->id }}" class="form-label">Pilih Warna</label>
                            <select class="form-select warna-select" id="warna_{{ $product->id }}" name="warna" required>
                                @foreach($product->variations as $variation)
                                    <option value="{{ $variation->warna }}"
                                            data-foto="{{ asset('storage/product/'.$variation->foto) }}"
                                            data-harga="{{ $product->harga }}"
                                            data-diskon="{{ $variation->discount }}"
                                            data-harga-diskon="{{ $variation->getDiscountedPrice() }}"
                                            data-stok="{{ $variation->stock }}"
                                            data-warna="{{ $variation->warna }}"
                                            data-variation-id="{{ $variation->id }}">
                                        {{ $variation->warna }} @if($variation->discount > 0)(Diskon {{ $variation->discount }}%)@endif (Stok: {{ $variation->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="price-display mb-3">
                            @if($product->variations->isNotEmpty() && $product->variations->first()->discount > 0)
                                <p>
                                    <span class="original-price text-decoration-line-through text-muted">Rp {{ number_format($product->harga, 0, ',', '.') }}</span><br>
                                    <span class="discounted-price text-danger">Rp {{ number_format($product->variations->first()->getDiscountedPrice(), 0, ',', '.') }}</span>
                                    <span class="discount-badge bg-danger text-white px-2 py-1 rounded-pill ms-2">-{{ $product->variations->first()->discount }}%</span>
                                </p>
                            @else
                                <p class="mb-0">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary">Tambah ke Keranjang</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update foto, harga, dan stok saat ganti warna
    document.querySelectorAll('.warna-select').forEach(function(select) {
        select.addEventListener('change', function() {
            var selectedOption = this.options[this.selectedIndex];
            var fotoUrl = selectedOption.getAttribute('data-foto');
            var harga = parseInt(selectedOption.getAttribute('data-harga'));
            var diskon = parseInt(selectedOption.getAttribute('data-diskon'));
            var hargaDiskon = parseInt(selectedOption.getAttribute('data-harga-diskon'));
            var stok = parseInt(selectedOption.getAttribute('data-stok'));
            var variationId = selectedOption.getAttribute('data-variation-id');

            var card = this.closest('.card');
            var form = this.closest('form');

            // Update hidden variation_id input
            var variationIdInput = form.querySelector('input[name="variation_id"]');
            if (variationIdInput) {
                variationIdInput.value = variationId;
            }

            // Update foto
            var imgElement = card.querySelector('.card-img-top');
            if (imgElement) {
                imgElement.src = fotoUrl;
            }

            // Update tampilan harga
            var priceDisplay = this.closest('form').querySelector('.price-display');
            if (diskon > 0) {
                priceDisplay.innerHTML = `
                    <p>
                        <span class="original-price text-decoration-line-through text-muted">Rp ${harga.toLocaleString('id-ID')}</span><br>
                        <span class="discounted-price text-danger">Rp ${hargaDiskon.toLocaleString('id-ID')}</span>
                        <span class="discount-badge bg-danger text-white px-2 py-1 rounded-pill ms-2">-${diskon}%</span>
                    </p>
                `;
            } else {
                priceDisplay.innerHTML = `<p class="mb-0">Rp ${harga.toLocaleString('id-ID')}</p>`;
            }

            // Update informasi stok
            var stockInfo = card.querySelector('.stock-info');
            if (stockInfo) {
                if (stok > 0) {
                    stockInfo.innerHTML = `<span class="text-success">${stok} item</span>`;
                } else {
                    stockInfo.innerHTML = `<span class="text-danger">Habis</span>`;
                }
            }

            // Update button state berdasarkan stok
            var submitBtn = this.closest('form').querySelector('button[type="submit"]');
            if (submitBtn) {
                if (stok > 0) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Tambah ke Keranjang';
                    submitBtn.className = 'btn btn-primary';
                } else {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Stok Habis';
                    submitBtn.className = 'btn btn-secondary';
                }
            }
        });
    });

    // AJAX Add to Cart
    document.querySelectorAll('.add-to-cart-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            var submitBtn = this.querySelector('button[type="submit"]');
            var originalText = submitBtn.textContent;
            var productId = this.getAttribute('data-product-id');
            var warnaSelect = this.querySelector('.warna-select');
            var selectedOption = warnaSelect.options[warnaSelect.selectedIndex];
            var stok = parseInt(selectedOption.getAttribute('data-stok'));
            var warna = selectedOption.getAttribute('data-warna');
            var variationId = selectedOption.getAttribute('data-variation-id');

            // Validasi stok
            if (stok <= 0) {
                Swal.fire({
                    title: 'Stok Habis!',
                    text: 'Maaf, produk ini sedang habis stok.',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="spinner-border spinner-border-sm me-2"></i>Menambahkan...';

            // Prepare form data
            var formData = new FormData(this);

            // Pastikan variation_id ada dalam form data
            if (variationId) {
                formData.set('variation_id', variationId);
            }

            // AJAX request
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success alert
                    Swal.fire({
                        title: 'Berhasil!',
                        text: `Produk berhasil ditambahkan ke keranjang`,
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    // Update cart drawer jika ada
                    if (typeof updateCartDrawer === 'function') {
                        updateCartDrawer();
                    }

                    // Update cart count jika ada
                    if (typeof updateCartCount === 'function') {
                        updateCartCount();
                    }
                } else {
                    Swal.fire({
                        title: 'Gagal!',
                        text: data.message || 'Terjadi kesalahan saat menambahkan produk',
                        icon: 'error',
                        confirmButtonColor: '#dc3545'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan sistem',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
            })
            .finally(() => {
                // Reset button
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    });

    // Trigger change event untuk set initial values
    document.querySelectorAll('.warna-select').forEach(function(select) {
        if (select.options.length > 0) {
            select.dispatchEvent(new Event('change'));
        }
    });
});
</script>
@endsection
@endsection