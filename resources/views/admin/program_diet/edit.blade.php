@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header bg-warning">
            <h4>Edit Program Diet</h4>
        </div>

        <div class="card-body">

            <form
                action="{{ route('program-diet.update',$program->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">

                        Nama Program

                    </label>

                    <input
                        type="text"
                        name="nama_program"
                        class="form-control"
                        value="{{ $program->nama_program }}"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Deskripsi

                    </label>

                    <textarea
                        name="deskripsi"
                        rows="4"
                        class="form-control">{{ $program->deskripsi }}</textarea>

                </div>

                <hr>

                <h5>Pilih Menu Makanan</h5>

                @foreach($menu as $item)

                    <div class="form-check">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="menu_makanan[]"
                            value="{{ $item->id }}"

                            {{ $program->menuMakanan->contains($item->id) ? 'checked' : '' }}

                            id="menu{{ $item->id }}">

                        <label
                            class="form-check-label"
                            for="menu{{ $item->id }}">

                            {{ $item->nama_menu }}
                            ({{ $item->kalori }} kkal)

                        </label>

                    </div>

                @endforeach

                <br>

                <button
                    type="submit"
                    class="btn btn-success">

                    Update

                </button>

                <a
                    href="{{ route('program-diet.index') }}"
                    class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection