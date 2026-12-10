
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Data Anak</h3>
        <p class="text-muted mb-0">
            Daftar seluruh anak yang terdaftar di STUNTOVIA.
        </p>
    </div>

    <!-- RINGKASAN -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Anak Terdaftar</p>
                    <h3 class="fw-bold mb-0">{{ $children->total() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL DATA ANAK -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Anak</th>
                            <th>Nama Orang Tua</th>
                            <th>Jenis Kelamin</th>
                            <th>Tanggal Lahir</th>
                            <th>Pengguna</th>
                            <th>Jumlah Pemantauan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($children as $child)
                            <tr>
                                <td>
                                    {{ $children->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $child->name }}
                                </td>

                                <td>
                                    {{ $child->parent_name ?? '-' }}
                                </td>

                                <td>
                                    @if($child->gender == 'L')
                                        Laki-laki
                                    @elseif($child->gender == 'P')
                                        Perempuan
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    {{ $child->birth_date?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>
                                    {{ $child->user->name ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ $child->growth_monitorings_count }} kali
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted py-4">
                                    Belum ada data anak terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $children->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

@endsection
