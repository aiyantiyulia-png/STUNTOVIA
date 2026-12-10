
@extends('user')

@section('title', 'Rekomendasi')

@section('content')

<style>
    .recommendation-header {
        margin-bottom: 25px;
    }

    .recommendation-header h3 {
        color: #365c43;
        font-size: 19px;
        margin-bottom: 7px;
    }

    .recommendation-header p {
        color: #91a097;
        font-size: 13px;
    }

    .recommendation-info {
        background: #edf5ed;
        border: 1px solid #e1ede1;
        border-radius: 13px;
        padding: 17px 20px;
        margin-bottom: 25px;
        color: #718879;
        font-size: 13px;
        line-height: 1.6;
    }

    .recommendation-child {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 16px;
        padding: 23px;
        margin-bottom: 22px;
        box-shadow: 0 4px 15px rgba(40,70,48,0.03);
    }

    .recommendation-child h4 {
        color: #45664e;
        font-size: 16px;
        margin-bottom: 6px;
    }

    .recommendation-date {
        color: #91a097;
        font-size: 12px;
        margin-bottom: 18px;
    }

    .recommendation-summary {
        background: #f6f9f6;
        padding: 16px;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .recommendation-summary span {
        display: block;
        color: #91a097;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .recommendation-summary strong {
        color: #45664e;
        font-size: 20px;
    }

    .recommendation-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #e4f2e5;
        color: #397653;
        margin-top: 8px;
    }

    .recommendation-warning {
        background: #fff0dc;
        color: #a66b21;
    }

    .recommendation-danger {
        background: #fce8e7;
        color: #b94b45;
    }

    .recommendation-item {
        border: 1px solid #edf1ed;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 13px;
    }

    .recommendation-item h5 {
        color: #45664e;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .recommendation-item p {
        color: #818d84;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 10px;
    }

    .recommendation-action {
        background: #f2f7f2;
        border-radius: 9px;
        padding: 12px;
        color: #66806d;
        font-size: 12px;
        line-height: 1.6;
    }

    .recommendation-empty {
        background: #faf7f0;
        border-radius: 11px;
        padding: 15px;
        color: #927a50;
        font-size: 13px;
        line-height: 1.6;
    }

    .recommendation-error {
        background: #fff3f2;
        border-radius: 11px;
        padding: 15px;
        color: #b94b45;
        font-size: 13px;
        line-height: 1.6;
    }

    .empty-recommendation {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
    }

    .empty-recommendation h4 {
        color: #45664e;
        font-size: 17px;
        margin-bottom: 9px;
    }

    .empty-recommendation p {
        color: #96a39a;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="recommendation-info">
    💡 <strong>Tentang Rekomendasi:</strong>
    Saran diberikan berdasarkan hasil Z-score terbaru
    setiap anak. Rekomendasi bersifat edukatif dan tidak
    menggantikan pemeriksaan tenaga kesehatan.
</div>

@if(count($recommendationResults) > 0)

    @foreach($recommendationResults as $item)

        @php
            $child = $item['child'];
            $monitoring = $item['monitoring'];
            $calculation = $item['calculation'];
            $recommendations = $item['recommendations'];
            $error = $item['error'];

            $categoryClass = '';

            if ($calculation) {
                if (($calculation['is_flagged'] ?? false)) {
                    $categoryClass = 'recommendation-warning';
                } elseif ($calculation['z_score'] < -2) {
                    $categoryClass = 'recommendation-danger';
                }
            }
        @endphp

        <div class="recommendation-child">

            <h4>
                {{ $child->gender === 'L' ? '👦' : '👧' }}
                {{ $child->name }}
            </h4>

            @if($monitoring)

                <div class="recommendation-date">
                    Pemeriksaan terakhir:
                    {{ $monitoring->measurement_date->format('d F Y') }}
                </div>

            @endif

            @if($error)

                <div class="recommendation-error">
                    ⚠️ <strong>Belum dapat memberikan rekomendasi</strong>
                    <p class="mb-0 mt-2">{{ $error }}</p>
                </div>

            @elseif($calculation)

                <div class="recommendation-summary">

                    <span>Hasil Z-score PB/U atau TB/U</span>

                    <strong>
                        {{ number_format($calculation['z_score'], 2) }} SD
                    </strong>

                    <br>

                    <span class="recommendation-badge {{ $categoryClass }}">
                        {{ $calculation['category'] }}
                    </span>

                </div>

                <h5 style="color:#45664e; font-size:14px; margin-bottom:15px;">
                    💚 Rekomendasi untuk {{ $child->name }}
                </h5>

                @forelse($recommendations as $recommendation)

                    <div class="recommendation-item">

                        <h5>
                            {{ $loop->iteration }}.
                            {{ $recommendation->title }}
                        </h5>

                        <p>
                            {{ $recommendation->description }}
                        </p>

                        @if($recommendation->action)
                            <div class="recommendation-action">
                                <strong>Langkah yang disarankan:</strong>
                                <br>
                                {{ $recommendation->action }}
                            </div>
                        @endif

                    </div>

                @empty

                    <div class="recommendation-empty">
                        Belum ada rekomendasi aktif untuk kategori ini.
                        Silakan hubungi administrator.
                    </div>

                @endforelse

            @else

                <div class="recommendation-empty">
                    Belum ada hasil pemeriksaan yang dapat digunakan
                    untuk memberikan rekomendasi.
                </div>

            @endif

        </div>

    @endforeach

@else

    <div class="empty-recommendation">

        <div style="font-size:42px; margin-bottom:15px;">
            💡
        </div>

        <h4>Belum Ada Data Rekomendasi</h4>

        <p>
            Tambahkan data anak dan lakukan pemeriksaan
            pertumbuhan terlebih dahulu untuk mendapatkan
            rekomendasi dari STUNTOVIA.
        </p>

        <a href="{{ route('user.pemantauan') }}"
           style="display:inline-block; background:#4f8962;
                  color:white; padding:11px 18px;
                  border-radius:9px; text-decoration:none;
                  font-size:13px; margin-top:10px;">
            Lihat Pemantauan
        </a>

    </div>

@endif

@endsection
