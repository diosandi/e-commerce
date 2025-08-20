<div class="modal fade" id="addBannerModal" tabindex="-1" aria-labelledby="addBannerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(233, 30, 99, 0.2);">
            <div class="modal-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                <h5 class="modal-title" id="addBannerModalLabel" style="color: #AD1457; font-weight: 700; margin: 0;">
                    <i class="mdi mdi-image-plus me-2"></i>Tambah Banner Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        style="background: none; border: none; font-size: 1.5rem; color: #AD1457; opacity: 0.8;"
                        onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'"></button>
            </div>
            <div class="modal-body" style="padding: 25px;">
                <form id="createBannerForm" action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-format-title me-1"></i>Judul Banner (Opsional)
                                </label>
                                <input type="text" name="title" id="title" class="form-control"
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="Masukkan judul banner"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="subtitle" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-format-text me-1"></i>Sub Judul (Opsional)
                                </label>
                                <input type="text" name="subtitle" id="subtitle" class="form-control"
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="Masukkan sub judul banner"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label" style="color: #AD1457; font-weight: 600;">
                            <i class="mdi mdi-image me-1"></i>Gambar Banner <span style="color: #F44336;">*</span>
                        </label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*" required
                               style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                               onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                               onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                        <small class="text-muted">Format yang didukung: JPG, PNG, GIF. Maksimal 2MB.</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label" style="color: #AD1457; font-weight: 600;">
                            <i class="mdi mdi-text me-1"></i>Deskripsi (Opsional)
                        </label>
                        <textarea name="description" id="description" class="form-control" rows="3"
                                  style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                  placeholder="Masukkan deskripsi banner"
                                  onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                  onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'"></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="anchor" class="form-label" style="color: #AD1457; font-weight: 600;">
                            <i class="mdi mdi-link me-1"></i>Link/Anchor Tujuan (Opsional)
                        </label>
                        <input type="text" name="anchor" id="anchor" class="form-control"
                               style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                               placeholder="#categories atau https://example.com"
                               onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                               onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                        <small class="text-muted">Contoh: #categories, #products, atau URL lengkap</small>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn" data-bs-dismiss="modal"
                                style="background: linear-gradient(135deg, #F5F5F5 0%, #EEEEEE 100%); color: #757575; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600;">
                            <i class="mdi mdi-close me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn"
                                style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 3px 10px rgba(233, 30, 99, 0.3);">
                            <i class="mdi mdi-content-save me-1"></i>Simpan Banner
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
