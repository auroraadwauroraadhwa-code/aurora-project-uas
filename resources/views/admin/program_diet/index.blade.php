@extends('layouts.app')

@section('content')

<div class="container">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Program Diet</h2>

        <a href="{{ route('program-diet.create') }}" class="btn btn-primary">
            + Tambah Program
        </a>
    </div>

    <table class="table table-bordered table-hover">

        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Program</th>
                <th>Deskripsi</th>
                <th width="170">Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($program as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->nama_program }}</td>

                <td>{{ $item->deskripsi }}</td>

                <td>

                    <a href="{{ route('program-diet.edit',$item->id) }}"
                        class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form action="{{ route('program-diet.destroy',$item->id) }}"
                        method="POST"
                        style="display:inline">

                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('Hapus program?')"
                            class="btn btn-danger btn-sm">

                            Hapus

                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="4" class="text-center">

                    Belum ada Program Diet.

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

    {{ $program->links() }}

</div>

@endsection