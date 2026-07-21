@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4 fw-bold" style="color:#4F6F52;">
        Halo, {{ Auth::user()->name }}!
    </h2>

    <div class="row">

        {{-- Progress Menuju Target Berat --}}
        <div class="col-md-12 mb-4">
            <div class="card shadow"
                 style="border-radius:20px;
                        background-color:#FFFDF7;
                        border:none;">

                <div class="card-body text-center">

                    <h5 style="color:#4F6F52;">
                        🎯 Progress Menuju Target Berat
                    </h5>

                    @if($user->berat_badan && $user->target_berat)

                        <h6>
                            Berat saat ini :
                            <strong>{{ $user->berat_badan }} kg</strong>
                        </h6>

                        <h6>
                            Target :
                            <strong>{{ $user->target_berat }} kg</strong>
                        </h6>

                        @if($user->berat_badan > $user->target_berat)

                            <p class="text-danger">
                                Kurangi
                                <strong>{{ $selisih }} kg</strong>
                                lagi untuk mencapai target.
                            </p>

                        @elseif($user->berat_badan < $user->target_berat)

                            <p class="text-primary">
                                Tambah
                                <strong>{{ $selisih }} kg</strong>
                                lagi untuk mencapai target.
                            </p>

                        @else

                            <p class="text-success">
                                🎉 Selamat! Target berat badan sudah tercapai.
                            </p>

                        @endif

                    @else

                        <p>
                            Lengkapi profil terlebih dahulu.
                        </p>

                    @endif

                </div>

            </div>
        </div>

        {{-- Profil --}}
        <div class="col-md-4 mb-3">
            <div class="card shadow h-100"
                 style="border-radius:20px;
                        background-color:#FFFDF7;
                        border:none;">

                <div class="card-body text-center">

                    <h5 class="card-title">Profil</h5>

                    <p>
                        Lengkapi data diri dan target berat badan.
                    </p>

                    <a href="{{ route('profile.edit') }}"
                       class="btn text-white w-100"
                       style="background-color:#739072;border:none;">
                        Edit Profil
                    </a>

                </div>

            </div>
        </div>

        {{-- Program Diet --}}
        <div class="col-md-4 mb-3">
            <div class="card shadow h-100"
                 style="border-radius:20px;
                        background-color:#FFFDF7;
                        border:none;">

                <div class="card-body text-center">

                    <h5 class="card-title">Program Diet</h5>

                    @if(Auth::user()->programDiet)

                        <p>
                            Kamu sudah memilih program
                            <strong>
                                {{ Auth::user()->programDiet->nama_program }}
                            </strong>
                        </p>

                        <a href="{{ route('program-saya') }}"
                           class="btn text-white w-100 mb-2"
                           style="background-color:#4F6F52;
                                  border:none;">
                            Lihat Program Saya
                        </a>

                        <a href="{{ route('pilih-program') }}"
                           class="btn w-100"
                           style="background-color:#ECE3CE;
                                  color:#4F6F52;
                                  border:none;">
                            Ganti Program
                        </a>

                    @else

                        <p>
                            Pilih program diet yang sesuai dengan kebutuhanmu.
                        </p>

                        <a href="{{ route('pilih-program') }}"
                           class="btn text-white w-100"
                           style="background-color:#4F6F52;
                                  border:none;">
                            Pilih Program
                        </a>

                    @endif

                </div>

            </div>
        </div>

        {{-- Progress Diet --}}
        <div class="col-md-4 mb-3">
            <div class="card shadow h-100"
                 style="border-radius:20px;
                        background-color:#FFFDF7;
                        border:none;">

                <div class="card-body text-center">

                    <h5 class="card-title">Progress Diet</h5>

                    <p>
                        Catat perkembangan berat badan dan BMI.
                    </p>

                    <a href="{{ route('progress-diet.index') }}"
                       class="btn w-100"
                       style="background-color:#ECE3CE;
                              color:#4F6F52;
                              border:none;">
                        Lihat Progress
                    </a>

                </div>

            </div>
        </div>

    </div>

</div>

@endsection