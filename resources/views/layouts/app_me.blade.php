<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.partials.head')

    @stack('styles')
</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

    {{-- Navbar --}}
    @include('layouts.navigation.me-navbar')

    {{-- Sidebar --}}
    @include('layouts.navigation.me-sidebar')

    {{-- Content --}}
    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid">

                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">
                            @yield('title', 'My Portal')
                        </h1>
                    </div>
                </div>

            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                @include('layouts.partials.alert')

                @yield('content')

            </div>
        </section>

    </div>

    {{-- Footer --}}
    <footer class="main-footer text-sm">
        <strong>SIMASBUK Personal Portal</strong>
    </footer>

</div>

@include('layouts.partials.script')

@stack('scripts')

</body>

</html>