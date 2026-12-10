
@extends('user')

@section('title', 'Data Anak')

@section('content')

<style>
    .anak-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .anak-header h3 {
        color: #365c43;
        font-size: 19px;
        margin-bottom: 7px;
    }

    .anak-header p {
        color: #91a097;
        font-size: 13px;
        margin: 0;
    }

    .btn-tambah {
    display: inline-block;
    background: #4f8962;
    color: white;
    text-decoration: none;
    padding: 11px 17px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    transition: 0.2s;
    }

.btn-tambah:hover {
    background: #3e7250;
    color: white;
}
    .info-anak {
        background: #edf5ed;
        border: 1px solid #e1ede1;
        border-radius: 13px;
        padding: 17px 20px;
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 25px;
    }

    .info-anak-icon {
        font-size: 25px;
    }

    .info-anak h5 {
        color: #426d4e;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .info-anak p {
        color: #78917d;
        font-size: 12px;
        margin: 0;
        line-height: 1.5;
    }

    .empty-anak {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 16px;
        padding: 45px 20px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(40,70,48,0.03);
    }

    .empty-anak-icon {
        width: 85px;
        height: 85px;
        background: #eff6ef;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 40px;
        margin: 0 auto 18px;
    }

    .empty-anak h4 {
        color: #45664e;
        font-size: 17px;
        margin-bottom: 9px;
    }

    .empty-anak p {
        color: #96a39a;
        font-size: 13px;
        line-height: 1.6;
        max-width: 390px;
        margin: 0 auto;
    }

    .anak-count {
        color: #829388;
        font-size: 12px;
        margin-bottom: 12px;
    }

    @media(max-width: 600px) {
        .anak-header {
            align-items: flex-start;
        }

        .btn-tambah {
            width: 100%;
        }
    }
</style>

<div class="anak-header">

    <a href="{{ route('user.anak.create') }}" class="btn-tambah">
    + Tambah Data Anak
    </a>
</div>

<div class="info-anak">
    <div class="info-anak-icon">💡</div>
    <div>
        <h5>Mulai dengan menambahkan data anak</h5>
        <p>
            Data identitas anak diperlukan sebagai dasar pemantauan
            pertumbuhan dan penilaian status gizi menggunakan Z-score.
        </p>
    </div>
</div>


<div class="anak-count">
    <strong>Daftar Anak</strong>
    &nbsp;·&nbsp; {{ $children->count() }} anak terdaftar
</div>

@if(session('success'))
    <div style="background:#e8f5e9; color:#397653;
                padding:14px; border-radius:10px; margin-bottom:18px;">
        ✓ {{ session('success') }}
    </div>
@endif

@if($children->isEmpty())

    <div class="empty-anak">
        <div class="empty-anak-icon">👶</div>
        <h4>Belum Ada Data Anak</h4>
        <p>
            Belum ada informasi anak yang terdaftar.
            Tambahkan data anak untuk memulai pemantauan.
        </p>
    </div>

@else

    @foreach($children as $child)
        <div class="feature-card" style="margin-bottom:15px;">

            <h5>
                {{ $child->gender === 'L' ? '👦' : '👧' }}
                {{ $child->name }}
            </h5>

            <p>
                Tanggal Lahir:
                {{ $child->birth_date->format('d-m-Y') }}
            </p>

            <p>
                Jenis Kelamin:
                {{ $child->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
            </p>

            <p>Orang Tua/Wali: {{ $child->parent_name }}</p>
            <p>Alamat: {{ $child->address ?? '-' }}</p>

<div style="display:flex; gap:10px; margin-top:18px;">

    <a href="{{ route('user.anak.edit', $child->id) }}"
       class="btn btn-primary">
        ✏️ Edit
    </a>

    <form action="{{ route('user.anak.destroy', $child->id) }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin menghapus data anak ini?')">
        @csrf
        @method('DELETE')

        <button type="submit"
                style="background:#fcebea; color:#b94b45;
                       border:none; padding:10px 16px;
                       border-radius:9px; cursor:pointer;
                       font-size:13px;">
            🗑️ Hapus
        </button>
    </form>

</div>


        </div>
    @endforeach

@endif
@endsection
