@extends('layouts.app')

@section('content')

<div class="container">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Menu Makanan</h2>

        <a href="{{ route('menu-makanan.create') }}" class="btn btn-primary">
            + Tambah Menu
        </a>
    </div>

    <table class="table table-bordered table-hover align-middle">

        <thead class="table-dark">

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
                             class="img-thumbnail">

                    @else

                        Tidak ada gambar

                    @endif

                </td>

                <td>{{ $item->kategori->nama_kategori }}</td>

                <td>{{ $item->nama_menu }}</td>

                <td>{{ $item->kalori }} kkal</td>

                <td>{{ $item->protein }} g</td>

                <td>{{ $item->karbohidrat }} g</td>

                <td>{{ $item->lemak }} g</td>

                <td width="180">

                    <a href="{{ route('menu-makanan.edit',$item->id) }}"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form
                        action="{{ route('menu-makanan.destroy',$item->id) }}"
                        method="POST"
                        style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('Hapus menu ini?')"
                            class="btn btn-danger btn-sm">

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

    {{ $menu->links() }}

</div>

@endsection