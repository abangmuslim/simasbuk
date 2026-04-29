{{-- Navbar --}}
<nav class="main-header navbar navbar-expand navbar-light navbar-white">

    <ul class="navbar-nav">

        <li class="nav-item">
            <a class="nav-link"
               data-widget="pushmenu"
               href="#"
               role="button">

                <i class="fas fa-bars"></i>

            </a>
        </li>

    </ul>

    <ul class="navbar-nav ml-auto">

        <li class="nav-item dropdown">

            <a class="nav-link"
               data-toggle="dropdown"
               href="#">

                <i class="fas fa-user"></i>

                {{ auth()->user()->name ?? 'Member' }}

            </a>

            <div class="dropdown-menu dropdown-menu-right">

                <a href="#"
                   class="dropdown-item">

                    <i class="fas fa-id-card mr-2"></i>
                    Profil Saya

                </a>

                <div class="dropdown-divider"></div>

                <form action="{{ route('logout') }}"
                      method="POST">

                    @csrf

                    <button type="submit"
                            class="dropdown-item">

                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout

                    </button>

                </form>

            </div>

        </li>

    </ul>

</nav>

{{-- Sidebar --}}
<aside class="main-sidebar sidebar-dark-success elevation-4">

    {{-- Brand --}}
    <a href="#"
       class="brand-link text-center">

        <span class="brand-text font-weight-bold">
            My SIMASBUK
        </span>

    </a>

    <div class="sidebar">

        {{-- User --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="image">
                <img src="{{ asset('dist/img/user2-160x160.jpg') }}"
                     class="img-circle elevation-2"
                     alt="User">
            </div>

            <div class="info">

                <a href="#"
                   class="d-block">

                    {{ auth()->user()->name ?? 'Member' }}

                </a>

            </div>
        </div>

        {{-- Menu --}}
        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu">

                <li class="nav-item">

                    <a href="#"
                       class="nav-link active">

                        <i class="nav-icon fas fa-home"></i>

                        <p>
                            Dashboard Saya
                        </p>

                    </a>

                </li>

            </ul>

        </nav>

    </div>

</aside>