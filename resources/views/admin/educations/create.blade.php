
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('admin.educations.index') }}"
           class="text-decoration-none">
            ← Kembali
        </a>

        <h3 class="fw-bold mt-3">🌱 Tambah Edukasi</h3>
        <p class="text-muted">
            Tambahkan artikel edukasi untuk pengguna STUNTOVIA.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.educations.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Edukasi</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title') }}"
                           placeholder="Contoh: Mengenal Stunting"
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
                           value="{{ old('icon') }}"
                           placeholder="Contoh: 🌱">
                    @error('icon')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea name="description"
                              class="form-control"
                              rows="2"
                              placeholder="Tuliskan deskripsi singkat artikel..."
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Artikel</label>
                    <textarea name="content"
                              class="form-control"
                              rows="8"
                              placeholder="Tuliskan isi materi edukasi..."
                              required>{{ old('content') }}</textarea>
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
                           checked>
                    <label class="form-check-label" for="is_active">
                        Aktifkan artikel
                    </label>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Edukasi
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
