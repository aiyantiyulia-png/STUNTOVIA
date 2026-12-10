
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">📝 Template Narasi</h3>
            <p class="text-muted mb-0">
                Kelola pesan penjelasan berdasarkan hasil pemeriksaan Z-score anak.
            </p>
        </div>

        <a href="{{ route('admin.narrative-templates.create') }}" class="btn btn-success">
            + Tambah Template
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @php
        $categories = [
            'normal' => 'Normal',
            'stunting' => 'Stunting',
            'severely_stunted' => 'Severely Stunted',
        ];
    @endphp

    @foreach($categories as $type => $label)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="fw-bold mb-0">{{ $label }}</h5>
            </div>

            <div class="card-body">
                @if(isset($templates[$type]) && $templates[$type]->count())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">No.</th>
                                    <th>Isi Narasi</th>
                                    <th>Status</th>
                                    <th style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($templates[$type] as $template)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $template->content }}</td>
                                        <td>
                                            @if($template->is_active)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.narrative-templates.edit', $template->id) }}"
                                               class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.narrative-templates.destroy', $template->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus template ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">Belum ada template untuk kategori ini.</p>
                @endif
            </div>
        </div>
    @endforeach

</div>
@endsection
