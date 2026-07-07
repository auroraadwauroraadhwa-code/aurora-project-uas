@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header bg-primary text-white">
            <h4>Tambah Program Diet</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('program-diet.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">Nama Program</label>

                    <input
                        type="text"
                        name="nama_program"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Deskripsi</label>

                    <textarea
                        name="deskripsi"
                        rows="4"
                        class="form-control"></textarea>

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

                    Simpan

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