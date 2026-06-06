@extends('layouts.admin.app')
@section('title', 'Berkas Persyaratan')

@push('styles')
<style>
    .fade-in {
        animation: fadeIn .5s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity:0; transform: translateY(12px); }
        to   { opacity:1; transform: translateY(0); }
    }

    .page-container { padding-top:32px; }

    .card-soft {
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        box-shadow: 0 10px 26px rgba(0,0,0,.08);
        transition: .25s;
    }
    .card-soft:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 36px rgba(0,0,0,.14);
    }

    .thumb {
        width: 100%;
        height: 160px;
        border-radius: 14px;
        object-fit: cover;
        background: #F1F5F9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94A3B8;
        font-size: 42px;
    }

    .status-valid {
        background:#DCFCE7;
        color:#166534;
        padding:6px 14px;
        border-radius:999px;
        font-size:12px;
        font-weight:600;
    }

    .status-invalid {
        background:#FEE2E2;
        color:#991B1B;
        padding:6px 14px;
        border-radius:999px;
        font-size:12px;
        font-weight:600;
    }
</style>
@endpush

@section('content')
<div class="container-fluid fade-in page-container">

    {{-- HEADER + CREATE BUTTON --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-1">
                <i class="ti ti-files"></i> Berkas Persyaratan
            </h3>
            <small class="text-muted">
                Daftar berkas persyaratan dari permohonan surat
            </small>
        </div>

        {{-- 🔥 TOMBOL CREATE --}}
        <a href="{{ route('berkas.create') }}"
           class="btn btn-primary rounded-pill px-4">
            <i class="ti ti-plus"></i> Tambah Berkas
        </a>
    </div>

    {{-- GRID --}}
    <div class="row g-4">

        @forelse ($berkas as $b)
        <div class="col-md-6 col-lg-4 col-xl-3">

            <div class="card card-soft h-100 p-3 d-flex flex-column">

                {{-- FOTO / PREVIEW --}}
                @php
                    $file = $b->media->first();
                    $ext  = $file ? pathinfo($file->file_url, PATHINFO_EXTENSION) : null;
                @endphp

                @if ($file && in_array($ext, ['jpg','jpeg','png']))
                    <img src="{{ asset('storage/'.$file->file_url) }}"
                         class="thumb mb-3">
                @elseif ($file)
                    <div class="thumb mb-3">
                        <i class="ti ti-file-text"></i>
                    </div>
                @else
                    {{-- PLACEHOLDER --}}
                    <div class="thumb mb-3">
                        <i class="ti ti-photo-off"></i>
                    </div>
                @endif

                {{-- INFO --}}
                <div class="flex-grow-1">

                    <div class="fw-semibold mb-1">
                        {{ $b->nama_berkas }}
                    </div>

                    <small class="text-muted d-block mb-2">
                        Permohonan:
                        <strong>{{ $b->permohonan->nomor_permohonan }}</strong>
                    </small>

                    {{-- STATUS --}}
                    @if ($b->valid)
                        <span class="status-valid">
                            <i class="ti ti-check"></i> Valid
                        </span>
                    @else
                        <span class="status-invalid">
                            <i class="ti ti-x"></i> Belum Valid
                        </span>
                    @endif

                </div>

                {{-- ACTION --}}
                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">

                    @if ($file)
                        <a href="{{ asset('storage/'.$file->file_url) }}"
                           target="_blank"
                           class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            <i class="ti ti-eye"></i> Lihat
                        </a>
                    @else
                        <span class="text-muted small">
                            Tidak ada file
                        </span>
                    @endif

                    <div class="d-flex gap-1">
                        <a href="{{ route('berkas.edit', $b->berkas_id) }}"
                           class="btn btn-warning btn-sm rounded-pill px-3">
                            <i class="ti ti-edit"></i>
                        </a>

                        <form action="{{ route('berkas.destroy', $b->berkas_id) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus berkas ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm rounded-pill px-3">
                                <i class="ti ti-trash"></i>
                            </button>
                        </form>
                    </div>

                </div>

            </div>

        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="ti ti-files-off fs-1 text-muted mb-3 d-block"></i>
            <h5 class="text-muted">Belum ada berkas persyaratan</h5>
        </div>
        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="d-flex justify-content-center mt-5">
        {{ $berkas->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection
