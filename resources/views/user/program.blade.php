@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header bg-success text-white">

            <h3>Pilih Program Diet</h3>

        </div>

        <div class="card-body">

            <form action="{{ route('pilih-program.store') }}" method="POST">

                @csrf

                @foreach($program as $item)

                    <div class="form-check border rounded p-3 mb-3">

                        <input
                            class="form-check-input"
                            type="radio"
                            name="program_diet_id"
                            value="{{ $item->id }}"
                            id="program{{ $item->id }}"
                            required>

                        <label class="form-check-label ms-2" for="program{{ $item->id }}">

                            <h5>{{ $item->nama_program }}</h5>

                            <p class="text-muted mb-0">

                                {{ $item->deskripsi }}

                            </p>

                        </label>

                    </div>

                @endforeach

                <button type="submit" class="btn btn-success">

                    Simpan Pilihan

                </button>

            </form>

        </div>

    </div>

</div>

@endsection