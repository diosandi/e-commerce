@extends('admin.layouts.main')

@section('css')
<style>
    .table td {
        vertical-align: middle;
    }
    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        align-items: center;
    }
</style>
@endsection

@section('container')
<div class="content-wrapper">
  <div class="card" style="border-radius: 15px; border: none; box-shadow: 0 4px 20px rgba(233, 30, 99, 0.1);">
    <div class="card-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
      <h3 style="color: #AD1457; margin-bottom: 8px; font-weight: 700;">
        <i class="mdi mdi-image-multiple me-2"></i>Banner Management
      </h3>
      <p class="text-subtitle" style="color: #AD1457; margin-bottom: 15px; opacity: 0.8;">Kelola semua banner promosi</p>

      <button class="btn" id="addBanner"
              style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%); color: white; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 3px 10px rgba(233, 30, 99, 0.3); transition: all 0.3s ease;"
              onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 5px 15px rgba(233, 30, 99, 0.4)'"
              onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 3px 10px rgba(233, 30, 99, 0.3)'">
        <i class="mdi mdi-plus me-2"></i>Tambah Banner
      </button>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped" id="bannersTable" style="border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <thead style="background: linear-gradient(135deg, #E91E63 0%, #F06292 100%);">
            <tr>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">No</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Judul</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Gambar</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Sub Judul</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Deskripsi</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Link/Anchor</th>
              <th style="color: white; font-weight: 600; padding: 15px; border: none;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($banners as $banner)
            <tr>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1; font-weight: 600; color: #E91E63;">{{ $loop->iteration }}</td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
                <strong>{{ $banner->title ?? 'Tanpa Judul' }}</strong>
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
                <img src="{{ asset('storage/' . $banner->image) }}" alt="Banner"
                     style="width: 100px; height: 60px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
                {{ Str::limit($banner->subtitle ?? 'Tanpa Sub Judul', 30) }}
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
                {{ Str::limit($banner->description ?? 'Tanpa Deskripsi', 40) }}
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1;">
                @if($banner->anchor)
                  <span class="badge" style="background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%); color: #1565C0; padding: 6px 12px; border-radius: 15px; font-weight: 600; font-size: 12px;">
                    <i class="mdi mdi-link me-1"></i>{{ Str::limit($banner->anchor, 20) }}
                  </span>
                @else
                  <span class="badge" style="background: linear-gradient(135deg, #F5F5F5 0%, #EEEEEE 100%); color: #757575; padding: 6px 12px; border-radius: 15px; font-weight: 600; font-size: 12px;">
                    <i class="mdi mdi-minus me-1"></i>Tanpa Link
                  </span>
                @endif
              </td>
              <td style="padding: 15px; border-bottom: 1px solid #E1E1E1; text-align: center; vertical-align: middle;">
                <div class="action-buttons">
                  <!-- Tombol Edit - Orange (Warning) -->
                  <button type="button" class="editBanner" data-id="{{ $banner->id }}" title="Edit Banner"
                          style="background: linear-gradient(135deg, #FF9800 0%, #FFB74D 100%); color: white; border: none; border-radius: 6px; padding: 8px 12px; margin-bottom: 8px; font-weight: 600; box-shadow: 0 2px 8px rgba(255, 152, 0, 0.3); transition: all 0.3s ease; display: block; width: 100%;"
                          onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(255, 152, 0, 0.4)'"
                          onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(255, 152, 0, 0.3)'">
                    <i class="mdi mdi-pencil me-1"></i>Edit
                  </button>

                  <!-- Tombol Delete - Red (Danger) -->
                  <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" style="width: 100%;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="deleteBanner" data-id="{{ $banner->id }}" title="Hapus Banner"
                            style="background: linear-gradient(135deg, #F44336 0%, #EF5350 100%); color: white; border: none; border-radius: 6px; padding: 8px 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(244, 67, 54, 0.3); transition: all 0.3s ease; display: block; width: 100%;"
                            onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(244, 67, 54, 0.4)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(244, 67, 54, 0.3)'">
                      <i class="mdi mdi-delete me-1"></i>Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="text-center" style="padding: 40px;">
                <div class="text-muted">
                  <i class="mdi mdi-image-off" style="font-size: 3rem;"></i>
                  <h5>Belum Ada Data Banner</h5>
                  <p>Banner akan muncul di sini setelah Anda menambahkannya</p>
                </div>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<div class="tampilBanner" style="display: none;"></div>
<div class="tampilEditBanner" style="display: none;"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // Tambah Banner
  $('#addBanner').click(function(){
    $.ajax({
      url: "{{ route('admin.banners.create') }}",
      success: function (response){
        $('.tampilBanner').html(response).show();
        $('#addBannerModal').modal('show');
      }
    });
  });

  // Edit Banner
  $('.editBanner').click(function () {
    var id = $(this).data('id');
    $.ajax({
        url: '/admin/banners/' + id + '/edit',
        success: function (response) {
            $('.tampilEditBanner').html(response).show();
            $('#editBannerModal').modal('show');
        }
    });
});

  // Hapus Banner
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $('.deleteBanner').click(function (e) { 
    e.preventDefault(); 
    var id = $(this).data('id'); 
    const form = this.closest('form'); 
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
</script>
@endsection