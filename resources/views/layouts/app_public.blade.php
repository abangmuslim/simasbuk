<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.partials.head')

    @stack('styles')
</head>

<body class="hold-transition layout-top-nav">

    {{-- Navigation --}}
    @include('layouts.navigation.public-navbar')

    @include('layouts.navigation.public-sidebar')

    {{-- Main Content --}}
    <div class="content-wrapper">

        <div class="content">
            <div class="container py-4">

                @include('layouts.partials.alert')

                @yield('content')

            </div>
        </div>

    </div>

    {{-- Footer --}}
    <footer class="main-footer text-center">
        <strong>
            SIMASBUK
        </strong>
        -
        Sistem Informasi Masjid Pembukuan dan Kurban
    </footer>

    @include('layouts.partials.script')

    @stack('scripts')

</body>

</html>