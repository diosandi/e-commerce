@extends('pelanggan.layout.index')

@section('content')
<div class="row mt-4">
    <!-- Sidebar -->
    <div class="col-md-3">
        <div class="card shadow-sm" style="width: 100%;">
            <div class="card-header" style="background: #fadadd;">
                <button class="btn btn-dark dropdown-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse" style='font-size: 1.05rem; font-weight: 600;'>
                    Filter Produk
                </button>
            </div>
            <div class="collapse" id="filterCollapse">
                <form method="GET" action="{{ route('shop') }}">
                    <div class="card-body">
                        <h5>Kategori</h5>
                        <select class="form-select mb-3" id="kategoriSelect" name="kategori">
                            <option value="">Pilih Semua Kategori</option>
                            @foreach($categories as $category)
                            <option value="{{ $category }}" {{ request('kategori') == $category ? 'selected' : '' }}>{{ $category }}</option>
                            @endforeach
                        </select>
                        <h5>Model</h5>
                        <ul class="list-group list-group-flush mb-3" id="modelList">
                            @foreach($models as $model)
                            <li class="list-group-item d-none" data-category="{{ $model->kategori }}">
                                <input type="checkbox" name="model[]" value="{{ $model->model }}" {{ in_array($model->model, request('model', [])) ? 'checked' : '' }}> {{ $model->model }}
                            </li>
                            @endforeach
                        </ul>
                        <h5>Harga</h5>
                        <div class="mb-3">
                            <label for="harga_min" class="form-label">Harga Terendah</label>
                            <input type="text" name="harga_min" class="form-control" id="harga_min" min="0" value="{{ request('harga_min') }}">
                        </div>
                        <div class="mb-3">
                            <label for="harga_max" class="form-label">Harga Tertinggi</label>
                            <input type="text" name="harga_max" class="form-control" id="harga_max" min="0" value="{{ request('harga_max') }}">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Terapkan Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Product List -->
    <div class="col-md-9">
        <div class="content mt-5 mb-5 px-3">
            @if($data->count() > 0)
                <!-- Search Results Info -->
                @if($searchTerm || $hasFilters)
                    <div class="mb-4">
                        <div class="alert alert-info border-0" style="background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); color: #1976d2;">
                            <div class="d-flex align-items-center">
                                <i class="mdi mdi-information-outline me-2 fs-5"></i>
                                <div>
                                    @if($searchTerm)
                                        <strong>{{ $data->total() }}</strong> produk ditemukan untuk pencarian "<strong>{{ $searchTerm }}</strong>"
                                    @else
                                        <strong>{{ $data->total() }}</strong> produk ditemukan dengan filter yang dipilih
                                    @endif
                                    @if($data->total() > $data->perPage())
                                        <small class="d-block text-muted mt-1">
                                            Menampilkan {{ $data->firstItem() }} - {{ $data->lastItem() }} dari {{ $data->total() }} produk
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="row justify-content-center">
                    @foreach($data as $item)
                    <div class="col-6 col-md-4 mb-4 d-flex">
                        <a href="{{ route('products.show', $item->id) }}" class="text-decoration-none text-dark w-100">
                        <div class="card shadow-sm h-100">
                            @if($item->variations->isNotEmpty())
                                <img src="{{ asset('storage/product/'.$item->variations->first()->foto)}}" class="card-img-top product-img" alt="{{ $item->nama_produk }}">
                            @else
                                <img src="/images/default.png" class="card-img-top product-img" alt="{{ $item->nama_produk }}">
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
            @else
                <!-- Tampilan ketika produk tidak ditemukan -->
                <div class="row justify-content-center">
                    <div class="col-md-8 text-center">
                        <div class="card shadow-sm border-0 no-products-card">
                            <div class="card-body py-5">
                                <div class="mb-4">
                                    <i class="mdi mdi-magnify-close no-products-icon" style="font-size: 4rem; color: #d63384;"></i>
                                </div>
                                <h4 class="mb-3" style="color: #d63384; font-weight: 600;">
                                    Produk Tidak Ditemukan
                                </h4>
                                @if($searchTerm)
                                    <p class="text-muted mb-4">
                                        Maaf, tidak ada produk yang ditemukan untuk pencarian "<strong>{{ $searchTerm }}</strong>".
                                    </p>
                                @elseif($hasFilters)
                                    <p class="text-muted mb-4">
                                        Maaf, tidak ada produk yang sesuai dengan filter yang Anda pilih.
                                    </p>
                                @else
                                    <p class="text-muted mb-4">
                                        Maaf, tidak ada produk yang tersedia saat ini.
                                    </p>
                                @endif

                                <div class="d-flex flex-column flex-md-row gap-2 justify-content-center">
                                    @if($searchTerm || $hasFilters)
                                        <a href="{{ route('shop') }}" class="btn btn-outline-primary">
                                            <i class="mdi mdi-refresh me-1"></i>
                                            Lihat Semua Produk
                                        </a>
                                    @endif
                                    <a href="{{ route('menuhome') }}" class="btn btn-primary">
                                        <i class="mdi mdi-home me-1"></i>
                                        Kembali ke Beranda
                                    </a>
                                </div>

                                @if($searchTerm)
                                    <div class="mt-4">
                                        <small class="text-muted">
                                            <strong>Tips:</strong> Coba gunakan kata kunci yang lebih umum atau periksa ejaan kata kunci Anda.
                                        </small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        @if($data->count() > 0 && $data->hasPages())
            <nav aria-label="Page navigation example" class="d-flex justify-content-center">
                <ul class="pagination pagination-sm">
                    @if ($data->onFirstPage())
                        <li class="page-item disabled"><span class="page-link">Previous</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $data->previousPageUrl() }}">Previous</a></li>
                    @endif

                    @for ($i = 1; $i <= $data->lastPage(); $i++)
                        @if ($i == $data->currentPage())
                            <li class="page-item active"><span class="page-link">{{ $i }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $data->url($i) }}">{{ $i }}</a></li>
                        @endif
                    @endfor

                    @if ($data->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $data->nextPageUrl() }}">Next</a></li>
                    @else
                        <li class="page-item disabled"><span class="page-link">Next</span></li>
                    @endif
                </ul>
            </nav>
        @endif
    </div>
</div>
@endsection

<style>
.pagination-sm .page-link {
    padding: 0.25rem 0.5rem; /* Adjust padding to make buttons smaller */
    font-size: 1rem; /* Adjust font size */
}

.pagination-sm .page-item {
    margin: 0 2px; /* Adjust margin between pagination items */
}

.pagination-sm .page-item .page-link {
    border-radius: 0.25rem; /* Adjust border radius */
    min-width: 30px; /* Set minimum width for pagination items */
    text-align: center; /* Center align text */
    background-color: #fadadd;
    color: #d63384;
    border-color: #fadadd;
}

.product-img {
    height: 180px;
    object-fit: contain;
    background: #fff;
}
@media (max-width: 575.98px) {
    .product-img {
        height: 140px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const kategoriSelect = document.getElementById('kategoriSelect');
    const modelList = document.getElementById('modelList');
    const modelItems = modelList.querySelectorAll('li');

    function filterModels() {
        const selectedCategory = kategoriSelect.value;
        modelItems.forEach(item => {
            if (selectedCategory === "" || item.getAttribute('data-category') === selectedCategory) {
                item.classList.remove('d-none');
            } else {
                item.classList.add('d-none');
            }
        });
    }

    kategoriSelect.addEventListener('change', filterModels);
    filterModels(); // Initial call to set the correct state on page load

    // Format input harga ribuan
    function formatRupiah(input) {
        input.addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            if (value) {
                this.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            } else {
                this.value = '';
            }
        });

        // Saat submit, hapus titik agar value tetap angka
        input.form && input.form.addEventListener('submit', function() {
            input.value = input.value.replace(/\./g, '');
        });
    }

    const hargaMin = document.getElementById('harga_min');
    const hargaMax = document.getElementById('harga_max');
    if (hargaMin) {
        formatRupiah(hargaMin);
        // Format saat halaman load
        if (hargaMin.value) {
            hargaMin.value = hargaMin.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
    }
    if (hargaMax) {
        formatRupiah(hargaMax);
        if (hargaMax.value) {
            hargaMax.value = hargaMax.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
    }
});
</script>