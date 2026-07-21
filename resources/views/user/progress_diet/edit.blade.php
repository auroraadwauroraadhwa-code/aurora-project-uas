@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4 fw-bold" style="color:#4F6F52;">
        Edit Progress Diet
    </h2>

    <div class="card shadow"
         style="border-radius:20px;
                background-color:#FFFDF7;
                border:none;">

        <div class="card-header text-white"
             style="background-color:#4F6F52;
                    border-radius:20px 20px 0 0;">

            <h4 class="mb-0">
                Edit Data Progress
            </h4>

        </div>

        <div class="card-body p-4">

            <form action="{{ route('progress-diet.update', $progress->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        style="border-radius:12px;"
                        value="{{ old('tanggal', $progress->tanggal) }}"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Berat Badan (kg)
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="berat_badan"
                        class="form-control"
                        style="border-radius:12px;"
                        value="{{ old('berat_badan', $progress->berat_badan) }}"
                        required>

                </div>

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Catatan
                    </label>

                    <textarea
                        name="catatan"
                        class="form-control"
                        style="border-radius:12px;"
                        rows="4">{{ old('catatan', $progress->catatan) }}</textarea>

                </div>

                <button
                    type="submit"
                    class="btn text-white"
                    style="background-color:#4F6F52;
                           border:none;
                           border-radius:12px;">

                    Update

                </button>

                <a href="{{ route('progress-diet.index') }}"
                   class="btn ms-2"
                   style="background-color:#ECE3CE;
                          color:#4F6F52;
                          border:none;
                          border-radius:12px;">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection