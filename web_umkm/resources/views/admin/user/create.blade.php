<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(233, 30, 99, 0.2);">
            <div class="modal-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                <h5 class="modal-title" id="addUserModalLabel" style="color: #AD1457; font-weight: 700; margin: 0;">
                    <i class="mdi mdi-account-plus me-2"></i>Tambah User Baru
                </h5>
                <p class="text-subtitle" style="color: #AD1457; margin-bottom: 0; opacity: 0.8; font-size: 14px;">Tambahkan pengguna baru ke sistem</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        style="background: none; border: none; font-size: 1.5rem; color: #AD1457; opacity: 0.8;"
                        onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'"></button>
            </div>
            <div class="modal-body" style="padding: 25px;">
                <form id="createUserForm" action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-account me-1"></i>Nama Lengkap <span style="color: #F44336;">*</span>
                                </label>
                                <input type="text" name="name" id="name" class="form-control" autocomplete="name" required
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="Masukkan nama lengkap"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                                <small id="nameError" class="text-danger d-none">Nama sudah digunakan.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-email me-1"></i>Email <span style="color: #F44336;">*</span>
                                </label>
                                <input type="email" name="email" id="email" class="form-control" autocomplete="email" required
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="contoh@email.com"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                                <small id="emailError" class="text-danger d-none">Email sudah digunakan.</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="no_hp" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-phone me-1"></i>No Handphone <span style="color: #F44336;">*</span>
                                </label>
                                <input type="text" name="no_hp" id="no_hp" class="form-control" pattern="\d{10,13}" minlength="10" maxlength="13" autocomplete="tel" required
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="08xxxxxxxxxx"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                                <small id="noHpError" class="text-danger d-none">Nomor handphone sudah digunakan.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="level" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-shield-account me-1"></i>Role <span style="color: #F44336;">*</span>
                                </label>
                                <select name="level" id="level" class="form-control" autocomplete="off" required
                                        style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                        onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                        onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                                    <option value="User">User</option>
                                    <option value="Admin">Admin</option>
                                    <option value="SuperAdmin">Super Admin</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-lock me-1"></i>Password <span style="color: #F44336;">*</span>
                                </label>
                                <input type="password" name="password" id="password" class="form-control" autocomplete="new-password" minlength="8" maxlength="12" required
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="Minimal 8 karakter"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label" style="color: #AD1457; font-weight: 600;">
                                    <i class="mdi mdi-lock-check me-1"></i>Konfirmasi Password <span style="color: #F44336;">*</span>
                                </label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" autocomplete="new-password" minlength="8" maxlength="12" required
                                       style="border: 2px solid #F8BBD9; border-radius: 8px; padding: 12px; transition: all 0.3s ease;"
                                       placeholder="Ulangi password"
                                       onfocus="this.style.borderColor='#E91E63'; this.style.boxShadow='0 0 0 0.2rem rgba(233, 30, 99, 0.25)'"
                                       onblur="this.style.borderColor='#F8BBD9'; this.style.boxShadow='none'">
                                <small id="passwordError" class="text-danger d-none">Password dan Konfirmasi Password tidak cocok.</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn" data-bs-dismiss="modal"
                                style="background: linear-gradient(135deg, #F5F5F5 0%, #EEEEEE 100%); color: #757575; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600;">
                            <i class="mdi mdi-close me-1"></i>Batal
                        </button>
                        <button type="submit" id="submitButton" class="btn"
                                style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 3px 10px rgba(233, 30, 99, 0.3);">
                            <i class="mdi mdi-content-save me-1"></i>Simpan User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('createUserForm').addEventListener('submit', function (e) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password_confirmation').value;
        const passwordError = document.getElementById('passwordError');

        if (password !== confirmPassword) {
            e.preventDefault(); // Mencegah form dikirim
            passwordError.classList.remove('d-none'); // Tampilkan pesan error
        } else {
            passwordError.classList.add('d-none'); // Sembunyikan pesan error jika cocok
        }
    });

    // Validasi Nama, Email, dan No HP menggunakan AJAX
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const noHpInput = document.getElementById('no_hp');
    const submitButton = document.getElementById('submitButton');

    nameInput.addEventListener('blur', function () {
        validateField('name', nameInput.value, 'nameError');
    });

    emailInput.addEventListener('blur', function () {
        validateField('email', emailInput.value, 'emailError');
    });

    noHpInput.addEventListener('blur', function () {
        validateField('no_hp', noHpInput.value, 'noHpError');
    });

    function validateField(field, value, errorElementId) {
        const errorElement = document.getElementById(errorElementId);

        fetch(`/validate-${field}?value=${value}`)
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    errorElement.classList.remove('d-none'); // Tampilkan pesan error
                    submitButton.disabled = true; // Nonaktifkan tombol submit
                } else {
                    errorElement.classList.add('d-none'); // Sembunyikan pesan error
                    submitButton.disabled = false; // Aktifkan tombol submit
                }
            });
    }
</script>