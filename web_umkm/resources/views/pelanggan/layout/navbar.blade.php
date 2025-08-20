<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@700&display=swap" rel="stylesheet">
<!-- Material Design Icons (jika belum ada) -->
<link rel="stylesheet" href="https://cdn.materialdesignicons.com/5.4.55/css/materialdesignicons.min.css">
<nav class="navbar navbar-expand-lg customer-navbar" style="background-color: #fadadd">
    <div class="container">
        <!-- Navbar Brand -->
        <a class="navbar-brand fw-bold" href="/">Jims Honey Poris</a>

        <!-- Toggler Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Content -->
        <div class="collapse navbar-collapse justify-content-end gap-4" id="navbarSupportedContent">
            <!-- Navbar Links -->
            <ul class="navbar-nav gap-4">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('shop') ? 'active' : '' }}" href="/shop">Toko</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('contact') ? 'active' : '' }}" href="/contact">Kontak Kami</a>
                </li>
            </ul>

            <!-- Search Icon & Input -->
            <div class="navbar-search-wrapper position-relative" style="width: 40px;">
                <span id="navbar-search-icon" style="cursor:pointer; font-size:1.5rem; color:#d63384;">
                    <i class="mdi mdi-magnify"></i>
                </span>
                <form id="navbar-search-form" class="position-absolute top-0 start-0 w-100" action="{{ route('shop') }}" method="GET" autocomplete="off" style="display:none; z-index:999; ">
                    <input id="navbar-search" class="form-control" type="search" name="search" placeholder="Cari produk..." aria-label="Search" autocomplete="off" value="{{ request('search') }}">
                    <ul id="search-suggestion-list" class="list-group position-absolute w-100" style="z-index: 9999; display: none; max-height: 300px; overflow-y: auto;"></ul>
                </form>
            </div>

            <!-- Shopping Icon -->
            @auth
            @if(!in_array(auth()->user()->level, ['Admin', 'SuperAdmin']))
                @php
                    $cartCount = \App\Models\Cart::where('id_user', auth()->id() ?? 0)->sum('qty');
                @endphp
                <div class="d-flex gap-4 align-items-center">
                    <a href="javascript:void(0);" id="openCartDrawer" class="text-decoration-none icon-nav text-dark position-relative {{ Request::is('cart') ? 'active' : '' }}">
                        <span class="mdi mdi-shopping"></span>
                        @if($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.8rem; min-width:22px;">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                </div>
            @endif
            @else
                @php
                    $cartCount = \App\Models\Cart::where('id_user', auth()->id() ?? 0)->sum('qty');
                @endphp
                <div class="d-flex gap-4 align-items-center">
                    <a href="javascript:void(0);" id="openCartDrawer" class="text-decoration-none icon-nav text-dark position-relative {{ Request::is('cart') ? 'active' : '' }}">
                        <span class="mdi mdi-shopping"></span>
                        @if($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.8rem; min-width:22px;">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                </div>
            @endauth

            <!-- Compare Icon -->
            <div class="d-flex gap-4 align-items-center">
                <a href="{{ route('compare') }}" class="text-decoration-none icon-nav text-dark {{ Request::is('compare') ? 'active' : '' }}">
                    <span class="mdi mdi-compare"></span>
                </a>
            </div>

            <!-- Tombol login -->
            @guest
                <!-- Login Button -->
                <a href="/login" class="btn btn-primary">Login</a>
            @else
                <!-- Profile Dropdown -->
                <ul class="navbar-nav navbar-nav-right">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle profile-link-customer d-flex align-items-center" href="#" id="profileDropdown"
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ asset('dashboard/images/faces/face5.jpg') }}"
                                 alt="profile" class="rounded-circle me-2"
                                 style="width: 35px; height: 35px; object-fit: cover;">
                            <span class="nav-profile-name d-none d-md-inline">{{ auth()->user()->name }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end profile-dropdown-customer" aria-labelledby="profileDropdown">
                            <div class="dropdown-header">
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('dashboard/images/faces/face5.jpg') }}" alt="profile" class="rounded-circle me-2" style="width: 48px; height: 48px;">
                                    <div>
                                        <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                                        <small class="text-muted">Customer</small>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('transaksi.index') }}">
                                <div class="d-flex align-items-center">
                                    <div class="item-icon bg-info">
                                        <i class="mdi mdi-swap-horizontal"></i>
                                    </div>
                                    <div class="item-content">
                                        <h6 class="mb-0">Transaksi</h6>
                                        <small class="text-muted">Lihat riwayat transaksi</small>
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="/logout">
                                <div class="d-flex align-items-center">
                                    <div class="item-icon bg-danger">
                                        <i class="mdi mdi-logout"></i>
                                    </div>
                                    <div class="item-content">
                                        <h6 class="mb-0">Logout</h6>
                                        <small class="text-muted">Keluar dari akun</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </li>
                </ul>
            @endguest
        </div>
    </div>
</nav>
<!-- Cart Drawer (Offcanvas) -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="cartDrawer" aria-labelledby="cartDrawerLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="cartDrawerLabel">Keranjang Belanja</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body" id="cartDrawerBody">
    <div class="text-center text-muted">Memuat keranjang...</div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchIcon = document.getElementById('navbar-search-icon');
    const searchForm = document.getElementById('navbar-search-form');
    const searchWrapper = searchIcon.closest('.navbar-search-wrapper');
    const searchInput = document.getElementById('navbar-search');
    const suggestionList = document.getElementById('search-suggestion-list');

    searchIcon.addEventListener('click', function() {
        searchForm.style.display = 'block';
        setTimeout(() => {
            searchWrapper.classList.add('active');
            searchInput.focus();
        }, 10);
    });

    // Hide search when click outside
    document.addEventListener('click', function(e) {
        if (!searchWrapper.contains(e.target)) {
            searchForm.style.display = 'none';
            searchWrapper.classList.remove('active');
            suggestionList.style.display = 'none';
        }
    });

    // Suggestion script tetap sama seperti sebelumnya...
    searchInput.addEventListener('input', function() {
        const query = this.value;
        if (query.length < 2) {
            suggestionList.style.display = 'none';
            suggestionList.innerHTML = '';
            return;
        }

        // Show loading state
        suggestionList.innerHTML = `
            <li class="list-group-item text-center">
                <div class="py-2">
                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="mt-2 small text-muted">Mencari...</div>
                </div>
            </li>
        `;
        suggestionList.style.display = 'block';

        fetch('/search-suggestion?q=' + encodeURIComponent(query))
            .then(res => res.json())
            .then(data => {
                suggestionList.innerHTML = '';
                selectedIndex = -1; // Reset selection

                if (data.total === 0) {
                    // Tampilkan pesan "tidak ditemukan"
                    const li = document.createElement('li');
                    li.className = 'list-group-item text-center text-muted';
                    li.innerHTML = `
                        <div class="py-3">
                            <i class="mdi mdi-magnify-close" style="font-size: 2rem; color: #d63384; opacity: 0.6;"></i>
                            <div class="mt-2">
                                <strong>Produk tidak ditemukan</strong>
                                <div class="small">Coba kata kunci lain atau lihat semua produk</div>
                            </div>
                        </div>
                    `;
                    li.style.cursor = 'default';
                    suggestionList.appendChild(li);
                    suggestionList.style.display = 'block';
                    return;
                }

                // Tampilkan suggestions
                data.suggestions.forEach((item, index) => {
                    const li = document.createElement('li');
                    li.className = 'list-group-item list-group-item-action d-flex align-items-center';
                    li.style.cursor = 'pointer';
                    li.setAttribute('data-index', index);

                    let iconClass = '';
                    let iconColor = '';
                    let subtitle = '';

                    if (item.type === 'product') {
                        iconClass = 'mdi-tag';
                        iconColor = '#28a745';
                        subtitle = `${item.category} - ${item.model}`;
                    } else if (item.type === 'category') {
                        iconClass = 'mdi-shape';
                        iconColor = '#007bff';
                        subtitle = `Kategori (${item.count} produk)`;
                    } else if (item.type === 'model') {
                        iconClass = 'mdi-cube-outline';
                        iconColor = '#6f42c1';
                        subtitle = `Model dari ${item.category} (${item.count} produk)`;
                    }

                    li.innerHTML = `
                        <div class="me-3">
                            <i class="mdi ${iconClass}" style="font-size: 1.5rem; color: ${iconColor};"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">${item.text}</div>
                            <small class="text-muted">${subtitle}</small>
                        </div>
                    `;

                    // Event handlers yang lebih stabil
                    li.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        window.location.href = item.url;
                    });

                    // Mouse enter untuk update selectedIndex dengan debounce
                    li.addEventListener('mouseenter', function(e) {
                        e.stopPropagation();
                        clearTimeout(li.hoverTimeout);
                        li.hoverTimeout = setTimeout(() => {
                            selectedIndex = index;
                            updateSelection(suggestionList.querySelectorAll('.list-group-item-action'));
                        }, 50); // Small delay untuk mencegah flicker
                    });

                    // Mouse leave untuk clear timeout
                    li.addEventListener('mouseleave', function() {
                        clearTimeout(li.hoverTimeout);
                    });

                    suggestionList.appendChild(li);
                });

                suggestionList.style.display = 'block';
            })
            .catch(error => {
                console.error('Error fetching suggestions:', error);
                suggestionList.style.display = 'none';
            });
    });

    // Keyboard navigation untuk suggestions
    let selectedIndex = -1;

    searchInput.addEventListener('keydown', function(e) {
        const items = suggestionList.querySelectorAll('.list-group-item-action');

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            selectedIndex = Math.min(selectedIndex + 1, items.length - 1);
            updateSelection(items);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            selectedIndex = Math.max(selectedIndex - 1, -1);
            updateSelection(items);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (selectedIndex >= 0 && items[selectedIndex]) {
                items[selectedIndex].click();
            } else {
                // Submit form untuk pencarian umum
                document.getElementById('navbar-search-form').submit();
            }
        } else if (e.key === 'Escape') {
            suggestionList.style.display = 'none';
            selectedIndex = -1;
        } else {
            selectedIndex = -1; // Reset selection saat mengetik
        }
    });

    function updateSelection(items) {
        items.forEach((item, index) => {
            if (index === selectedIndex) {
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
        });
    }

    // Close suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchWrapper.contains(e.target)) {
            suggestionList.style.display = 'none';
            selectedIndex = -1;
        }
    });

    const openCartBtn = document.getElementById('openCartDrawer');
    const cartDrawer = document.getElementById('cartDrawer');
    const cartDrawerBody = document.getElementById('cartDrawerBody');

    openCartBtn.addEventListener('click', function() {
        var bsOffcanvas = new bootstrap.Offcanvas(cartDrawer);
        bsOffcanvas.show();
        cartDrawerBody.innerHTML = '<div class="text-center text-muted">Memuat keranjang...</div>';
        fetch('/cart?ajax=1')
            .then(res => res.text())
            .then(html => {
                cartDrawerBody.innerHTML = html;
            });
    });

    // AJAX +, -, hapus
    document.body.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-cart-plus')) {
            let id = e.target.getAttribute('data-id');
            let input = e.target.parentElement.querySelector('input[type=number]');
            let qty = parseInt(input.value) + 1;
            updateCartQty(id, qty);
        }
        if (e.target.classList.contains('btn-cart-minus')) {
            let id = e.target.getAttribute('data-id');
            let input = e.target.parentElement.querySelector('input[type=number]');
            let qty = parseInt(input.value) - 1;
            updateCartQty(id, qty);
        }
        if (e.target.classList.contains('btn-cart-remove')) {
            let id = e.target.getAttribute('data-id');
            fetch('/cart/ajax-remove/' + id, { method: 'DELETE', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} })
                .then(res => res.text())
                .then(html => {
                    cartDrawerBody.innerHTML = html;
                });
        }
    });
    function updateCartQty(id, qty) {
        fetch('/cart/update-qty', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ id: id, qty: qty })
        })
        .then(res => res.text())
        .then(html => {
            cartDrawerBody.innerHTML = html;
        });
    }
});
</script>