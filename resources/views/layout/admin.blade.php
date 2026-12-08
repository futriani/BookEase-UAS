<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin BookEase</title>

  <!-- SEO Optimization -->
  <meta name="description" content="BookEase - Sistem Informasi Peminjaman Buku Perpustakaan">
  <meta name="author" content="BookEase">
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('assetsAdmin/images/favicon.ico') }}">
  
  <!-- Local Third-Party Libraries (100% Offline Compatible) -->
  <link rel="stylesheet" href="{{asset ('assetsAdmin/libs/bootstrap/css/bootstrap.min.css')}}">
  <link rel="stylesheet" href="{{asset ('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset ('assetsAdmin/libs/apexcharts/apexcharts.css') }}">
  <link rel="stylesheet" href="{{ asset ('assetsAdmin/libs/flatpickr/flatpickr.min.css') }}">

  <!-- Main Design System & Custom Stylesheet -->
  <link rel="stylesheet" href="{{ asset('assetsAdmin/css/main.css') }}">

<!-- Custom Color Palette BookEase -->
<link rel="stylesheet" href="{{ asset('assetsAdmin/css/bookease.css') }}">

@stack('styles')
</head>

<body>

  @include('layout.sidebar-admin')


  <!-- ==========================================
         START: konten uatama
         ========================================== -->
  <div class="main-wrapper">

    <!-- START: Top Navbar  -->
    <header class="navbar-custom">
      <div class="navbar-left">
        <!-- Desktop sidebar toggle (visible on large screens only) -->
        <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
          id="desktop-sidebar-toggle" aria-label="Minimize Sidebar">
          <i class="bi bi-chevron-bar-left"></i>
        </button>
        <!-- Mobile sidebar toggle -->
        <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
          <i class="bi bi-list"></i>
        </button>

        <!-- Quick Actions Dropdown -->
        <div class="dropdown ms-2">
          <button class="btn-quick-action dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"
            id="quick-actions-dropdown">
            <i class="bi bi-plus-lg"></i>
            <span>Kelola</span>
          </button>
         <ul class="dropdown-menu dropdown-menu-quick-action"
            aria-labelledby="quick-actions-dropdown">

            <li class="dropdown-header">Kelola Perpustakaan</li>

            <li>
                <a class="dropdown-item" href="#">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Buku
                </a>
            </li>

            <li>
                <a class="dropdown-item" href="#">
                    <i class="bi bi-book"></i>
                    Data Buku
                </a>
            </li>

            <li>
                <a class="dropdown-item" href="#">
                    <i class="bi bi-arrow-left-right"></i>
                    Data Peminjaman
                </a>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <li>
                <a class="dropdown-item" href="#">
                    <i class="bi bi-people"></i>
                    Data Anggota
                </a>
            </li>

          </ul>
        </div>
      </div>

      <!-- Mid navbar: search pill -->
      <div class="navbar-search-wrapper">
        <input type="text" class="navbar-search-input" placeholder="Cari buku, kategori, atau peminjaman..." id="main-search">
        <button class="navbar-search-btn" aria-label="Search">
          <i class="bi bi-search"></i>
        </button>
      </div>

      <!-- Right actions -->
      <div class="navbar-actions">
        <!-- Fullscreen Toggle -->
        <button class="navbar-action-btn me-1" aria-label="Toggle Fullscreen" id="btn-fullscreen">
          <i class="bi bi-arrows-fullscreen"></i>
        </button>
        <div class="dropdown">
          <button class="navbar-action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
            aria-expanded="false" id="btn-notifications" data-bs-auto-close="outside">
            <i class="bi bi-bell"></i>
            <span class="navbar-action-badge"></span>
          </button>
          <div class="dropdown-menu dropdown-menu-end dropdown-menu-notification p-0"
            aria-labelledby="btn-notifications">
            <div class="notification-header">
              <h6 class="notification-title">Notifications</h6>
              <button class="btn-clear-all" type="button">Mark all read</button>
            </div>
           <div class="notification-list">

    <!-- Notifikasi Peminjaman Baru -->
    <a href="#" class="notification-item">
        <div class="notification-icon bg-primary text-white">
            <i class="bi bi-journal-plus"></i>
        </div>

        <div class="notification-content">
            <p class="notification-text">
                Permintaan peminjaman buku baru diterima.
            </p>
            <span class="notification-time">Informasi peminjaman</span>
        </div>

        <span class="notification-unread-dot"></span>
    </a>

    <!-- Notifikasi Stok Buku -->
    <a href="#" class="notification-item">
        <div class="notification-icon bg-warning text-dark">
            <i class="bi bi-book"></i>
        </div>

        <div class="notification-content">
            <p class="notification-text">
                Terdapat buku dengan stok menipis.
            </p>
            <span class="notification-time">Informasi stok buku</span>
        </div>

        <span class="notification-unread-dot"></span>
    </a>

    <!-- Notifikasi Pengembalian -->
    <a href="#" class="notification-item">
        <div class="notification-icon bg-success text-white">
            <i class="bi bi-arrow-return-left"></i>
        </div>

        <div class="notification-content">
            <p class="notification-text">
                Terdapat informasi pengembalian buku.
            </p>
            <span class="notification-time">Informasi pengembalian</span>
        </div>
    </a>

</div>
            <a href="#" class="notification-footer">View All Notifications</a>
          </div>
        </div>

        <!-- Profile Dropdown -->
        <div class="dropdown ms-2">
          <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
            aria-expanded="false" id="profile-dropdown">
            <img src="{{ asset('assetsAdmin/images/avatar.png') }}" alt="Profile Image" class="navbar-profile-img">
            <span class="navbar-profile-name d-none d-md-inline">{{ Auth::user()->name }}</span>
            <i class="bi bi-chevron-down navbar-profile-caret"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
            <li class="dropdown-header">Halo, {{ Auth::user()->name }}</li>
            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> Profil Saya</a></li>
            <li><a class="dropdown-item" href="{{ url('/') }}"><i class="bi bi-house"></i> Lihat Website</a></li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                  onclick="event.preventDefault(); this.closest('form').submit();">
                  <i class="bi bi-box-arrow-right"></i> Logout
                </a>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </header>
    <!-- END: Top Navbar Component -->

        <!-- START: Page Header Banner -->
    <div class="page-header">
      <div>
        <h1 class="page-title"> @yield('title') </h1>
        <p class="page-subtitle"> @yield('subtitle') </p>
      </div>
    </div>
    <!-- END: Page Header Banner -->

    <!-- START: Blank Page Content Area -->
    <div class="card p-4 border-light shadow-sm text-center">
      @yield('content')
    </div>
    <!-- END: Blank Page Content Area -->

    <!-- START: Footer BookEase -->
<footer class="footer-custom">

    <!-- Footer Left -->
    <div class="footer-left">
        <span class="footer-logo">
            <i class="bi bi-book-half"></i> BookEase
        </span>

        <span class="footer-separator">|</span>

        <span class="footer-copy">
            &copy; 2026 BookEase. Sistem Informasi Peminjaman Buku Perpustakaan.
        </span>
    </div>

    <!-- Footer Right -->
    <div class="footer-right">
        <ul class="footer-links">

            <li>
                <span class="footer-link">Perpustakaan Digital</span>
            </li>

            <li>
                <span class="footer-link">BookEase</span>
            </li>

            <li>
                <span class="footer-link">
                    <i class="bi bi-check-circle-fill text-success"></i>
                    Sistem Aktif
                </span>
            </li>

        </ul>
    </div>

</footer>
<!-- END: Footer BookEase -->

  </div>
  <!-- ==========================================
         END: Main Content Area
         ========================================== -->

  <!-- Local Third-Party Libraries Script dependencies -->
  <script src="{{ asset ('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset ('assetsAdmin/libs/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset ('assetsAdmin/libs/flatpickr/flatpickr.min.js') }}"></script>

  <!-- Local dashboard interactions controller -->
  <script src="{{ asset ('assetsAdmin/js/dashboard.js') }}"></script>
  @stack('scripts')
</body>

</html>