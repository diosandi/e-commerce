@guest
    <p class="text-center text-danger">Keranjang belanja tidak tersedia.<br>Silakan login terlebih dahulu.</p>
@else
@if ($cart->isEmpty())
    <p class="text-center text-muted">Keranjang Belanja Anda Kosong.</p>
@else
    @php
        $hasOutOfStock = false;
        $hasInsufficientStock = false;
    @endphp
    
    <style>
        .delete-item {
            position: absolute;
            top: 0;
            right: 0;
            padding: 4px 8px;
            background: none;
            border: none;
            color: #dc3545;
            cursor: pointer;
            font-size: 18px;
            transition: color 0.2s;
            z-index: 10;
        }
        .delete-item:hover {
            color: #c82333;
        }
        .cart-item {
            position: relative;
            padding-right: 30px;
            margin-bottom: 15px;
            padding-top: 5px;
        }
        .delete-form {
            position: absolute;
            top: 0;
            right: 0;
            margin: 0;
        }
        .price-info {
            text-align: right;
        }
        .original-price {
            text-decoration: line-through;
            color: #6c757d;
            font-size: 0.875rem;
        }
        .discounted-price {
            color: #dc3545;
            font-weight: bold;
        }
        .discount-badge {
            font-size: 0.75rem;
            padding: 2px 6px;
            border-radius: 10px;
            background-color: #dc3545;
            color: white;
            margin-left: 4px;
        }
    </style>

    @foreach ($cart as $item)
        @php
            $availableStock = $item->variation->available_stock;
            $isOutOfStock = $availableStock <= 0;
            $isInsufficientStock = $item->qty > $availableStock;
            $hasOutOfStock = $hasOutOfStock || $isOutOfStock;
            $hasInsufficientStock = $hasInsufficientStock || $isInsufficientStock;
            
            // Hitung harga dengan diskon
            $hargaAsli = $item->product->harga;
            $diskon = $item->variation->discount ?? 0;
            $hargaDiskon = $diskon > 0 ? $hargaAsli - ($hargaAsli * $diskon / 100) : $hargaAsli;
            $subtotal = $hargaDiskon * $item->qty;
        @endphp
        <div class="d-flex align-items-center mb-3 cart-item">
            {{-- <form action="{{ route('cart.ajaxRemove', $item->id) }}" method="POST" class="delete-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-item" title="Hapus produk">
                    &times;
                </button>
            </form> --}}

            <!-- Menjadi ini -->
            <button type="button" class="delete-item btn-cart-remove" data-id="{{ $item->id }}" title="Hapus produk">
                &times;
            </button>

            {{-- Gambar Produk --}}
            <a href="{{ route('products.show', $item->product->id) }}">
                <img src="{{ asset('storage/product/'.$item->variation->foto) }}" alt="{{ $item->product->nama_produk }}" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
            </a>
            <div class="ms-3 flex-grow-1">
                <div class="fw-bold">{{ $item->product->nama_produk }}</div>
                <div class="small text-muted">
                    Warna: {{ $item->variation->warna }}
                    <br>
                    @if ($isOutOfStock)
                        <span class="text-danger">Stok Habis</span>
                    @elseif ($isInsufficientStock)
                        <span class="text-danger">Stok Tidak Mencukupi (Tersedia: {{ $availableStock }})</span>
                    @else
                        <span class="stock-info">Stok Tersedia: {{ $availableStock }}</span>
                    @endif
                </div>
                <div class="d-flex align-items-center mt-1">
                    <button class="btn btn-sm btn-outline-secondary btn-cart-minus" 
                            data-id="{{ $item->id }}" 
                            {{ $item->qty <= 1 || $isOutOfStock ? 'disabled' : '' }}>-</button>
                    <input type="number"
                           value="{{ $item->qty }}"
                           min="1"
                           max="{{ $availableStock }}"
                           class="form-control form-control-sm text-center mx-1"
                           style="width: 40px;"
                           readonly>
                    <button class="btn btn-sm btn-outline-secondary btn-cart-plus"
                            data-id="{{ $item->id }}"
                            {{ $item->qty >= $availableStock || $isOutOfStock ? 'disabled' : '' }}>+</button>
                </div>
            </div>
            <div class="ms-2 price-info">
                @if($diskon > 0)
                    <div class="original-price">Rp {{ number_format($hargaAsli * $item->qty, 0, ',', '.') }}</div>
                    <div class="discounted-price">
                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                        <span class="discount-badge">-{{ $diskon }}%</span>
                    </div>
                @else
                    <div>Rp {{ number_format($subtotal, 0, ',', '.') }}</div>
                @endif
            </div>
        </div>
    @endforeach
    <div class="border-top pt-3 mt-3">
        <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold">Total:</span>
            <span class="fw-bold">Rp {{ number_format($cart->sum(function($item) {
                $hargaAsli = $item->product->harga;
                $diskon = $item->variation->discount ?? 0;
                $hargaDiskon = $diskon > 0 ? $hargaAsli - ($hargaAsli * $diskon / 100) : $hargaAsli;
                return $hargaDiskon * $item->qty;
            }), 0, ',', '.') }}</span>
        </div>
        @if(in_array(auth()->user()->level, ['Admin', 'SuperAdmin']))
            <button class="btn btn-secondary w-100 mt-3" disabled>
                <i class="mdi mdi-lock"></i> Admin Mode: Checkout Dinonaktifkan
            </button>
        @else
            <a href="{{ route('checkout') }}"
               class="btn btn-primary w-100 mt-3 {{ $hasOutOfStock || $hasInsufficientStock ? 'disabled' : '' }}">
                @if ($hasOutOfStock)
                    Beberapa Produk Stok Habis
                @elseif ($hasInsufficientStock)
                    Stok Beberapa Produk Tidak Mencukupi
                @else
                    Checkout
                @endif
            </a>
        @endif
    </div>
@endif
@endguest

<script>
// document.querySelectorAll('.btn-cart-plus, .btn-cart-minus').forEach(button => {
//     button.addEventListener('click', function() {
//         const cartId = this.getAttribute('data-id');
//         const isPlus = this.classList.contains('btn-cart-plus');
//         const input = this.parentElement.querySelector('input');
//         const currentQty = parseInt(input.value);
//         const maxStock = parseInt(input.getAttribute('max'));
        
//         let newQty = isPlus ? currentQty + 1 : currentQty - 1;
        
//         if (newQty < 1 || newQty > maxStock) {
//             return;
//         }

//         fetch(`/cart/update/${cartId}`, {
//             method: 'POST',
//             headers: {
//                 'Content-Type': 'application/json',
//                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
//             },
//             body: JSON.stringify({ qty: newQty })
//         })
//         .then(response => response.json())
//         .then(data => {
//             if (data.success) {
//                 location.reload();
//             } else {
//                 alert(data.message);
//             }
//         });
//     });
// });

</script>