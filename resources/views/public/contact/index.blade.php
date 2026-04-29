@extends('layouts.app_public')

@section('title', 'Kontak')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">

                    Hubungi Kami

                </h3>

            </div>

            <div class="card-body">

                <form action="#"
                      method="POST">

                    @csrf

                    {{-- Name --}}
                    <div class="form-group">

                        <label>
                            Nama
                        </label>

                        <input type="text"
                               class="form-control"
                               placeholder="Masukkan nama">

                    </div>

                    {{-- Email --}}
                    <div class="form-group">

                        <label>
                            Email
                        </label>

                        <input type="email"
                               class="form-control"
                               placeholder="Masukkan email">

                    </div>

                    {{-- Message --}}
                    <div class="form-group">

                        <label>
                            Pesan
                        </label>

                        <textarea class="form-control"
                                  rows="5"
                                  placeholder="Masukkan pesan"></textarea>

                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                            class="btn btn-primary">

                        Kirim Pesan

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection