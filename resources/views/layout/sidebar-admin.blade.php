<!-- ==========================================
     START: Sidebar Component
     Admin Navigation BookEase
     ========================================== -->

<div class="sidebar-wrapper" id="sidebar">

    <!-- Brand Logo / Identity -->
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <i class="bi bi-asterisk"></i>
        <span>Admin BookEase</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">

        <div class="sidebar-menu-section">

            <div class="sidebar-menu-title">Menu</div>

            <!-- Dashboard -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                       id="menu-overview"
                       title="Dashboard">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>

            <!-- Data Buku -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.buku.index') }}"
                      class="sidebar-menu-link {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}"
                      id="menu-buku" title="Data Buku">
                        <i class="bi bi-book"></i>
                        <span>Data Buku</span>
                    </a>
                </li>
            </ul>

            <!-- Menu Kategori -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.kategori.index') }}"
                      class="sidebar-menu-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"
                      id="menu-kategori"
                      title="Data Kategori">

                        <i class="bi bi-tags"></i>
                        <span>Data Kategori</span>

                    </a>
                </li>
            </ul>

           <!-- Menu Mahasiswa -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.mahasiswa.index') }}"
                      class="sidebar-menu-link {{ request()->routeIs('admin.mahasiswa.*') ? 'active' : '' }}"
                      id="menu-mahasiswa"
                      title="Data Mahasiswa">

                        <i class="bi bi-people"></i>
                        <span>Data Mahasiswa</span>

                    </a>
                </li>
            </ul>

            <!-- Transaksi Peminjaman -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="#"
                       class="sidebar-menu-link"
                       id="menu-peminjaman"
                       title="Transaksi Peminjaman">
                        <i class="bi bi-journal-arrow-up"></i>
                        <span>Transaksi Peminjaman</span>
                    </a>
                </li>
            </ul>

            <!-- Pengembalian -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="#"
                       class="sidebar-menu-link"
                       id="menu-pengembalian"
                       title="Pengembalian">
                        <i class="bi bi-arrow-return-left"></i>
                        <span>Pengembalian</span>
                    </a>
                </li>
            </ul>

        </div>
    </div>

    <!-- Sidebar Profile Card -->
    <div class="sidebar-profile">

        <img src="{{ asset('assetsAdmin/images/avatar.png') }}"
             alt="Administrator"
             class="sidebar-profile-img"
             onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop'">

        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">
                {{ Auth::user()->name }}
            </div>

            <div class="sidebar-profile-email">
                {{ Auth::user()->email }}
            </div>
        </div>

    </div>

</div>

<!-- ==========================================
     END: Sidebar Component
     ========================================== -->