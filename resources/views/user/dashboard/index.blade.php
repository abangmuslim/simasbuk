@extends('layouts.app_user')

@section('title', 'Dashboard')

@section('content')

{{-- Small Boxes --}}
<div class="row">

    <div class="col-lg-3 col-6">

        <div class="small-box bg-info">

            <div class="inner">

                <h3>150</h3>

                <p>Total Member</p>

            </div>

            <div class="icon">
                <i class="fas fa-users"></i>
            </div>

            <a href="#"
               class="small-box-footer">

                More info
                <i class="fas fa-arrow-circle-right"></i>

            </a>

        </div>

    </div>

    <div class="col-lg-3 col-6">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>25</h3>

                <p>Total Employee</p>

            </div>

            <div class="icon">
                <i class="fas fa-user-tie"></i>
            </div>

            <a href="#"
               class="small-box-footer">

                More info
                <i class="fas fa-arrow-circle-right"></i>

            </a>

        </div>

    </div>

    <div class="col-lg-3 col-6">

        <div class="small-box bg-warning">

            <div class="inner">

                <h3>12</h3>

                <p>Program Aktif</p>

            </div>

            <div class="icon">
                <i class="fas fa-mosque"></i>
            </div>

            <a href="#"
               class="small-box-footer">

                More info
                <i class="fas fa-arrow-circle-right"></i>

            </a>

        </div>

    </div>

    <div class="col-lg-3 col-6">

        <div class="small-box bg-danger">

            <div class="inner">

                <h3>Rp 5JT</h3>

                <p>Kas Bulan Ini</p>

            </div>

            <div class="icon">
                <i class="fas fa-wallet"></i>
            </div>

            <a href="#"
               class="small-box-footer">

                More info
                <i class="fas fa-arrow-circle-right"></i>

            </a>

        </div>

    </div>

</div>

{{-- Main Row --}}
<div class="row">

    {{-- Left --}}
    <section class="col-lg-7 connectedSortable">

        {{-- Welcome Card --}}
        <div class="card">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-home mr-1"></i>
                    Welcome

                </h3>

            </div>

            <div class="card-body">

                <h5>
                    Selamat Datang di SIMASBUK
                </h5>

                <p class="text-muted mb-0">

                    Sistem Informasi Masjid Pembukuan dan Kurban.

                    Dashboard ini masih menggunakan data dummy
                    dan belum terkoneksi ke database.

                </p>

            </div>

        </div>

        {{-- Dummy Table --}}
        <div class="card">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-list mr-1"></i>
                    Aktivitas Terbaru

                </h3>

            </div>

            <div class="card-body p-0">

                <table class="table table-striped">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Aktivitas</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>
                            <td>1</td>
                            <td>Pembayaran Donasi</td>
                            <td>29 Apr 2026</td>
                            <td>
                                <span class="badge badge-success">
                                    Success
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Pendaftaran Member</td>
                            <td>29 Apr 2026</td>
                            <td>
                                <span class="badge badge-primary">
                                    Active
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Program Qurban</td>
                            <td>28 Apr 2026</td>
                            <td>
                                <span class="badge badge-warning">
                                    Pending
                                </span>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </section>

    {{-- Right --}}
    <section class="col-lg-5 connectedSortable">

        {{-- Profile --}}
        <div class="card card-primary card-outline">

            <div class="card-body box-profile">

                <div class="text-center">

                    <img class="profile-user-img img-fluid img-circle"
                         src="{{ asset('dist/img/user2-160x160.jpg') }}"
                         alt="User profile picture">

                </div>

                <h3 class="profile-username text-center">

                    Admin SIMASBUK

                </h3>

                <p class="text-muted text-center">

                    Super Admin

                </p>

                <ul class="list-group list-group-unbordered mb-3">

                    <li class="list-group-item">
                        <b>Member</b>
                        <a class="float-right">150</a>
                    </li>

                    <li class="list-group-item">
                        <b>Employee</b>
                        <a class="float-right">25</a>
                    </li>

                    <li class="list-group-item">
                        <b>Program</b>
                        <a class="float-right">12</a>
                    </li>

                </ul>

            </div>

        </div>

        {{-- Information --}}
        <div class="card">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-info-circle mr-1"></i>
                    Informasi Sistem

                </h3>

            </div>

            <div class="card-body">

                <strong>Framework</strong>

                <p class="text-muted">
                    Laravel 13
                </p>

                <hr>

                <strong>Template</strong>

                <p class="text-muted">
                    AdminLTE 3
                </p>

                <hr>

                <strong>Status</strong>

                <p class="text-muted mb-0">
                    Development Mode
                </p>

            </div>

        </div>

    </section>

</div>

@endsection