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

            <h4 class="mb-0">Edit Kategori Makanan</h4>

        </div>

        <div class="card-body p-4">

            <form action="{{ route('kategori.update', $kategori->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-4">

                    <label class="form-label fw-semibold"
                           style="color:#4F6F52;">
                        Nama Kategori
                    </label>

                    <input type="text"
                           name="nama_kategori"
                           class="form-control"
                           style="border-radius:12px;"
                           value="{{ $kategori->nama_kategori }}"
                           required>

                </div>

                <button type="submit"
                        class="btn text-white"
                        style="background-color:#739072;
                               border:none;
                               border-radius:12px;">

                    Update

                </button>

                <a href="{{ route('kategori.index') }}"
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