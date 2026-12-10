
@extends('user')

@section('title', 'Analisis Pertumbuhan')

@section('content')

<style>
    .monitor-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .monitor-header h3 {
        color: #365c43;
        font-size: 19px;
        margin-bottom: 7px;
    }

    .monitor-header p {
        color: #91a097;
        font-size: 13px;
        margin: 0;
    }

    .monitor-info {
        background: #edf5ed;
        border: 1px solid #e1ede1;
        border-radius: 13px;
        padding: 17px 20px;
        margin-bottom: 25px;
        color: #78917d;
        font-size: 13px;
        line-height: 1.6;
    }

    .btn-monitor {
        display: inline-block;
        background: #4f8962;
        color: white;
        text-decoration: none;
        padding: 11px 17px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-monitor:hover {
        background: #3e7250;
        color: white;
    }

    .child-monitor-card {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 16px;
        padding: 23px;
        margin-bottom: 18px;
        box-shadow: 0 4px 15px rgba(40,70,48,0.03);
    }

    .child-monitor-title {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 18px;
    }

    .child-monitor-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf3eb;
        border-radius: 13px;
        font-size: 22px;
    }

    .child-monitor-title h4 {
        font-size: 16px;
        color: #45664e;
        margin-bottom: 5px;
    }

    .child-monitor-title p {
        font-size: 12px;
        color: #91a097;
        margin: 0;
    }

    .record-title {
        color: #52675a;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .record-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .record-item {
        background: #f6f9f6;
        padding: 14px;
        border-radius: 11px;
    }

    .record-item span {
        display: block;
        color: #91a097;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .record-item strong {
        color: #45664e;
        font-size: 15px;
    }

    .empty-monitor {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 16px;
        text-align: center;
        padding: 40px 20px;
    }

    .empty-monitor-icon {
        font-size: 42px;
        margin-bottom: 15px;
    }

    .empty-monitor h4 {
        color: #45664e;
        font-size: 17px;
        margin-bottom: 8px;
    }

    .empty-monitor p {
        color: #96a39a;
        font-size: 13px;
        line-height: 1.6;
    }

    .success-message {
        background: #e8f5e9;
        color: #397653;
        padding: 14px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    @media(max-width: 600px) {
        .record-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="monitor-header">

    @if($children->isNotEmpty())
        <a href="{{ route('user.pemantauan.create') }}" class="btn-monitor">
            + Tambah Pemeriksaan
        </a>
    @endif
</div>

@if(session('success'))
    <div class="success-message">
        ✓ {{ session('success') }}
    </div>
@endif

<div class="monitor-info">
    💡 <strong>Pentingnya pemantauan:</strong>
    Pencatatan berat dan tinggi badan secara berkala membantu
    mengetahui perkembangan pertumbuhan anak dan menjadi dasar
    penilaian status gizi.
</div>

@if($children->isEmpty())

    <div class="empty-monitor">
        <div class="empty-monitor-icon">👶</div>
        <h4>Belum Ada Data Anak</h4>
        <p>
            Tambahkan data anak terlebih dahulu sebelum melakukan
            pemantauan pertumbuhan.
        </p>

        <a href="{{ route('user.anak.create') }}"
           class="btn-monitor">
            + Tambah Data Anak
        </a>
    </div>

@else

    @foreach($children as $child)

        <div class="child-monitor-card">

            <div class="child-monitor-title">
                <div class="child-monitor-icon">
                    {{ $child->gender === 'L' ? '👦' : '👧' }}
                </div>

                <div>
                    <h4>{{ $child->name }}</h4>
                    <p>
                        {{ $child->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </p>
                </div>
            </div>

            <div class="record-title">
                Riwayat Pemeriksaan
            </div>

            @forelse($child->growthMonitorings as $record)

    <div class="record-grid" style="margin-bottom: 12px;">

        <div class="record-item">
            <span>Tanggal Pemeriksaan</span>
            <strong>{{ $record->measurement_date->format('d/m/Y') }}</strong>
        </div>

        <div class="record-item">
            <span>Berat Badan</span>
            <strong>{{ number_format((float) $record->weight_kg, 2) }} kg</strong>
        </div>

        <div class="record-item">
            <span>Tinggi Badan</span>
            <strong>{{ number_format((float) $record->height_cm, 2) }} cm</strong>
        </div>

        <div class="record-item">
            <span>Nilai Z-score</span>
            <strong>
                @if($record->zscore_result)
                    {{ number_format($record->zscore_result['z_score'], 2) }} SD
                @else
                    Tidak tersedia
                @endif
            </strong>
        </div>

        <div class="record-item">
            <span>Kategori Pertumbuhan</span>
            <strong>
                {{ $record->zscore_result['category'] ?? 'Perlu pemeriksaan ulang' }}
            </strong>
        </div>

    </div>

@empty

    <p style="color:#96a39a; font-size:13px;">
        Belum ada riwayat pemeriksaan untuk anak ini.
    </p>

@endforelse

    @php
    $chartRecords = $child->growthMonitorings
        ->filter(fn($record) => $record->zscore_result !== null)
        ->sortBy('measurement_date')
        ->values();
@endphp

@if($chartRecords->isNotEmpty())
    <div style="margin-top: 25px;">
        <h5 style="color:#45664e; font-size:14px; margin-bottom:15px;">
            Grafik Perkembangan Z-score
        </h5>

        <div style="height:280px;">
            <canvas id="zscoreChart{{ $child->id }}"></canvas>
        </div>
    </div>
@endif

        </div>

    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    @foreach($children as $child)
        @php
            $chartRecords = $child->growthMonitorings
                ->filter(fn($record) => $record->zscore_result !== null)
                ->sortBy('measurement_date')
                ->values();
        @endphp

        @if($chartRecords->isNotEmpty())
            new Chart(
                document.getElementById('zscoreChart{{ $child->id }}'),
                {
                    type: 'line',
                    data: {
                        labels: @json($chartRecords->map(
                            fn($record) => $record->measurement_date->format('d/m/Y')
                        )),
                        datasets: [{
                            label: 'Nilai Z-score',
                            data: @json($chartRecords->map(
                                fn($record) => $record->zscore_result['z_score']
                            )),
                            borderColor: '#4f8962',
                            backgroundColor: 'rgba(79,137,98,0.12)',
                            borderWidth: 2,
                            pointRadius: 5,
                            pointBackgroundColor: '#4f8962',
                            tension: 0.3,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                title: {
                                    display: true,
                                    text: 'Z-score (SD)'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Tanggal Pemeriksaan'
                                }
                            }
                        }
                    }
                }
            );
        @endif
    @endforeach
});
</script>

@endif

@endsection
