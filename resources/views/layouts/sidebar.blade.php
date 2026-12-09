@php
  $isMitraNav = auth('mitra')->check();
  $navHome = $isMitraNav ? route('mitra.dashboard') : route('home.index');
@endphp
<!-- Sidebar Start -->
<aside class="left-sidebar">
  <!-- Sidebar scroll-->
  <div>
    <div class="brand-logo d-flex align-items-center justify-content-between">
      <a href="{{ $navHome }}" class="mt-4 text-nowrap logo-img">
        <img src="{{ asset('assets/images/logos/Selaras (1).png') }}" width="150" alt="" />
      </a>
      <div class="cursor-pointer close-btn d-xl-none d-block sidebartoggler" id="sidebarCollapse">
        <i class="ti ti-x fs-8"></i>
      </div>
    </div>
    <!-- Sidebar navigation-->
    <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
      @auth('mitra')
        <ul id="sidebarnav">
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Home</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('mitra.dashboard') ? 'active selected' : '' }}" href="{{ route('mitra.dashboard') }}" aria-expanded="false">
              <span>
                <i class="ti ti-layout-dashboard"></i>
              </span>
              <span class="hide-menu">Dashboard</span>
            </a>
          </li>
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Management</span>
          </li>
          <li class="sidebar-item {{ request()->routeIs('products_mitra.*') ? 'active selected' : '' }}">
            <a class="sidebar-link" href="{{ route('products_mitra.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-shopping-cart"></i>
              </span>
              <span class="hide-menu">Products</span>
            </a>
          </li>
          <li class="sidebar-item {{ request()->routeIs('orders_mitra.*') ? 'active selected' : '' }}">
            <a class="sidebar-link" href="{{ route('orders_mitra.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-receipt"></i>
              </span>
              <span class="hide-menu">Orders</span>
            </a>
          </li>
          <li class="sidebar-item {{ request()->routeIs('transactions_mitra.*') ? 'active selected' : '' }}">
            <a class="sidebar-link" href="{{ route('transactions_mitra.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-coin"></i>
              </span>
              <span class="hide-menu">Transaksi</span>
            </a>
          </li>
          <li class="sidebar-item {{ request()->routeIs('mitra_penarikan.*') ? 'active selected' : '' }}">
            <a class="sidebar-link" href="{{ route('mitra_penarikan.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-file-dollar"></i>
              </span>
              <span class="hide-menu">Penarikan</span>
            </a>
          </li>
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Profil</span>
          </li>
          <li class="sidebar-item {{ request()->routeIs('accounts_mitra.*') ? 'active selected' : '' }}">
            <a class="sidebar-link" href="{{ route('accounts_mitra.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-user"></i>
              </span>
              <span class="hide-menu">Profil Toko</span>
            </a>
          </li>
          <li class="sidebar-item {{ request()->routeIs('mitra_rekening.*') ? 'active selected' : '' }}">
            <a class="sidebar-link" href="{{ route('mitra_rekening.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-wallet"></i>
              </span>
              <span class="hide-menu">Rekening</span>
            </a>
          </li>
          <li class="sidebar-item {{ request()->routeIs('iklans_mitra.*') ? 'active selected' : '' }}">
            <a class="sidebar-link" href="{{ route('iklans_mitra.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-file-analytics"></i>
              </span>
              <span class="hide-menu">Iklan</span>
            </a>
          </li>
        </ul>
      @endauth
      @auth('web')
        <ul id="sidebarnav">
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Menu</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('home.index') ? 'active selected' : '' }}" href="{{ route('home.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-layout-dashboard"></i>
              </span>
              <span class="hide-menu">Home</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('user.product') ? 'active selected' : '' }}" href="{{ route('user.product') }}" aria-expanded="false">
              <span>
                <i class="ti ti-menu"></i>
              </span>
              <span class="hide-menu">Product</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('user.cart') ? 'active selected' : '' }}" href="{{ route('user.cart') }}" aria-expanded="false">
              <span>
                <i class="ti ti-shopping-cart"></i>
              </span>
              <span class="hide-menu">Cart</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('user.order.index') ? 'active selected' : '' }}" href="{{ route('user.order.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-receipt"></i>
              </span>
              <span class="hide-menu">Order</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('user.transaksi') ? 'active selected' : '' }}" href="{{ route('user.transaksi') }}" aria-expanded="false">
              <span>
                <i class="ti ti-coin"></i>
              </span>
              <span class="hide-menu">Transaksi</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('user.profile.*') ? 'active selected' : '' }}" href="{{ route('user.profile.edit') }}" aria-expanded="false">
              <span>
                <i class="ti ti-user"></i>
              </span>
              <span class="hide-menu">Profile</span>
            </a>
          </li>
        </ul>
      @endauth
      <div class="mt-5 rounded unlimited-access hide-menu bg-light-primary position-relative mb-7">
        <div class="d-flex">
          <div class="unlimited-access-title me-3">
            @if ($isMitraNav)
              <h6 class="mb-6 fw-semibold fs-4 text-dark w-85">Kelola Toko Anda</h6>
              <a href="{{ route('accounts_mitra.index') }}" class="btn btn-dark fs-2 fw-semibold lh-sm">Pengaturan Toko</a>
            @else
              <h6 class="mb-6 fw-semibold fs-4 text-dark w-85">Jadi Mitra Selaras</h6>
              <a href="{{ route('mitra.registrasi') }}" class="btn btn-dark fs-2 fw-semibold lh-sm">Daftar Sekarang</a>
            @endif
          </div>
          <div class="unlimited-access-img">
            <img src="{{ asset('assets/images/backgrounds/rocket.png') }}" alt="" class="img-fluid">
          </div>
        </div>
      </div>
    </nav>
    <!-- End Sidebar navigation -->
  </div>
  <!-- End Sidebar scroll-->
</aside>
<!--  Sidebar End -->