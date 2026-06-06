@extends('layouts.admin.app')
@section('title', 'Manajemen User')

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

    .role-badge {
        padding: 6px 14px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13px;
    }

    .role-admin { background:#2563EB; color:#fff; }
    .role-petugas { background:#0EA5E9; color:#fff; }
</style>
@endpush

@section('content')
<div class="container-fluid fade-in page-container">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-0">Manajemen User</h3>
            <small class="text-muted">Kelola akun admin dan petugas sistem</small>
        </div>

        <a href="{{ route('user.create') }}" class="btn btn-primary px-4 rounded-pill">
            <i class="ti ti-plus"></i> Tambah User
        </a>
    </div>

    {{-- FILTER --}}
    <div class="card card-soft p-3 mb-3">
        <form method="GET" class="row g-3 align-items-end">

            <div class="col-md-4">
                <label class="form-label fw-semibold">Pencarian</label>
                <input type="text" name="search" class="form-control"
                       placeholder="Nama atau email user"
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role')=='admin'?'selected':'' }}>Admin</option>
                    <option value="petugas" {{ request('role')=='petugas'?'selected':'' }}>Petugas</option>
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
                    <th>Email</th>
                    <th width="15%">Role</th>
                    <th width="20%" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $u)
                <tr>
                    <td>{{ $loop->iteration + ($users->currentPage()-1)*$users->perPage() }}</td>
                    <td>
                        <div class="fw-semibold">{{ $u->name }}</div>
                        <small class="text-muted">ID: {{ $u->id }}</small>
                    </td>
                    <td>{{ $u->email }}</td>

                    <td>
                        <span class="role-badge {{ $u->role == 'admin' ? 'role-admin' : 'role-petugas' }}">
                            {{ ucfirst($u->role) }}
                        </span>
                    </td>

                    <td class="text-center">
                        <a href="{{ route('user.edit', $u->id) }}"
                           class="btn btn-warning btn-sm rounded-pill px-3">
                            Edit
                        </a>

                        <form method="POST"
                              action="{{ route('user.destroy', $u->id) }}"
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm rounded-pill px-3">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Data user tidak ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $users->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>
@endsection
