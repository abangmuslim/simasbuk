<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>
    @yield('title', 'SIMASBUK')
</title>

<meta name="csrf-token" content="{{ csrf_token() }}">

{{-- Google Font --}}
<link rel="stylesheet"
      href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">

{{-- Font Awesome --}}
<link rel="stylesheet"
      href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

{{-- AdminLTE --}}
<link rel="stylesheet"
      href="{{ asset('dist/css/adminlte.min.css') }}">

{{-- Optional Plugins --}}
<link rel="stylesheet"
      href="{{ asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">

{{-- Custom Style --}}
<style>
    .required {
        color: red;
    }

    .text-sm {
        font-size: 14px;
    }
</style>