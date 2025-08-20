<div class="modal fade" id="editBannerModal" tabindex="-1" aria-labelledby="editBannerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(233, 30, 99, 0.2);">
            <div class="modal-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                <h5 class="modal-title" id="editBannerModalLabel" style="color: #AD1457; font-weight: 700; margin: 0;">
                    <i class="mdi mdi-image-edit me-2"></i>Edit Banner
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        style="background: none; border: none; font-size: 1.5rem; color: #AD1457; opacity: 0.8;"
                        onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'"></button>
            </div>
            <div class="modal-body" style="padding: 25px;">
                <form id="editBannerForm" action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_title" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-format-title me-1"></i>Judul Banner (Opsional)
                                </label>
                                <input type="text" name="title" id="edit_title" class="form-control" value="{{ $banner->title }}"
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="Masukkan judul banner"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_subtitle" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-format-text me-1"></i>Sub Judul (Opsional)
                                </label>
                                <input type="text" name="subtitle" id="edit_subtitle" class="form-control" value="{{ $banner->subtitle }}"
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="Masukkan sub judul banner"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_image" class="form-label" style="color: #AD1457; font-weight: 600;">
                            <i class="mdi mdi-image me-1"></i>Gambar Banner
                        </label>
                        <input type="file" name="image" id="edit_image" class="form-control" accept="image/*"
                               style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                               onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                               onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar. Format: JPG, PNG, GIF. Maksimal 2MB.</small>

                        @if($banner->image)
                        <div class="mt-3">
                            <label class="form-label" style="color: #AD1457; font-weight: 600;">
                                <i class="mdi mdi-image-outline me-1"></i>Gambar Saat Ini:
                            </label>
                            <div class="current-image-preview">
                                <img src="{{ asset('storage/' . $banner->image) }}" alt="Banner"
                                     style="width: 200px; height: 100px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border: 2px solid #F8BBD9;">
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="edit_description" class="form-label" style="color: #AD1457; font-weight: 600;">
                            <i class="mdi mdi-text me-1"></i>Deskripsi (Opsional)
                        </label>
                        <textarea name="description" id="edit_description" class="form-control" rows="3"
                                  style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                  placeholder="Masukkan deskripsi banner"
                                  onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                  onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">{{ $banner->description }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="edit_anchor" class="form-label" style="color: #AD1457; font-weight: 600;">
                            <i class="mdi mdi-link me-1"></i>Link/Anchor Tujuan (Opsional)
                        </label>
                        <input type="text" name="anchor" id="edit_anchor" class="form-control" value="{{ $banner->anchor }}"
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
                                style="background: linear-gradient(135deg, #FF9800 0%, #FFB74D 100%); color: white; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 3px 10px rgba(255, 152, 0, 0.3);">
                            <i class="mdi mdi-content-save me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>