@extends('layouts.app')

@section('content')

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow"
                 style="border-radius:25px;
                        background-color:#FFFDF7;
                        border:none;">

                <div class="card-body p-5">

                    <div class="text-center mb-4">

                        <h1 style="font-size:50px;">🥗</h1>

                        <h2 class="fw-bold"
                            style="color:#4F6F52;">
                            NutriPlan
                        </h2>

                        <p class="text-muted">
                            Masuk untuk melanjutkan perjalanan hidup sehatmu.
                        </p>

                    </div>

                    <form method="POST"
                          action="{{ route('login') }}">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Email
                            </label>

                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus>

                            @error('email')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Password
                            </label>

                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   name="password"
                                   required>

                            @error('password')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <button type="submit"
                                class="btn text-white w-100"
                                style="background-color:#4F6F52;
                                       border:none;
                                       border-radius:12px;">

                            Login

                        </button>

                        <div class="text-center mt-3">

                            <small class="text-muted">
                                Belum punya akun?
                                <a href="{{ route('register') }}"
                                   style="color:#739072;
                                          text-decoration:none;">
                                    Daftar di sini
                                </a>
                            </small>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection