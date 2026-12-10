
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">🌱 Edukasi Stunting</h3>
            <p class="text-muted mb-0">
                Kelola artikel edukasi yang ditampilkan kepada pengguna STUNTOVIA.
            </p>
        </div>

        <a href="{{ route('admin.educations.create') }}"
           class="btn btn-success">
            + Tambah Edukasi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            @if($educations->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Judul Edukasi</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($educations as $education)
                                <tr>
                                    <td>{{ $loop->iteration + ($educations->currentPage() - 1) * $educations->perPage() }}</td>

                                    <td>
                                        <strong>
                                            {{ $education->icon }}
                                            {{ $education->title }}
                                        </strong>
                                    </td>

                                    <td>{{ Str::limit($education->description, 70) }}</td>

                                    <td>
                                        @if($education->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.educations.edit', $education->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.educations.destroy', $education->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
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

                {{ $educations->links() }}

            @else
                <div class="text-center py-5">
                    <div style="font-size: 45px;">📚</div>
                    <h5 class="mt-3">Belum Ada Artikel Edukasi</h5>
                    <p class="text-muted">
                        Silakan tambahkan artikel edukasi terlebih dahulu.
                    </p>
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
