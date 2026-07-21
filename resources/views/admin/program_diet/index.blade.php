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
            Data Program Diet
        </h2>

        <a href="{{ route('program-diet.create') }}"
           class="btn text-white"
           style="background-color:#739072;
                  border:none;
                  border-radius:12px;">

            + Tambah Program Diet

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
                            <th>Nama Program</th>
                            <th>Deskripsi</th>
                            <th>Menu Makanan</th>
                            <th width="180">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($program as $item)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>
                                        {{ $item->nama_program }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $item->deskripsi }}
                                </td>

                                <td>

                                    @forelse($item->menuMakanan as $menu)

                                        <span class="badge mb-1"
                                              style="background-color:#739072;
                                                     padding:8px 12px;
                                                     border-radius:10px;">

                                            {{ $menu->nama_menu }}

                                        </span>

                                    @empty

                                        <span class="text-muted">
                                            Belum ada menu
                                        </span>

                                    @endforelse

                                </td>

                                <td>

                                    <a href="{{ route('program-diet.edit', $item->id) }}"
                                       class="btn btn-sm"
                                       style="background-color:#ECE3CE;
                                              color:#4F6F52;
                                              border:none;
                                              border-radius:10px;">

                                        Edit

                                    </a>

                                    <form action="{{ route('program-diet.destroy', $item->id) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus?')"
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

                                <td colspan="5" class="text-center">

                                    Belum ada data Program Diet.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $program->links() }}
            </div>

        </div>

    </div>

</div>

@endsection