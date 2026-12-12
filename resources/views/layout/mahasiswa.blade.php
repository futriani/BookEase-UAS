
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | BookEase</title>

    {{-- Bootstrap --}}
    <link rel="stylesheet"
          href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">

    {{-- CSS utama --}}
    <link rel="stylesheet"
          href="{{ asset('assetsAdmin/css/main.css') }}">

    {{-- CSS BookEase --}}
    <link rel="stylesheet"
          href="{{ asset('assetsAdmin/css/bookease.css') }}">

    <style>
        body {
            background-color: #f4f7fb;
        }

        /* SIDEBAR */
        .student-sidebar {
            background-color: #173456;
            min-height: 100vh;
            color: white;
            padding: 25px 18px;
        }

        /* BRAND BOOKEASE */
        .student-brand {
            display: flex !important;
            align-items: center;
            gap: 10px;
            color: white !important;
            text-decoration: none;
            font-size: 23px;
            font-weight: 700;
            padding: 10px 0 !important;
            margin-bottom: 35px;
        }

        .student-brand i {
            font-size: 27px;
        }

        /* MENU SIDEBAR */
        .student-sidebar .student-menu {
            display: block;
            color: #dce7f5;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: 0.2s;
        }

        .student-sidebar .student-menu:hover,
        .student-sidebar .student-menu.active {
            background-color: #294968;
            color: white;
        }

        .student-content {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .student-main {
            flex: 1;
            padding: 25px;
        }

        /* HEADER */
        .student-header {
            min-height: 80px;
            position: relative;
            z-index: 100;
        }

        /* PROFILE DROPDOWN */
        .profile-toggle {
            border: none;
            background: transparent;
            color: #173456;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 12px;
            border-radius: 8px;
        }

        .profile-toggle:hover {
            background-color: #f1f4f8;
        }

        .profile-menu {
            min-width: 220px;
            border: none;
            border-radius: 12px;
            padding: 8px;
            margin-top: 10px !important;
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }

        .profile-menu .dropdown-item {
            padding: 10px 12px;
            border-radius: 7px;
            font-size: 14px;
        }

        .profile-menu .dropdown-item:hover {
            background-color: #f1f4f8;
        }

        .profile-menu .dropdown-header {
            color: #173456;
            font-size: 12px;
            padding: 10px 12px;
        }

        /* Foto profil mahasiswa */
        .student-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e5edf5;
        }
    </style>

    @stack('styles')

</head>

<body>

<div class="container-fluid">
    <div class="row">

        {{-- SIDEBAR MAHASISWA --}}
        <aside class="col-md-3 col-lg-2 student-sidebar">

            {{-- BRAND BOOKEASE --}}
            <a href="{{ route('mahasiswa.dashboard') }}"
               class="student-brand">

                <i class="bi bi-book"></i>
                <span>BookEase</span>

            </a>

            <small class="text-uppercase text-white-50">
                Menu Mahasiswa
            </small>

            {{-- DASHBOARD --}}
            <a href="{{ route('mahasiswa.dashboard') }}"
               class="student-menu mt-3 {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">

                <i class="bi bi-grid me-2"></i>
                Dashboard

            </a>

            {{-- KATALOG --}}
            <a href="{{ route('mahasiswa.katalog') }}"
               class="student-menu {{ request()->routeIs('mahasiswa.katalog*') ? 'active' : '' }}">

                <i class="bi bi-book me-2"></i>
                Katalog Buku

            </a>

            {{-- PEMINJAMAN --}}
            <a href="{{ route('mahasiswa.peminjaman.saya') }}"
               class="student-menu {{ request()->routeIs('mahasiswa.peminjaman.saya') ? 'active' : '' }}">

                <i class="bi bi-journal-check me-2"></i>
                Peminjaman Saya

            </a>

            {{-- RIWAYAT --}}
            <a href="{{ route('mahasiswa.riwayat.index') }}"
               class="student-menu {{ request()->routeIs('mahasiswa.riwayat.*') ? 'active' : '' }}">

                <i class="bi bi-clock-history me-2"></i>
                Riwayat Peminjaman

            </a>

        </aside>


        {{-- KONTEN UTAMA --}}
        <div class="col-md-9 col-lg-10 student-content">

            {{-- HEADER --}}
            <header class="bg-white shadow-sm p-3 d-flex justify-content-between align-items-center student-header">

                {{-- JUDUL HALAMAN --}}
                <div>
                    <h5 class="mb-0">
                        @yield('title')
                    </h5>

                    <small class="text-muted">
                        @yield('subtitle')
                    </small>
                </div>


                {{-- PROFILE DROPDOWN --}}
                <div class="dropdown">

                    <button class="profile-toggle dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                        <img src="{{ asset('assetsAdmin/images/propile.jpeg') }}"
                            alt="Foto Profil"
                            class="student-avatar">

                        <span>{{ Auth::user()->name }}</span>

                    </button>


                    <ul class="dropdown-menu dropdown-menu-end profile-menu">

                        {{-- INFORMASI USER --}}
                        <li>
                            <h6 class="dropdown-header text-uppercase fw-bold">
                                Halo, {{ Auth::user()->name }}
                            </h6>
                        </li>

                        {{-- PROFILE --}}
                        <li>
                            <a class="dropdown-item"
                               href="{{ route('profile.edit') }}">

                                <i class="bi bi-person me-2"></i>
                                Profil Saya

                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        {{-- LOGOUT --}}
                        <li>

                            <form action="{{ route('logout') }}"
                                  method="POST">

                                @csrf

                                <button type="submit"
                                        class="dropdown-item text-danger">

                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Logout

                                </button>

                            </form>

                        </li>

                    </ul>

                </div>

            </header>


            {{-- ISI HALAMAN --}}
            <main class="student-main">

                @yield('content')

            </main>


            {{-- FOOTER --}}
            <footer class="bg-white text-center p-3 text-muted">

                &copy; 2026 BookEase.
                Sistem Informasi Peminjaman Buku Perpustakaan.

            </footer>

        </div>

    </div>
</div>


{{-- BOOTSTRAP JS --}}
<script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

@stack('scripts')

</body>
</html>
