
@extends('layouts.app')

@section('content')

<style>
    body {
        background: #f4f8f4 !important;
        color: #34483d;
    }

    .register-wrapper {
        min-height: calc(100vh - 70px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 35px 15px;
    }

    .register-card {
        width: 100%;
        max-width: 460px;
        background: #fff;
        border: 1px solid #e3ece3;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(49,92,67,.08);
    }

    .register-header {
        text-align: center;
        padding: 28px 25px 12px;
    }

    .register-logo {
        font-size: 27px;
        margin-bottom: 8px;
    }

    .register-header h3 {
        color: #315c43;
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .register-header p {
        color: #89958c;
        font-size: 12px;
        margin: 0;
    }

    .register-body {
        padding: 20px 30px 28px;
    }

    .register-group {
        margin-bottom: 16px;
    }

    .register-label {
        display: block;
        color: #52665a;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .register-input {
        width: 100%;
        height: 43px;
        border: 1px solid #dce7dc;
        border-radius: 9px;
        padding: 10px 13px;
        font-size: 12px;
        color: #34483d;
        background: #fbfdfb;
        outline: none;
        transition: .2s;
    }

    .register-input:focus {
        border-color: #789b7c;
        box-shadow: 0 0 0 3px rgba(120,155,124,.12);
        background: #fff;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper .register-input {
        padding-right: 45px;
    }

    .toggle-password {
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
        color: #718078;
        cursor: pointer;
        padding: 0;
    }

    .toggle-password:hover {
        color: #315c43;
    }

    .toggle-password svg {
        width: 20px;
        height: 20px;
        display: block;
    }

    .register-button {
        width: 100%;
        border: none;
        background: #63866b;
        color: #fff;
        padding: 12px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
        margin-top: 5px;
    }

    .register-button:hover {
        background: #4d7055;
        transform: translateY(-1px);
    }

    .register-footer {
        text-align: center;
        margin-top: 20px;
        color: #89958c;
        font-size: 11px;
    }

    .register-footer a {
        color: #52745a;
        font-weight: 600;
        text-decoration: none;
    }

    .register-footer a:hover {
        text-decoration: underline;
    }

    .register-error {
        color: #c34d4d;
        font-size: 11px;
        display: block;
        margin-top: 6px;
    }

    @media(max-width: 480px) {
        .register-body {
            padding: 20px;
        }
    }
</style>

<div class="register-wrapper">

    <div class="register-card">

       <div class="register-logo">
    <img src="{{ asset('images/logo-stuntovia.jpeg') }}"
         alt="Logo STUNTOVIA"
         style="height: 80px; width: auto;">
</div>
<h3>STUNTOVIA</h3>
<p>Buat akun untuk mulai memantau pertumbuhan anak.</p>

        <div class="register-body">

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- NAMA LENGKAP -->
                <div class="register-group">
                    <label for="name" class="register-label">
                        Nama Lengkap
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="register-input @error('name') is-invalid @enderror"
                        placeholder="Masukkan nama lengkap"
                        required
                        autocomplete="name"
                        autofocus
                    >

                    @error('name')
                        <span class="register-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- EMAIL -->
                <div class="register-group">
                    <label for="email" class="register-label">
                        Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="register-input @error('email') is-invalid @enderror"
                        placeholder="Masukkan email"
                        required
                        autocomplete="email"
                    >

                    @error('email')
                        <span class="register-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- KATA SANDI -->
                <div class="register-group">
                    <label for="password" class="register-label">
                        Kata Sandi
                    </label>

                    <div class="password-wrapper">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="register-input @error('password') is-invalid @enderror"
                            placeholder="Buat kata sandi"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password', this)"
                            aria-label="Lihat kata sandi"
                            title="Lihat kata sandi"
                        >
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    @error('password')
                        <span class="register-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- KONFIRMASI KATA SANDI -->
                <div class="register-group">
                    <label for="password-confirm" class="register-label">
                        Konfirmasi Kata Sandi
                    </label>

                    <div class="password-wrapper">
                        <input
                            id="password-confirm"
                            type="password"
                            name="password_confirmation"
                            class="register-input"
                            placeholder="Masukkan ulang kata sandi"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password-confirm', this)"
                            aria-label="Lihat konfirmasi kata sandi"
                            title="Lihat konfirmasi kata sandi"
                        >
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- TOMBOL DAFTAR -->
                <button type="submit" class="register-button">
                    Daftar Akun
                </button>

                <div class="register-footer">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Masuk</a>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);

        if (input.type === 'password') {
            input.type = 'text';

            button.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10 10 0 0 0 4-.8"/>
                </svg>`;

            button.setAttribute('aria-label', 'Sembunyikan kata sandi');
            button.title = 'Sembunyikan kata sandi';

        } else {
            input.type = 'password';

            button.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>`;

            button.setAttribute('aria-label', 'Lihat kata sandi');
            button.title = 'Lihat kata sandi';
        }
    }
</script>

@endsection
