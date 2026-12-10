
@extends('layouts.app')

@section('content')

<style>
    body {
        background: #f4f8f4 !important;
        color: #34483d;
    }

    .login-wrapper {
        min-height: calc(100vh - 70px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 35px 15px;
    }

    .login-card {
        width: 100%;
        max-width: 430px;
        background: #fff;
        border: 1px solid #e3ece3;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(49,92,67,.08);
    }

    .login-header {
        text-align: center;
        padding: 30px 25px 15px;
    }

    .login-logo {
        font-size: 27px;
        margin-bottom: 8px;
    }

    .login-header h3 {
        color: #315c43;
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .login-header p {
        color: #89958c;
        font-size: 12px;
        margin: 0;
    }

    .login-body {
        padding: 20px 30px 30px;
    }

    .login-group {
        margin-bottom: 19px;
    }

    .login-label {
        display: block;
        color: #52665a;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .login-input {
        width: 100%;
        height: 44px;
        border: 1px solid #dce7dc;
        border-radius: 9px;
        padding: 10px 13px;
        font-size: 12px;
        color: #34483d;
        outline: none;
        background: #fbfdfb;
        transition: .2s;
    }

    .login-input:focus {
        border-color: #789b7c;
        box-shadow: 0 0 0 3px rgba(120,155,124,.12);
        background: #fff;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper .login-input {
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

    .login-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
        font-size: 11px;
    }

    .remember-label {
        color: #718078;
        display: flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
    }

    .remember-label input {
        accent-color: #63866b;
    }

    .forgot-link {
        color: #63866b;
        text-decoration: none;
    }

    .forgot-link:hover {
        color: #315c43;
        text-decoration: underline;
    }

    .login-button {
        width: 100%;
        border: none;
        background: #63866b;
        color: white;
        padding: 12px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .login-button:hover {
        background: #4d7055;
        transform: translateY(-1px);
    }

    .login-register {
        text-align: center;
        margin-top: 20px;
        font-size: 11px;
        color: #89958c;
    }

    .login-register a {
        color: #52745a;
        font-weight: 600;
        text-decoration: none;
    }

    .login-register a:hover {
        text-decoration: underline;
    }

    .login-error {
        color: #c34d4d;
        font-size: 11px;
        margin-top: 6px;
        display: block;
    }

    @media(max-width: 480px) {
        .login-body {
            padding: 20px;
        }
    }
</style>

<div class="login-wrapper">

    <div class="login-card">

        <div class="login-header">
            <div class="login-logo">
    <img src="{{ asset('images/logo-stuntovia.jpeg') }}"
         alt="Logo STUNTOVIA"
         style="width: 75px; height: 75px; object-fit: contain;">
</div>
            <h3>STUNTOVIA</h3>
            <p>Selamat datang kembali! Silakan masuk ke akun Anda.</p>
        </div>

        <div class="login-body">

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- EMAIL -->
                <div class="login-group">
                    <label for="email" class="login-label">
                        Email
                    </label>

                    <input
    id="email"
    type="email"
    name="email"
    value="{{ old('email', request('email')) }}"
    class="login-input @error('email') is-invalid @enderror"
    placeholder="Masukkan email Anda"
    required
    autocomplete="email"
    autofocus
>

                    @error('email')
                        <span class="login-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- KATA SANDI -->
                <div class="login-group">
                    <label for="password" class="login-label">
                        Kata Sandi
                    </label>

                    <div class="password-wrapper">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="login-input @error('password') is-invalid @enderror"
                            placeholder="Masukkan kata sandi"
                            required
                            autocomplete="current-password"
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePasswordVisibility()"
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
                        <span class="login-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- INGAT SAYA -->
                <div class="login-options">

                    <label class="remember-label" for="remember">
                        <input
                            type="checkbox"
                            name="remember"
                            id="remember"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        Ingat Saya
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="forgot-link">
                            Lupa Kata Sandi?
                        </a>
                    @endif

                </div>

                <!-- TOMBOL LOGIN -->
                <button type="submit" class="login-button">
                    Masuk
                </button>

                @if (Route::has('register'))
                    <div class="login-register">
                        Belum punya akun?
                        <a href="{{ route('register') }}">Daftar Sekarang</a>
                    </div>
                @endif

            </form>

        </div>
    </div>

</div>

<script>
    function togglePasswordVisibility() {
        const input = document.getElementById('password');
        const button = document.querySelector('.toggle-password');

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

    function saveCurrentAccount() {
    const currentAccount = {
        name: @json(auth()->user()?->name),
        email: @json(auth()->user()?->email)
    };

    if (!currentAccount.email) return;

    let accounts = [];

    try {
        accounts = JSON.parse(
            localStorage.getItem('stuntovia-accounts') || '[]'
        );
    } catch {
        accounts = [];
    }

    const index = accounts.findIndex(
        account => account.email === currentAccount.email
    );

    if (index !== -1) {
        accounts[index] = currentAccount;
    } else {
        accounts.push(currentAccount);
    }

    localStorage.setItem(
        'stuntovia-accounts',
        JSON.stringify(accounts)
    );
}

</script>

@endsection
