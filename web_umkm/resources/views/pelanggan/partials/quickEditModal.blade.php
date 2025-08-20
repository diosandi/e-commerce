<div class="modal fade" id="quickEditModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="quickEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h1 class="modal-title fs-5" id="quickEditModalLabel">
                    <i class="mdi mdi-pencil-box"></i> {{ $title }}
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="quickEditForm" action="{{ route('quickUpdateData', $data->id) }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="mdi mdi-information"></i>
                        <strong>Quick Edit Mode:</strong> Edit cepat untuk produk dari customer view. Untuk edit lengkap, gunakan admin panel.
                    </div>

                    <!-- Input Produk Utama -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="nama_produk" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" id="nama_produk" name="nama_produk" 
                                   value="{{ $data->nama_produk }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select class="form-select" id="kategori" name="kategori" required>
                                <option value="">Pilih Kategori</option>
                                <option value="sling bag" {{ $data->kategori == 'Tas Ransel' ? 'selected' : '' }}>Sling bag</option>
                                <option value="shoulder bag" {{ $data->kategori == 'Tas Selempang' ? 'selected' : '' }}>Shoulder bag</option>
                                <option value="dompet" {{ $data->kategori == 'dompet' ? 'selected' : '' }}>Dompet</option>
                                <option value="backpack" {{ $data->kategori == 'backpack' ? 'selected' : '' }}>Backpack</option>
                                <option value="jam tangan" {{ $data->kategori == 'jam tangan' ? 'selected' : '' }}>Jam Tangan</option>
                                <option value="aksesoris" {{ $data->kategori == 'aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="harga" class="col-sm-3 col-form-label">Harga</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="harga" name="harga" placeholder="Harga" value="{{ $data->harga }}" required>
                    </div>
                        </div>
                        <div class="col-md-6">
                            <label for="deskripsi" class="form-label">Deskripsi Singkat</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required>{{ $data->deskripsi }}</textarea>
                        </div>
                    </div>

                    <!-- Variasi Produk -->
                    <div class="mb-3">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="mdi mdi-palette"></i> Variasi Produk
                        </h6>
                        <div id="variasi-container">
                            @foreach($data->variations as $index => $variation)
                            <div class="card mb-3 variasi-item">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">Variasi {{ $index + 1 }}</h6>
                                    @if(count($data->variations) > 1)
                                    <button type="button" class="btn btn-danger btn-sm remove-variasi">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                    @endif
                                </div>
                                <div class="card-body">
                                    <input type="hidden" name="variation_id[]" value="{{ $variation->id }}">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Warna</label>
                                            <input type="text" class="form-control" name="warna[]" 
                                                   value="{{ $variation->warna }}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Stok</label>
                                            <input type="number" class="form-control" name="stock[]" 
                                                   value="{{ $variation->stock }}" min="0" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Diskon (%)</label>
                                            <input type="number" class="form-control" name="discount[]" 
                                                   value="{{ $variation->discount }}" min="0" max="100" required>
                                        </div>
                                    </div>
                                    @if($variation->foto)
                                    <div class="mt-2">
                                        <small class="text-muted">Foto saat ini:</small>
                                        <img src="{{ asset('storage/product/'.$variation->foto) }}" 
                                             alt="Foto {{ $variation->warna }}" class="img-thumbnail ms-2" 
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="mdi mdi-close"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="mdi mdi-content-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function formatHargaInput(input) {
    input.addEventListener('input', function(e) {
        let value = this.value.replace(/\D/g, '');
        value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        this.value = value;
    });

    // Saat submit, hapus titik
    input.form && input.form.addEventListener('submit', function() {
        input.value = input.value.replace(/\D/g, '');
    });
}

// Pasang event listener setiap kali modal dibuka
document.addEventListener('shown.bs.modal', function(event) {
    const hargaInput = event.target.querySelector('#harga');
    if(hargaInput && !hargaInput.dataset.formatAttached) {
        // Format nilai awal
        let value = hargaInput.value.replace(/\D/g, '');
        value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        hargaInput.value = value;

        // Pasang event listener
        formatHargaInput(hargaInput);
        hargaInput.dataset.formatAttached = "true";
    }
});

    // Handle form submission - format harga before submit
    const quickEditForm = document.getElementById('quickEditForm');
    if (quickEditForm) {
        quickEditForm.addEventListener('submit', function(e) {
            // Convert formatted harga to raw number
            if (hargaInput && hargaInput.value) {
                const hargaValue = hargaInput.value.replace(/\D/g, '');
                hargaInput.value = hargaValue;
            }

            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Menyimpan...';
            }

            // Let form submit normally
        });
    }

    // Remove variasi handler
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-variasi') || e.target.closest('.remove-variasi')) {
            const item = e.target.closest('.variasi-item');
            if (document.querySelectorAll('.variasi-item').length > 1) {
                item.remove();
            } else {
                alert('Minimal harus ada satu variasi produk!');
            }
        }
    });
</script>
