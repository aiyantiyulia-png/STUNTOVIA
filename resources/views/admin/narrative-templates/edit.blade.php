
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Edit Template Narasi</h3>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.narrative-templates.update', $template->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kategori Hasil Pemeriksaan</label>
                    <select name="type" class="form-select" required>
                        <option value="normal" {{ $template->type === 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="stunting" {{ $template->type === 'stunting' ? 'selected' : '' }}>Stunting</option>
                        <option value="severely_stunted" {{ $template->type === 'severely_stunted' ? 'selected' : '' }}>Severely Stunted</option>
                    </select>
                    @error('type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Narasi</label>
                    <textarea name="content" class="form-control" rows="5" required>{{ old('content', $template->content) }}</textarea>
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
                        {{ $template->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">
                        Aktifkan template ini
                    </label>
                </div>

                <button type="submit" class="btn btn-success">Update</button>
                <a href="{{ route('admin.narrative-templates.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
