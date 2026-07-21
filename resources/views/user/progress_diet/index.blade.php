@extends('layouts.app')

@section('content')

<div class="container">

    @if(session('success'))
        <div class="alert"
             style="background-color:#DCE8D5;
                    color:#4F6F52;
                    border:none;">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold" style="color:#4F6F52;">
             Progress Diet
        </h2>

        <a href="{{ route('progress-diet.create') }}"
           class="btn text-white"
           style="background-color:#739072;
                  border:none;
                  border-radius:12px;">
            + Tambah Progress
        </a>

    </div>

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
                        <th>Tanggal</th>
                        <th>Berat Badan</th>
                        <th>BMI</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($progress as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->tanggal }}</td>

                        <td>{{ $item->berat_badan }} kg</td>

                        <td>
                            {{ $item->bmi }}

                            @if($item->bmi < 18.5)
                                <span class="badge"
                                      style="background-color:#F4E7B7;
                                             color:#6B5D00;">
                                    Kurus
                                </span>

                            @elseif($item->bmi < 25)
                                <span class="badge"
                                      style="background-color:#739072;">
                                    Normal
                                </span>

                            @elseif($item->bmi < 30)
                                <span class="badge"
                                      style="background-color:#A8BBA3;">
                                    Overweight
                                </span>

                            @else
                                <span class="badge"
                                      style="background-color:#A94442;">
                                    Obesitas
                                </span>
                            @endif
                        </td>

                        <td>{{ $item->catatan }}</td>

                        <td>

                            <a href="{{ route('progress-diet.edit', $item->id) }}"
                               class="btn btn-sm"
                               style="background-color:#ECE3CE;
                                      color:#4F6F52;
                                      border:none;">
                                Edit
                            </a>

                            <form action="{{ route('progress-diet.destroy', $item->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm text-white"
                                        style="background-color:#A94442;
                                               border:none;"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada progress diet.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

            <div class="mt-3">
                {{ $progress->links() }}
            </div>

        </div>

    </div>

</div>

@endsection