@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold" style="color:#4F6F52;">
            Data Kategori Makanan
        </h2>

        <a href="{{ route('kategori.create') }}"
           class="btn text-white"
           style="background-color:#739072;
                  border:none;
                  border-radius:12px;">

            + Tambah Kategori

        </a>

    </div>

    @if(session('success'))
        <div class="alert"
             style="background-color:#DCE8D5;
                    color:#4F6F52;
                    border:none;
                    border-radius:12px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow"
         style="border-radius:20px;
                background-color:#FFFDF7;
                border:none;">

        <div class="card-body">

            <table class="table table-hover align-middle">

                <thead class="text-white"
                       style="background-color:#4F6F52;">

                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th width="220">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($kategori as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $item->nama_kategori }}</strong>
                        </td>

                        <td>

                            <a href="{{ route('kategori.edit',$item->id) }}"
                               class="btn btn-sm"
                               style="background-color:#ECE3CE;
                                      color:#4F6F52;
                                      border:none;
                                      border-radius:10px;">

                                Edit

                            </a>

                            <form action="{{ route('kategori.destroy',$item->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Hapus kategori?')"
                                    class="btn btn-sm text-white"
                                    style="background-color:#A94442;
                                           border:none;
                                           border-radius:10px;">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3" class="text-center">
                            Tidak ada data kategori.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

            <div class="mt-3">
                {{ $kategori->links() }}
            </div>

        </div>

    </div>

</div>

@endsection