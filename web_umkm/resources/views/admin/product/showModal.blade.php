<div class="modal fade" id="showModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(233, 30, 99, 0.2);">
            <!-- Header dengan gradient pink soft -->
            <div class="modal-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                <h5 class="modal-title" id="staticBackdropLabel" style="color: #AD1457; font-weight: 700; margin: 0;">
                    <i class="mdi mdi-eye-circle me-2"></i>{{ $title }}
                </h5>
                <p class="text-subtitle" style="color: #AD1457; margin-bottom: 0; opacity: 0.8; font-size: 14px;">Detail lengkap informasi produk</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        style="background: none; border: none; font-size: 1.5rem; color: #AD1457; opacity: 0.8;"
                        onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'"></button>
            </div>
            <div class="modal-body" style="padding: 25px; background: #fafafa;">
                <!-- Info Alert -->
                <div class="alert" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border: 1px solid #E91E63; border-radius: 10px; margin-bottom: 25px;">
                    <div class="d-flex align-items-center">
                        <i class="mdi mdi-information" style="color: #E91E63; font-size: 20px; margin-right: 10px;"></i>
                        <span style="color: #AD1457; font-weight: 500;">Informasi detail produk dalam mode tampilan</span>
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
                            <input type="text" class="form-control" id="nama_produk" value="{{ $data->nama_produk }}" readonly
                                   style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; background: #f8f9fa; color: #495057;">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kategori" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                        <i class="mdi mdi-shape me-1" style="color: #E91E63;"></i>Kategori
                                    </label>
                                    <input type="text" class="form-control" id="kategori" value="{{ $data->kategori }}" readonly
                                           style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; background: #f8f9fa; color: #495057;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="harga" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                        <i class="mdi mdi-currency-usd me-1" style="color: #E91E63;"></i>Harga
                                    </label>
                                    <input type="text" class="form-control" id="harga" value="Rp{{ number_format($data->harga, 0, ',', '.') }}" readonly
                                           style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; background: #f8f9fa; color: #495057;">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="model" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                        <i class="mdi mdi-cube-outline me-1" style="color: #E91E63;"></i>Model
                                    </label>
                                    <input type="text" class="form-control" id="model" value="{{ $data->model }}" readonly
                                           style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; background: #f8f9fa; color: #495057;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="berat" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                        <i class="mdi mdi-weight me-1" style="color: #E91E63;"></i>Berat
                                    </label>
                                    <input type="text" class="form-control" id="berat" value="{{ $data->berat }} G" readonly
                                           style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; background: #f8f9fa; color: #495057;">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                <i class="mdi mdi-text me-1" style="color: #E91E63;"></i>Deskripsi
                            </label>
                            <textarea class="form-control" id="deskripsi" rows="3" readonly
                                      style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; background: #f8f9fa; color: #495057; resize: none;">{{ $data->deskripsi }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Variasi Produk Section -->
                @foreach($data->variations as $index => $variation)
                <div class="card mb-4" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                    <div class="card-header" style="background: linear-gradient(135deg, #F06292 0%, #EC407A 100%); border-radius: 12px 12px 0 0; border: none; padding: 15px 20px;">
                        <h6 class="mb-0" style="color: white; font-weight: 600;">
                            <i class="mdi mdi-palette me-2"></i>Variasi {{ $index + 1 }} - {{ $variation->warna }}
                        </h6>
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="warna" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                        <i class="mdi mdi-palette me-1" style="color: #E91E63;"></i>Warna
                                    </label>
                                    <input type="text" class="form-control" id="warna" value="{{ $variation->warna }}" readonly
                                           style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; background: #f8f9fa; color: #495057;">
                                </div>
                                <div class="mb-3">
                                    <label for="stock" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                        <i class="mdi mdi-package-variant me-1" style="color: #E91E63;"></i>Stok
                                    </label>
                                    <input type="text" class="form-control" id="stock" value="{{ $variation->stock }} pcs" readonly
                                           style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; background: #f8f9fa; color: #495057;">
                                </div>
                                <div class="mb-3">
                                    <label for="discount" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                        <i class="mdi mdi-percent me-1" style="color: #E91E63;"></i>Diskon
                                    </label>
                                    <input type="text" class="form-control" id="discount" value="{{ $variation->discount }}%" readonly
                                           style="border: 2px solid #E1E1E1; border-radius: 8px; padding: 12px 15px; background: #f8f9fa; color: #495057;">
                                    @if($variation->discount > 0)
                                    <div class="mt-2 p-2" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 6px; border: 1px solid #E91E63;">
                                        <small style="color: #AD1457; font-weight: 600;">
                                            <i class="mdi mdi-tag me-1"></i>Harga setelah diskon: Rp {{ number_format($variation->getDiscountedPrice(), 0, ',', '.') }}
                                        </small>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="foto" class="form-label" style="color: #424242; font-weight: 600; margin-bottom: 8px;">
                                        <i class="mdi mdi-camera me-1" style="color: #E91E63;"></i>Foto Produk
                                    </label>
                                    <div class="text-center">
                                        <img src="{{ asset('storage/product/'.$variation->foto) }}" alt="{{ $variation->warna }}"
                                             style="width: 200px; height: 200px; object-fit: cover; border-radius: 12px; border: 3px solid #E1E1E1; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="modal-footer" style="background: #f8f9fa; border-top: 1px solid #E1E1E1; border-radius: 0 0 15px 15px; padding: 20px 25px;">
                <button type="button" class="btn" data-bs-dismiss="modal"
                        style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 8px; padding: 12px 25px; font-weight: 600; box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3); transition: all 0.3s ease;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(233, 30, 99, 0.4)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(233, 30, 99, 0.3)'">
                    <i class="mdi mdi-close me-2"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>