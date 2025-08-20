@extends('admin.layouts.main')

@section('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
    .dataTables_wrapper .dataTables_length {
        margin-bottom: 15px;
    }
    .table td {
        vertical-align: middle;
    }
    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .action-buttons .btn {
        width: 38px;
        height: 38px;
        border-radius: 4px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .mdi {
        font-size: 18px;
        line-height: 1;
        vertical-align: middle;
    }
    .action-buttons form {
        margin: 0;
    }

    /* Perbaiki tampilan pagination Laravel agar tidak membesar */
    .pagination {
        display: flex;
        justify-content: flex-start;
        padding-left: 0;
        list-style: none;
        border-radius: 0.25rem;
        font-size: 1rem;
    }
    .pagination li {
        display: inline-block;
    }
    .pagination li a, .pagination li span {
        position: relative;
        display: block;
        padding: 0.375rem 0.75rem;
        margin-left: -1px;
        line-height: 1.25;
        color: #007bff;
        background-color: #fff;
        border: 1px solid #dee2e6;
        text-decoration: none;
        font-size: 1rem;
        min-width: 36px;
        min-height: 36px;
        border-radius: 4px;
    }
    .pagination li.active span, .pagination li.active a {
        z-index: 1;
        color: #fff;
        background-color: #007bff;
        border-color: #007bff;
    }
    .pagination li.disabled span, .pagination li.disabled a {
        color: #6c757d;
        pointer-events: none;
        background-color: #fff;
        border-color: #dee2e6;
    }
    .pagination svg {
        width: 1.2em;
        height: 1.2em;
        vertical-align: middle;
        display: inline-block;
    }
</style>
@endsection

@section('container')
<div class="content-wrapper">
  <div class="card" style="border-radius: 15px; border: none; box-shadow: 0 4px 20px rgba(233, 30, 99, 0.1);">
    <div class="card-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
      <h3 style="color: #AD1457; margin-bottom: 8px; font-weight: 700;">
        <i class="mdi mdi-table me-2"></i>Product Management
      </h3>
      <p class="text-subtitle" style="color: #AD1457; margin-bottom: 15px; opacity: 0.8;">Kelola semua daftar produk</p>
      <button class="btn" id="addData" style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3); transition: all 0.3s ease;"
              onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(233, 30, 99, 0.4)'"
              onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(233, 30, 99, 0.3)'">
        <i class="mdi mdi-plus me-2"></i>
        <span>Tambah Produk</span>
      </button>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <!-- Form Pencarian dan Filter -->
        <div class="row mb-3">
          <div class="col-md-4">
            <label class="form-label" style="color: #AD1457; font-weight: 600; margin-bottom: 8px;">
              <i class="mdi mdi-magnify me-1"></i>Pencarian
            </label>
            <input type="text" class="form-control" id="searchProduk" placeholder="Cari produk..." value="{{ request('search') }}">
          </div>
          <div class="col-md-4">
            <label class="form-label" style="color: #AD1457; font-weight: 600; margin-bottom: 8px;">
              <i class="mdi mdi-filter me-1"></i>Filter Kategori
            </label>
            <select id="kategoriFilter" class="form-select">
              <option value="">Semua Kategori</option>
              @foreach($categories as $category)
                <option value="{{ $category }}" {{ request('kategori') == $category ? 'selected' : '' }}>{{ $category }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-auto d-flex align-items-center">
            <label for="perPageSelect" class="me-2">Tampilkan</label>
              <select id="perPageSelect" class="form-select" style="width: 70px; display: inline-block;">
                  @foreach([10, 25, 50, 100] as $size)
                      <option value="{{ $size }}" {{ request('per_page', 10) == $size ? 'selected' : '' }}>{{ $size }}</option>
                  @endforeach
              </select>
              <span class="ms-2">data per halaman</span>
        </div>

        <div id="productTableContainer">
          <table class="table table-striped" id="productTable" style="border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <thead style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%);">
              <tr>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">No</th>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">Nama</th>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">Kategori</th>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">Harga</th>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">Model</th>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">Berat</th>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">Variasi</th>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($products as $product)
              <tr style="background: white; transition: all 0.3s ease;"
                  onmouseover="this.style.background='#fce4ec'"
                  onmouseout="this.style.background='white'">
                <td style="padding: 15px; border-bottom: 1px solid #E1E1E1; font-weight: 600;">{{$loop->iteration + $products->firstItem() - 1}}</td>
                <td style="padding: 15px; border-bottom: 1px solid #E1E1E1; font-weight: 600; color: #424242;">{{ $product->nama_produk }}</td>
                <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
                  <span style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); color: #AD1457; padding: 4px 12px; border-radius: 15px; font-weight: 600; font-size: 12px;">
                    {{ $product->kategori }}
                  </span>
                </td>
                <td style="padding: 15px; border-bottom: 1px solid #E1E1E1; font-weight: 600; color: #E91E63;">Rp{{ number_format($product->harga, 0, ',', '.') }}</td>
                <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">{{ $product->model }}</td>
                <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">{{ $product->berat }} Gram</td>
                <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
                  <table class="table table-bordered" style="border-radius: 8px; overflow: hidden; margin-bottom: 0;">
                    <thead style="background: linear-gradient(135deg, #F06292 0%, #EC407A 100%);">
                      <tr>
                        <th style="color: white; font-weight: 600; padding: 10px; border: none; font-size: 12px;">Warna</th>
                        <th style="color: white; font-weight: 600; padding: 10px; border: none; font-size: 12px;">Foto</th>
                        <th style="color: white; font-weight: 600; padding: 10px; border: none; font-size: 12px;">Stok</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($product->variations as $variation)
                      <tr style="background: #fafafa;">
                        <td style="padding: 8px; border: 1px solid #E1E1E1; font-size: 12px;">{{ $variation->warna }}</td>
                        <td style="padding: 8px; border: 1px solid #E1E1E1; text-align: center;">
                          <img src="{{ asset('storage/product/'.$variation->foto) }}" alt="{{ $variation->warna }}"
                               style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px; border: 2px solid #E1E1E1;">
                        </td>
                        <td style="padding: 8px; border: 1px solid #E1E1E1; font-size: 12px; text-align: center;">
                          <span style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; padding: 2px 8px; border-radius: 12px; font-weight: 600; font-size: 11px;">
                            {{ $variation->stock }}
                          </span>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                  </table>
                </td>
                <td style="padding: 15px; border-bottom: 1px solid #E1E1E1; text-align: center; vertical-align: middle;">
                  <div class="action-buttons">
                    <!-- Tombol Lihat - Biru (Informational) -->
                    <button class="btn showModal" data-id="{{$product->id}}" title="Lihat produk"
                            style="background: linear-gradient(135deg, #2196F3 0%, #42A5F5 100%); color: white; border: none; border-radius: 6px; padding: 8px 12px; margin-bottom: 8px; font-weight: 600; box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3); transition: all 0.3s ease; display: block; width: 100%;"
                            onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(33, 150, 243, 0.4)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(33, 150, 243, 0.3)'">
                      <i class="mdi mdi-eye me-1"></i>Lihat
                    </button>

                    <!-- Tombol Edit - Pink (Brand Color) -->
                    <button class="btn editModal" data-id="{{$product->id}}" title="Edit produk"
                            style="background: linear-gradient(135deg, #FF9800 0%, #FFB74D 100%); color: white; border: none; border-radius: 6px; padding: 8px 12px; margin-bottom: 8px; font-weight: 600; box-shadow: 0 2px 8px rgba(233, 30, 99, 0.3); transition: all 0.3s ease; display: block; width: 100%;"
                            onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(233, 30, 99, 0.4)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(233, 30, 99, 0.3)'">
                       <i class="mdi mdi-pencil me-1"></i>Edit
                    </button>
                    <!-- Tombol Hapus - Merah (Danger) -->
                    <form action="{{route('deleteData', $product->id)}}" method="POST">
                      @csrf
                      @method('delete')
                      <button type="submit" class="btn deleteData" data-id="{{$product->id}}" title="Hapus produk"
                              style="background: linear-gradient(135deg, #F44336 0%, #EF5350 100%); color: white; border: none; border-radius: 6px; padding: 8px 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(244, 67, 54, 0.3); transition: all 0.3s ease; display: block; width: 100%;"
                              onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(244, 67, 54, 0.4)'"
                              onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(244, 67, 54, 0.3)'">
                        <i class="mdi mdi-delete me-1"></i>Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
          <div class="mt-3">
            <nav aria-label="Custom pagination" class="d-flex justify-content-end">
              <ul class="pagination" style="margin-bottom:0;">
                <li class="page-item{{ $products->onFirstPage() ? ' disabled' : '' }}">
                  <a class="page-link" href="{{ $products->onFirstPage() ? '#' : $products->previousPageUrl() }}">Sebelumnya</a>
                </li>
                @if($products->currentPage() > 1)
                  <li class="page-item">
                    <a class="page-link" href="{{ $products->url($products->currentPage() - 1) }}">{{ $products->currentPage() - 1 }}</a>
                  </li>
                @endif
                <li class="page-item active">
                  <span class="page-link">{{ $products->currentPage() }}</span>
                </li>
                @if($products->currentPage() < $products->lastPage())
                  <li class="page-item">
                    <a class="page-link" href="{{ $products->url($products->currentPage() + 1) }}">{{ $products->currentPage() + 1 }}</a>
                  </li>
                @endif
                <li class="page-item{{ $products->hasMorePages() ? '' : ' disabled' }}">
                  <a class="page-link" href="{{ $products->hasMorePages() ? $products->nextPageUrl() : '#' }}">Selanjutnya</a>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="tampilData" style="display: none;"></div>
<div class="tampilEditData" style="display: none;"></div>
<div class="lihatData" style="display: none"></div>

@endsection

@section('js')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let typingTimer;
    const doneTypingInterval = 500;
    let dataTable;

    // Inisialisasi DataTable dengan pengecekan
    function initializeDataTable() {
        const tableElement = document.getElementById('productTable');
        if (!tableElement) return;

        if (dataTable) {
            dataTable.destroy();
        }

        try {
            dataTable = $('#productTable').DataTable({
                language: {
                    "emptyTable": "Tidak ada data yang tersedia",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                    "infoFiltered": "(disaring dari _MAX_ total data)",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "loadingRecords": "Memuat...",
                    "processing": "Memproses...",
                    "search": "Cari:",
                    "zeroRecords": "Tidak ditemukan data yang sesuai",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                },
                pageLength: 10,
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
                ordering: true,
                searching: false,
                processing: true,
                dom: '<"row"<"col-md-6"l><"col-md-6"f>>rtip',
                paging: false // Nonaktifkan paging DataTables, gunakan paging Laravel
            });
        } catch (error) {
            console.error('Error initializing DataTable:', error);
        }
    }

    // Fungsi untuk memuat data produk dengan pengecekan
    function loadProducts() {
        const searchInput = document.getElementById('searchProduk');
        const kategoriSelect = document.getElementById('kategoriFilter');
        
        if (!searchInput || !kategoriSelect) return;

        const search = searchInput.value;
        const kategori = kategoriSelect.value;
        
        $.ajax({
            url: "{{ route('product') }}",
            type: "GET",
            data: {
                search: search,
                kategori: kategori
            },
            success: function(response) {
                const container = document.getElementById('productTableContainer');
                if (!container) return;

                try {
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = response;
                    const newContent = tempDiv.querySelector('#productTableContainer');
                    if (newContent) {
                        container.innerHTML = newContent.innerHTML;
                        initializeDataTable();
                        initializeEventHandlers();
                    }
                } catch (error) {
                    console.error('Error updating content:', error);
                }
            },
            error: function(xhr, status, error) {
                console.error('Ajax request failed:', error);
            }
        });
    }

    // Event handlers dengan pengecekan
    function initializeEventHandlers() {
        // Add Data handler
        const addButton = document.getElementById('addData');
        if (addButton) {
            addButton.addEventListener('click', function() {
                $.ajax({
                    url: "{{route('addModal')}}",
                    success: function (response) {
                        $('.tampilData').html(response).show();
                        $('#addModal').modal('show');
                    }
                });
            });
        }

        // Edit buttons handler
        document.querySelectorAll('.editModal').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.getAttribute('data-id');
                
                $.ajax({
                    type: "get",
                    url: "{{route('editModal', ['id'=> ':id'])}}".replace(':id', id),
                    success: function(response) {
                        $('.tampilEditData').html(response).show();
                        $('#editModal').modal('show');
                    }
                });
            });
        });

        // Delete buttons handler
        document.querySelectorAll('.deleteData').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                
                if (!form) return;

                Swal.fire({
                    title: "Apakah Anda yakin?",
                    text: "Data ini akan dihapus secara permanen!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Ya, hapus saja!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Show buttons handler
        document.querySelectorAll('.showModal').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.getAttribute('data-id');
                
                $.ajax({
                    type: "get",
                    url: "{{route('showModal', ['id'=> ':id'])}}".replace(':id', id),
                    success: function(response) {
                        $('.lihatData').html(response).show();
                        $('#showModal').modal('show');
                    }
                });
            });
        });
    }

    // Search input handler
    const searchInput = document.getElementById('searchProduk');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(loadProducts, doneTypingInterval);
        });
    }

    // Category filter handler
    const kategoriFilter = document.getElementById('kategoriFilter');
    if (kategoriFilter) {
        kategoriFilter.addEventListener('change', loadProducts);
    }

    // Initialize on page load
    initializeDataTable();
    initializeEventHandlers();
});

$(document).ready(function() {
    // Get highlight parameter from URL
    const urlParams = new URLSearchParams(window.location.search);
    const highlightId = urlParams.get('highlight');
    
    // If highlight parameter exists, trigger edit modal
    if (highlightId) {
      // Find the edit button with matching product ID
      const editButton = document.querySelector(`[data-id="${highlightId}"]`);
      if (editButton) {
        // Trigger click on the edit button
        editButton.click();
        
        // Scroll to the product row and highlight it briefly
        const productRow = editButton.closest('tr');
        if (productRow) {
          productRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
          productRow.style.backgroundColor = '#fff3cd';
          setTimeout(() => {
            productRow.style.transition = 'background-color 0.5s ease';
            productRow.style.backgroundColor = '';
          }, 2000);
        }
      }
    }
      document.getElementById('perPageSelect').addEventListener('change', function() {
      const params = new URLSearchParams(window.location.search);
      params.set('per_page', this.value);
      params.set('page', 1); // reset ke halaman 1
      window.location.search = params.toString();
  });

});
</script>
@endsection