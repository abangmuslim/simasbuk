@extends('layouts.app_public')

@section('title', 'Register')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-5">

        <div class="card card-outline card-success">

            <div class="card-header text-center">

                <h3>
                    <b>Registrasi Akun</b>
                </h3>

            </div>

            <div class="card-body">

                <form action="{{ route('register.process') }}"
                      method="POST">

                    @csrf

                    {{-- Name --}}
                    <div class="form-group">

                        <label>
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Masukkan nama lengkap"
                               value="{{ old('name') }}"
                               required>

                    </div>

                    {{-- Email --}}
                    <div class="form-group">

                        <label>
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Masukkan email"
                               value="{{ old('email') }}"
                               required>

                    </div>

                    {{-- Password --}}
                    <div class="form-group">

                        <label>
                            Password
                        </label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Masukkan password"
                               required>

                    </div>

                    {{-- Confirmation --}}
                    <div class="form-group">

                        <label>
                            Konfirmasi Password
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi password"
                               required>

                    </div>

                    {{-- Submit --}}
                    <div class="form-group mb-0">

                        <button type="submit"
                                class="btn btn-success btn-block">

                            <i class="fas fa-user-plus"></i>
                            Register

                        </button>

                    </div>

                </form>

                <hr>

                <div class="text-center">

                    <a href="{{ route('login') }}">
                        Sudah punya akun?
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection