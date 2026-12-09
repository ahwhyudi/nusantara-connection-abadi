<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img
                alt="Logo PT NCA"
                class="brand-logo"
                src="{{ asset('assets/logo.jpg') }}"
            />
            <span class="brand-text">
                PT NUSANTARA<br />CONNECTION ABADI
            </span>
        </a>

        <button
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Buka navigasi"
            class="navbar-toggler border-0 shadow-none"
            data-bs-target="#mainNavbar"
            data-bs-toggle="collapse"
            type="button"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tentang-kami') ? 'active' : '' }}"
                       href="{{ route('tentang-kami') }}">
                        Tentang Kami
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('layanan') ? 'active' : '' }}"
                       href="{{ route('layanan') }}">
                        Layanan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('ebook') ? 'active' : '' }}"
                       href="{{ route('ebook') }}">
                        E-Book
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('artikel*') ? 'active' : '' }}"
                       href="{{ route('artikel') }}">
                        Artikel
                    </a>
                </li>

                <li class="nav-item ms-lg-2">
                    <a class="btn btn-navy d-block" href="{{ route('home') }}#kontak">
                        Hubungi Kami →
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>