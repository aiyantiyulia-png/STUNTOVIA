@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Hasil Z-score</h3>
        <p class="text-muted mb-0">
            Hasil pemantauan pertumbuhan anak berdasarkan indikator TB/U.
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
                            <th>Umur</th>
                            <th>Z-score</th>
                            <th>Kategori</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($results as $index => $result)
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
                                    {{ isset($calculation['age_days']) ? $calculation['age_days'] . ' hari' : '-' }}
                                </td>
                                <td>
                                    {{ $calculation['z_score'] !== null ? number_format($calculation['z_score'], 2, ',', '.') : '-' }}
                                </td>
                                <td>{{ $calculation['category'] }}</td>
                                <td>
                                    @if($result['error'])
                                        <span class="badge bg-secondary">Tidak dapat dihitung</span>
                                    @elseif($calculation['is_flagged'])
                                        <span class="badge bg-warning text-dark">Perlu Verifikasi</span>
                                    @else
                                        <span class="badge bg-success">Terhitung</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada hasil pemeriksaan.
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