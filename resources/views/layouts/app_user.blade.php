<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.partials.head')

    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    {{-- Navbar --}}
    @include('layouts.navigation.user-navbar')

    {{-- Sidebar --}}
    @include('layouts.navigation.user-sidebar')

    {{-- Content Wrapper --}}
    <div class="content-wrapper">

        {{-- Header --}}
        <div class="content-header">
            <div class="container-fluid">

                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">
                            @yield('title', 'Dashboard')
                        </h1>
                    </div>
                </div>

            </div>
        </div>

        {{-- Main Content --}}
        <section class="content">
            <div class="container-fluid">

                @include('layouts.partials.alert')

                @yield('content')

            </div>
        </section>

    </div>

    {{-- Footer --}}
    <footer class="main-footer">
        <strong>SIMASBUK</strong>
    </footer>

</div>

@include('layouts.partials.script')

@stack('scripts')

</body>

</html>