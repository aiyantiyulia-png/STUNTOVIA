
@extends('user')

@section('title', 'Edit Informasi Akun')

@section('content')
<style>
    .edit-profile-wrapper {
        max-width: 900px;
        margin: 10px auto;
        color: #34483d;
    }

    .edit-heading {
        margin-bottom: 28px;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #63836c;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 22px;
        transition: .2s;
    }

    .back-link:hover {
        color: #385d43;
        transform: translateX(-3px);
    }

    .edit-banner {
        background: linear-gradient(120deg, #e5f0e6, #f4f8f2);
        border-radius: 20px;
        padding: 27px 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        overflow: hidden;
        position: relative;
    }

    .edit-banner h3 {
        font-weight: 750;
        margin-bottom: 8px;
        color: #344f3b;
    }

    .edit-banner p {
        color: #748879;
        margin: 0;
        font-size: 14px;
    }

    .banner-icon {
        width: 75px;
        height: 75px;
        border-radius: 22px;
        background: rgba(255,255,255,.75);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
        transform: rotate(5deg);
        flex-shrink: 0;
    }

    .edit-card {
        background: #fff;
        border: 1px solid #e9eee9;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 8px 28px rgba(48, 75, 53, .06);
    }

    .section-title {
        font-size: 17px;
        font-weight: 700;
        color: #385441;
        margin-bottom: 6px;
    }

    .section-description {
        color: #94a197;
        font-size: 13px;
        margin-bottom: 25px;
    }

    .form-label {
        color: #45594a;
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 9px;
    }

    .input-group-custom {
        position: relative;
        margin-bottom: 23px;
    }

    .input-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 17px;
        z-index: 2;
    }

    .custom-input {
        width: 100%;
        border: 1px solid #e2eae2;
        border-radius: 12px;
        padding: 13px 15px 13px 45px;
        font-size: 14px;
        color: #34483d;
        background: #fbfdfb;
        outline: none;
        transition: .2s;
    }

    .custom-input:focus {
        border-color: #8eae91;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(142,174,145,.13);
    }

    .form-hint {
        color: #9aa79d;
        font-size: 12px;
        margin-top: 8px;
    }

    .edit-divider {
        border-color: #edf1ed;
        margin: 28px 0 22px;
    }

    .btn-cancel-custom {
        border: 1px solid #e1e9e1;
        background: #fff;
        color: #68796c;
        padding: 11px 22px;
        border-radius: 11px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-cancel-custom:hover {
        background: #f5f8f5;
        color: #405b46;
    }

    .btn-save-custom {
        border: none;
        background: linear-gradient(135deg, #668b6b, #456e4e);
        color: white;
        padding: 11px 23px;
        border-radius: 11px;
        font-size: 13px;
        font-weight: 650;
        box-shadow: 0 4px 10px rgba(69,110,78,.18);
        transition: .2s;
    }

    .btn-save-custom:hover {
        background: linear-gradient(135deg, #587d5e, #385e41);
        transform: translateY(-2px);
    }

    @media (max-width: 576px) {
        .edit-banner, .edit-card {
            padding: 22px;
        }

        .banner-icon {
            width: 55px;
            height: 55px;
            font-size: 27px;
        }
    }
</style>

<div class="edit-profile-wrapper">

    <div class="edit-heading">
        <a href="{{ route('user.profil') }}" class="back-link">
            ← Kembali ke Profil
        </a>

        <div class="edit-banner">
            <div>
                <h3>Edit Informasi Akun</h3>
                <p>Pastikan informasi akun STUNTOVIA kamu selalu terbaru.</p>
            </div>
            <div class="banner-icon">👤</div>
        </div>
    </div>

    <div class="edit-card">

        <div class="section-title">Informasi Pribadi</div>
        <p class="section-description">
            Perbarui informasi dasar yang terhubung dengan akun kamu.
        </p>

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

        <form action="{{ route('user.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <div class="input-group-custom">
                    <span class="input-icon">👤</span>
                    <input type="text"
                           name="name"
                           class="custom-input"
                           placeholder="Masukkan nama lengkap"
                           value="{{ old('name', Auth::user()->name) }}"
                           required>
                </div>
            </div>

            <div class="mb-2">
                <label class="form-label">Alamat Email</label>
                <div class="input-group-custom">
                    <span class="input-icon">✉️</span>
                    <input type="email"
                           name="email"
                           class="custom-input"
                           placeholder="Masukkan alamat email"
                           value="{{ old('email', Auth::user()->email) }}"
                           required>
                </div>
                <div class="form-hint">
                    Email digunakan untuk identitas akun kamu.
                </div>
            </div>

            <hr class="edit-divider">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('user.profil') }}"
                   class="btn-cancel-custom">
                    Batal
                </a>

                <button type="submit" class="btn-save-custom">
                    ✓ Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
