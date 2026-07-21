@extends('layouts.app')

@section('content')

<div class="container">

    @if(session('success'))
        <div class="alert"
             style="background-color:#DCE8D5;
                    color:#4F6F52;
                    border:none;
                    border-radius:12px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold" style="color:#4F6F52;">
            Data Menu Makanan
        </h2>

        <a href="{{ route('menu-makanan.create') }}"
           class="btn text-white"
           style="background-color:#739072;
                  border:none;
                  border-radius:12px;">

            + Tambah Menu

        </a>

    </div>

    <div class="card shadow"
         style="border-radius:20px;
                background-color:#FFFDF7;
                border:none;">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="text-white"
                           style="background-color:#4F6F52;">

                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Kategori</th>
                            <th>Nama Menu</th>
                            <th>Kalori</th>
                            <th>Protein</th>
                            <th>Karbohidrat</th>
                            <th>Lemak</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($menu as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td width="120">

                                @if($item->gambar)

                                    <img src="{{ asset('storage/'.$item->gambar) }}"
                                         width="90"
                                         class="img-thumbnail"
                                         style="border-radius:12px;">

                                @else

                                    <span class="text-muted">
                                        Tidak ada gambar
                                    </span>

                                @endif

                            </td>

                            <td>
                                <span class="badge"
                                      style="background-color:#739072;">
                                    {{ $item->kategori->nama_kategori }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $item->nama_menu }}</strong>
                            </td>

                            <td>{{ $item->kalori }} kkal</td>

                            <td>{{ $item->protein }} g</td>

                            <td>{{ $item->karbohidrat }} g</td>

                            <td>{{ $item->lemak }} g</td>

                            <td width="180">

                                <a href="{{ route('menu-makanan.edit',$item->id) }}"
                                   class="btn btn-sm"
                                   style="background-color:#ECE3CE;
                                          color:#4F6F52;
                                          border:none;
                                          border-radius:10px;">

                                    Edit

                                </a>

                                <form
                                    action="{{ route('menu-makanan.destroy',$item->id) }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Hapus menu ini?')"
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

                            <td colspan="9" class="text-center">

                                Belum ada data menu makanan.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $menu->links() }}
            </div>

        </div>

    </div>

</div>

@endsection