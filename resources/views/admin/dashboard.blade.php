@extends('layouts.admin')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Dashboard Admin</h3>
            <p class="text-muted mb-0">
                Selamat datang di panel administrator STUNTOVIA.
            </p>
        </div>
        <div class="text-muted small mt-2">
            <i class="bi bi-calendar3 me-1"></i>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Pengguna</p>
                        <h2 class="fw-bold mb-0">{{ $totalUsers }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
                <small class="text-muted">Pengguna terdaftar</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Anak</p>
                        <h2 class="fw-bold mb-0">{{ $totalChildren }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-person-hearts"></i>
                    </div>
                </div>
                <small class="text-muted">Anak terdaftar</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Pemeriksaan</p>
                        <h2 class="fw-bold mb-0">{{ $totalMonitorings }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-clipboard2-pulse"></i>
                    </div>
                </div>
                <small class="text-muted">Data pemantauan masuk</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Pemeriksaan Bulan Ini</p>
                        <h2 class="fw-bold mb-0">{{ $monthlyMonitorings ?? '-' }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
                <small class="text-muted">Aktivitas bulan berjalan</small>
            </div>
        </div>

    </div>

    {{-- GRAFIK DAN INFORMASI --}}
    <div class="row g-3 mb-4">

        <div class="col-lg-8">
            <div class="stat-card h-100">
                <h5 class="fw-bold mb-1">Aktivitas Pemeriksaan</h5>
                <p class="text-muted small mb-3">
                    Jumlah pemeriksaan dalam enam bulan terakhir.
                </p>
                <canvas id="monitoringChart" height="110"></canvas>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="stat-card h-100">
                <h5 class="fw-bold mb-3">Informasi STUNTOVIA</h5>

                <div class="d-flex align-items-start mb-3">
                    <i class="bi bi-people text-success me-3 fs-4"></i>
                    <div>
                        <strong>Pengguna</strong>
                        <p class="text-muted small mb-0">
                            {{ $totalUsers }} akun terdaftar.
                        </p>
                    </div>
                </div>

                <div class="d-flex align-items-start mb-3">
                    <i class="bi bi-person-hearts text-success me-3 fs-4"></i>
                    <div>
                        <strong>Data Anak</strong>
                        <p class="text-muted small mb-0">
                            {{ $totalChildren }} anak telah didaftarkan.
                        </p>
                    </div>
                </div>

                <div class="d-flex align-items-start">
                    <i class="bi bi-clipboard2-pulse text-success me-3 fs-4"></i>
                    <div>
                        <strong>Pemantauan</strong>
                        <p class="text-muted small mb-0">
                            {{ $totalMonitorings }} pemeriksaan telah tercatat.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- PENGGUNA TERBARU --}}
    <div class="stat-card mb-4">
        <h5 class="fw-bold mb-3">
            <i class="bi bi-people text-success me-2"></i>
            Pengguna Terbaru
        </h5>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Tanggal Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestUsers as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at?->format('d/m/Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Belum ada pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PEMERIKSAAN TERBARU --}}
    <div class="stat-card mb-4">
        <h5 class="fw-bold mb-3">
            <i class="bi bi-clipboard2-pulse text-success me-2"></i>
            Pemeriksaan Terbaru
        </h5>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Anak</th>
                        <th>Tanggal Pemeriksaan</th>
                        <th>Berat Badan</th>
                        <th>Tinggi Badan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestMonitorings as $monitoring)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $monitoring->child?->name ?? '-' }}</td>
                            <td>
                                {{ $monitoring->measurement_date?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td>{{ number_format((float) $monitoring->weight_kg, 2) }} kg</td>
                            <td>{{ number_format((float) $monitoring->height_cm, 2) }} cm</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                Belum ada pemeriksaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- GRAFIK --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('monitoringChart');

    if (!canvas) return;

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: @json($chartLabels ?? []),
            datasets: [{
                label: 'Jumlah Pemeriksaan',
                data: @json($chartData ?? []),
                borderColor: '#26966b',
                backgroundColor: 'rgba(38, 150, 107, 0.12)',
                fill: true,
                tension: 0.35,
                borderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
});
</script>

@endsection
