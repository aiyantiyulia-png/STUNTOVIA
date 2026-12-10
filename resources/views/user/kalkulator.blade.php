
@extends('user')

@section('title', 'Kalkulator Pertumbuhan')

@section('content')

<style>
    .calculator-page {
        width: 100%;
    }

    .calculator-intro {
        margin-bottom: 28px;
    }

    .calculator-intro h3 {
        color: #356849;
        font-size: 21px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .calculator-intro p {
        color: #87968c;
        font-size: 14px;
        line-height: 1.6;
    }

    .calculator-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .calculator-card {
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 16px;
        padding: 26px;
        min-height: 260px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        box-shadow: 0 5px 18px rgba(40,70,48,.04);
        transition: .2s;
    }

    .calculator-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 9px 24px rgba(40,70,48,.08);
    }

    .calculator-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #eaf3eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        margin-bottom: 20px;
    }

    .calculator-card h4 {
        color: #3c6048;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .calculator-card p {
        color: #87968c;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 22px;
        flex-grow: 1;
    }

    .calculator-button {
        display: inline-block;
        padding: 11px 17px;
        background: #4f8962;
        color: #fff;
        text-decoration: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .calculator-button:hover {
        background: #3e7250;
        color: #fff;
    }

    .calculator-note {
        margin-top: 25px;
        padding: 16px 19px;
        background: #edf5ee;
        border-radius: 12px;
        color: #617a68;
        font-size: 13px;
        line-height: 1.6;
    }

    html[data-theme="dark"] .calculator-intro h3,
    html[data-theme="dark"] .calculator-card h4 {
        color: #c6e8cd;
    }

    html[data-theme="dark"] .calculator-intro p,
    html[data-theme="dark"] .calculator-card p {
        color: #b5c7b9;
    }

    html[data-theme="dark"] .calculator-card {
        background: #223329;
        border-color: #354b3c;
        box-shadow: none;
    }

    html[data-theme="dark"] .calculator-icon {
        background: #304738;
    }

    html[data-theme="dark"] .calculator-note {
        background: #304738;
        color: #c5d8c9;
    }

    @media (max-width: 768px) {
        .calculator-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="calculator-page">

    <div class="calculator-grid">

        {{-- Z-SCORE --}}
        <div class="calculator-card">
            <div class="calculator-icon">📊</div>

            <h4>Perhitungan Z-score</h4>

            <p>
                Menghitung status pertumbuhan anak berdasarkan
                tinggi badan menurut umur dengan menggunakan
                standar pertumbuhan WHO.
            </p>

            <a href="{{ route('user.pemantauan.create') }}"
               class="calculator-button">
                Hitung Z-score →
            </a>
        </div>

        {{-- MPH --}}
        <div class="calculator-card">
            <div class="calculator-icon">📏</div>

            <h4>Estimasi Tinggi Badan (MPH)</h4>

            <p>
                Mengestimasi tinggi badan target anak berdasarkan
                tinggi badan ayah dan ibu serta jenis kelamin anak.
            </p>

            
<a href="{{ route('user.mph.form') }}"
   class="calculator-button">
    Hitung Estimasi MPH →
</a>

        </div>

    </div>

    <div class="calculator-note">
        <strong>Informasi:</strong>
        Z-score digunakan untuk menilai status pertumbuhan berdasarkan
        standar WHO, sedangkan MPH merupakan estimasi tinggi badan
        target berdasarkan tinggi badan orang tua.
    </div>

</div>

@endsection
