
@extends('user')

@section('title', 'Tambah Pemeriksaan')

@section('content')

<style>
    .monitor-form-card {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 16px;
        padding: 28px;
        max-width: 850px;
        box-shadow: 0 4px 15px rgba(40,70,48,0.03);
    }

    .monitor-form-heading {
        margin-bottom: 25px;
    }

    .monitor-form-heading h3 {
        color: #365c43;
        font-size: 19px;
        margin-bottom: 7px;
    }

    .monitor-form-heading p {
        color: #91a097;
        font-size: 13px;
    }

    .monitor-form-group {
        margin-bottom: 19px;
    }

    .monitor-form-group label {
        display: block;
        color: #52675a;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .monitor-form-group input,
    .monitor-form-group select,
    .monitor-form-group textarea {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #dfe8df;
        border-radius: 9px;
        font-size: 13px;
        color: #46594c;
        background: white;
        outline: none;
    }

    .monitor-form-group input:focus,
    .monitor-form-group select:focus,
    .monitor-form-group textarea:focus {
        border-color: #75a783;
        box-shadow: 0 0 0 3px #eaf3eb;
    }

    .monitor-form-group textarea {
        resize: vertical;
        min-height: 90px;
    }

    .monitor-form-note {
        background: #f2f7f2;
        padding: 14px;
        border-radius: 10px;
        color: #718879;
        font-size: 12px;
        margin-bottom: 23px;
        line-height: 1.6;
    }

    .monitor-form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-monitor-save {
        background: #4f8962;
        color: white;
        border: none;
        padding: 11px 20px;
        border-radius: 9px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-monitor-back {
        background: #edf3ed;
        color: #52705a;
        padding: 11px 20px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
    }

    .field-error {
        display: block;
        color: #c45151;
        font-size: 12px;
        margin-top: 6px;
    }
</style>

<div class="monitor-form-card">

    <div class="monitor-form-heading">
        <h3>📋 Tambah Pemeriksaan</h3>
        <p>
            Masukkan hasil pengukuran pertumbuhan anak
            sesuai dengan tanggal pemeriksaan.
        </p>
    </div>

    <div class="monitor-form-note">
        💡 Pastikan hasil pengukuran berat dan tinggi badan
        dimasukkan sesuai hasil pemeriksaan anak.
    </div>

    <form action="{{ route('user.pemantauan.store') }}" method="POST">
        @csrf

        <div class="monitor-form-group">
            <label>Nama Anak</label>

            <select name="child_id" required>
                <option value="">Pilih anak</option>

                @foreach($children as $child)
                    <option value="{{ $child->id }}"
    data-birth-date="{{ \Carbon\Carbon::parse($child->birth_date)->format('Y-m-d') }}"
    {{ old('child_id') == $child->id ? 'selected' : '' }}>
    {{ $child->name }}
</option>
                @endforeach
            </select>

            @error('child_id')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="monitor-form-group">
            <label>Tanggal Pemeriksaan</label>

            <input
                type="date"
                name="measurement_date"
                value="{{ old('measurement_date', now()->toDateString()) }}"
                max="{{ now()->toDateString() }}"
                required
            >

            @error('measurement_date')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="monitor-form-group">
            <label>Berat Badan (kg)</label>

            <input
                type="number"
                name="weight_kg"
                value="{{ old('weight_kg') }}"
                placeholder="Contoh: 12.5"
                min="0.01"
                step="0.01"
                required
            >

            @error('weight_kg')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

<div class="monitor-form-group">
    <label>Metode Pengukuran</label>

    <select name="measurement_method" required>
        <option value="">Pilih metode pengukuran</option>

        <option value="length"
            {{ old('measurement_method') == 'length' ? 'selected' : '' }}>
            Panjang Badan (Berbaring)
        </option>

        <option value="height"
            {{ old('measurement_method') == 'height' ? 'selected' : '' }}>
            Tinggi Badan (Berdiri)
        </option>
    </select>

    @error('measurement_method')
        <span class="field-error">{{ $message }}</span>
    @enderror
</div>

        <div class="monitor-form-group">
            <label>Tinggi Badan (cm)</label>

            <input
                type="number"
                name="height_cm"
                value="{{ old('height_cm') }}"
                placeholder="Contoh: 85.5"
                min="0.01"
                step="0.01"
                required
            >

            @error('height_cm')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="monitor-form-group">
            <label>Catatan Tambahan (Opsional)</label>

            <textarea
                name="notes"
                placeholder="Tambahkan catatan jika diperlukan..."
            >{{ old('notes') }}</textarea>

            @error('notes')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="monitor-form-actions">
            <button type="submit" class="btn-monitor-save">
                Simpan Pemeriksaan
            </button>

            <a href="{{ route('user.kalkulator') }}"
               class="btn-monitor-back">
                Kembali
            </a>
        </div>

    </form>

</div>

        <script>
document.addEventListener('DOMContentLoaded', function () {
    const childSelect = document.querySelector('select[name="child_id"]');
    const dateInput = document.querySelector('input[name="measurement_date"]');
    const form = document.querySelector('form');

    function getAgeInDays(birthDate, measurementDate) {
        const birth = new Date(birthDate + 'T00:00:00');
        const measurement = new Date(measurementDate + 'T00:00:00');

        return Math.floor((measurement - birth) / (1000 * 60 * 60 * 24));
    }

    form.addEventListener('submit', function (event) {
        const selectedOption = childSelect.options[childSelect.selectedIndex];
        const birthDate = selectedOption.dataset.birthDate;
        const measurementDate = dateInput.value;

        if (!birthDate || !measurementDate) return;

        const ageDays = getAgeInDays(birthDate, measurementDate);

        if (ageDays > 1856) {
            event.preventDefault();

            alert(
                `Usia anak saat pemeriksaan adalah ${ageDays.toLocaleString('id-ID')} hari.\n` +
                'Batas maksimal perhitungan Z-score adalah 1.856 hari.'
            );
        } else if (ageDays < 0) {
            event.preventDefault();
            alert('Tanggal pemeriksaan tidak boleh sebelum tanggal lahir anak.');
        }
    });
});
</script>

@endsection
