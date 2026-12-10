
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Tambah Template Narasi</h3>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.narrative-templates.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Kategori Hasil Pemeriksaan</label>
                    <select name="type" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="normal">Normal</option>
                        <option value="stunting">Stunting</option>
                        <option value="severely_stunted">Severely Stunted</option>
                    </select>
                    @error('type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Narasi</label>
                    <textarea
                        name="content"
                        class="form-control"
                        rows="5"
                        placeholder="Masukkan penjelasan hasil pemeriksaan..."
                        required>{{ old('content') }}</textarea>
                    @error('content')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        class="form-check-input"
                        id="is_active"
                        checked>
                    <label class="form-check-label" for="is_active">
                        Aktifkan template ini
                    </label>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('admin.narrative-templates.index') }}"
                   class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
