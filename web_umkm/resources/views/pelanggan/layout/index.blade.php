<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jims Honey Poris | {{$title}}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('css/custome.css')}}">
    {{-- <link rel="stylesheet" href="{{asset('js/custome.css')}}"> --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  </head>
  <body>
    <main>
        <header>
         @include('pelanggan.layout.navbar')
        </header>

        <!-- Admin Mode Indicator -->
        @auth
        @if(in_array(auth()->user()->level, ['Admin', 'SuperAdmin']))
        <div class="alert alert-warning alert-dismissible fade show mx-3 mb-0" role="alert" style="border-radius: 0 0 16px 16px; border-top: none;">
            <div class="d-flex align-items-center">
                <i class="mdi mdi-account-supervisor-circle me-2 fs-4"></i>
                <div class="flex-grow-1">
                    <strong>Admin Mode Aktif</strong>
                    <p class="mb-0 small">Anda sedang melihat sebagai customer. Fitur keranjang, checkout, dan pembayaran dinonaktifkan untuk menjaga integritas data.</p>
                </div>
                <div class="ms-3">
                    <a href="{{ route('admin.home') }}" class="btn btn-sm btn-primary">
                        <i class="mdi mdi-view-dashboard"></i> Kembali ke Admin
                    </a>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        @endauth

        <section>
          <div class="container">
            @yield('content')
          </div>
        </section>
        <footer>
           @include('pelanggan.layout.footer')
        </footer>
    </main>
    @include('sweetalert::alert')

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Custom Scripts -->
    @yield('scripts')

    {{-- <script src="{{ asset('js/custom.js') }}"></script> --}}
  </body>
</html>