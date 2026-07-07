@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Tambah Menu Makanan</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('menu-makanan.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Kategori</label>

                    <select name="kategori_id" class="form-control" required>

                        <option value="">-- Pilih Kategori --</option>

                        @foreach($kategori as $item)

                            <option value="{{ $item->id }}">
                                {{ $item->nama_kategori }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Menu</label>

                    <input
                        type="text"
                        name="nama_menu"
                        class="form-control"
                        value="{{ old('nama_menu') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kalori</label>

                    <input
                        type="number"
                        name="kalori"
                        class="form-control"
                        value="{{ old('kalori') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Protein (g)</label>

                    <input
                        type="number"
                        step="0.01"
                        name="protein"
                        class="form-control"
                        value="{{ old('protein') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Karbohidrat (g)</label>

                    <input
                        type="number"
                        step="0.01"
                        name="karbohidrat"
                        class="form-control"
                        value="{{ old('karbohidrat') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lemak (g)</label>

                    <input
                        type="number"
                        step="0.01"
                        name="lemak"
                        class="form-control"
                        value="{{ old('lemak') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>

                    <textarea
                        name="deskripsi"
                        class="form-control"
                        rows="4">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar</label>

                    <input
                        type="file"
                        name="gambar"
                        class="form-control"
                        accept=".jpg,.jpeg,.png">
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan
                </button>

                <a href="{{ route('menu-makanan.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

@endsection