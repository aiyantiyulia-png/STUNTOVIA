
@extends('user')

@section('title', 'Edit Data Anak')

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
        background: white;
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
</style>

<div class="form-card">

    <div class="form-heading">
        <h3>✏️ Edit Data Anak</h3>
        <p>Perbarui informasi anak sesuai dengan data terbaru.</p>
    </div>

    <form action="{{ route('user.anak.update', $child->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Lengkap Anak</label>
            <input type="text" name="name"
                value="{{ old('name', $child->name) }}" required>
        </div>

        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="birth_date"
                value="{{ old('birth_date', $child->birth_date->format('Y-m-d')) }}"
                required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="gender" required>
                <option value="L" {{ old('gender', $child->gender) == 'L' ? 'selected' : '' }}>
                    Laki-laki
                </option>
                <option value="P" {{ old('gender', $child->gender) == 'P' ? 'selected' : '' }}>
                    Perempuan
                </option>
            </select>
        </div>

        <div class="form-group">
            <label>Nama Orang Tua / Wali</label>
            <input type="text" name="parent_name"
                value="{{ old('parent_name', $child->parent_name) }}" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="address"
                value="{{ old('address', $child->address) }}">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-simpan">
                Simpan Perubahan
            </button>

            <a href="{{ route('user.anak') }}" class="btn-kembali">
                Kembali
            </a>
        </div>
    </form>

</div>

@endsection
