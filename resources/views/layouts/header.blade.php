@php
  $mitraUser = auth('mitra')->user();
  $webUser = auth('web')->user();
  $akun = $mitraUser ?: $webUser;
  $isMitra = (bool) $mitraUser;

  $brandUrl = $isMitra ? route('mitra.dashboard') : route('home.index');
  $namaAkun = $akun->name ?? 'Tamu';
  $peranAkun = $isMitra ? ($akun->toko ?? 'Mitra') : 'Pelanggan';
  $notifUrl = $isMitra ? route('orders_mitra.index') : route('user.order.index');

  $avatarPath = $isMitra ? ($akun->logo ?? null) : ($akun->profile ?? null);
  $avatar = asset('assets/images/profile/user-1.jpg');
  if ($avatarPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($avatarPath)) {
      $avatar = asset('storage/' . $avatarPath);
  }
@endphp
<!--  Header Start -->
<header class="app-header">
  <nav class="navbar navbar-expand-lg navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item d-block d-xl-none">
        <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
          <i class="ti ti-menu-2"></i>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link nav-icon-hover" href="{{ $akun ? $notifUrl : 'javascript:void(0)' }}" title="Pesanan">
          <i class="ti ti-bell-ringing"></i>
          <div class="notification bg-primary rounded-circle"></div>
        </a>
      </li>
    </ul>
    <div class="px-0 navbar-collapse justify-content-end" id="navbarNav">
      <ul class="flex-row navbar-nav ms-auto align-items-center justify-content-end">
        <a href="{{ $brandUrl }}" class="text-dark fw-semibold">
          {{ $akun ? 'Halo, ' . $namaAkun : 'Selaras' }}
        </a>
        <li class="nav-item dropdown">
          <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
            aria-expanded="false">
            <img src="{{ $avatar }}" alt="{{ $namaAkun }}" width="35" height="35" class="rounded-circle">
          </a>
          <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
            <div class="message-body">
              @if ($akun)
                <div class="px-3 py-2">
                  <h6 class="mb-0 fw-semibold fs-4">{{ $namaAkun }}</h6>
                  <span class="fs-3 text-muted">{{ $peranAkun }}</span>
                </div>
                <div class="dropdown-divider"></div>

                @if ($isMitra)
                  <a href="{{ route('accounts_mitra.index') }}" class="gap-2 d-flex align-items-center dropdown-item">
                    <i class="ti ti-user fs-6"></i>
                    <p class="mb-0 fs-3">Profil Toko</p>
                  </a>
                  <a href="{{ route('mitra_rekening.index') }}" class="gap-2 d-flex align-items-center dropdown-item">
                    <i class="ti ti-wallet fs-6"></i>
                    <p class="mb-0 fs-3">Rekening</p>
                  </a>
                  <a href="{{ route('iklans_mitra.index') }}" class="gap-2 d-flex align-items-center dropdown-item">
                    <i class="ti ti-file-analytics fs-6"></i>
                    <p class="mb-0 fs-3">Iklan</p>
                  </a>
                @else
                  <a href="{{ route('home.index') }}" class="gap-2 d-flex align-items-center dropdown-item">
                    <i class="ti ti-home fs-6"></i>
                    <p class="mb-0 fs-3">Home</p>
                  </a>
                  <a href="{{ route('user.cart') }}" class="gap-2 d-flex align-items-center dropdown-item">
                    <i class="ti ti-shopping-cart fs-6"></i>
                    <p class="mb-0 fs-3">Keranjang</p>
                  </a>
                  <a href="{{ route('user.order.index') }}" class="gap-2 d-flex align-items-center dropdown-item">
                    <i class="ti ti-receipt fs-6"></i>
                    <p class="mb-0 fs-3">Pesanan</p>
                  </a>
                  <a href="{{ route('user.transaksi') }}" class="gap-2 d-flex align-items-center dropdown-item">
                    <i class="ti ti-coin fs-6"></i>
                    <p class="mb-0 fs-3">Transaksi</p>
                  </a>
                  <a href="{{ route('user.profile.edit') }}" class="gap-2 d-flex align-items-center dropdown-item">
                    <i class="ti ti-user fs-6"></i>
                    <p class="mb-0 fs-3">Profile</p>
                  </a>
                @endif

                <form action="{{ route('logout') }}" method="post" class="d-block">
                  @csrf
                  <button type="submit" class="mx-3 mt-2 btn btn-outline-primary">Logout</button>
                </form>
              @else
                <a href="{{ route('login') }}" class="gap-2 d-flex align-items-center dropdown-item">
                  <i class="ti ti-login fs-6"></i>
                  <p class="mb-0 fs-3">Login</p>
                </a>
              @endif
            </div>
          </div>
        </li>
      </ul>
    </div>
  </nav>
</header>
<!--  Header End -->
