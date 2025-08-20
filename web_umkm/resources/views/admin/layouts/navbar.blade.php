<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row admin-navbar">
    <div class="navbar-brand-wrapper d-flex justify-content-center">
      <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">
        <a class="navbar-brand brand-logo" href="{{ route('admin.home') }}" style="color: rgb(0, 0, 0)">JH PORIS ADMIN</a>
        <a class="navbar-brand brand-logo-mini" href="index.html"></a>
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="mdi mdi-sort-variant" style="color: rgb(0, 0, 0)"></span>
        </button>
      </div>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
      <ul class="navbar-nav navbar-nav-right">
        <!-- View Switch Dropdown -->
        <li class="nav-item dropdown me-3">
          <a class="nav-link dropdown-toggle view-switch-btn" href="#" data-bs-toggle="dropdown" id="viewSwitchDropdown">
            <i class="mdi mdi-account-switch me-1"></i>
            <span class="d-none d-md-inline">View As</span>
          </a>
          <div class="dropdown-menu dropdown-menu-end view-switch-dropdown" aria-labelledby="viewSwitchDropdown">
            <h6 class="dropdown-header">
              <i class="mdi mdi-swap-horizontal me-2"></i>Switch View
            </h6>
            <a class="dropdown-item" href="{{ route('menuhome') }}" target="_blank">
              <div class="d-flex align-items-center">
                <div class="item-icon bg-success">
                  <i class="mdi mdi-storefront"></i>
                </div>
                <div class="item-content">
                  <h6 class="mb-0">Customer View</h6>
                  <small class="text-muted">View as customer (read-only)</small>
                </div>
              </div>
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="{{ route('admin.home') }}">
              <div class="d-flex align-items-center">
                <div class="item-icon bg-primary">
                  <i class="mdi mdi-view-dashboard"></i>
                </div>
                <div class="item-content">
                  <h6 class="mb-0">Admin Dashboard</h6>
                  <small class="text-muted">Back to admin panel</small>
                </div>
              </div>
            </a>
          </div>
        </li>
        <li class="nav-item nav-profile dropdown">
          <a class="nav-link dropdown-toggle profile-link" href="#" data-bs-toggle="dropdown" id="profileDropdown">
            <img src="{{asset('dashboard')}}/images/faces/face5.jpg" alt="profile" class="rounded-circle"/>
            <span class="nav-profile-name d-none d-md-inline">{{ auth()->user()->name }}</span>
            <span class="nav-profile-designation d-none d-lg-inline">{{ auth()->user()->role }}</span>
          </a>
          <div class="dropdown-menu dropdown-menu-end profile-dropdown" aria-labelledby="profileDropdown">
            <div class="dropdown-header">
              <div class="d-flex align-items-center">
                <img src="{{asset('dashboard')}}/images/faces/face5.jpg" alt="profile" class="rounded-circle me-2" style="width: 40px; height: 40px;">
                <div>
                  <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                  <small class="text-muted">{{ auth()->user()->role }}</small>
                </div>
              </div>
            </div>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="/logout">
              <div class="d-flex align-items-center">
                <div class="item-icon bg-danger">
                  <i class="mdi mdi-logout"></i>
                </div>
                <div class="item-content">
                  <h6 class="mb-0">Logout</h6>
                  <small class="text-muted">Sign out from admin panel</small>
                </div>
              </div>
            </a>
          </div>
        </li>
      </ul>
      <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
        <span class="mdi mdi-menu"></span>
      </button>
    </div>
</nav>