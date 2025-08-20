<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(233, 30, 99, 0.2);">
            <div class="modal-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                <h5 class="modal-title" id="editUserModalLabel" style="color: #AD1457; font-weight: 700; margin: 0;">
                    <i class="mdi mdi-account-edit me-2"></i>Edit User
                </h5>
                <p class="text-subtitle" style="color: #AD1457; margin-bottom: 0; opacity: 0.8; font-size: 14px;">Edit informasi pengguna yang sudah ada</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        style="background: none; border: none; font-size: 1.5rem; color: #AD1457; opacity: 0.8;"
                        onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'"></button>
            </div>
            <div class="modal-body" style="padding: 25px;">
                <form id="editUserForm" action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_name" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-account me-1"></i>Nama Lengkap <span style="color: #F44336;">*</span>
                                </label>
                                <input type="text" name="name" id="edit_name" class="form-control" value="{{ $user->name }}" required
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="Masukkan nama lengkap"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_email" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-email me-1"></i>Email <span style="color: #F44336;">*</span>
                                </label>
                                <input type="email" name="email" id="edit_email" class="form-control" value="{{ $user->email }}" required
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="contoh@email.com"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_no_hp" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-phone me-1"></i>No Handphone <span style="color: #F44336;">*</span>
                                </label>
                                <input type="text" name="no_hp" id="edit_no_hp" class="form-control" value="{{ $user->no_hp }}" required
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="08xxxxxxxxxx"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                                @error('no_hp')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_level" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-shield-account me-1"></i>Role <span style="color: #F44336;">*</span>
                                </label>
                                <select name="level" id="edit_level" class="form-control" required
                                        style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                        onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                        onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                                    <option value="User" {{ $user->level == 'User' ? 'selected' : '' }}>User</option>
                                    <option value="Admin" {{ $user->level == 'Admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="SuperAdmin" {{ $user->level == 'SuperAdmin' ? 'selected' : '' }}>Super Admin</option>
                                </select>
                                @error('level')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_password" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-lock me-1"></i>Password (Opsional)
                                </label>
                                <input type="password" name="password" id="edit_password" class="form-control"
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="Kosongkan jika tidak ingin mengubah"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="edit_password_confirmation" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-lock-check me-1"></i>Konfirmasi Password
                                </label>
                                <input type="password" name="password_confirmation" id="edit_password_confirmation" class="form-control"
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="Ulangi password baru"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                                @error('password_confirmation')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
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