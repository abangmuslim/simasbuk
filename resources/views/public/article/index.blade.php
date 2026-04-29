@extends('layouts.app_public')

@section('title', 'Artikel')

@section('content')

<div class="row">

    <div class="col-md-12">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">

                    Artikel Masjid

                </h3>

            </div>

            <div class="card-body">

                <p class="text-muted">

                    Halaman daftar artikel masih dalam tahap development.

                </p>

                {{-- Dummy Articles --}}
                <div class="list-group">

                    <a href="#"
                       class="list-group-item list-group-item-action">

                        Kajian Subuh Ahad

                    </a>

                    <a href="#"
                       class="list-group-item list-group-item-action">

                        Program Qurban 1447 H

                    </a>

                    <a href="#"
                       class="list-group-item list-group-item-action">

                        Transparansi Keuangan Masjid

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection