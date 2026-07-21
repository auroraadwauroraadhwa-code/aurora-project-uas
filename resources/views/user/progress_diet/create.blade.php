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

            <h3 class="mb-0">Tambah Progress Diet</h3>

        </div>

        <div class="card-body p-4">

            <form action="{{ route('progress-diet.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label fw-semibold"
                           style="color:#4F6F52;">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        style="border-radius:12px;"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold"
                           style="color:#4F6F52;">
                        Berat Badan (kg)
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="berat_badan"
                        class="form-control"
                        style="border-radius:12px;"
                        required>

                </div>

                <div class="mb-4">

                    <label class="form-label fw-semibold"
                           style="color:#4F6F52;">
                        Catatan
                    </label>

                    <textarea
                        name="catatan"
                        class="form-control"
                        rows="4"
                        style="border-radius:12px;"></textarea>

                </div>

                <button
                    type="submit"
                    class="btn text-white"
                    style="background-color:#739072;
                           border:none;
                           border-radius:12px;">

                    Simpan

                </button>

                <a href="{{ route('progress-diet.index') }}"
                   class="btn"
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