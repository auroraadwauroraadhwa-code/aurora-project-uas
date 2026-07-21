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

            <h4 class="mb-0">Edit Menu Makanan</h4>

        </div>

        <div class="card-body p-4">

            <form action="{{ route('menu-makanan.update', $menu->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label fw-semibold"
                           style="color:#4F6F52;">
                        Kategori
                    </label>

                    <select name="kategori_id"
                            class="form-control"
                            style="border-radius:12px;"
                            required>

                        @foreach($kategori as $item)

                            <option value="{{ $item->id }}"
                                {{ $menu->kategori_id == $item->id ? 'selected' : '' }}>

                                {{ $item->nama_kategori }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold"
                           style="color:#4F6F52;">
                        Nama Menu
                    </label>

                    <input type="text"
                           name="nama_menu"
                           class="form-control"
                           style="border-radius:12px;"
                           value="{{ $menu->nama_menu }}"
                           required>

                </div>

                <div class="row">

                    <div class="col-md-3 mb-3">

                        <label class="form-label fw-semibold"
                               style="color:#4F6F52;">
                            Kalori
                        </label>

                        <input type="number"
                               name="kalori"
                               class="form-control"
                               style="border-radius:12px;"
                               value="{{ $menu->kalori }}"
                               required>

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label fw-semibold"
                               style="color:#4F6F52;">
                            Protein (g)
                        </label>

                        <input type="number"
                               step="0.01"
                               name="protein"
                               class="form-control"
                               style="border-radius:12px;"
                               value="{{ $menu->protein }}"
                               required>

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label fw-semibold"
                               style="color:#4F6F52;">
                            Karbohidrat (g)
                        </label>

                        <input type="number"
                               step="0.01"
                               name="karbohidrat"
                               class="form-control"
                               style="border-radius:12px;"
                               value="{{ $menu->karbohidrat }}"
                               required>

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label fw-semibold"
                               style="color:#4F6F52;">
                            Lemak (g)
                        </label>

                        <input type="number"
                               step="0.01"
                               name="lemak"
                               class="form-control"
                               style="border-radius:12px;"
                               value="{{ $menu->lemak }}"
                               required>

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold"
                           style="color:#4F6F52;">
                        Deskripsi
                    </label>

                    <textarea name="deskripsi"
                              class="form-control"
                              rows="4"
                              style="border-radius:12px;">{{ $menu->deskripsi }}</textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold"
                           style="color:#4F6F52;">
                        Gambar Saat Ini
                    </label>

                    <br>

                    @if($menu->gambar)

                        <img src="{{ asset('storage/'.$menu->gambar) }}"
                             width="180"
                             class="img-thumbnail"
                             style="border-radius:15px;">

                    @else

                        <p class="text-muted">
                            Tidak ada gambar.
                        </p>

                    @endif

                </div>

                <div class="mb-4">

                    <label class="form-label fw-semibold"
                           style="color:#4F6F52;">
                        Ganti Gambar
                    </label>

                    <input type="file"
                           name="gambar"
                           class="form-control"
                           style="border-radius:12px;"
                           accept=".jpg,.jpeg,.png">

                </div>

                <button type="submit"
                        class="btn text-white"
                        style="background-color:#739072;
                               border:none;
                               border-radius:12px;">

                    Update

                </button>

                <a href="{{ route('menu-makanan.index') }}"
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