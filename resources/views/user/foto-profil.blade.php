
@extends('user')

@section('title', 'Foto Profil')

@section('content')
<style>
    .photo-page {
        max-width: 650px;
        margin: 15px auto;
        color: #34483d;
    }

    .photo-banner {
        background: linear-gradient(120deg, #e5f0e5, #f5f8f3);
        border-radius: 18px;
        padding: 22px 26px;
        margin-bottom: 22px;
    }

    .photo-banner h3 {
        color: #385641;
        font-size: 21px;
        font-weight: 750;
        margin: 0;
    }

    .photo-card {
        background: white;
        border: 1px solid #e8eee8;
        border-radius: 20px;
        padding: 32px;
        text-align: center;
        box-shadow: 0 6px 22px rgba(45,75,55,.05);
    }

    .photo-frame {
        width: 160px;
        height: 160px;
        padding: 5px;
        margin: 0 auto 17px;
        border-radius: 50%;
        background: linear-gradient(135deg, #a9c9ac, #e5eee3);
        box-shadow: 0 6px 18px rgba(69,110,78,.12);
    }

    .photo-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        background: #edf4ed;
    }

    .photo-placeholder {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: #eaf2e9;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 60px;
    }

    .photo-name {
        font-size: 17px;
        font-weight: 750;
        color: #405747;
        margin-bottom: 25px;
    }

    .upload-box {
        background: #f8fbf8;
        border: 1.5px dashed #b9cdbb;
        border-radius: 15px;
        padding: 24px;
    }

    .upload-icon {
        font-size: 27px;
        margin-bottom: 10px;
    }

    .upload-box p {
        font-size: 13px;
        font-weight: 650;
        color: #526d57;
        margin-bottom: 14px;
    }

    .choose-photo {
        display: inline-block;
        padding: 10px 22px;
        background: white;
        border: 1px solid #dce8dc;
        border-radius: 10px;
        color: #55775b;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .choose-photo:hover {
        background: #eaf2e9;
    }

    .file-name {
        display: block;
        color: #94a196;
        font-size: 11px;
        margin-top: 12px;
    }

    .save-photo {
        width: 100%;
        margin-top: 20px;
        padding: 12px;
        border: none;
        border-radius: 11px;
        background: linear-gradient(135deg, #6f9574, #456e4e);
        color: white;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .save-photo:hover {
        background: #416a49;
        transform: translateY(-2px);
    }

    @media(max-width: 576px) {
        .photo-card {
            padding: 23px 18px;
        }
    }
</style>

<div class="photo-page">

    <a href="{{ route('user.profil') }}"
       style="display:inline-block;color:#63836c;text-decoration:none;font-size:13px;margin-bottom:18px;">
        ← Kembali
    </a>

    <div class="photo-banner">
        <h3>Foto Profil 📷</h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="photo-card">

        <div class="photo-frame">
            @if(Auth::user()->profile_photo)
                <img id="photoPreview"
                     src="{{ asset('storage/' . Auth::user()->profile_photo) }}"
                     alt="Foto profil">
            @else
                <div class="photo-placeholder" id="photoPlaceholder">👤</div>
                <img id="photoPreview" src="" style="display:none;" alt="Pratinjau foto">
            @endif
        </div>

        <div class="photo-name">{{ Auth::user()->name }}</div>

        <form action="{{ route('user.profil.foto.update') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="upload-box">
                <div class="upload-icon">🖼️</div>
                <p>Pilih foto profil baru</p>

                <label for="profilePhotoInput" class="choose-photo">
                    Pilih Foto
                </label>

                <input type="file"
                       name="profile_photo"
                       id="profilePhotoInput"
                       accept="image/jpeg,image/png,image/jpg"
                       required
                       hidden>

                <span class="file-name" id="fileName">
                    Belum ada foto dipilih
                </span>
            </div>

            <button type="submit" class="save-photo">
                Simpan Foto Profil
            </button>
        </form>

    </div>
</div>

<script>
    const photoInput = document.getElementById('profilePhotoInput');
    const photoPreview = document.getElementById('photoPreview');
    const photoPlaceholder = document.getElementById('photoPlaceholder');
    const fileName = document.getElementById('fileName');

    photoInput.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            fileName.textContent = file.name;
            photoPreview.src = URL.createObjectURL(file);
            photoPreview.style.display = 'block';

            if (photoPlaceholder) {
                photoPlaceholder.style.display = 'none';
            }
        }
    });
</script>
@endsection
