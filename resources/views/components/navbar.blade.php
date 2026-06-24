<nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary" href="{{ route('home') }}">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary text-white"
                style="width: 36px; height: 36px;">
                <i class="fa-solid fa-water"></i>
            </span>

            <span>
                SIBAS WebGIS
                <small class="d-block text-muted fw-normal" style="font-size: 11px; margin-top: -2px;">
                    Sistem Informasi Banjir Semarang
                </small>
            </span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav"
            aria-expanded="false" aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">

                <li class="nav-item">
                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('home') ? 'active fw-semibold text-primary bg-sibas-soft' : '' }}"
                        href="{{ route('home') }}">
                        <i class="fa-solid fa-house-chimney me-1"></i>
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('peta') ? 'active fw-semibold text-primary bg-sibas-soft' : '' }}"
                        href="{{ route('peta') }}">
                        <i class="fa-regular fa-map me-1"></i>
                        Peta Banjir
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('table') ? 'active fw-semibold text-primary bg-sibas-soft' : '' }}"
                        href="{{ route('table') }}">
                        <i class="fa-solid fa-table me-1"></i>
                        Tabel Data
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('tentang') ? 'active fw-semibold text-primary bg-sibas-soft' : '' }}"
                        href="{{ route('tentang') }}">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        Tentang
                    </a>
                </li>

                @guest
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-primary px-3" href="{{ route('login') }}">
                            <i class="fa-solid fa-user me-1"></i>
                            Login
                        </a>
                    </li>
                @endguest

                @auth
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger px-3">
                                <i class="fa-solid fa-right-from-bracket me-1"></i>
                                Logout
                            </button>
                        </form>
                    </li>
                @endauth

            </ul>

        </div>
    </div>
</nav>
