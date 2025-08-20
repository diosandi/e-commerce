@extends('pelanggan.layout.index')

@section('content')
<style>
    .card, .form-control, .btn, .list-group-item {
    border-radius: 18px !important;
    }

    /* Button link color for #btn-tambah-alamat */
    #btn-tambah-alamat {
        color: #AD1457 !important;
    }

    .discount-badge {
        font-size: 0.75rem;
        padding: 2px 6px;
        border-radius: 10px;
        background-color: #dc3545;
        color: white;
        margin-left: 4px;
        display: inline-block;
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
    .shipping-method-selector {
        margin-bottom: 2rem;
        padding: 1rem;
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
    }
    .shipping-method-selector .form-check {
        margin-bottom: 0.5rem;
    }
    /* Enhanced button styling to match brand gradient theme */
    .btn-primary, .bg-primary {
        background: linear-gradient(135deg, #E91E63 0%, #AD1457 100%) !important;
        border: none !important;
        color: #fff !important;
        font-weight: 700 !important;
        box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3) !important;
        transition: all 0.3s ease !important;
    }
    .btn-primary:focus, .btn-primary:hover {
        background: linear-gradient(135deg, #C2185B 0%, #880E4F 100%) !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(233, 30, 99, 0.4) !important;
        color: #fff !important;
    }
    .btn-primary:active {
        background: linear-gradient(135deg, #AD1457 0%, #880E4F 100%) !important;
        transform: translateY(0) !important;
        box-shadow: 0 2px 10px rgba(233, 30, 99, 0.3) !important;
    }

    /* Override Bootstrap border-primary to soft pink */
    .border-primary {
        border-color: #f8bbd9 !important;
    }

    /* Override active bg-primary and text-white for shipping service selection */
    .list-group-item.active.bg-primary {
        background: linear-gradient(135deg, #f8bbd9 0%, #f48fb1 100%) !important;
        border-color: #f8bbd9 !important;
        color: #fff !important;
    }
    .list-group-item.active.bg-primary.text-white {
        color: #fff !important;
    }

        /* Enhanced address styling to match soft gradient theme */
        #saved-address {
            border: 2px solid #f8bbd9;
            border-radius: 16px;
            background: linear-gradient(135deg, #fff 0%, #fce4ec 100%);
            color: #e91e63;
            font-weight: 600;
            padding: 12px 18px;
            font-size: 1.08rem;
            transition: all 0.3s ease;
            box-shadow: 0 3px 8px rgba(248, 187, 217, 0.2);
            outline: none;
        }
        #saved-address:focus {
            border-color: #f48fb1;
            box-shadow: 0 4px 12px rgba(248, 187, 217, 0.4);
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd9 100%);
        }

    #saved-address:focus {
        border-color: #d63384;
        background: #fff0f6;
    }

    #saved-address option {
        color: #000000;
        background: #fff;
        font-weight: 400;
        border-radius: 0;
    }
.select2-container--default .select2-selection--single {
    border: 2px solid #ff69b4;
    border-radius: 16px;
    background: #ffe4f3;
    color: #d63384;
    font-weight: 500;
    padding: 10px 16px;
    font-size: 1.08rem;
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: #ffe4f3 !important;
    color: #d63384 !important;
}
.select2-container--default .select2-results__option[aria-selected=true] {
    background-color: #ffb6d5 !important;
    color: #d63384 !important;
}
</style>

<div class="container mt-5 mb-5">
    <a href="{{ url('/') }}" class="btn-back mb-3" style="display:inline-block;">
    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="#AD1457" class="bi bi-arrow-left" viewBox="0 0 16 16">
        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 1-.5.5H2.707l3.147 3.146a.5.5 0 0 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 7.5H14.5A.5.5 0 0 1 15 8z"/>
    </svg>
    </a>
    <h3 class="mb-4">Checkout</h3>
    <div class="row g-4">
        {{-- Pilih Alamat Tersimpan --}}
        @if($addresses->count())
            <div class="mb-4">
                <label class="form-label fw-bold">Pilih Alamat Tersimpan</label>
                <select id="saved-address" name="saved_address" class="form-control">
                    <option value="">-- Pilih alamat --</option>
                    @foreach($addresses as $address)
                        <option value="{{ $address->id }}"
                            data-nama="{{ $address->nama_penerima }}"
                            data-hp="{{ $address->no_hp }}"
                            data-alamat="{{ $address->alamat }}"
                            data-city="{{ $address->city_name }}"
                            data-cityid="{{ $address->city_id }}"
                            data-province="{{ $address->province }}"
                            data-subdistrict="{{ $address->subdistrict }}"
                            data-postal="{{ $address->postal_code }}"
                        >
                            {{ $address->nama_penerima }} - {{ $address->alamat }}, {{ $address->city_name }}
                        </option>
                    @endforeach
                </select>
                <button type="button" class="btn btn-link p-0" id="btn-tambah-alamat">+ Tambah Alamat Baru</button>
            </div>
        @endif
        <!-- Form Pengiriman -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                    <h5 class="mb-0" style="color: #AD1457; font-weight: 700;">
                        <i class="mdi mdi-truck-delivery me-2"></i>Informasi Pengiriman
                    </h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                        @csrf
                        
                        <!-- Metode Pengiriman -->
                        <div class="shipping-method-selector">
                            <label class="form-label fw-bold mb-3">Pilih Metode Pengiriman</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="shipping_method" id="shipping_courier" value="courier" checked>
                                <label class="form-check-label" for="shipping_courier">
                                    Kirim ke Alamat (via Kurir)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="shipping_method" id="shipping_pickup" value="pickup">
                                <label class="form-check-label" for="shipping_pickup">
                                    Ambil di Toko
                                </label>
                            </div>
                        </div>

                        <!-- Informasi Penerima (untuk semua metode) -->
                        <div class="mb-4">
                            <h6 class="mb-3">Informasi Penerima</h6>
                            <!-- Nama Penerima -->
                            <div class="mb-3">
                                <label for="nama_customer" class="form-label">Nama Penerima</label>
                                <input type="text" class="form-control" id="nama_customer" name="nama_customer" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <!-- Nomor Telepon -->
                            <div class="mb-3">
                                <label for="no_hp" class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="Masukkan nomor telepon" required>
                            </div>
                        </div>

                        <!-- Informasi Pengiriman (untuk opsi kurir) -->
                        <div id="courier-shipping-info">
                            <h6 class="mb-3">Informasi Pengiriman</h6>
                            <!-- Alamat Pengiriman -->
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Nama Jalan, Gedung, Nomor Rumah</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap seperti nama jalan, gedung, nomor rumah" required></textarea>
                            </div>

                            <!-- Kota Tujuan -->
                            <div class="mb-3">
                                <label for="destination" class="form-label">Provinsi, Kota, Kecamatan, dan Kode Pos</label>
                                <input type="text" class="form-control" id="destination" name="city_name" placeholder="Ketik nama provinsi, kota, kecamatan, dan kode pos" autocomplete="off" required>
                                <input type="hidden" id="destination_id" name="city_id" value="">
                                <input type="hidden" id="destination_province" name="province" value="">
                                <input type="hidden" id="destination_subdistrict" name="subdistrict" value="">
                                <input type="hidden" id="destination_postal_code" name="postal_code" value="">
                                <div id="destination-list" class="list-group position-absolute" style="z-index: 1000; max-height: 200px; overflow-y: auto;"></div>
                            </div>

                            <!-- Loading couriers -->
                            <div id="courier-loading" class="mb-3" style="display: none;">
                                <div class="d-flex align-items-center">
                                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <span>Mencari kurir yang tersedia...</span>
                                </div>
                            </div>

                            <!-- Kurir yang tersedia -->
                            <div class="mb-3" id="courier-container" style="display: none;">
                                <label class="form-label">Pilih Kurir yang Tersedia</label>
                                <div id="available-couriers" class="border rounded p-3">
                                    <!-- Akan diisi dengan kurir yang tersedia -->
                                </div>
                            </div>

                            <!-- Layanan Pengiriman -->
                            <div class="mb-3" id="shipping-services-container" style="display: none;">
                                <label class="form-label">Layanan Pengiriman</label>
                                <div id="shipping-services-list" class="border rounded p-3">
                                    <!-- Akan diisi oleh JavaScript -->
                                </div>
                            </div>

                            <input type="hidden" id="shipping_cost" name="shipping_cost" value="0">
                            <input type="hidden" id="shipping_service" name="shipping_service" value="">
                            <input type="hidden" id="courier" name="courier" value="">
                        </div>

                        <!-- Informasi Pickup (untuk opsi ambil di toko) -->
                        <div id="pickup-info" style="display: none;">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Pesanan dapat diambil di toko setelah pembayaran dikonfirmasi. Kami akan menghubungi Anda melalui nomor telepon yang telah diberikan.
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-3">Lanjut ke Pembayaran</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Ringkasan Belanja -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                    <h5 class="mb-0" style="color: #AD1457; font-weight: 700;">
                        <i class="mdi mdi-cart me-2"></i>Keranjang Belanja
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-group mb-3">
                        @foreach ($cart as $item)
                            @php
                                $harga = $item->product->harga;
                                $diskon = $item->variation->discount ?? 0;
                                $hargaSetelahDiskon = $diskon > 0 ? $harga - ($harga * $diskon / 100) : $harga;
                                $subtotal = $hargaSetelahDiskon * $item->qty;
                            @endphp
                            <li class="list-group-item d-flex">
                                <img src="{{ asset('storage/product/' . $item->variation->foto) }}" class="me-3 rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <strong>{{ $item->product->nama_produk }}</strong>
                                    <p class="mb-1">Jumlah: {{ $item->qty }} | Berat: {{ $item->product->berat * $item->qty }}g</p>
                                    @if ($diskon > 0)
                                        <div class="price-info">
                                            <span class="original-price">Rp {{ number_format($harga, 0, ',', '.') }}</span>
                                            <span class="discount-badge">-{{ $diskon }}%</span>
                                            <div class="discounted-price">Rp {{ number_format($hargaSetelahDiskon, 0, ',', '.') }}</div>
                                        </div>
                                    @else
                                        <p class="mb-0">Rp {{ number_format($hargaSetelahDiskon, 0, ',', '.') }}</p>
                                    @endif
                                </div>
                                <div class="text-end fw-bold">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mb-3">
                        <label class="form-label">Total Belanja</label>
                        <input type="text" class="form-control" id="subtotal" value="Rp {{ number_format($cart->sum(function($item) {
                            $harga = $item->product->harga;
                            $diskon = $item->variation ? $item->variation->discount : 0;
                            $hargaSetelahDiskon = $diskon > 0 ? $harga - ($harga * $diskon / 100) : $harga;
                            return $hargaSetelahDiskon * $item->qty;
                        }), 0, ',', '.') }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Biaya Pengiriman</label>
                        <input type="text" class="form-control" id="shipping_cost_display" value="Rp 0" readonly>
                    </div>
                    <div>
                        <label class="form-label">Total Pembayaran</label>
                        <input type="text" class="form-control bg-primary text-white fw-bold" id="total_payment" value="Rp {{ number_format($cart->sum(function($item) {
                            $harga = $item->product->harga;
                            $diskon = $item->variation ? $item->variation->discount : 0;
                            $hargaSetelahDiskon = $diskon > 0 ? $harga - ($harga * $diskon / 100) : $harga;
                            return $hargaSetelahDiskon * $item->qty;
                        }), 0, ',', '.') }}" readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script untuk Pencarian Kota dan Hitung Ongkir -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Shipping Method Handling
    const shippingMethodInputs = document.querySelectorAll('input[name="shipping_method"]');
    const courierShippingInfo = document.getElementById('courier-shipping-info');
    const pickupInfo = document.getElementById('pickup-info');
    const shippingCostInput = document.getElementById('shipping_cost');
    const courierCodeInput = document.getElementById('courier');
    const shippingServiceInput = document.getElementById('shipping_service');
    
    // Required field elements
    const alamatInput = document.getElementById('alamat');
    const destinationInput = document.getElementById('destination');
    
    function handleShippingMethodChange(e) {
        if (e.target.value === 'pickup') {
            courierShippingInfo.style.display = 'none';
            pickupInfo.style.display = 'block';
            // Remove required attributes from shipping fields
            alamatInput.removeAttribute('required');
            destinationInput.removeAttribute('required');
            // Reset shipping related inputs
            if (shippingCostInput) shippingCostInput.value = '0';
            if (courierCodeInput) courierCodeInput.value = '';
            if (shippingServiceInput) shippingServiceInput.value = 'Pickup';
            // Update total payment
            updateTotalPayment();
        } else {
            courierShippingInfo.style.display = 'block';
            pickupInfo.style.display = 'none';
            // Add required attributes back to shipping fields
            alamatInput.setAttribute('required', '');
            destinationInput.setAttribute('required', '');
        }
    }
    
    // Initialize shipping method display
    const initialShippingMethod = document.querySelector('input[name="shipping_method"]:checked');
    if (initialShippingMethod) {
        handleShippingMethodChange({ target: initialShippingMethod });
    }
    
    shippingMethodInputs.forEach(input => {
        input.addEventListener('change', handleShippingMethodChange);
    });

    // Existing destination input handling
    const destinationList = document.getElementById('destination-list');
    const courierLoading = document.getElementById('courier-loading');
    const courierContainer = document.getElementById('courier-container');
    const shippingServicesContainer = document.getElementById('shipping-services-container');
    const shippingServicesList = document.getElementById('shipping-services-list');
    const shippingCostDisplay = document.getElementById('shipping_cost_display');
    const subtotalInput = document.getElementById('subtotal');
    const totalPaymentInput = document.getElementById('total_payment');
    
    // Mendapatkan nilai subtotal dari input
    function getSubtotal() {
        const subtotalText = subtotalInput.value.replace('Rp ', '').replace(/\./g, '').replace(',', '.');
        return parseFloat(subtotalText) || 0;
    }
    
    // Memperbarui total pembayaran
    function updateTotalPayment() {
        const subtotal = getSubtotal();
        const shippingCost = parseInt(shippingCostInput.value) || 0;
        const total = subtotal + shippingCost;
        
        // Format total dengan pemisah ribuan
        totalPaymentInput.value = 'Rp ' + total.toLocaleString('id-ID');
        shippingCostDisplay.value = 'Rp ' + shippingCost.toLocaleString('id-ID');
    }
    
    // Fungsi pencarian kota
    destinationInput.addEventListener('input', function() {
        const search = this.value.trim();
        const destinationIdInput = document.getElementById('destination_id');
        
        if (search.length < 3) {
            destinationList.innerHTML = '';
            destinationList.style.display = 'none';
            return;
        }

        // Tampilkan loading indikator
        destinationList.style.display = 'block';
        destinationList.innerHTML = `
            <div class="list-group-item text-center">
                <div class="spinner-border spinner-border-sm text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <span class="ms-2">Mencari kota...</span>
            </div>
        `;
        
        fetch(window.location.origin + '/api/cekKota?search=' + search)
            .then(response => response.json())
            .then(data => {
                destinationList.innerHTML = '';
                destinationList.style.display = 'block';

                if (Array.isArray(data) && data.length > 0) {
                    data.forEach(city => {
                        const item = document.createElement('button');
                        item.type = 'button';
                        item.className = 'list-group-item list-group-item-action';
                        item.textContent = city.label;
                        item.style.cursor = 'pointer';

                        item.addEventListener('click', function() {
                            destinationInput.value = city.label;
                            destinationIdInput.value = city.id;

                            // Parsing label: "KEBON JERUK, JAKARTA BARAT, DKI JAKARTA, 11530"
                            const parts = city.label.split(',').map(part => part.trim());
                            
                            // Update hidden inputs
                            document.getElementById('destination_subdistrict').value = parts[0] || '';
                            document.getElementById('destination_province').value = parts[2] || '';
                            document.getElementById('destination_postal_code').value = parts[3] || '';

                            // Hide the destination list
                            destinationList.style.display = 'none';
                            
                            // Reset dan cari kurir yang tersedia
                            resetShippingSelections();
                            courierLoading.style.display = 'block';
                            courierContainer.style.display = 'none';
                            checkCouriers(city.id);
                        });

                        destinationList.appendChild(item);
                    });
                } else {
                    const noResult = document.createElement('div');
                    noResult.className = 'list-group-item text-danger';
                    noResult.textContent = 'Kota tidak ditemukan';
                    destinationList.appendChild(noResult);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                destinationList.style.display = 'block';
                const errorItem = document.createElement('div');
                errorItem.className = 'list-group-item text-danger';
                errorItem.textContent = 'Gagal memuat data kota';
                destinationList.appendChild(errorItem);
            });
    });

    // Tambahkan event listener untuk menutup daftar kota saat mengklik di luar
    document.addEventListener('click', function(e) {
        if (!destinationInput.contains(e.target) && !destinationList.contains(e.target)) {
            destinationList.style.display = 'none';
        }
    });

    // Tambahkan event listener untuk menampilkan kembali daftar kota saat input diklik
    destinationInput.addEventListener('click', function() {
        if (this.value.length >= 3) {
            destinationList.style.display = 'block';
        }
    });
    
    // Reset semua pilihan pengiriman
    function resetShippingSelections() {
        courierCodeInput.value = '';
        shippingCostInput.value = '0';
        shippingServiceInput.value = '';
        shippingCostDisplay.value = 'Rp 0';
        shippingServicesContainer.style.display = 'none';
        courierContainer.style.display = 'none';
        updateTotalPayment();
    }
    
    // Menghitung total berat dari semua produk di keranjang
    function getTotalWeight() {
        return {{ $cart->sum(function($item) {
            return $item->qty * $item->product->berat;
        }) }};
    }
    
    // Langsung cek kurir dari ShippingController
    function checkCouriers(destinationId) {
        const totalWeight = getTotalWeight();
        
        // Tampilkan loading
        courierLoading.style.display = 'block';
        courierContainer.style.display = 'none';
        shippingServicesContainer.style.display = 'none';
        
        console.log(`Checking couriers for destination ID: ${destinationId}, weight: ${totalWeight}g`);
        
        // Ambil daftar kurir tersedia dari API
        fetch(window.location.origin + '/api/daftarKurir')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(couriers => {
                // Sembunyikan loading
                courierLoading.style.display = 'none';
                courierContainer.style.display = 'block';
                
                // Debug data
                console.log('Available Couriers:', couriers);
                
                // Tampilkan kurir yang tersedia
                displayCourierOptions(couriers, destinationId);
            })
            .catch(error => {
                // Sembunyikan loading
                courierLoading.style.display = 'none';
                console.error('Error fetching couriers:', error);
                
                // Tampilkan pesan error
                courierContainer.style.display = 'block';
                availableCouriers.innerHTML = `
                    <div class="alert alert-danger">
                        Terjadi kesalahan saat memuat daftar kurir. 
                        <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="checkCouriers('${destinationId}')">
                            Coba Lagi
                        </button>
                    </div>`;
            });
    }
    
    // Menampilkan pilihan kurir
    function displayCourierOptions(couriers, destinationId) {
        const availableCouriers = document.getElementById('available-couriers');
        availableCouriers.innerHTML = '';
        
        if (!couriers || couriers.length === 0) {
            availableCouriers.innerHTML = '<div class="alert alert-warning">Tidak ada kurir yang tersedia.</div>';
            return;
        }
        
        // Urutkan kurir: JNE, TIKI, POS di awal, lainnya berdasarkan abjad
        const popularCouriers = ['jne', 'tiki', 'pos', 'jnt', 'sicepat', 'anteraja','lion','wahana'];
        couriers.sort((a, b) => {
            const aIndex = popularCouriers.indexOf(a.code.toLowerCase());
            const bIndex = popularCouriers.indexOf(b.code.toLowerCase());
            
            if (aIndex !== -1 && bIndex !== -1) {
                return aIndex - bIndex;
            } else if (aIndex !== -1) {
                return -1;
            } else if (bIndex !== -1) {
                return 1;
            } else {
                return a.name.localeCompare(b.name);
            }
        });
        
        // Buat container untuk grid layout
        const courierGrid = document.createElement('div');
        courierGrid.className = 'row g-2';
        
        // Tampilkan kurir yang tersedia
        couriers.forEach((courier, index) => {
            const courierCol = document.createElement('div');
            courierCol.className = 'col-md-4 col-6';
            
            const courierCard = document.createElement('div');
            courierCard.className = `card h-100 ${popularCouriers.includes(courier.code.toLowerCase()) ? 'border-primary' : ''}`;
            
            const cardBody = document.createElement('div');
            cardBody.className = 'card-body p-2';
            
            const formCheck = document.createElement('div');
            formCheck.className = 'form-check';
            
            const input = document.createElement('input');
            input.className = 'form-check-input courier-option';
            input.type = 'radio';
            input.name = 'courier_option';
            input.id = `courier_${courier.code}`;
            input.value = courier.code;
            if (index === 0) input.checked = true;
            
            const label = document.createElement('label');
            label.className = 'form-check-label fw-bold text-uppercase';
            label.htmlFor = `courier_${courier.code}`;
            label.textContent = courier.name;
            
            formCheck.appendChild(input);
            formCheck.appendChild(label);
            cardBody.appendChild(formCheck);
            courierCard.appendChild(cardBody);
            courierCol.appendChild(courierCard);
            courierGrid.appendChild(courierCol);
            
            // Tambahkan event listener untuk setiap radio button
            input.addEventListener('change', function() {
                if (this.checked) {
                    const courierCode = this.value;
                    courierCodeInput.value = courierCode;
                    
                    // Reset layanan pengiriman
                    shippingServicesContainer.style.display = 'block';
                    shippingServicesList.innerHTML = `
                        <div class="text-center py-3">
                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Mengambil layanan pengiriman...</p>
                        </div>
                    `;
                    
                    // Ambil layanan untuk kurir yang dipilih
                    fetchShippingServices(destinationId, courierCode);
                }
            });
        });
        
        availableCouriers.appendChild(courierGrid);
        
        // Pilih kurir pertama secara otomatis dan ambil layanannya
        if (couriers.length > 0) {
            const firstCourier = couriers[0];
            courierCodeInput.value = firstCourier.code;
            fetchShippingServices(destinationId, firstCourier.code);
        }
    }
    
    // Ambil layanan pengiriman dari API
    function fetchShippingServices(destinationId, courierCode) {
        const totalWeight = getTotalWeight();
        
        // Show loading indicator
        shippingServicesContainer.style.display = 'block';
        shippingServicesList.innerHTML = `
            <div class="text-center py-3">
                <div class="spinner-border spinner-border-sm text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Mengambil layanan pengiriman...</p>
            </div>
        `;
        // fetch('{{ route('cekOngkir') }}', {
        fetch(window.location.origin + '/api/cekOngkir', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                destination: destinationId,
                weight: totalWeight,
                courier: courierCode
            })
        })
        .then(response => response.json())
        .then(data => {
            // Debug response data
            console.log('Shipping services response for ' + courierCode + ':', data);
            
            let services = [];
            
            // FIXED: Improved handling of API response format
            if (Array.isArray(data)) {
                // Format 1: Array of couriers with code and costs
                const courier = data.find(c => c.code && c.code.toLowerCase() === courierCode.toLowerCase());
                if (courier && courier.costs && courier.costs.length > 0) {
                    services = courier.costs;
                } 
                // Format 2: First element has costs directly
                else if (data[0] && data[0].costs && data[0].costs.length > 0) {
                    services = data[0].costs;
                }
                // Format 3: Flat array of services
                else if (data.length > 0 && data[0].service && data[0].cost) {
                    services = data;
                }
            } 
            // Format 4: Object with data property
            else if (data && data.data && Array.isArray(data.data)) {
                services = data.data;
            }
            
            if (services.length > 0) {
                console.log('Using API services:', services);
                displayShippingServices(services, courierCode);
            } else {
                console.log('No services found in API response, using defaults');
                shippingServicesList.innerHTML = '<div class="alert alert-danger mb-3">Tidak dapat memperoleh data layanan dari API untuk kurir ini.</div>';
            }
        })
        .catch(error => {
            console.error('Error fetching shipping services:', error);
            
            // Jika gagal, gunakan layanan default
            const defaultServices = getDefaultServices(courierCode);
            
            shippingServicesList.innerHTML = `
                <div class="alert alert-danger mb-3">
                    Terjadi kesalahan saat mengambil data layanan pengiriman. Menggunakan estimasi harga.
                    <div class="small mt-2">${error.message}</div>
                </div>`;
                
            displayShippingServices(defaultServices, courierCode);
        });
    }
    
    // Helper function to get default services based on courier
    function getDefaultServices(courierCode) {
        // Tidak ada fallback, hanya return array kosong
        return [];
    }
    
    // Tampilkan layanan pengiriman
    function displayShippingServices(services, courierCode) {
        shippingServicesContainer.style.display = 'block';
        shippingServicesList.innerHTML = '';
        
        if (services.length > 0) {
            // Buat container untuk layanan
            const serviceListContainer = document.createElement('div');
            serviceListContainer.className = 'list-group';
            shippingServicesList.appendChild(serviceListContainer);
            
            services.forEach((service, index) => {
                // FIXED: More robust handling of different API response formats
                let serviceName, serviceDescription, cost, etd;
                
                // Format 1: Standard RajaOngkir format (array of cost)
                if (service.service && Array.isArray(service.cost) && service.cost.length > 0) {
                    serviceName = service.service;
                    serviceDescription = service.description || '';
                    cost = service.cost[0].value;
                    etd = service.cost[0].etd;
                } 
                // Format 2: Direct structure with cost as property (number)
                else if (service.service && typeof service.cost === 'number') {
                    serviceName = service.service;
                    serviceDescription = service.description || '';
                    cost = service.cost;
                    etd = service.etd || '1-3';
                }
                // Format 3: POS Indonesia specific format in screenshot
                else if (service.name && service.code) {
                    serviceName = service.service || service.name;
                    serviceDescription = service.description || '';
                    cost = service.cost || 0;
                    etd = service.etd || '1-3';
                } else {
                    // fallback jika tidak ada format yang cocok
                    serviceName = service.service || service.name || 'Unknown';
                    serviceDescription = service.description || '';
                    cost = 0;
                    etd = service.etd || '-';
                }
                
                const serviceItem = document.createElement('label');
                serviceItem.className = 'list-group-item d-flex gap-2 align-items-center';
                serviceItem.setAttribute('for', `service_${index}`);
                serviceItem.style.cursor = 'pointer';
                
                // Tambahkan style untuk item yang dipilih
                if (index === 0) {
                    serviceItem.classList.add('active', 'bg-primary', 'text-white');
                }
                
                serviceItem.innerHTML = `
                    <input class="form-check-input shipping-service-option" type="radio" 
                           name="shipping_service_option" id="service_${index}" 
                           value="${cost}" data-service="${serviceName}"
                           ${index === 0 ? 'checked' : ''} style="margin-right: 10px;">
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>${serviceName}</strong>
                                <div class="small">${serviceDescription}</div>
                            </div>
                            <div class="text-end">
                                <h6 class="mb-0">Rp ${cost.toLocaleString('id-ID')}</h6>
                                <small class="text-${index === 0 ? 'white' : 'muted'}">Estimasi ${etd} hari</small>
                            </div>
                        </div>
                    </div>
                `;
                
                serviceListContainer.appendChild(serviceItem);
                
                // Add event listener to handle active state
                const radioInput = serviceItem.querySelector('input[type="radio"]');
                radioInput.addEventListener('change', function() {
                    if (this.checked) {
                        // Remove active class from all items
                        const allItems = serviceListContainer.querySelectorAll('.list-group-item');
                        allItems.forEach(item => {
                            item.classList.remove('active', 'bg-primary', 'text-white');
                            // Reset small text color
                            const smallText = item.querySelector('small');
                            if (smallText) smallText.classList.add('text-muted');
                            if (smallText) smallText.classList.remove('text-white');
                        });
                        
                        // Add active class to selected item
                        serviceItem.classList.add('active', 'bg-primary', 'text-white');
                        const smallText = serviceItem.querySelector('small');
                        if (smallText) smallText.classList.remove('text-muted');
                        if (smallText) smallText.classList.add('text-white');
                        
                        // Update the hidden inputs
                        const cost = parseInt(this.value);
                        const service = this.dataset.service;
                        
                        shippingCostInput.value = cost;
                        shippingServiceInput.value = service;
                        shippingCostDisplay.value = 'Rp ' + cost.toLocaleString('id-ID');
                        updateTotalPayment();
                    }
                });
            });
            
            // Set nilai default
            const defaultService = services[0];
            let defaultCost = 0;
            if (Array.isArray(defaultService.cost) && defaultService.cost.length > 0) {
                defaultCost = defaultService.cost[0].value;
            } else if (typeof defaultService.cost === 'number') {
                defaultCost = defaultService.cost;
            }
            shippingCostInput.value = defaultCost;
            shippingServiceInput.value = defaultService.service || defaultService.name;
            console.log('Shipping service input value:', shippingServiceInput.value);
            shippingCostDisplay.value = 'Rp ' + defaultCost.toLocaleString('id-ID');
            updateTotalPayment();
        } else {
            shippingServicesList.innerHTML = '<div class="alert alert-warning">Tidak ada layanan pengiriman tersedia untuk kurir ini.</div>';
        }
    }
    
    // Validasi form sebelum submit
    document.getElementById('checkout-form').addEventListener('submit', function(e) {
        const shippingMethod = document.querySelector('input[name="shipping_method"]:checked').value;
        
        if (shippingMethod === 'courier') {
            const destinationId = destinationIdInput.value;
            const shippingCost = shippingCostInput.value;
            const courierCode = courierCodeInput.value;
            const shippingServiceValue = shippingServiceInput.value;
            
            if (!destinationId || !courierCode || !shippingCost || shippingCost === '0' || !shippingServiceValue) {
                e.preventDefault();
                alert('Silahkan pilih kota tujuan, kurir, dan layanan pengiriman terlebih dahulu');
            }
        }
        // Untuk pickup, tidak perlu validasi tambahan karena sudah ditangani oleh HTML5 validation
    });

    const savedAddress = document.getElementById('saved-address');
    const btnTambahAlamat = document.getElementById('btn-tambah-alamat');

    if(savedAddress) {
        savedAddress.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            if(selected.value) {
                document.getElementById('nama_customer').value = selected.getAttribute('data-nama') || '';
                document.getElementById('no_hp').value = selected.getAttribute('data-hp') || '';
                document.getElementById('alamat').value = selected.getAttribute('data-alamat') || '';
                document.getElementById('destination').value = selected.getAttribute('data-city') || '';
                document.getElementById('destination_id').value = selected.getAttribute('data-cityid') || '';
                document.getElementById('destination_province').value = selected.getAttribute('data-province') || '';
                document.getElementById('destination_subdistrict').value = selected.getAttribute('data-subdistrict') || '';
                document.getElementById('destination_postal_code').value = selected.getAttribute('data-postal') || '';

                // === Tambahkan trigger cek kurir di sini ===
            if(selected.getAttribute('data-cityid')) {
                checkCouriers(selected.getAttribute('data-cityid'));
            }
            } else {
                // Reset form jika pilih kosong
                document.getElementById('nama_customer').value = '';
                document.getElementById('no_hp').value = '';
                document.getElementById('alamat').value = '';
                document.getElementById('destination').value = '';
                document.getElementById('destination_id').value = '';
                document.getElementById('destination_province').value = '';
                document.getElementById('destination_subdistrict').value = '';
                document.getElementById('destination_postal_code').value = '';
            }
        });
    }

    if(btnTambahAlamat) {
        btnTambahAlamat.addEventListener('click', function() {
            if(savedAddress) savedAddress.value = '';
            // Reset form
            document.getElementById('nama_customer').value = '';
            document.getElementById('no_hp').value = '';
            document.getElementById('alamat').value = '';
            document.getElementById('destination').value = '';
            document.getElementById('destination_id').value = '';
            document.getElementById('destination_province').value = '';
            document.getElementById('destination_subdistrict').value = '';
            document.getElementById('destination_postal_code').value = '';

        // Tambahkan ini untuk reset kurir & layanan
        resetShippingSelections();
        });
    }
});

$(document).ready(function() {
    $('#saved-address').select2({
        width: '100%',
        placeholder: "-- Pilih alamat --"
    });
});
</script>
@endsection