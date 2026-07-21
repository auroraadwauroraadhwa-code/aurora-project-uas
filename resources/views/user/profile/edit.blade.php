@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4 fw-bold" style="color:#4F6F52;">
        Profil Saya
    </h2>

    <div class="card shadow"
         style="border-radius:20px;
                background-color:#FFFDF7;
                border:none;">

        <div class="card-body p-4">

            <form action="{{ route('profile.update') }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Umur
                    </label>

                    <input type="number"
                           name="umur"
                           class="form-control"
                           value="{{ old('umur', $user->umur) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Jenis Kelamin
                    </label>

                    <select name="jenis_kelamin"
                            class="form-control">

                        <option value="Laki-laki"
                            {{ $user->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                            {{ $user->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                            Perempuan
                        </option>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Tinggi Badan (cm)
                    </label>

                    <input type="number"
                           name="tinggi_badan"
                           class="form-control"
                           value="{{ old('tinggi_badan', $user->tinggi_badan) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Berat Badan (kg)
                    </label>

                    <input type="number"
                           step="0.01"
                           name="berat_badan"
                           class="form-control"
                           value="{{ old('berat_badan', $user->berat_badan) }}"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Target Berat (kg)
                    </label>

                    <input type="number"
                           step="0.01"
                           name="target_berat"
                           class="form-control"
                           value="{{ old('target_berat', $user->target_berat) }}"
                           required>
                </div>

                <button type="submit"
                        class="btn text-white"
                        style="background-color:#4F6F52;
                               border:none;
                               border-radius:12px;">
                    Simpan Profil
                </button>

            </form>

        </div>

    </div>

</div>

@endsection