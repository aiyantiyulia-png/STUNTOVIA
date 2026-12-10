
@extends('user')

@section('title', 'Estimasi Tinggi Badan')

@section('content')

<style>
    .mph-intro {
        background: linear-gradient(120deg, #e3f0e5, #f1f6ed);
        padding: 25px 28px;
        border-radius: 16px;
        margin-bottom: 28px;
    }

    .mph-intro h3 {
        color: #356849;
        font-size: 21px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .mph-intro p {
        color: #718879;
        font-size: 13px;
        line-height: 1.7;
        max-width: 650px;
    }

    .mph-section-title {
        font-size: 18px;
        font-weight: 700;
        color: #34483d;
        margin-bottom: 17px;
    }

    .mph-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .mph-card {
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 16px;
        padding: 23px;
        box-shadow: 0 5px 18px rgba(40,70,48,.04);
    }

    .mph-child-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .mph-child-icon {
        width: 45px;
        height: 45px;
        background: #eaf3eb;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .mph-child-header h4 {
        color: #356849;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .mph-gender {
        color: #91a097;
        font-size: 12px;
    }

    .mph-parent-title {
        color: #536c5a;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .mph-parent-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 20px;
    }

    .mph-parent-box {
        background: #f4f8f4;
        border-radius: 11px;
        padding: 13px;
    }

    .mph-parent-box span {
        display: block;
        color: #91a097;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .mph-parent-box strong {
        color: #45664d;
        font-size: 15px;
    }

    .mph-result {
        background: #edf6ee;
        border-radius: 12px;
        padding: 17px;
        margin-bottom: 17px;
    }

    .mph-result-label {
        color: #64816b;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .mph-result-value {
        color: #398653;
        font-size: 29px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .mph-range {
        color: #64816b;
        font-size: 12px;
    }

    .mph-incomplete {
        background: #f8f6ed;
        border-radius: 11px;
        padding: 14px;
        color: #8b7950;
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 17px;
    }

    .mph-edit-button {
        display: inline-block;
        padding: 10px 15px;
        background: #e8f2e9;
        color: #397653;
        text-decoration: none;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .mph-edit-button:hover {
        background: #dcebdd;
        color: #315c43;
    }

    .mph-note {
        background: #f1f6f1;
        border: 1px solid #e3ece4;
        border-radius: 12px;
        padding: 17px 20px;
        margin-top: 25px;
        color: #718879;
        font-size: 12px;
        line-height: 1.7;
    }

    .mph-note strong {
        color: #45664d;
    }

    .mph-empty {
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        margin-bottom: 20px;
    }

    .mph-empty-icon {
        font-size: 35px;
        margin-bottom: 12px;
    }

    .mph-empty h4 {
        color: #356849;
        font-size: 16px;
        margin-bottom: 8px;
    }

    .mph-empty p {
        color: #91a097;
        font-size: 13px;
        margin-bottom: 17px;
    }

    html[data-theme="dark"] .mph-intro {
        background: linear-gradient(120deg, #263e2e, #223329);
    }

    html[data-theme="dark"] .mph-intro h3,
    html[data-theme="dark"] .mph-child-header h4,
    html[data-theme="dark"] .mph-section-title,
    html[data-theme="dark"] .mph-empty h4 {
        color: #c6e8cd;
    }

    html[data-theme="dark"] .mph-intro p,
    html[data-theme="dark"] .mph-gender,
    html[data-theme="dark"] .mph-parent-box span,
    html[data-theme="dark"] .mph-empty p {
        color: #b5c7b9;
    }

    html[data-theme="dark"] .mph-card,
    html[data-theme="dark"] .mph-empty {
        background: #223329;
        border-color: #354b3c;
        box-shadow: none;
    }

    html[data-theme="dark"] .mph-child-icon,
    html[data-theme="dark"] .mph-parent-box {
        background: #304738;
    }

    html[data-theme="dark"] .mph-parent-title,
    html[data-theme="dark"] .mph-parent-box strong {
        color: #c6e8cd;
    }

    html[data-theme="dark"] .mph-result {
        background: #304738;
    }

    html[data-theme="dark"] .mph-result-label,
    html[data-theme="dark"] .mph-range {
        color: #b5d5ba;
    }

    html[data-theme="dark"] .mph-result-value {
        color: #9bd5a7;
    }

    html[data-theme="dark"] .mph-incomplete {
        background: #443a29;
        color: #f0d39a;
    }

    html[data-theme="dark"] .mph-edit-button {
        background: #304738;
        color: #c6e8cd;
    }

    html[data-theme="dark"] .mph-note {
        background: #304738;
        border-color: #405b48;
        color: #c5d8c9;
    }

    html[data-theme="dark"] .mph-note strong {
        color: #c6e8cd;
    }

    @media (max-width: 900px) {
        .mph-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="mph-intro">
    <h3>📏 Estimasi Tinggi Badan Anak</h3>
    <p>
        Fitur ini menghitung target tinggi genetik anak
        berdasarkan tinggi badan ayah dan ibu menggunakan
        metode Mid-Parental Height (MPH).
    </p>
</div>

<h4 class="mph-section-title">Hasil Estimasi MPH</h4>

@if($children->isEmpty())

    <div class="mph-empty">
        <div class="mph-empty-icon">👶</div>
        <h4>Belum Ada Data Anak</h4>
        <p>Tambahkan data anak terlebih dahulu untuk menggunakan fitur MPH.</p>

        <a href="{{ route('user.anak.create') }}"
           class="calculator-button">
            + Tambah Data Anak
        </a>
    </div>

@else

    <div class="mph-grid">

        @foreach($children as $child)

            <div class="mph-card">

                <div class="mph-child-header">
                    <div class="mph-child-icon">
                        {{ $child->gender === 'L' ? '👦' : '👧' }}
                    </div>

                    <div>
                        <h4>{{ $child->name }}</h4>

                        <div class="mph-gender">
                            {{ $child->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </div>
                    </div>
                </div>

                <div class="mph-parent-title">
                    DATA TINGGI BADAN ORANG TUA
                </div>

                <div class="mph-parent-grid">
                    <div class="mph-parent-box">
                        <span>👨 Tinggi Ayah</span>
                        <strong>
                            {{ $child->father_height !== null ? $child->father_height . ' cm' : 'Belum diisi' }}
                        </strong>
                    </div>

                    <div class="mph-parent-box">
                        <span>👩 Tinggi Ibu</span>
                        <strong>
                            {{ $child->mother_height !== null ? $child->mother_height . ' cm' : 'Belum diisi' }}
                        </strong>
                    </div>
                </div>

                @if($child->mph_result)

                    <div class="mph-result">
                        <div class="mph-result-label">
                            HASIL ESTIMASI TINGGI GENETIK
                        </div>

                        <div class="mph-result-value">
                            {{ $child->mph_result['target_height'] }} cm
                        </div>

                        <div class="mph-range">
                            Rentang target:
                            <strong>
                                {{ $child->mph_result['lower_limit'] }} –
                                {{ $child->mph_result['upper_limit'] }} cm
                            </strong>
                        </div>
                    </div>

                @else

                    <div class="mph-incomplete">
                        ℹ️ Data tinggi badan ayah dan ibu belum lengkap.
                        Lengkapi kedua data tersebut untuk menghitung estimasi MPH.
                    </div>

                @endif

                <a href="{{ route('user.anak.edit', $child->id) }}"
                   class="mph-edit-button">
                    ✏️ Lengkapi Data Orang Tua
                </a>

            </div>

        @endforeach

    </div>

@endif

<div class="mph-note">
    <strong>Catatan:</strong>
    Hasil MPH merupakan estimasi target tinggi genetik berdasarkan
    tinggi badan orang tua. Hasil ini bukan prediksi pasti tinggi
    badan akhir anak dan bukan alat diagnosis stunting.
</div>

@endsection
