@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header bg-warning">
            <h4>Edit Menu Makanan</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('menu-makanan.update', $menu->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">Kategori</label>

                    <select name="kategori_id" class="form-control" required>

                        @foreach($kategori as $item)

                            <option value="{{ $item->id }}"
                                {{ $menu->kategori_id == $item->id ? 'selected' : '' }}>

                                {{ $item->nama_kategori }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">Nama Menu</label>

                    <input type="text"
                           name="nama_menu"
                           class="form-control"
                           value="{{ $menu->nama_menu }}"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Kalori</label>

                    <input type="number"
                           name="kalori"
                           class="form-control"
                           value="{{ $menu->kalori }}"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Protein</label>

                    <input type="number"
                           step="0.01"
                           name="protein"
                           class="form-control"
                           value="{{ $menu->protein }}"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Karbohidrat</label>

                    <input type="number"
                           step="0.01"
                           name="karbohidrat"
                           class="form-control"
                           value="{{ $menu->karbohidrat }}"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Lemak</label>

                    <input type="number"
                           step="0.01"
                           name="lemak"
                           class="form-control"
                           value="{{ $menu->lemak }}"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Deskripsi</label>

                    <textarea name="deskripsi"
                              class="form-control"
                              rows="4">{{ $menu->deskripsi }}</textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">Gambar Saat Ini</label><br>

                    @if($menu->gambar)

                        <img src="{{ asset('storage/'.$menu->gambar) }}"
                             width="150"
                             class="img-thumbnail">

                    @else

                        <p>Tidak ada gambar.</p>

                    @endif

                </div>

                <div class="mb-3">

                    <label class="form-label">Ganti Gambar</label>

                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept=".jpg,.jpeg,.png">

                </div>

                <button type="submit" class="btn btn-success">

                    Update

                </button>

                <a href="{{ route('menu-makanan.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection