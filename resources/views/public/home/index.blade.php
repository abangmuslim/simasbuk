@extends('layouts.app_public')

@section('title', 'Home')

@section('content')

<div class="row">

    <div class="col-md-12">

        <div class="jumbotron">

            <h1 class="display-4">
                Selamat Datang di SIMASBUK
            </h1>

            <p class="lead">

                Sistem Informasi Masjid Pembukuan dan Kurban.

            </p>

            <hr class="my-4">

            <p>

                Platform digital masjid untuk:
                manajemen program,
                transaksi,
                publikasi,
                qurban,
                bazis,
                dan pelayanan jamaah.

            </p>

            @guest

            <a class="btn btn-primary btn-lg"
                href="{{ route('login') }}">

                Login

            </a>

            @endguest

            @auth

            <a class="btn btn-success btn-lg"
                href="{{ route('dashboard') }}">

                Dashboard

            </a>

            @endauth

        </div>

    </div>

</div>

{{-- Dummy Feature Section --}}
<div class="row">

    {{-- Program --}}
    <div class="col-md-4 d-flex">

        <div class="card w-100">

            <div class="card-body text-center d-flex flex-column">

                {{-- Icon --}}
                <div class="mb-3">

                    <i class="fas fa-mosque fa-3x text-primary"></i>

                </div>

                {{-- Title --}}
                <h5 class="font-weight-bold mb-3">

                    Program Masjid

                </h5>

                {{-- Description --}}
                <p class="text-muted flex-grow-1 mb-0">

                    Kelola kegiatan dan program masjid
                    secara digital.

                </p>

            </div>

        </div>

    </div>

    {{-- Pembukuan --}}
    <div class="col-md-4 d-flex">

        <div class="card w-100">

            <div class="card-body text-center d-flex flex-column">

                {{-- Icon --}}
                <div class="mb-3">

                    <i class="fas fa-wallet fa-3x text-success"></i>

                </div>

                {{-- Title --}}
                <h5 class="font-weight-bold mb-3">

                    Pembukuan

                </h5>

                {{-- Description --}}
                <p class="text-muted flex-grow-1 mb-0">

                    Transparansi transaksi dan
                    laporan keuangan.

                </p>

            </div>

        </div>

    </div>

    {{-- Pelayanan --}}
    <div class="col-md-4 d-flex">

        <div class="card w-100">

            <div class="card-body text-center d-flex flex-column">

                {{-- Icon --}}
                <div class="mb-3">

                    <i class="fas fa-hand-holding-heart fa-3x text-danger"></i>

                </div>

                {{-- Title --}}
                <h5 class="font-weight-bold mb-3">

                    Pelayanan Jamaah

                </h5>

                {{-- Description --}}
                <p class="text-muted flex-grow-1 mb-0">

                    Donasi, surat, qurban,
                    dan self service jamaah.

                </p>

            </div>

        </div>

    </div>

</div>

@endsection