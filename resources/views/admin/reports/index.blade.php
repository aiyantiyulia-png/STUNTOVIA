
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3>📊 Laporan Pertumbuhan Anak</h3>
        <p class="text-muted">Rekapitulasi data pemantauan dan hasil Z-score anak.</p>
    </div>

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Anak Terdaftar</p>
                    <h3>{{ $totalChildren }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pemeriksaan</p>
                    <h3>{{ $totalMonitorings }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- REKAP KATEGORI --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="mb-3">Rekapitulasi Kategori Z-score</h5>

            <div class="row g-3">
                @foreach($categories as $category => $total)
                    <div class="col-md-4">
                        <div class="p-3 rounded bg-light">
                            <div class="text-muted small">{{ $category }}</div>
                            <h4 class="mb-0">{{ $total }}</h4>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- FILTER TANGGAL --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5>Filter Periode Pemeriksaan</h5>

            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="start_date"
                        class="form-control"
                        value="{{ request('start_date') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="end_date"
                        class="form-control"
                        value="{{ request('end_date') }}">
                </div>

                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button class="btn btn-success">Terapkan</button>
                    <a href="{{ route('admin.reports.index') }}"
                        class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL LAPORAN --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="mb-3">Riwayat Pemantauan Anak</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Anak</th>
                            <th>Nama Orang Tua</th>
                            <th>Tanggal Pemeriksaan</th>
                            <th>Berat Badan</th>
                            <th>Tinggi Badan</th>
                            <th>Z-score</th>
                            <th>Kategori</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($results as $index => $item)
                            @php
                                $monitoring = $item['monitoring'];
                                $calculation = $item['calculation'];
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $monitoring->child->name ?? '-' }}</td>
                                <td>{{ $monitoring->child->parent_name ?? '-' }}</td>
                                <td>{{ $monitoring->measurement_date?->format('d-m-Y') }}</td>
                                <td>{{ $monitoring->weight_kg }} kg</td>
                                <td>{{ $monitoring->height_cm }} cm</td>
                                <td>
                                    {{ $calculation['z_score'] !== null
                                        ? number_format($calculation['z_score'], 2) . ' SD'
                                        : '-' }}
                                </td>
                                <td>{{ $calculation['category'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    Belum ada data pemantauan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
