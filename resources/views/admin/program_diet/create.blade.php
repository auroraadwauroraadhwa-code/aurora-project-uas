@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow"
         style="border-radius:20px;
                background-color:#FFFDF7;
                border:none;">

        <div class="card-header text-white"
             style="background-color:#4F6F52;
                    border-radius:20px 20px 0 0;">

            <h4 class="mb-0">Tambah Program Diet</h4>

        </div>

        <div class="card-body p-4">

            <form action="{{ route('program-diet.store') }}" method="POST">

                @csrf

                <div class="mb-4">

                    <label class="form-label fw-semibold"
                           style="color:#4F6F52;">
                        Nama Program
                    </label>

                    <input
                        type="text"
                        name="nama_program"
                        class="form-control"
                        style="border-radius:12px;"
                        required>

                </div>

                <div class="mb-4">

                    <label class="form-label fw-semibold"
                           style="color:#4F6F52;">
                        Deskripsi
                    </label>

                    <textarea
                        name="deskripsi"
                        rows="4"
                        class="form-control"
                        style="border-radius:12px;"></textarea>

                </div>

                <hr>

                <h5 class="mb-3"
                    style="color:#4F6F52;">
                    Pilih Menu Makanan
                </h5>

                <div class="row">

                    @foreach($menu as $item)

                        <div class="col-md-6 mb-3">

                            <div class="card"
                                 style="border-radius:15px;
                                        background-color:#F8F5E9;
                                        border:none;">

                                <div class="card-body">

                                    <div class="form-check">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="menu_makanan[]"
                                            value="{{ $item->id }}"
                                            id="menu{{ $item->id }}">

                                        <label
                                            class="form-check-label"
                                            for="menu{{ $item->id }}">

                                            <strong>
                                                {{ $item->nama_menu }}
                                            </strong>

                                            <br>

                                            <small class="text-muted">
                                                {{ $item->kalori }} kkal
                                            </small>

                                        </label>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-4">

                    <button
                        type="submit"
                        class="btn text-white"
                        style="background-color:#739072;
                               border:none;
                               border-radius:12px;">

                        Simpan

                    </button>

                    <a
                        href="{{ route('program-diet.index') }}"
                        class="btn"
                        style="background-color:#ECE3CE;
                               color:#4F6F52;
                               border:none;
                               border-radius:12px;">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection