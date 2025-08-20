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
    /* Search and filter styling */
    .form-control, .form-select {
        border: 2px solid #F8BBD9;
        border-radius: 8px;
        padding: 10px 15px;
        transition: all 0.3s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: #E91E63;
        box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25);
    }
</style>
@endsection

@section('container')
<div class="content-wrapper">
  <div class="card" style="border-radius: 15px; border: none; box-shadow: 0 4px 20px rgba(233, 30, 99, 0.1);">
    <div class="card-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
      <h3 style="color: #AD1457; margin-bottom: 8px; font-weight: 700;">
        <i class="mdi mdi-account-group me-2"></i>User Management
      </h3>
      <p class="text-subtitle" style="color: #AD1457; margin-bottom: 15px; opacity: 0.8;">Kelola semua pengguna sistem</p>
      <button class="btn" id="addUser"
              style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 3px 10px rgba(233, 30, 99, 0.3);">
        <i class="mdi mdi-plus me-1"></i>Tambah User
      </button>
    </div>
    <div class="card-body" style="padding: 25px;">
      <div class="table-responsive">
        <!-- Form Pencarian dan Filter -->
        <div class="row mb-4">
          <div class="col-md-4">
            <label class="form-label" style="color: #AD1457; font-weight: 600; margin-bottom: 8px;">
              <i class="mdi mdi-magnify me-1"></i>Pencarian
            </label>
            <input type="text" class="form-control" id="searchUser" placeholder="Cari nama, email, atau no HP..." value="{{ request('search') }}">
          </div>
          <div class="col-md-4">
            <label class="form-label" style="color: #AD1457; font-weight: 600; margin-bottom: 8px;">
              <i class="mdi mdi-filter me-1"></i>Filter Role
            </label>
            <select id="roleFilter" class="form-select">
              <option value="">Semua Role</option>
              <option value="SuperAdmin">Super Admin</option>
              <option value="Admin">Admin</option>
              <option value="User">User</option>
            </select>
          </div>
        </div>

        <div id="userTableContainer">
          <table class="table table-striped" id="userTable" style="margin-bottom: 0;">
            <thead style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%);">
              <tr>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">No</th>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">Nama</th>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">Email</th>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">No HP</th>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">Role</th>
                <th style="color: white; font-weight: 600; padding: 15px; border: none;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($user as $users)
              <tr style="border-bottom: 1px solid #F8BBD9;">
                <td style="padding: 15px; vertical-align: middle;">{{ $loop->iteration }}</td>
                <td style="padding: 15px; vertical-align: middle; font-weight: 600;">{{ $users->name }}</td>
                <td style="padding: 15px; vertical-align: middle;">{{ $users->email }}</td>
                <td style="padding: 15px; vertical-align: middle;">{{ $users->no_hp }}</td>
                <td style="padding: 15px; vertical-align: middle;">
                  @if($users->level == 'SuperAdmin')
                    <span class="badge" style="background: linear-gradient(135deg, #F44336 0%, #EF5350 100%); color: white; padding: 6px 12px; border-radius: 20px; font-weight: 600;">
                      <i class="mdi mdi-shield-crown me-1"></i>{{ $users->level }}
                    </span>
                  @elseif($users->level == 'Admin')
                    <span class="badge" style="background: linear-gradient(135deg, #FF9800 0%, #FFB74D 100%); color: white; padding: 6px 12px; border-radius: 20px; font-weight: 600;">
                      <i class="mdi mdi-shield-account me-1"></i>{{ $users->level }}
                    </span>
                  @else
                    <span class="badge" style="background: linear-gradient(135deg, #2196F3 0%, #64B5F6 100%); color: white; padding: 6px 12px; border-radius: 20px; font-weight: 600;">
                      <i class="mdi mdi-account me-1"></i>{{ $users->level }}
                    </span>
                  @endif
                </td>
                <td style="padding: 15px; vertical-align: middle;">
                  <div class="d-flex gap-2">
                    <button class="btn editUser" data-id="{{ $users->id }}" title="Edit user"
                            style="background: linear-gradient(135deg, #FF9800 0%, #FFB74D 100%); color: white; border: none; border-radius: 6px; padding: 8px 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(255, 152, 0, 0.3); transition: all 0.3s ease;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 15px rgba(255, 152, 0, 0.4)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(255, 152, 0, 0.3)'">
                      <i class="mdi mdi-pencil me-1"></i>Edit
                    </button>
                    <form action="{{ route('admin.users.destroy', $users->id) }}" method="POST" style="margin: 0;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn deleteUser" data-id="{{ $users->id }}" title="Hapus user"
                              style="background: linear-gradient(135deg, #F44336 0%, #EF5350 100%); color: white; border: none; border-radius: 6px; padding: 8px 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(244, 67, 54, 0.3); transition: all 0.3s ease;"
                              onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 15px rgba(244, 67, 54, 0.4)'"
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
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Placeholder -->
<div class="tampilUser" style="display: none;"></div>
<div class="tampilEditUser" style="display: none;"></div>

@endsection

@section('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let typingTimer;
    const doneTypingInterval = 500;
    let dataTable;

    // Inisialisasi DataTable dengan pengecekan
    function initializeDataTable() {
        const tableElement = document.getElementById('userTable');
        if (!tableElement) return;

        if (dataTable) {
            dataTable.destroy();
        }

        try {
            dataTable = $('#userTable').DataTable({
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
                dom: '<"row"<"col-md-6"l><"col-md-6"f>>rtip'
            });
        } catch (error) {
            console.error('Error initializing DataTable:', error);
        }
    }

    // Fungsi untuk memuat data user dengan pengecekan
    function loadUsers() {
        const searchInput = document.getElementById('searchUser');
        const roleSelect = document.getElementById('roleFilter');
        
        if (!searchInput || !roleSelect) return;

        const search = searchInput.value;
        const role = roleSelect.value;
        
        $.ajax({
            url: "{{ route('admin.users.index') }}",
            type: "GET",
            data: {
                search: search,
                level: role
            },
            success: function(response) {
                const container = document.getElementById('userTableContainer');
                if (!container) return;

                try {
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = response;
                    const newContent = tempDiv.querySelector('#userTableContainer');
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
        // Add User handler
        const addButton = document.getElementById('addUser');
        if (addButton) {
            addButton.addEventListener('click', function() {
                $.ajax({
                    url: "{{ route('admin.users.create') }}",
                    success: function (response) {
                        $('.tampilUser').html(response).show();
                        $('#addUserModal').modal('show');
                    }
                });
            });
        }

        // Edit buttons handler
        document.querySelectorAll('.editUser').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.getAttribute('data-id');
                
                $.ajax({
                    type: "GET",
                    url: "{{ route('admin.users.edit', ':id') }}".replace(':id', id),
                    success: function(response) {
                        $('.tampilEditUser').html(response).show();
                        $('#editUserModal').modal('show');
                    }
                });
            });
        });

        // Delete buttons handler
        document.querySelectorAll('.deleteUser').forEach(button => {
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
    }

    // Search input handler
    const searchInput = document.getElementById('searchUser');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(loadUsers, doneTypingInterval);
        });
    }

    // Role filter handler
    const roleFilter = document.getElementById('roleFilter');
    if (roleFilter) {
        roleFilter.addEventListener('change', loadUsers);
    }

    // Initialize on page load
    initializeDataTable();
    initializeEventHandlers();
});
</script>
@endsection