<nav class="main-header navbar navbar-expand-md navbar-light navbar-white">

    <div class="container">

        {{-- Brand --}}
        <a href="{{ route('home') }}"
           class="navbar-brand">

            <img src="{{ asset('dist/img/AdminLTELogo.png') }}"
                 alt="SIMASBUK"
                 class="brand-image img-circle elevation-2"
                 style="opacity: .8">

            <span class="brand-text font-weight-bold">
                SIMASBUK
            </span>

        </a>

        {{-- Toggle --}}
        <button class="navbar-toggler order-1"
                type="button"
                data-toggle="collapse"
                data-target="#navbarCollapse"
                aria-controls="navbarCollapse"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        {{-- Navbar --}}
        <div class="collapse navbar-collapse order-3"
             id="navbarCollapse">

            {{-- Left navbar --}}
            <ul class="navbar-nav">

                {{-- Home --}}
                <li class="nav-item">

                    <a href="{{ route('home') }}"
                       class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">

                        Home

                    </a>

                </li>

                {{-- Articles --}}
                <li class="nav-item">

                    <a href="{{ route('articles.index') }}"
                       class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">

                        Artikel

                    </a>

                </li>

                {{-- About --}}
                <li class="nav-item">

                    <a href="{{ route('about') }}"
                       class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">

                        Tentang

                    </a>

                </li>

                {{-- Contact --}}
                <li class="nav-item">

                    <a href="{{ route('contact') }}"
                       class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">

                        Kontak

                    </a>

                </li>

            </ul>

            {{-- Right navbar --}}
            <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">

                @guest

                    {{-- Login --}}
                    <li class="nav-item">

                        <a href="{{ route('login') }}"
                           class="nav-link">

                            <i class="fas fa-sign-in-alt"></i>
                            Login

                        </a>

                    </li>

                    {{-- Register --}}
                    <li class="nav-item">

                        <a href="{{ route('register') }}"
                           class="nav-link">

                            <i class="fas fa-user-plus"></i>
                            Register

                        </a>

                    </li>

                @endguest

                @auth

                    {{-- Dashboard --}}
                    <li class="nav-item">

                        <a href="{{ route('dashboard') }}"
                           class="nav-link">

                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard

                        </a>

                    </li>

                @endauth

            </ul>

        </div>

    </div>

</nav>