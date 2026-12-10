
@extends('user')

@section('title', 'Keamanan Akun')

@section('content')

<style>
    .security-container {
        max-width: 680px;
        margin: 25px auto;
        color: #34483d;
    }

    .security-card {
        background: #fff;
        border: 1px solid #e3ebe4;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 4px 15px rgba(45, 75, 52, .04);
    }

    .security-header {
        margin-bottom: 25px;
    }

    .security-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf3e9;
        border-radius: 13px;
        font-size: 21px;
        margin-bottom: 15px;
    }

    .security-title {
        color: #315c43;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .security-description {
        color: #89958c;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }

    .form-label {
        display: block;
        color: #405447;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper input {
        width: 100%;
        height: 45px;
        padding: 10px 45px 10px 13px;
        border: 1px solid #dce6dd;
        border-radius: 9px;
        font-size: 13px;
        color: #34483d;
        outline: none;
        transition: .2s;
    }

    .password-wrapper input:focus {
        border-color: #82a98a;
        box-shadow: 0 0 0 3px rgba(130, 169, 138, .12);
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        width: 25px;
        height: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        background: transparent;
        color: #89958c;
        padding: 0;
        cursor: pointer;
    }

    .password-toggle svg {
        width: 20px;
        height: 20px;
        stroke: currentColor;
    }

    .password-toggle:hover {
        color: #315c43;
    }

    .security-actions {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-top: 25px;
    }

    .btn-save {
        background: #527b5d;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 11px 20px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-save:hover {
        background: #41664b;
    }

    .btn-back {
        color: #527b5d;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-back:hover {
        color: #315c43;
    }

    @media (max-width: 576px) {
        .security-container {
            margin: 15px auto;
        }

        .security-card {
            padding: 20px;
        }
    }
</style>

<div class="security-container">

    <div class="security-card">

        <div class="security-header">
            <div class="security-icon">🔒</div>

            <h5 class="security-title">Ubah Kata Sandi</h5>

            <p class="security-description">
                Perbarui kata sandi untuk menjaga keamanan akun STUNTOVIA kamu.
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('user.profil.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kata Sandi Saat Ini</label>

                <div class="password-wrapper">
                    <input type="password"
                           name="current_password"
                           placeholder="Masukkan kata sandi saat ini"
                           autocomplete="current-password"
                           required>

                    <button type="button"
                            class="password-toggle"
                            aria-label="Tampilkan kata sandi"
                            title="Tampilkan kata sandi"
                            onclick="togglePassword(this)">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Kata Sandi Baru</label>

                <div class="password-wrapper">
                    <input type="password"
                           name="password"
                           placeholder="Masukkan kata sandi baru"
                           autocomplete="new-password"
                           required>

                    <button type="button"
                            class="password-toggle"
                            aria-label="Tampilkan kata sandi"
                            title="Tampilkan kata sandi"
                            onclick="togglePassword(this)">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Kata Sandi Baru</label>

                <div class="password-wrapper">
                    <input type="password"
                           name="password_confirmation"
                           placeholder="Ulangi kata sandi baru"
                           autocomplete="new-password"
                           required>

                    <button type="button"
                            class="password-toggle"
                            aria-label="Tampilkan kata sandi"
                            title="Tampilkan kata sandi"
                            onclick="togglePassword(this)">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="security-actions">
                <button type="submit" class="btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('user.profil') }}" class="btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

<script>
    function togglePassword(button) {
        const input = button.parentElement.querySelector('input');
        const isPassword = input.type === 'password';

        input.type = isPassword ? 'text' : 'password';

        button.innerHTML = isPassword
            ? `<svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 002.8 2.8"/>
                    <path d="M9.9 5.2A10.8 10.8 0 0112 5
                    c6.4 0 10 7 10 7a15.8 15.8 0 01-3.1 3.9"/>
                    <path d="M6.2 6.2C3.5 8.1 2 12 2 12
                    s3.6 7 10 7a10.5 10.5 0 004-.8"/>
                </svg>`
            : `<svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7
                    -3.6 7-10 7-10-7-10-7z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>`;

        button.setAttribute(
            'aria-label',
            isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
        );

        button.setAttribute(
            'title',
            isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
        );
    }
</script>

@endsection
