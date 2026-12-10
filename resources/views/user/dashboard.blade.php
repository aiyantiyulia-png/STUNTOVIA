
@extends('user')

@section('title', 'Beranda')

@section('content')

<div class="welcome-card">
    <h3>Halo, {{ Auth::user()->name }}! 👋</h3>
    <p>
        Selamat datang di STUNTOVIA, platform pemantauan
        pertumbuhan dan status gizi anak. Pantau tumbuh
        kembang anak secara berkala untuk mendukung
        pertumbuhan yang sehat dan optimal.
    </p>
</div>

<h4 class="section-title">Mulai dari Sini</h4>

<div class="row">

    <div class="col-md-4">
        <div class="feature-card">
            <div class="feature-icon">👶</div>
            <h5>Data Anak</h5>
            <p>
                Kelola identitas anak dan data tinggi badan
                orang tua sebagai dasar pemantauan.
            </p>
            <a href="{{ route('user.anak') }}" class="btn btn-success">
                Kelola Data Anak →
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="feature-card">
            <div class="feature-icon">📊</div>
            <h5>Tes Z-score</h5>
            <p>
                Hitung nilai Z-score untuk mengetahui
                status tinggi badan anak berdasarkan standar WHO.
            </p>
            <a href="{{ route('user.pemantauan.create') }}" class="btn btn-primary">
    Mulai Tes Z-score →
</a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="feature-card">
            <div class="feature-icon">📏</div>
            <h5>Estimasi Tinggi Badan (MPH)</h5>
            <p>
                Hitung estimasi target tinggi genetik anak
                berdasarkan tinggi badan ayah dan ibu.
            </p>
            <a href="{{ route('user.anak') }}" class="btn btn-success">
                Lihat Estimasi MPH →
            </a>
        </div>
    </div>

</div>

<h4 class="section-title">Mengapa Pemantauan Itu Penting?</h4>

<div class="feature-card">
    <p>
        Pemantauan pertumbuhan membantu orang tua mengenali
        perubahan kondisi gizi anak sejak dini. Melalui
        pencatatan data secara berkala, perkembangan anak
        dapat dipantau dengan lebih terarah.
    </p>
</div>

@endsection
