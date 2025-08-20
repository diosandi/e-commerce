<nav class="sidebar sidebar-offcanvas admin-sidebar" id="sidebar">
  <ul class="nav">
    <div class="nav-item">
      <a class="nav-link {{ Request::is('admin/home') ? 'active' : '' }}" href="/admin/home">
        <i class="mdi mdi-speedometer menu-icon" ></i>
        <span class="menu-title">Dashboard</span>
      </a>
    </div>
    <div class="nav-item">
      <a class="nav-link {{ Request::is('admin/Product/*') ? 'active' : '' }}" href="/admin/Product/index">
        <i class="mdi mdi-table menu-icon"></i>
        <span class="menu-title">Management Product</span>
      </a>
    </div>
    <div class="nav-item">
      <a class="nav-link {{ Request::is('admin/orders*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
        <i class="mdi mdi-clipboard-outline menu-icon"></i>
        <span class="menu-title">Order Management</span>
      </a>
    </div>
    <div class="nav-item">
      <a class="nav-link {{ Request::is('admin/payments*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}">
        <i class="mdi mdi-cash-multiple menu-icon"></i>
        <span class="menu-title">Payment Management</span>
      </a>
    </div>
    <div class="nav-item">
      <a class="nav-link {{ Request::is('admin/banners/*') ? 'active' : '' }}" href="/admin/banners/index">
        <i class="mdi mdi-image-plus menu-icon"></i>
        <span class="menu-title">Banner Management</span>
      </a>
    </div>
    <div class="nav-item">
      <a class="nav-link {{ Request::is('admin/users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
          <i class="mdi mdi-account-multiple menu-icon"></i>
          <span class="menu-title">User Management</span>
      </a>
    </div>
    <div class="nav-item">
      <a class="nav-link {{ Request::is('admin/reviews*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">
          <i class="mdi mdi-star menu-icon"></i>
          <span class="menu-title">Review Management</span>
      </a>
    </div>
  </ul>
</nav>
