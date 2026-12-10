
@extends('user')

@section('title', 'Kalkulator MPH')

@section('content')

<style>
    .mph-form-header {
        background: linear-gradient(120deg, #e3f0e5, #f1f6ed);
        padding: 25px 28px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .mph-form-header h3 {
        color: #356849;
        font-size: 21px;
        margin-bottom: 8px;
    }

    .mph-form-header p {
        color: #718879;
        font-size: 13px;
        line-height: 1.6;
    }

    .mph-form-card {
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 16px;
        padding: 27px;
        max-width: 700px;
        box-shadow: 0 5px 18px rgba(40,70,48,.04);
    }

    .mph-form-card h4 {
        color: #356849;
        font-size: 17px;
        margin-bottom: 22px;
    }

    .mph-field {
        margin-bottom: 19px;
    }

    .mph-field label {
        display: block;
        color: #536c5a;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .mph-field input,
    .mph-field select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dce7dd;
        border-radius: 9px;
        font-size: 13px;
        color: #34483d;
        background: #fff;
    }

    .mph-field input:focus,
    .mph-field select:focus {
        outline: none;
        border-color: #4f8962;
        box-shadow: 0 0 0 3px rgba(79,137,98,.12);
    }

    .mph-help {
        color: #91a097;
        font-size: 11px;
        margin-top: 6px;
    }

    .mph-form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .mph-submit {
        border: none;
        background: #4f8962;
        color: white;
        padding: 12px 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .mph-submit:hover {
        background: #3e7250;
    }

    .mph-cancel {
        display: inline-block;
        padding: 12px 18px;
        background: #edf3ed;
        color: #536c5a;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
    }

    .mph-error {
        color: #c65c55;
        font-size: 12px;
        margin-top: 5px;
    }

    .mph-info {
        margin-top: 20px;
        padding: 15px 17px;
        border-radius: 11px;
        background: #f1f6f1;
        color: #718879;
        font-size: 12px;
        line-height: 1.7;
    }

    html[data-theme="dark"] .mph-form-header {
        background: linear-gradient(120deg, #263e2e, #223329);
    }

    html[data-theme="dark"] .mph-form-header h3,
    html[data-theme="dark"] .mph-form-card h4 {
        color: #c6e8cd;
    }

    html[data-theme="dark"] .mph-form-header p,
    html[data-theme="dark"] .mph-help {
        color: #b5c7b9;
    }

    html[data-theme="dark"] .mph-form-card {
        background: #223329;
        border-color: #354b3c;
        box-shadow: none;
    }

    html[data-theme="dark"] .mph-field label {
        color: #c5d8c9;
    }

    html[data-theme="dark"] .mph-info {
        background: #304738;
        color: #c5d8c9;
    }

    @media(max-width: 600px) {
        .mph-form-card {
            padding: 20px;
        }
    }
</style>

<div class="mph-form-header">
    <h3>📏 Kalkulator Tinggi Badan (MPH)</h3>
    <p>
        Masukkan data tinggi badan orang tua untuk menghitung
        estimasi target tinggi genetik anak.
    </p>
</div>

@if($children->isEmpty())

    <div class="mph-form-card">
        <h4>Data Anak Belum Tersedia</h4>
        <p class="text-muted">
            Tambahkan data anak terlebih dahulu sebelum menggunakan kalkulator MPH.
        </p>

        <a href="{{ route('user.anak.create') }}" class="btn btn-success">
            + Tambah Data Anak
        </a>
    </div>

@else

    <div class="mph-form-card">
        <h4>Formulir Perhitungan MPH</h4>

        <form action="{{ route('user.mph.calculate') }}" method="POST">
            @csrf

            <div class="mph-field">
                <label for="child_id">Pilih Anak</label>

                <select name="child_id" id="child_id" required>
                    <option value="">-- Pilih anak --</option>

                    @foreach($children as $child)
                        <option value="{{ $child->id }}"
                            {{ old('child_id') == $child->id ? 'selected' : '' }}>
                            {{ $child->name }}
                            ({{ $child->gender === 'L' ? 'Laki-laki' : 'Perempuan' }})
                        </option>
                    @endforeach
                </select>

                @error('child_id')
                    <div class="mph-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="mph-field">
                <label for="father_height">Tinggi Badan Ayah (cm)</label>

                <input
                    type="number"
                    name="father_height"
                    id="father_height"
                    min="100"
                    max="250"
                    step="0.01"
                    value="{{ old('father_height') }}"
                    placeholder="Contoh: 170"
                    required
                >

                <div class="mph-help">
                    Masukkan tinggi badan ayah dalam sentimeter.
                </div>

                @error('father_height')
                    <div class="mph-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="mph-field">
                <label for="mother_height">Tinggi Badan Ibu (cm)</label>

                <input
                    type="number"
                    name="mother_height"
                    id="mother_height"
                    min="100"
                    max="250"
                    step="0.01"
                    value="{{ old('mother_height') }}"
                    placeholder="Contoh: 156"
                    required
                >

                <div class="mph-help">
                    Masukkan tinggi badan ibu dalam sentimeter.
                </div>

                @error('mother_height')
                    <div class="mph-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="mph-form-actions">
                <button type="submit" class="mph-submit">
                    Hitung Estimasi →
                </button>

                <a href="{{ route('user.kalkulator') }}" class="mph-cancel">
                    Kembali
                </a>
            </div>
        </form>

        <div class="mph-info">
            <strong>Informasi:</strong>
            Data tinggi badan orang tua akan disimpan pada data anak
            sehingga dapat digunakan kembali pada perhitungan berikutnya.
        </div>
    </div>

@endif

@endsection
