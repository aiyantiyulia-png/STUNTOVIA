
@extends('user')

@section('title', 'Hasil Z-score')

@section('content')

<style>
    .result-header {
        margin-bottom: 25px;
    }

    .result-header h3 {
        color: #365c43;
        font-size: 19px;
        margin-bottom: 7px;
    }

    .result-header p {
        color: #91a097;
        font-size: 13px;
    }

    .result-info {
        background: #edf5ed;
        border: 1px solid #e1ede1;
        border-radius: 13px;
        padding: 17px 20px;
        margin-bottom: 25px;
        color: #718879;
        font-size: 13px;
        line-height: 1.6;
    }

    .result-card {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 16px;
        padding: 23px;
        margin-bottom: 18px;
        box-shadow: 0 4px 15px rgba(40,70,48,0.03);
    }

    .result-card h4 {
        color: #45664e;
        font-size: 16px;
        margin-bottom: 6px;
    }

    .result-date {
        color: #91a097;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .result-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .result-item {
        background: #f6f9f6;
        padding: 15px;
        border-radius: 11px;
    }

    .result-item span {
        display: block;
        color: #91a097;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .result-item strong {
        color: #45664e;
        font-size: 15px;
    }

    .zscore-result {
        background: #edf5ed;
        border-radius: 12px;
        padding: 18px;
    }

    .zscore-result span {
        color: #78917d;
        font-size: 12px;
    }

    .zscore-value {
        color: #365c43;
        font-size: 28px;
        font-weight: 700;
        margin: 7px 0;
    }

    .category-label {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #e4f2e5;
        color: #397653;
    }

    .category-warning {
        background: #fff0dc;
        color: #a66b21;
    }

    .category-severe {
        background: #fce8e7;
        color: #b94b45;
    }

    .category-high {
        background: #eaf0ff;
        color: #526ca7;
    }

    .result-note {
        margin-top: 15px;
        color: #8b9690;
        font-size: 12px;
        line-height: 1.6;
    }

    .narrative-box {
    background: #f1f7f1;
    border: 1px solid #dcebdd;
    border-radius: 12px;
    padding: 16px 18px;
    margin-top: 16px;
    color: #587260;
    font-size: 13px;
    line-height: 1.7;
}

.narrative-box h5 {
    color: #45664e;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 8px;
}

html[data-theme="dark"] .narrative-box {
    background: #1b3025 !important;
    border-color: #3b5548 !important;
    color: #d5ead9 !important;
}

html[data-theme="dark"] .narrative-box h5 {
    color: #a8d5b5 !important;
}

    .result-error {
        background: #fff3f2;
        border-radius: 10px;
        padding: 12px;
        color: #b94b45;
        font-size: 12px;
        margin-top: 12px;
    }

    .empty-result {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 16px;
        padding: 45px 20px;
        text-align: center;
    }

    .empty-result h4 {
        color: #45664e;
        font-size: 17px;
        margin-bottom: 9px;
    }

    .empty-result p {
        color: #96a39a;
        font-size: 13px;
        line-height: 1.6;
    }

    
.verification-note {
    background: #fff8eb;
    border: 1px solid #f0dfbd;
    border-radius: 12px;
    padding: 17px;
    margin-top: 18px;
    color: #80663e;
    font-size: 12px;
    line-height: 1.7;
}

.verification-note h5 {
    color: #a66b21;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 10px;
}

.verification-note ul {
    padding-left: 19px;
    margin: 8px 0 12px;
}

.verification-note li {
    margin-bottom: 5px;
}

.category-flagged {
    background: #fff0dc;
    color: #a66b21;
}


    @media(max-width: 600px) {
        .result-grid {
            grid-template-columns: 1fr;
        }
    }

    /* ==============================
   MODE GELAP - HASIL Z-SCORE
============================== */

html[data-theme="dark"] .result-header h3 {
    color: #d5ead9 !important;
}

html[data-theme="dark"] .result-header p {
    color: #b2c2b7 !important;
}

html[data-theme="dark"] .result-info,
html[data-theme="dark"] .result-card,
html[data-theme="dark"] .empty-result {
    background: #243b30 !important;
    border-color: #3b5548 !important;
    color: #e5eee7 !important;
}

html[data-theme="dark"] .result-card h4,
html[data-theme="dark"] .empty-result h4 {
    color: #d5ead9 !important;
}

html[data-theme="dark"] .result-date,
html[data-theme="dark"] .empty-result p {
    color: #b2c2b7 !important;
}

html[data-theme="dark"] .result-item {
    background: #1b3025 !important;
}

html[data-theme="dark"] .result-item span {
    color: #b2c2b7 !important;
}

html[data-theme="dark"] .result-item strong {
    color: #e5eee7 !important;
}

html[data-theme="dark"] .zscore-result {
    background: #1b3025 !important;
}

html[data-theme="dark"] .zscore-result span {
    color: #c0d4c5 !important;
}

html[data-theme="dark"] .zscore-value {
    color: #a8d5b5 !important;
}

html[data-theme="dark"] .result-note {
    color: #b2c2b7 !important;
}

html[data-theme="dark"] .verification-note {
    background: #3b3324 !important;
    border-color: #665638 !important;
    color: #f0dfbd !important;
}

html[data-theme="dark"] .verification-note h5 {
    color: #f2c879 !important;
}

html[data-theme="dark"] .result-error {
    background: #432b2a !important;
    color: #ffc5bf !important;
}

</style>

<div class="result-info">
    💡 <strong>Tentang Z-score:</strong>
    Nilai Z-score digunakan untuk membandingkan hasil
    pengukuran anak dengan standar pertumbuhan WHO
    berdasarkan umur dan jenis kelamin.
</div>

@if(count($results) > 0)

    @foreach($results as $item)

        @php
            $child = $item['child'];
            $monitoring = $item['monitoring'];
            $calculation = $item['calculation'];
            $error = $item['error'];

            $z = $calculation['z_score'];

            $method = $monitoring->measurement_method;

            $measurementLabel = $method === 'length'
                ? 'Panjang badan (berbaring)'
                : ($method === 'height'
                    ? 'Tinggi badan (berdiri)'
                    : 'Belum dicatat');

            $categoryClass = '';
            if (!empty($calculation['is_flagged'])) {
    $categoryClass = 'category-flagged';
}

            if ($z !== null) {
                if ($z < -3) {
                    $categoryClass = 'category-severe';
                } elseif ($z < -2) {
                    $categoryClass = 'category-warning';
                } elseif ($z > 3) {
                    $categoryClass = 'category-high';
                }
            }
        @endphp

        <div class="result-card">

            <h4>
                {{ $child->gender === 'L' ? '👦' : '👧' }}
                {{ $child->name }}
            </h4>

            <div class="result-date">
                Pemeriksaan:
                {{ $monitoring->measurement_date->format('d F Y') }}
            </div>

            {{-- INFORMASI PEMERIKSAAN --}}
            <div class="result-grid">

                <div class="result-item">
                    <span>Umur Saat Pemeriksaan</span>
                    <strong>
                        {{ $calculation['age_days'] !== null
                            ? $calculation['age_days'] . ' hari'
                            : '-' }}
                    </strong>
                </div>

                <div class="result-item">
                    <span>Berat Badan</span>
                    <strong>
                        {{ number_format((float) $monitoring->weight_kg, 2) }} kg
                    </strong>
                </div>

                <div class="result-item">
                    <span>Hasil Pengukuran</span>
                    <strong>
                        {{ number_format((float) $monitoring->height_cm, 2) }} cm
                    </strong>
                </div>

                <div class="result-item">
                    <span>Metode Pengukuran</span>
                    <strong>{{ $measurementLabel }}</strong>
                </div>

            </div>

            {{-- HASIL PERHITUNGAN --}}
            @if($z !== null)

                <div class="result-grid">

                </div>

                <div class="zscore-result">

                    <span>Hasil Z-score PB/U atau TB/U</span>

                    <div class="zscore-value">
                        {{ number_format($z, 2) }} SD
                    </div>

                    <span>Kategori Pertumbuhan</span>
                    <br>

                    <span class="category-label {{ $categoryClass }}">
                        {{ $calculation['category'] }}
                    </span>

                </div>


@if(!empty($calculation['is_flagged']))

    <div class="verification-note">

        <h5>
            ⚠️ Hasil Z-score Perlu Diverifikasi
        </h5>

        <p>
            Nilai Z-score berada di luar batas flag WHO
            untuk indikator PB/U atau TB/U
            (di bawah -6 SD atau di atas +6 SD).
        </p>

        <p><strong>Mengapa perlu diperiksa ulang?</strong></p>

        <p>
            Nilai yang sangat ekstrem dapat menunjukkan
            kondisi pertumbuhan yang perlu dinilai lebih lanjut,
            tetapi juga dapat berkaitan dengan kesalahan
            pengukuran atau pencatatan data.
        </p>

        <strong>Hal yang perlu diperiksa:</strong>

        <ul>
            <li>Tanggal lahir dan tanggal pemeriksaan anak.</li>
            <li>Jenis kelamin yang dimasukkan.</li>
            <li>Ketepatan hasil pengukuran panjang atau tinggi badan.</li>
            <li>Kesesuaian metode pengukuran dengan usia anak.</li>
            <li>Satuan pengukuran yang digunakan (cm).</li>
        </ul>

        <p>
            <strong>Langkah selanjutnya:</strong><br>
            Lakukan pengukuran ulang menggunakan prosedur
            yang benar. Jika nilai ekstrem tetap ditemukan,
            konsultasikan hasilnya kepada tenaga kesehatan.
        </p>

    </div>

@endif

               {{-- NARASI BERDASARKAN KATEGORI Z-SCORE --}}
@if(!empty($item['narrative']) && empty($calculation['is_flagged']))

    <div class="narrative-box">
        <h5>📝 Penjelasan Hasil</h5>
        <p>{{ $item['narrative']->content }}</p>
    </div>

@endif

<div class="result-note">
    Hasil ini merupakan penilaian berdasarkan
    indikator panjang/tinggi badan menurut umur
    (PB/U atau TB/U) menggunakan referensi LMS.
</div>

            @else

                <div class="result-error">
                    ⚠️
                    {{ $error ?? 'Hasil Z-score belum dapat dihitung.' }}
                </div>

            @endif

        </div>

    @endforeach

@else

    <div class="empty-result">

        <div style="font-size:42px; margin-bottom:15px;">
            📊
        </div>

        <h4>Belum Ada Hasil Z-score</h4>

        <p>
            Belum terdapat pemeriksaan pertumbuhan yang dapat
            digunakan untuk menghitung Z-score.
            Silakan tambahkan data pemeriksaan terlebih dahulu.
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
