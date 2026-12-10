@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Hasil Z-Score</h4>
            <p class="text-muted mb-0">
                Rekapitulasi hasil perhitungan pertumbuhan anak berdasarkan standar WHO.
            </p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Anak</th>
                            <th>Orang Tua</th>
                            <th>Tanggal Pemeriksaan</th>
                            <th>Usia</th>
                            <th>Z-Score</th>
                            <th>Kategori</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($results as $index => $result)
                            @php
                                $monitoring = $result['monitoring'];
                                $calculation = $result['calculation'];
                            @endphp

                            <tr>
                                <td>{{ $monitorings->firstItem() + $index }}</td>

                                <td class="fw-semibold">
                                    {{ $monitoring->child->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $monitoring->child->parent_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $monitoring->measurement_date?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>
                                    @if ($calculation['age_days'] !== null)
                                        {{ $calculation['age_days'] }} hari
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if ($calculation['z_score'] !== null)
                                        {{ number_format($calculation['z_score'], 2, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    {{ $calculation['category'] }}
                                </td>

                                <td>
                                    @if ($result['error'])
                                        <span class="badge bg-danger">Tidak Dapat Dihitung</span>
                                    @elseif ($calculation['is_flagged'])
                                        <span class="badge bg-warning text-dark">Perlu Verifikasi</span>
                                    @else
                                        <span class="badge bg-success">Terhitung</span>
                                    @endif
                                </td>
                            </tr>

                            @if ($result['error'])
                                <tr>
                                    <td colspan="8" class="text-danger small pt-0">
                                        Keterangan: {{ $result['error'] }}
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada data hasil pemeriksaan.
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