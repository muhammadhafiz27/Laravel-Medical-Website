<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl bg-white" id="navbarBlur" data-scroll="false">
    <div class="container-fluid py-1 px-3">
        {{-- Breadcrumb atau Judul Halaman (Biasanya di kiri navbar) --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="{{ route('dashboard') }}">Pages</a></li> {{-- Menggunakan route helper --}}
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">@yield('title', 'Dashboard')</li>
            </ol>
            <h6 class="font-weight-bolder mb-0">@yield('title', 'Dashboard')</h6>
        </nav>

        {{-- Bagian Kanan Navbar --}}
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            {{-- Search bar (di-comment out, bisa diaktifkan jika perlu) --}}
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                {{-- <div class="input-group">
                    <span class="input-group-text text-body"><i class="fas fa-search" aria-hidden="true"></i></span>
                    <input type="text" class="form-control" placeholder="Type here...">
                </div> --}}
            </div>

            {{-- Daftar Menu di Kanan (Login/Nama User dengan Dropdown) --}}
            <ul class="navbar-nav justify-content-end">

                {{-- Tombol Sidenav Toggler untuk Layar Kecil (Hanya terlihat di breakpoint `xl` ke bawah) --}}
                <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                        <div class="sidenav-toggler-inner">
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                        </div>
                    </a>
                </li>

                {{-- Item Pengaturan (untuk membuka sidebar pengaturan tema, jika ada) --}}
                {{-- Uncomment jika Anda memiliki sidebar pengaturan tema Argon --}}
                {{-- <li class="nav-item px-3 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link text-body p-0">
                        <i class="fa fa-cog fixed-plugin-button-nav cursor-pointer"></i>
                    </a>
                </li> --}}

                {{-- Notifikasi Dropdown (Jika diperlukan) --}}
                {{-- Uncomment dan sesuaikan jika Anda ingin fitur notifikasi di navbar --}}
                {{-- <li class="nav-item dropdown pe-2 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link text-body p-0" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-bell cursor-pointer"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton">
                        <li class="mb-2">
                            <a class="dropdown-item border-radius-md" href="javascript:;">
                                <div class="d-flex py-1">
                                    <div class="my-auto">
                                        <img src="{{ asset('argon/assets/img/small-logos/logo-spotify.svg') }}" class="avatar avatar-sm bg-gradient-dark me-3">
                                    </div>
                                    <div class="d-flex flex-column justify-content-center">
                                        <h6 class="text-sm font-weight-normal mb-1">
                                            <span class="font-weight-bold">New album</span> by Travis Scott
                                        </h6>
                                        <p class="text-xs text-secondary mb-0">
                                            <i class="fa fa-clock me-1"></i>
                                            13 minutes ago
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li> --}}

                {{-- Item Dropdown Utama untuk Profil/Login/Logout --}}
                <li class="nav-item dropdown pe-2 d-flex align-items-center">
                    {{-- Tombol/Link Pemicu Dropdown (Icon atau Nama User) --}}
                    <a href="javascript:;" class="nav-link text-dark p-0" id="profileDropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-user me-sm-1"></i> {{-- ICON PROFIL --}}
                        <span class="d-sm-inline d-none">
                            @guest
                                Login
                            @else
                                {{ Auth::user()->name }}
                                @if (Auth::user()->level)
                                    <span class="badge bg-gradient-primary ms-1">{{ ucfirst(Auth::user()->level) }}</span> {{-- Tampilkan level dengan badge --}}
                                @endif
                            @endguest
                        </span>
                    </a>

                    {{-- Dropdown Menu itu sendiri --}}
                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4" aria-labelledby="profileDropdownMenuButton">
                        @auth {{-- Hanya tampil jika user sudah login --}}
                            <li>
                                <a class="dropdown-item border-radius-md" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <div class="d-flex py-1">
                                        <div class="text-center me-2 d-flex align-items-center justify-content-center">
                                            <i class="fa fa-sign-out-alt text-danger text-lg opacity-10"></i>
                                        </div>
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="text-sm font-weight-normal mb-0">Logout</h6>
                                        </div>
                                    </div>
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        @else {{-- Tampilkan Login/Register jika user belum login --}}
                            <li>
                                <a class="dropdown-item border-radius-md" href="{{ route('login') }}">
                                    <div class="d-flex py-1">
                                        <div class="text-center me-2 d-flex align-items-center justify-content-center">
                                            <i class="fas fa-key text-info text-lg opacity-10"></i>
                                        </div>
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="text-sm font-weight-normal mb-0">Login</h6>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item border-radius-md" href="{{ route('register') }}">
                                    <div class="d-flex py-1">
                                        <div class="text-center me-2 d-flex align-items-center justify-content-center">
                                            <i class="fas fa-user-circle text-pink text-lg opacity-10"></i>
                                        </div>
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="text-sm font-weight-normal mb-0">Register</h6>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        @endauth
                    </ul>
                </li>

                {{-- Anda bisa menambahkan item navbar lain di sini di luar dropdown profil --}}
            </ul>
        </div>
    </div>
</nav>