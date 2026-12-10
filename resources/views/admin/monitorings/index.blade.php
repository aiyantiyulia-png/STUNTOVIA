@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Data Pemantauan</h3>
        <p class="text-muted mb-0">
            Daftar seluruh pemeriksaan pertumbuhan anak di STUNTOVIA.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Anak</th>
                            <th>Orang Tua</th>
                            <th>Tanggal Pemeriksaan</th>
                            <th>Berat Badan</th>
                            <th>Tinggi Badan</th>
                            <th>Metode Pengukuran</th>
                            <th>Pengguna</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($monitorings as $monitoring)
                            <tr>
                                <td>{{ $monitorings->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">
                                    {{ $monitoring->child->name ?? '-' }}
                                </td>
                                <td>{{ $monitoring->child->parent_name ?? '-' }}</td>
                                <td>
                                    {{ $monitoring->measurement_date?->format('d/m/Y') ?? '-' }}
                                </td>
                                <td>
                                    {{ $monitoring->weight_kg !== null ? number_format((float) $monitoring->weight_kg, 1, ',', '.') . ' kg' : '-' }}
                                </td>
                                <td>
                                    {{ $monitoring->height_cm !== null ? number_format((float) $monitoring->height_cm, 1, ',', '.') . ' cm' : '-' }}
                                </td>
                                <td>{{ $monitoring->measurement_method ?? '-' }}</td>
                                <td>{{ $monitoring->child->user->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada data pemantauan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $monitorings->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection