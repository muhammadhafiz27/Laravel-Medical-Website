<nav class="sidenav navbar navbar-vertical fixed-left navbar-expand-xs navbar-light bg-white" id="sidenav-main">
    <div class="scrollbar-inner">
        <div class="sidenav-header align-items-center">
            <a class="navbar-brand" href="{{ url('/dashboard') }}"> {{-- Ubah dari /home ke /dashboard --}}
                {{-- Ganti path gambar logo Anda jika berbeda --}}
                <img src="{{ asset('argon/assets/img/Logo.png') }}" class="navbar-brand-img" alt="Logo Medical App">
                <span class="ms-1 font-weight-bold">Medical Web</span> {{-- Tambahkan teks judul --}}
            </a>
        </div>
        <hr class="horizontal dark mt-0"> {{-- Tambahkan hr untuk pemisah visual --}}
        <div class="navbar-inner">
            <div class="collapse navbar-collapse" id="sidenav-collapse-main">
                <ul class="navbar-nav">
                    {{-- Dashboard (Umum untuk semua yang login) --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"> {{-- Gunakan route helper --}}
                            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="fa-solid fa-house text-primary text-sm opacity-10"></i>
                            </div>
                            <span class="nav-link-text ms-1">Dashboard</span>
                        </a>
                    </li>

                    @auth {{-- Bagian ini hanya akan tampil jika ada pengguna yang sudah login --}}

                            <li class="nav-item mt-3">
                                <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Manajemen Sistem</h6>
                            </li>
                            <li class="nav-item">
                                {{-- User Management sekarang mencakup dokter dan pasien --}}
                                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                        <i class="fas fa-users text-info text-sm opacity-10"></i>
                                    </div>
                                    <span class="nav-link-text ms-1">User Management</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}" href="{{ route('appointments.index') }}">
                                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                        <i class="fas fa-calendar-alt text-danger text-sm opacity-10"></i>
                                    </div>
                                    <span class="nav-link-text ms-1">Appointments</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('medical_records.*') ? 'active' : '' }}" href="{{ route('medical_records.index') }}">
                                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                        <i class="fas fa-notes-medical text-success text-sm opacity-10"></i>
                                    </div>
                                    <span class="nav-link-text ms-1">Medical Records</span>
                                </a>
                            </li>
                            
                        {{-- Menu Profil (untuk semua yang login) --}}
                        
                        <li class="nav-item">
                            <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Akun</h6>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('profile*') ? 'active' : '' }}" href="{{ route('profile.index') }}">
                                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-user text-info text-sm opacity-10"></i>
                                    </div>
                                    <span class="nav-link-text">My Profile</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-right-from-bracket text-danger text-sm opacity-10"></i>
                                    </div>
                                    <span class="nav-link-text ms-1">Logout</span>
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </li>
                        

                    @endauth {{-- Akhir dari pengecekan @auth --}}

                    @guest {{-- Bagian ini hanya akan tampil jika belum ada pengguna yang login --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
                                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                    <i class="fas fa-key text-info text-sm opacity-10"></i>
                                </div>
                                <span class="nav-link-text ms-1">Login</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">
                                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                    <i class="fas fa-user-circle text-pink text-sm opacity-10"></i>
                                </div>
                                <span class="nav-link-text ms-1">Register</span>
                            </a>
                        </li>
                    @endguest

                </ul>
            </div>
        </div>
    </div>
</nav>