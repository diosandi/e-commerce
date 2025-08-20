<div class="modal fade" id="editModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(233, 30, 99, 0.2);">
            <!-- Header dengan gradient pink soft -->
            <div class="modal-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                <h5 class="modal-title" id="staticBackdropLabel" style="color: #AD1457; font-weight: 700; margin: 0;">
                    <i class="mdi mdi-pencil-circle me-2"></i>{{$title}}
                </h5>
                <p class="text-subtitle" style="color: #AD1457; margin-bottom: 0; opacity: 0.8; font-size: 14px;">Edit informasi produk yang sudah ada</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        style="background: none; border: none; font-size: 1.5rem; color: #AD1457; opacity: 0.8;"
                        onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'"></button>
            </div>
        <form action="{{route('updateData', $data->id)}}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="modal-body" style="padding: 25px; background: #fafafa;">
                <!-- Info Alert -->
                <div class="alert" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border: 1px solid #E91E63; border-radius: 10px; margin-bottom: 25px;">
                    <div class="d-flex align-items-center">
                        <i class="mdi mdi-information" style="color: #E91E63; font-size: 20px; margin-right: 10px;"></i>
                        <span style="color: #AD1457; font-weight: 500;">Edit informasi produk sesuai kebutuhan</span>
                    </div>
                </div>

                <!-- Informasi Produk Section -->
                <div class="card mb-4" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                    <div class="card-header" style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); border-radius: 12px 12px 0 0; border: none; padding: 15px 20px;">
                        <h6 class="mb-0" style="color: white; font-weight: 600;">
                            <i class="mdi mdi-information-outline me-2"></i>Informasi Produk
                        </h6>
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        <div class="mb-3">
                            <label for="nama_produk" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                <i class="mdi mdi-tag me-1" style="color: #E91E63;"></i>Nama Produk
                            </label>
                            <input type="text" class="form-control" id="nama_produk" name="nama_produk" placeholder="Masukkan nama produk" value="{{ $data->nama_produk }}" required
                                   style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                   onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kategori" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                        <i class="mdi mdi-shape me-1" style="color: #E91E63;"></i>Kategori
                                    </label>
                                    <select class="form-select" id="kategori" name="kategori" required
                                            style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                            onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                            onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">
                                        <option value="">Pilih Kategori</option>
                                        <option value="sling bag" {{ $data->kategori === 'sling bag' ? 'selected' : '' }}>Sling bag</option>
                                        <option value="shoulder bag" {{ $data->kategori === 'shoulder bag' ? 'selected' : '' }}>Shoulder bag</option>
                                        <option value="dompet" {{ $data->kategori === 'dompet' ? 'selected' : '' }}>Dompet</option>
                                        <option value="backpack" {{ $data->kategori === 'backpack' ? 'selected' : '' }}>Backpack</option>
                                        <option value="jam tangan" {{ $data->kategori === 'jam tangan' ? 'selected' : '' }}>Jam Tangan</option>
                                        <option value="aksesoris" {{ $data->kategori == 'aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="harga" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                        <i class="mdi mdi-currency-usd me-1" style="color: #E91E63;"></i>Harga
                                    </label>
                                    <input type="text" class="form-control" id="harga" name="harga" placeholder="Contoh: 250.000" value="{{ $data->harga }}" required
                                           style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                           onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                           onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="model" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                        <i class="mdi mdi-cube-outline me-1" style="color: #E91E63;"></i>Model
                                    </label>
                                    <input type="text" class="form-control" id="model" name="model" placeholder="Model produk" value="{{ $data->model }}" required
                                           style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                           onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                           onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="berat" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                        <i class="mdi mdi-weight me-1" style="color: #E91E63;"></i>Berat
                                    </label>
                                    <input type="text" class="form-control" id="berat" name="berat" placeholder="Berat (g)" value="{{ $data->berat }}" required
                                           style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                           onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                           onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                <i class="mdi mdi-text me-1" style="color: #E91E63;"></i>Deskripsi
                            </label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi detail produk" required
                                      style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease; resize: vertical;"
                                      onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                      onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">{{$data->deskripsi}}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Variasi Produk Section -->
                <div id="warna-container">
                    @foreach($data->variations as $variation)
                    <div class="card mb-4 warna-item" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                        <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #F06292 0%, #EC407A 100%); border-radius: 12px 12px 0 0; border: none; padding: 15px 20px;">
                            <h6 class="mb-0" style="color: white; font-weight: 600;">
                                <i class="mdi mdi-palette me-2"></i>Variasi Produk
                            </h6>
                            <button type="button" class="btn btn-sm remove-warna" style="background: rgba(255,255,255,0.2); color: white; border: none; border-radius: 6px; padding: 6px 12px; font-weight: 600; transition: all 0.3s ease;"
                                    onmouseover="this.style.background='rgba(255,255,255,0.3)'"
                                    onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                                <i class="mdi mdi-delete me-1"></i>Hapus Variasi
                            </button>
                        </div>
                        <div class="card-body" style="padding: 20px;">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="hidden" name="variation_id[]" value="{{ $variation->id }}">
                                    <div class="mb-3">
                                        <label for="warna" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                            <i class="mdi mdi-palette me-1" style="color: #E91E63;"></i>Warna
                                        </label>
                                        <input type="text" class="form-control" name="warna[]" placeholder="Contoh: Hitam, Merah" value="{{ $variation->warna }}" required
                                               style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                               onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                               onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">
                                    </div>
                                    <div class="mb-3">
                                        <label for="stock" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                            <i class="mdi mdi-package-variant me-1" style="color: #E91E63;"></i>Stok
                                        </label>
                                        <input type="number" class="form-control" name="stock[]" placeholder="Jumlah stok" min="0" value="{{ $variation->stock }}" required
                                               style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                               onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                               onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">
                                    </div>
                                    <div class="mb-3">
                                        <label for="discount" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                            <i class="mdi mdi-percent me-1" style="color: #E91E63;"></i>Diskon (%)
                                        </label>
                                        <input type="number" class="form-control" name="discount[]" placeholder="0-100" value="{{ $variation->discount }}" min="0" max="100" required
                                               style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                               onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                               onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="foto" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                            <i class="mdi mdi-camera me-1" style="color: #E91E63;"></i>Foto Produk
                                        </label>
                                        <input type="file" class="form-control" name="foto[]" accept=".png, .jpg, .jpeg"
                                               style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                               onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                               onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">
                                        @if($variation->foto)
                                            <input type="hidden" name="foto_lama[]" value="{{ $variation->foto }}">
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/product/'.$variation->foto) }}" alt="{{ $variation->warna }}" class="img-thumbnail" style="max-height: 150px; border-radius: 8px; border: 2px solid #E1E1E1;">
                                            </div>
                                        @endif
                                        <div class="form-text" style="color: #666; font-size: 12px; margin-top: 5px;">
                                            <i class="mdi mdi-information-outline me-1"></i>Format: PNG, JPG, JPEG (Max: 2MB)
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mb-4 text-center">
                    <button type="button" id="add-warna" class="btn" style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 25px; padding: 12px 25px; font-weight: 600; box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3); transition: all 0.3s ease;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(233, 30, 99, 0.4)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(233, 30, 99, 0.3)'">
                        <i class="mdi mdi-plus-circle me-2"></i>Tambah Variasi
                    </button>
                </div>
            </div>
            <div class="modal-footer" style="background: #f8f9fa; border-top: 1px solid #E1E1E1; border-radius: 0 0 15px 15px; padding: 20px 25px;">
                <button type="button" class="btn" data-bs-dismiss="modal"
                        style="background: #6c757d; color: white; border: none; border-radius: 8px; padding: 12px 25px; font-weight: 600; margin-right: 10px; transition: all 0.3s ease;"
                        onmouseover="this.style.background='#5a6268'; this.style.transform='translateY(-1px)'"
                        onmouseout="this.style.background='#6c757d'; this.style.transform='translateY(0)'">
                    <i class="mdi mdi-close me-2"></i>Tutup
                </button>
                <button type="submit" class="btn"
                        style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 8px; padding: 12px 25px; font-weight: 600; box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3); transition: all 0.3s ease;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(233, 30, 99, 0.4)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(233, 30, 99, 0.3)'">
                    <i class="mdi mdi-content-save me-2"></i>Update Produk
                </button>
            </div>
        </form>
    </div>
</div>
</div>

<script>
    // Tambah Variasi Warna
    document.getElementById('add-warna').addEventListener('click', function() {
        const template = `
            <div class="card mb-4 warna-item" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #F06292 0%, #EC407A 100%); border-radius: 12px 12px 0 0; border: none; padding: 15px 20px;">
                    <h6 class="mb-0" style="color: white; font-weight: 600;">
                        <i class="mdi mdi-palette me-2"></i>Variasi Produk
                    </h6>
                    <button type="button" class="btn btn-sm remove-warna" style="background: rgba(255,255,255,0.2); color: white; border: none; border-radius: 6px; padding: 6px 12px; font-weight: 600; transition: all 0.3s ease;"
                            onmouseover="this.style.background='rgba(255,255,255,0.3)'"
                            onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                        <i class="mdi mdi-delete me-1"></i>Hapus Variasi
                    </button>
                </div>
                <div class="card-body" style="padding: 20px;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="warna" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                    <i class="mdi mdi-palette me-1" style="color: #E91E63;"></i>Warna
                                </label>
                                <input type="text" class="form-control" name="warna[]" placeholder="Contoh: Hitam, Merah" required
                                       style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">
                            </div>
                            <div class="mb-3">
                                <label for="stock" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                    <i class="mdi mdi-package-variant me-1" style="color: #E91E63;"></i>Stok
                                </label>
                                <input type="number" class="form-control" name="stock[]" placeholder="Jumlah stok" min="0" required
                                       style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">
                            </div>
                            <div class="mb-3">
                                <label for="discount" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                    <i class="mdi mdi-percent me-1" style="color: #E91E63;"></i>Diskon (%)
                                </label>
                                <input type="number" class="form-control" name="discount[]" placeholder="0-100" value="0" min="0" max="100" required
                                       style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="foto" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                    <i class="mdi mdi-camera me-1" style="color: #E91E63;"></i>Foto Produk
                                </label>
                                <input type="file" class="form-control" name="foto[]" accept=".png, .jpg, .jpeg" required
                                       style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; transition: all 0.3s ease;"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#E1E1E1'; this.style.boxShadow='none'">
                                <div class="form-text" style="color: #666; font-size: 12px; margin-top: 5px;">
                                    <i class="mdi mdi-information-outline me-1"></i>Format: PNG, JPG, JPEG (Max: 2MB)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        document.getElementById('warna-container').insertAdjacentHTML('beforeend', template);
    });

    // Hapus Variasi Warna yang Sudah Ada
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-warna') || e.target.closest('.remove-warna')) {
            const item = e.target.closest('.warna-item');
            if (document.querySelectorAll('.warna-item').length > 1) {
                item.remove();
            } else {
                alert('Minimal harus ada satu variasi produk!');
            }
        }
    });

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
        // Format nilai awal saat modal dibuka
        let value = hargaInput.value.replace(/\D/g, '');
        value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        hargaInput.value = value;

        // Pasang event listener untuk format real-time
        formatHargaInput(hargaInput);
        hargaInput.dataset.formatAttached = "true";
    }
});
</script>