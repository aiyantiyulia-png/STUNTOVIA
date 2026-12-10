
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STUNTOVIA - Pantau Tumbuh Kembang Anak</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #f7faf7;
            color: #34483d;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 8%;
            background: #ffffff;
            border-bottom: 1px solid #edf1ed;
        }

        .brand {
            color: #315c43;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            color: #64756a;
            font-size: 13px;
            font-weight: 500;
        }

        .nav-links a:hover {
            color: #315c43;
        }

        .nav-button {
            background: #63866b;
            color: white !important;
            padding: 10px 20px;
            border-radius: 9px;
        }

        .hero {
            padding: 75px 8%;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 50px;
            background: linear-gradient(120deg, #f7faf7, #e8f2e9);
        }

        .hero-label {
            display: inline-block;
            background: #dcebdd;
            color: #52745a;
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .hero h1 {
            color: #315c43;
            font-size: clamp(30px, 4vw, 46px);
            font-weight: 800;
            line-height: 1.35;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #789b7c;
        }

        .hero-description {
            color: #718078;
            font-size: 14px;
            line-height: 1.9;
            max-width: 540px;
            margin-bottom: 28px;
        }

        .hero-buttons {
            display: flex;
            gap: 13px;
            flex-wrap: wrap;
        }

        .button-primary,
        .button-outline {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .button-primary {
            background: #63866b;
            color: white;
        }

        .button-primary:hover {
            background: #4d7055;
            transform: translateY(-2px);
        }

        .button-outline {
            border: 1px solid #63866b;
            color: #52745a;
            background: white;
        }

        .button-outline:hover {
            background: #e8f2e9;
        }

        .hero-visual {
            background: #dcebdd;
            border-radius: 35px;
            min-height: 340px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .visual-circle {
            width: 245px;
            height: 245px;
            background: #f7faf7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 110px;
            box-shadow: 0 15px 40px rgba(49,92,67,.10);
        }

        .visual-tag {
            position: absolute;
            background: white;
            padding: 12px 16px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
            color: #52745a;
            font-size: 11px;
            font-weight: 600;
        }

        .tag-one {
            top: 35px;
            left: 20px;
        }

        .tag-two {
            bottom: 35px;
            right: 20px;
        }

        .features {
            padding: 75px 8%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 38px;
        }

        .section-heading h2 {
            color: #315c43;
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .section-heading p {
            color: #89958c;
            font-size: 13px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            background: white;
            border: 1px solid #e5ede5;
            border-radius: 17px;
            padding: 27px;
            transition: .25s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(49,92,67,.08);
        }

        .feature-icon {
            width: 53px;
            height: 53px;
            background: #eaf3e9;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            color: #315c43;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #89958c;
            font-size: 12px;
            line-height: 1.8;
        }

        .about {
            padding: 65px 8%;
            background: #e8f2e9;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 45px;
        }

        .about h2 {
            color: #315c43;
            font-size: 27px;
            margin-bottom: 16px;
        }

        .about p {
            color: #68786d;
            font-size: 13px;
            line-height: 1.9;
        }

        .about-list {
            display: grid;
            gap: 15px;
        }

        .about-item {
            background: white;
            padding: 17px;
            border-radius: 12px;
            display: flex;
            gap: 13px;
            align-items: center;
            font-size: 12px;
            color: #52665a;
        }

        .about-item span {
            font-size: 22px;
        }

        .steps {
            padding: 75px 8%;
        }

        .step-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .step-card {
            text-align: center;
            padding: 25px 18px;
        }

        .step-number {
            width: 48px;
            height: 48px;
            margin: 0 auto 17px;
            background: #dcebdd;
            color: #315c43;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 700;
        }

        .step-card h3 {
            color: #315c43;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .step-card p {
            color: #89958c;
            font-size: 12px;
            line-height: 1.8;
        }

        .cta {
            margin: 0 8% 70px;
            padding: 45px 25px;
            border-radius: 20px;
            text-align: center;
            background: #52745a;
            color: white;
        }

        .cta h2 {
            font-size: 25px;
            margin-bottom: 12px;
        }

        .cta p {
            font-size: 13px;
            opacity: .85;
            margin-bottom: 23px;
        }

        .cta a {
            display: inline-block;
            background: white;
            color: #315c43;
            padding: 12px 23px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
        }

        footer {
            background: #ffffff;
            border-top: 1px solid #edf1ed;
            padding: 25px 8%;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            color: #89958c;
            font-size: 11px;
        }

        footer strong {
            color: #315c43;
        }

        @media(max-width: 768px) {
            .navbar {
                padding: 17px 5%;
            }

            .nav-links {
                gap: 12px;
            }

            .nav-links a {
                font-size: 11px;
            }

            .nav-links .nav-button {
                padding: 9px 12px;
            }

            .hero {
                grid-template-columns: 1fr;
                padding: 55px 6%;
                gap: 35px;
            }

            .hero-visual {
                min-height: 280px;
            }

            .visual-circle {
                width: 190px;
                height: 190px;
                font-size: 85px;
            }

            .feature-grid,
            .step-grid {
                grid-template-columns: 1fr;
            }

            .about {
                grid-template-columns: 1fr;
                padding: 55px 6%;
            }

            .features,
            .steps {
                padding: 55px 6%;
            }

            .section-heading h2,
            .about h2 {
                font-size: 23px;
            }

            footer {
                padding: 22px 6%;
            }
        }

        @media(max-width: 430px) {
            .nav-links a:not(.nav-button) {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <a href="#" class="brand">
    <img src="{{ asset('images/logo-stuntovia.jpeg') }}"
         alt="Logo STUNTOVIA"
         style="height: 40px; width: auto; vertical-align: middle;">
    STUNTOVIA
</a>

        <div class="nav-links">
            <a href="#beranda">Beranda</a>
            <a href="#fitur">Fitur</a>
            <a href="#tentang">Tentang</a>
            <a href="{{ route('login') }}" class="nav-button">Masuk</a>
        </div>

    </nav>

    <!-- HERO -->
    <section class="hero" id="beranda">

        <div class="hero-content">

            <span class="hero-label">
                🌱 Bersama Memantau Tumbuh Kembang Si Kecil
            </span>

            <h1>
                Pantau Pertumbuhan Anak,
                <span>Cegah Stunting Sejak Dini</span>
            </h1>

            <p class="hero-description">
                STUNTOVIA merupakan platform pemantauan pertumbuhan
                anak yang membantu orang tua mengenali kondisi
                pertumbuhan melalui pengukuran tinggi atau panjang
                badan dan analisis berdasarkan standar Z-score.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="button-primary">
                    Masuk →
                </a>

                <a href="{{ route('register') }}" class="button-outline">
                    Daftar Akun
                </a>
            </div>

        </div>

        <div class="hero-visual">

            <div class="visual-tag tag-one">
                📏 Pantau Pertumbuhan
            </div>

            <div class="visual-circle">
                👩‍👧
            </div>

            <div class="visual-tag tag-two">
                🌱 Tumbuh Sehat
            </div>

        </div>

    </section>

    <!-- FITUR -->
    <section class="features" id="fitur">

        <div class="section-heading">
            <h2>Fitur STUNTOVIA</h2>
            <p>Berbagai fitur untuk membantu pemantauan pertumbuhan anak.</p>
        </div>

        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-icon">📏</div>
                <h3>Skrining Pertumbuhan</h3>
                <p>
                    Hitung dan analisis pertumbuhan anak berdasarkan
                    usia serta standar Z-score WHO.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🧠</div>
                <h3>Edukasi Stunting</h3>
                <p>
                    Pelajari pengertian, penyebab, dampak, dan
                    langkah pencegahan stunting.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Hasil Pemantauan</h3>
                <p>
                    Lihat hasil pengukuran dan perkembangan
                    pertumbuhan anak secara berkala.
                </p>
            </div>

        </div>

    </section>

    <!-- TENTANG -->
    <section class="about" id="tentang">

        <div>
            <h2>Mengapa Pemantauan Pertumbuhan Penting?</h2>

            <p>
                Pertumbuhan anak perlu diperhatikan sejak dini.
                Pengukuran berat badan, panjang atau tinggi badan
                secara berkala dapat membantu mengenali adanya
                gangguan pertumbuhan.
            </p>

            <br>

            <p>
                STUNTOVIA hadir sebagai sarana pendukung pemantauan
                pertumbuhan anak melalui analisis berbasis standar
                pertumbuhan WHO.
            </p>
        </div>

        <div class="about-list">

            <div class="about-item">
                <span>📐</span>
                Pengukuran pertumbuhan berdasarkan usia anak.
            </div>

            <div class="about-item">
                <span>📊</span>
                Analisis menggunakan standar Z-score WHO.
            </div>

            <div class="about-item">
                <span>📚</span>
                Informasi edukasi mengenai pencegahan stunting.
            </div>

        </div>

    </section>

    <!-- CARA KERJA -->
    <section class="steps">

        <div class="section-heading">
            <h2>Bagaimana STUNTOVIA Bekerja?</h2>
            <p>Ikuti tahapan pemantauan pertumbuhan dengan mudah.</p>
        </div>

        <div class="step-grid">

            <div class="step-card">
                <div class="step-number">01</div>
                <h3>Masukkan Data Anak</h3>
                <p>
                    Lengkapi informasi anak seperti tanggal lahir
                    dan data pengukuran.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">02</div>
                <h3>Analisis Pertumbuhan</h3>
                <p>
                    Sistem mengolah data berdasarkan standar
                    pertumbuhan dan perhitungan Z-score.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">03</div>
                <h3>Lihat Hasil Pemantauan</h3>
                <p>
                    Ketahui hasil pengukuran dan informasi
                    pendukung pertumbuhan anak.
                </p>
            </div>

        </div>

    </section>

    <!-- CTA -->
    <section class="cta">

        <h2>Mulai Pantau Pertumbuhan Anak!</h2>

        <p>
            Kenali pertumbuhan anak dan dukung upaya pencegahan
            stunting sejak dini bersama STUNTOVIA.
        </p>

        <a href="{{ route('register') }}">
            Daftar Sekarang →
        </a>

    </section>

    <!-- FOOTER -->
    <footer>

        <strong class="brand">
    <img src="{{ asset('images/logo-stuntovia.jpeg') }}"
         alt="Logo STUNTOVIA"
         style="height: 40px; width: auto; vertical-align: middle;">
    STUNTOVIA
</strong>

        <span>
            © {{ date('Y') }} STUNTOVIA. All Rights Reserved.
        </span>

        <span>
            Pantau Tumbuh Kembang Si Kecil
        </span>

    </footer>

</body>
</html>
