
@extends('user')

@section('title', 'Tambah Data Anak')

@section('content')

<style>
    .form-card {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 16px;
        padding: 28px;
        max-width: 850px;
        box-shadow: 0 4px 15px rgba(40,70,48,0.03);
    }

    .form-heading {
        margin-bottom: 25px;
    }

    .form-heading h3 {
        color: #365c43;
        font-size: 19px;
        margin-bottom: 7px;
    }

    .form-heading p {
        color: #91a097;
        font-size: 13px;
    }

    .form-group {
        margin-bottom: 19px;
    }

    .form-group label {
        display: block;
        color: #52675a;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #dfe8df;
        border-radius: 9px;
        font-size: 13px;
        color: #46594c;
        background: #fff;
        outline: none;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #75a783;
        box-shadow: 0 0 0 3px #eaf3eb;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-simpan {
        background: #4f8962;
        color: white;
        border: none;
        padding: 11px 20px;
        border-radius: 9px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-kembali {
        background: #edf3ed;
        color: #52705a;
        padding: 11px 20px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
    }

    .form-note {
        background: #f2f7f2;
        padding: 14px;
        border-radius: 10px;
        color: #718879;
        font-size: 12px;
        margin-bottom: 23px;
        line-height: 1.6;
    }
</style>

<div class="form-card">

    <div class="form-heading">
        <h3>👶 Tambah Data Anak</h3>
        <p>Lengkapi informasi dasar anak untuk memulai pemantauan pertumbuhan.</p>
    </div>

    <div class="form-note">
        💡 Pastikan informasi yang dimasukkan sesuai dengan identitas anak.
        Data ini akan digunakan sebagai dasar pemantauan status gizi.
    </div>

   
<form action="{{ route('user.anak.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Nama Lengkap Anak</label>
        <input type="text" name="name"
            value="{{ old('name') }}"
            placeholder="Masukkan nama lengkap anak" required>
    </div>

    <div class="form-group">
        <label>Tanggal Lahir</label>
        <input type="date" name="birth_date"
            value="{{ old('birth_date') }}" required>
    </div>

    <div class="form-group">
        <label>Jenis Kelamin</label>
        <select name="gender" required>
            <option value="">Pilih jenis kelamin</option>
            <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>
                Laki-laki
            </option>
            <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>
                Perempuan
            </option>
        </select>
    </div>

    <div class="form-group">
        <label>Nama Orang Tua / Wali</label>
        <input type="text" name="parent_name"
            value="{{ old('parent_name') }}"
            placeholder="Masukkan nama orang tua atau wali" required>
    </div>

    <div class="form-group">
        <label>Alamat</label>
        <input type="text" name="address"
            value="{{ old('address') }}"
            placeholder="Masukkan alamat tempat tinggal">
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-simpan">
            Simpan Data
        </button>

        <a href="{{ route('user.anak') }}" class="btn-kembali">
            Kembali
        </a>
    </div>
</form>


</div>

@endsection
