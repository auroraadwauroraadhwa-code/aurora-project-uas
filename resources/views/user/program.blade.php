@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4 fw-bold" style="color:#4F6F52;">
        Pilih Program Diet
    </h2>

    <div class="card shadow"
         style="border-radius:20px;
                background-color:#FFFDF7;
                border:none;">

        <div class="card-header text-white"
             style="background-color:#4F6F52;
                    border-radius:20px 20px 0 0;">

            <h4 class="mb-0">
                Pilih Program Diet yang Sesuai
            </h4>

        </div>

        <div class="card-body p-4">

            <form action="{{ route('pilih-program.store') }}" method="POST">

                @csrf

                @foreach($program as $item)

                    <div class="border p-3 mb-3"
                         style="border-radius:15px;
                                background-color:#F8F5E9;">

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="program_diet_id"
                                value="{{ $item->id }}"
                                id="program{{ $item->id }}"
                                required>

                            <label class="form-check-label ms-2 w-100"
                                   for="program{{ $item->id }}">

                                <h5 style="color:#4F6F52;">
                                    {{ $item->nama_program }}
                                </h5>

                                <p class="text-muted mb-0">
                                    {{ $item->deskripsi }}
                                </p>

                            </label>

                        </div>

                    </div>

                @endforeach

                <button type="submit"
                        class="btn text-white"
                        style="background-color:#739072;
                               border:none;
                               border-radius:12px;">

                    Simpan Pilihan

                </button>

            </form>

        </div>

    </div>

</div>

@endsection