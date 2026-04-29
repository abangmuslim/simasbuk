{{-- Navbar --}}
<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    {{-- Left Navbar --}}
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

    {{-- Right Navbar --}}
    <ul class="navbar-nav ml-auto">

        <li class="nav-item dropdown">

            <a class="nav-link"
               data-toggle="dropdown"
               href="#">

                <i class="fas fa-user-circle"></i>

                {{ auth()->user()->name ?? 'User' }}

            </a>

            <div class="dropdown-menu dropdown-menu-right">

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