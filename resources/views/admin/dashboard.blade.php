@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4 fw-bold" style="color:#4F6F52;">
        Dashboard Admin
    </h2>

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="card shadow h-100"
                 style="border-radius:20px;
                        background:#FFFDF7;
                        border:none;">
                <div class="card-body text-center">
                    <h4>Kategori Makanan</h4>
                    <p class="text-muted">
                        Kelola kategori makanan.
                    </p>

                    <a href="{{ route('kategori.index') }}"
                       class="btn text-white w-100"
                       style="background:#739072;border:none;">
                        Kelola Kategori
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow h-100"
                 style="border-radius:20px;
                        background:#FFFDF7;
                        border:none;">
                <div class="card-body text-center">
                    <h4>Menu Makanan</h4>
                    <p class="text-muted">
                        Kelola data menu makanan.
                    </p>

                    <a href="{{ route('menu-makanan.index') }}"
                       class="btn text-white w-100"
                       style="background:#4F6F52;border:none;">
                        Kelola Menu
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow h-100"
                 style="border-radius:20px;
                        background:#FFFDF7;
                        border:none;">
                <div class="card-body text-center">
                    <h4>Program Diet</h4>
                    <p class="text-muted">
                        Kelola program diet.
                    </p>

                    <a href="{{ route('program-diet.index') }}"
                       class="btn text-white w-100"
                       style="background:#739072;border:none;">
                        Kelola Program
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection