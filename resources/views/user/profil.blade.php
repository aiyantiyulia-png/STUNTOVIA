
@extends('user')

@section('title', 'Profil Saya')

@section('content')
<style>
    .myprofile {
        max-width: 850px;
        margin: 20px auto;
        color: #34483d;
    }

    .main-profile-card {
        background: #fff;
        border: 1px solid #e5eee7;
        border-radius: 22px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(52, 72, 61, .06);
    }

    .profile-top {
        display: flex;
        align-items: center;
        gap: 22px;
        padding-bottom: 25px;
        border-bottom: 1px solid #edf1ed;
    }

    .photo-menu-wrapper {
        position: relative;
        flex-shrink: 0;
    }

    .photo-trigger {
        border: 0;
        padding: 0;
        background: transparent;
        cursor: pointer;
        border-radius: 50%;
        display: block;
    }

    .profile-photo,
    .profile-placeholder {
        width: 115px;
        height: 115px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #e4eee5;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .profile-placeholder {
        background: #e8f0e8;
        color: #718c76;
        font-size: 43px;
    }

    .photo-menu {
        display: none;
        position: absolute;
        top: 125px;
        left: 0;
        width: 175px;
        background: white;
        border: 1px solid #e5eee7;
        border-radius: 13px;
        padding: 7px;
        box-shadow: 0 8px 25px rgba(0,0,0,.12);
        z-index: 20;
    }

    .photo-menu.show {
        display: block;
    }

    .photo-menu button,
    .photo-menu label {
        display: block;
        width: 100%;
        padding: 11px 12px;
        border: 0;
        background: transparent;
        text-align: left;
        color: #34483d;
        font-size: 13px;
        cursor: pointer;
        border-radius: 8px;
        font-family: inherit;
    }

    .photo-menu button:hover,
    .photo-menu label:hover {
        background: #edf4ed;
    }

    .photo-menu form {
        margin: 0;
    }

    .photo-menu .delete-photo-option {
        color: #c65353;
    }

    .profile-identity h4 {
        margin: 0 0 7px;
        font-size: 22px;
        font-weight: 700;
    }

    .profile-identity p {
        margin: 0 0 10px;
        color: #849187;
        font-size: 14px;
    }

    .user-label {
        display: inline-block;
        background: #eaf3e9;
        color: #63816a;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-top: 25px;
    }

    .info-item {
        background: #f7faf7;
        padding: 17px;
        border-radius: 13px;
    }

    .info-item span {
        display: block;
        color: #89958c;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .info-item strong {
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .settings-title {
        margin: 30px 0 15px;
        font-size: 17px;
        font-weight: 700;
    }

    .settings-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }

    .setting-card {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 18px;
        background: white;
        border: 1px solid #e5eee7;
        border-radius: 15px;
        color: #34483d;
        text-decoration: none;
        transition: .2s;
    }

    .setting-card:hover {
        background: #f2f7f2;
        transform: translateY(-2px);
    }

    .setting-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf3e9;
        border-radius: 12px;
        font-size: 19px;
        flex-shrink: 0;
    }

    .setting-card strong {
        display: block;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .setting-card small {
        color: #89958c;
        font-size: 11px;
    }

    .photo-viewer {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.78);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 25px;
    }

    .photo-viewer.show {
        display: flex;
    }

    .photo-viewer img {
        max-width: min(90vw, 550px);
        max-height: 85vh;
        object-fit: contain;
        border-radius: 12px;
    }

    .viewer-close {
        position: absolute;
        top: 20px;
        right: 25px;
        color: white;
        background: transparent;
        border: 0;
        font-size: 35px;
        cursor: pointer;
    }

    .success-message {
        background: #eaf5eb;
        color: #52745a;
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .error-message {
        background: #fff0f0;
        color: #b94b4b;
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    @media(max-width: 600px) {
        .main-profile-card {
            padding: 20px;
        }

        .profile-top {
            gap: 15px;
        }

        .profile-photo,
        .profile-placeholder {
            width: 85px;
            height: 85px;
        }

        .profile-identity h4 {
            font-size: 18px;
        }

        .info-grid,
        .settings-grid {
            grid-template-columns: 1fr;
        }

        .photo-menu {
            top: 95px;
        }
    }
</style>

<div class="myprofile">

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error-message">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="main-profile-card">

        <div class="profile-top">

            <div class="photo-menu-wrapper">
                <button type="button"
                        class="photo-trigger"
                        onclick="togglePhotoMenu(event)">

                    @if(Auth::user()->profile_photo)
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}"
                             class="profile-photo"
                             alt="Foto profil">
                    @else
                        <div class="profile-placeholder">👤</div>
                    @endif

                </button>

                <div class="photo-menu" id="photoMenu">

                    @if(Auth::user()->profile_photo)
                        <button type="button" onclick="showProfilePhoto()">
                            👁️ Lihat Foto
                        </button>
                    @endif

                    <form action="{{ route('user.profil.foto.update') }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <label>
                            📷 Ganti Foto
                            <input type="file"
                                   name="profile_photo"
                                   accept="image/jpeg,image/png,image/jpg"
                                   onchange="this.form.submit()"
                                   hidden>
                        </label>
                    </form>

                    @if(Auth::user()->profile_photo)
                        <form action="{{ route('user.profil.foto.delete') }}"
                              method="POST"
                              onsubmit="return confirm('Hapus foto profil ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-photo-option">
                                🗑️ Hapus Foto
                            </button>
                        </form>
                    @endif

                </div>
            </div>

            <div class="profile-identity">
                <h4>{{ Auth::user()->name }}</h4>
                <p>{{ Auth::user()->email }}</p>
                <span class="user-label">✦ Akun Pengguna</span>
            </div>

        </div>

        <div class="info-grid">

            <div class="info-item">
                <span>Nama Lengkap</span>
                <strong>{{ Auth::user()->name }}</strong>
            </div>

            <div class="info-item">
                <span>Alamat Email</span>
                <strong>{{ Auth::user()->email }}</strong>
            </div>

            <div class="info-item">
                <span>Tanggal Bergabung</span>
                <strong>
                    {{ Auth::user()->created_at
                        ? Auth::user()->created_at->translatedFormat('d F Y')
                        : '-' }}
                </strong>
            </div>

            <div class="info-item">
    <span>Status Akun</span>
    <strong>Aktif</strong>
</div>

        </div>

    </div>

   
@if(Auth::user()->profile_photo)
    <div class="photo-viewer" id="photoViewer"
         onclick="closeProfilePhoto()">

        <button type="button"
                class="viewer-close"
                onclick="closeProfilePhoto()">×</button>

        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}"
             alt="Foto profil"
             onclick="event.stopPropagation()">
    </div>
@endif

<script>
    function togglePhotoMenu(event) {
        event.stopPropagation();
        document.getElementById('photoMenu').classList.toggle('show');
    }

    document.addEventListener('click', function(event) {
        const menu = document.getElementById('photoMenu');

        if (menu && !event.target.closest('.photo-menu-wrapper')) {
            menu.classList.remove('show');
        }
    });

    function showProfilePhoto() {
        document.getElementById('photoMenu').classList.remove('show');

        const viewer = document.getElementById('photoViewer');

        if (viewer) {
            viewer.classList.add('show');
        }
    }

    function closeProfilePhoto() {
        const viewer = document.getElementById('photoViewer');

        if (viewer) {
            viewer.classList.remove('show');
        }
    }
</script>
@endsection
