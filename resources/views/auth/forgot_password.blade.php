@extends('layouts.app_public')

@section('title', 'Forgot Password')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-4">

        <div class="card card-outline card-warning">

            <div class="card-header text-center">

                <h3>
                    <b>Lupa Password</b>
                </h3>

            </div>

            <div class="card-body">

                <p class="text-muted text-center">

                    Masukkan email Anda untuk reset password

                </p>

                <form action="{{ route('forgot.password.process') }}"
                      method="POST">

                    @csrf

                    <div class="form-group">

                        <label>
                            Email
                        </label>

                        <div class="input-group">

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="Masukkan email"
                                   required>

                            <div class="input-group-append">

                                <div class="input-group-text">
                                    <span class="fas fa-envelope"></span>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="form-group mb-0">

                        <button type="submit"
                                class="btn btn-warning btn-block">

                            <i class="fas fa-paper-plane"></i>
                            Kirim Link Reset

                        </button>

                    </div>

                </form>

                <hr>

                <div class="text-center">

                    <a href="{{ route('login') }}">
                        Kembali ke Login
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection