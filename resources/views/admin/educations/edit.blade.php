
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('admin.educations.index') }}"
           class="text-decoration-none">
            ← Kembali
        </a>

        <h3 class="fw-bold mt-3">✏️ Edit Edukasi</h3>
        <p class="text-muted">
            Perbarui informasi artikel edukasi STUNTOVIA.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.educations.update', $education->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Edukasi</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title', $education->title) }}"
                           required>
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ikon / Emoji</label>
                    <input type="text"
                           name="icon"
                           class="form-control"
                           value="{{ old('icon', $education->icon) }}">
                    @error('icon')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea name="description"
                              class="form-control"
                              rows="2"
                              required>{{ old('description', $education->description) }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Artikel</label>
                    <textarea name="content"
                              class="form-control"
                              rows="8"
                              required>{{ old('content', $education->content) }}</textarea>
                    @error('content')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input"
                           type="checkbox"
                           name="is_active"
                           value="1"
                           id="is_active"
                           {{ old('is_active', $education->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">
                        Aktifkan artikel
                    </label>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.educations.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

            </form>
        </div>
    </div>
</div>
@endsection
