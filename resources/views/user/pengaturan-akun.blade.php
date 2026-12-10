
@extends('user')

@section('title', 'Pengaturan Akun')

@section('content')

<style>
    .account-settings {
        max-width: 850px;
        margin: 20px auto;
        color: #34483d;
    }

    .settings-title {
        font-size: 16px;
        font-weight: 700;
        color: #315c43;
        margin-bottom: 18px;
    }

    .settings-menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .settings-menu-card {
        display: flex;
        align-items: center;
        gap: 13px;
        background: #fff;
        border: 1px solid #e3ebe4;
        border-radius: 15px;
        padding: 18px;
        text-decoration: none;
        transition: .2s;
        min-width: 0;
    }

    .settings-menu-card:hover {
        border-color: #a9c5ad;
        background: #f9fcf9;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,.04);
    }

    .settings-menu-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 12px;
        background: #eaf3e9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .settings-menu-info h6 {
        color: #315c43;
        font-size: 13px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .settings-menu-info p {
        color: #89958c;
        font-size: 11px;
        margin: 0;
    }

    @media (max-width: 576px) {
        .settings-menu {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="account-settings">

    <h5 class="settings-title">Pengaturan Akun</h5>

    <div class="settings-menu">

        <!-- EDIT INFORMASI AKUN -->
        <a href="{{ route('user.profil.edit') }}"
           class="settings-menu-card">

            <div class="settings-menu-icon">✏️</div>

            <div class="settings-menu-info">
                <h6>Edit Informasi Akun</h6>
                <p>Ubah nama dan alamat email</p>
            </div>

        </a>

        <!-- KEAMANAN AKUN -->
        <a href="{{ route('user.profil.keamanan') }}"
           class="settings-menu-card">

            <div class="settings-menu-icon">🔒</div>

            <div class="settings-menu-info">
                <h6>Keamanan Akun</h6>
                <p>Ubah kata sandi akun</p>
            </div>

        </a>

    </div>

</div>

@endsection
