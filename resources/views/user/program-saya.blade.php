@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4 fw-bold"
        style="color:#4F6F52;">
         Program Saya
    </h2>

    @if($user->programDiet)

        <div class="card shadow mb-4"
             style="border-radius:20px;
                    background-color:#FFFDF7;
                    border:none;">

            <div class="card-body">

                <h4 class="fw-bold"
                    style="color:#4F6F52;">
                    {{ $user->programDiet->nama_program }}
                </h4>

                <p class="text-muted mb-0">
                    {{ $user->programDiet->deskripsi }}
                </p>

            </div>

        </div>

        <h4 class="mb-3 fw-bold"
            style="color:#4F6F52;">
             Menu Rekomendasi
        </h4>

        @forelse($user->programDiet->menuMakanan as $menu)

            <div class="card shadow mb-4"
                 style="border-radius:20px;
                        background-color:#FFFDF7;
                        border:none;">

                <div class="row g-0">

                    <div class="col-md-3">

                        @if($menu->gambar)

                            <img src="{{ asset('storage/'.$menu->gambar) }}"
                                 class="img-fluid w-100 h-100"
                                 style="object-fit:cover;
                                        min-height:220px;
                                        border-radius:20px 0 0 20px;">

                        @else

                            <div class="d-flex justify-content-center align-items-center"
                                 style="height:220px;
                                        background-color:#ECE3CE;
                                        border-radius:20px 0 0 20px;">

                                <h1>🍽️</h1>

                            </div>

                        @endif

                    </div>

                    <div class="col-md-9">

                        <div class="card-body p-4">

                            <h4 class="fw-bold mb-3"
                                style="color:#4F6F52;">
                                {{ $menu->nama_menu }}
                            </h4>

                            <div class="mb-3">

                                <span class="badge me-2 p-2"
                                      style="background-color:#739072;">
                                     {{ $menu->kalori }} kkal
                                </span>

                                <span class="badge me-2 p-2"
                                      style="background-color:#ECE3CE;
                                             color:#4F6F52;">
                                    Protein {{ $menu->protein }} g
                                </span>

                                <span class="badge me-2 p-2"
                                      style="background-color:#ECE3CE;
                                             color:#4F6F52;">
                                    Karbo {{ $menu->karbohidrat }} g
                                </span>

                                <span class="badge p-2"
                                      style="background-color:#ECE3CE;
                                             color:#4F6F52;">
                                    Lemak {{ $menu->lemak }} g
                                </span>

                            </div>

                            <h6 class="fw-bold"
                                style="color:#4F6F52;">
                                Deskripsi Menu
                            </h6>

                            <p class="text-muted mb-0">
                                {{ $menu->deskripsi }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="alert alert-warning">
                Belum ada menu rekomendasi untuk program ini.
            </div>

        @endforelse

    @else

        <div class="alert alert-warning">
            Kamu belum memilih program diet.
        </div>

        <a href="{{ route('pilih-program') }}"
           class="btn text-white"
           style="background-color:#4F6F52;">
            Pilih Program Diet
        </a>

    @endif

</div>

@endsection