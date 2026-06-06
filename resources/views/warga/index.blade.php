@extends('layouts.admin.app')
@section('title', 'Data Warga')

@push('styles')
<style>
    .fade-in { animation: fadeIn .5s ease-in-out; }
    @keyframes fadeIn {
        from { opacity:0; transform: translateY(12px); }
        to   { opacity:1; transform: translateY(0); }
    }

    .page-container { padding-top: 32px; }

    .card-soft {
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(0,0,0,.08);
    }

    .table thead th {
        background: #1E40AF;
        color: #fff;
        border: none;
    }

    .gender-badge {
        padding: 6px 14px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13px;
        color: #fff;
    }

    .gender-male {
        background:#2563EB;
    }

    .gender-female {
        background:#EC4899;
    }
</style>
@endpush

@section('content')
<div class="container-fluid fade-in page-container">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-0">Data Warga</h3>
            <small class="text-muted">Kelola data kependudukan desa</small>
        </div>

        <a href="{{ route('warga.create') }}" class="btn btn-primary px-4 rounded-pill">
            <i class="ti ti-plus"></i> Tambah Warga
        </a>
    </div>

    {{-- FILTER --}}
    <div class="card card-soft p-3 mb-3">
        <form method="GET" class="row g-3 align-items-end">

            <div class="col-md-4">
                <label class="form-label fw-semibold">Pencarian</label>
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Nama, No KTP, Email"
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="">Semua</option>
                    <option value="L" {{ request('jenis_kelamin')=='L'?'selected':'' }}>Laki-laki</option>
                    <option value="P" {{ request('jenis_kelamin')=='P'?'selected':'' }}>Perempuan</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold">Agama</label>
                <select name="agama" class="form-select">
                    <option value="">Semua</option>
                    @foreach (['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $a)
                        <option value="{{ $a }}" {{ request('agama')==$a?'selected':'' }}>
                            {{ $a }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold">Urutkan</label>
                <select name="sort_by" class="form-select">
                    <option value="created_at" {{ request('sort_by')=='created_at'?'selected':'' }}>Terbaru</option>
                    <option value="nama" {{ request('sort_by')=='nama'?'selected':'' }}>Nama (A–Z)</option>
                    <option value="no_ktp" {{ request('sort_by')=='no_ktp'?'selected':'' }}>No KTP</option>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn btn-outline-primary w-100">
                    <i class="ti ti-filter"></i> Filter
                </button>
            </div>

        </form>
    </div>

    {{-- TABLE --}}
    <div class="card card-soft p-3">

        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th>Nama</th>
                    <th>No KTP</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th width="15%">Jenis Kelamin</th>
                    <th width="20%" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($warga as $w)
                <tr>
                    <td>{{ $loop->iteration + ($warga->currentPage()-1)*$warga->perPage() }}</td>

                    <td>
                        <div class="fw-semibold">{{ $w->nama }}</div>
                        <small class="text-muted">{{ $w->agama ?? '-' }} • {{ $w->pekerjaan ?? '-' }}</small>
                    </td>

                    <td>{{ $w->no_ktp }}</td>
                    <td>{{ $w->email ?? '-' }}</td>
                    <td>{{ $w->telp ?? '-' }}</td>

                    <td>
                        <span class="gender-badge {{ $w->jenis_kelamin=='L'?'gender-male':'gender-female' }}">
                            {{ $w->jenis_kelamin=='L'?'Laki-laki':'Perempuan' }}
                        </span>
                    </td>

                    <td class="text-center">
                        <a href="{{ route('warga.edit',$w->warga_id) }}"
                           class="btn btn-warning btn-sm rounded-pill px-3">
                            Edit
                        </a>

                        <form action="{{ route('warga.destroy',$w->warga_id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus warga?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm rounded-pill px-3">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Data warga tidak ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $warga->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>
@endsection
