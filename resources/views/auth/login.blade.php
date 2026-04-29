@extends('layouts.app_public')

@section('title', 'Login')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-4">

        <div class="card card-outline card-primary">

            <div class="card-header text-center">

                <h3>
                    <b>SIMASBUK</b>
                </h3>

                <p class="mb-0 text-muted">
                    Sistem Informasi Masjid
                </p>

            </div>

            <div class="card-body">

                <p class="login-box-msg">
                    Silakan login terlebih dahulu
                </p>

                <form action="{{ route('login.process') }}"
                      method="POST">

                    @csrf

                    {{-- Email --}}
                    <div class="form-group">

                        <label>
                            Email
                        </label>

                        <div class="input-group">

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="Masukkan email"
                                   value="{{ old('email') }}"
                                   required>

                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-envelope"></span>
                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- Password --}}
                    <div class="form-group">

                        <label>
                            Password
                        </label>

                        <div class="input-group">

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Masukkan password"
                                   required>

                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-lock"></span>
                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- Remember --}}
                    <div class="form-group">

                        <div class="form-check">

                            <input type="checkbox"
                                   name="remember"
                                   class="form-check-input"
                                   id="remember">

                            <label class="form-check-label"
                                   for="remember">

                                Remember Me

                            </label>

                        </div>

                    </div>

                    {{-- Button --}}
                    <div class="form-group mb-0">

                        <button type="submit"
                                class="btn btn-primary btn-block">

                            <i class="fas fa-sign-in-alt"></i>
                            Login

                        </button>

                    </div>

                </form>

                <hr>

                <div class="text-center">

                    <a href="{{ route('forgot.password') }}">
                        Lupa Password?
                    </a>

                </div>

                <div class="text-center mt-2">

                    <a href="{{ route('register') }}">
                        Belum punya akun?
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection