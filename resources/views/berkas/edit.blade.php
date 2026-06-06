@extends('layouts.admin.app')
@section('title', 'Edit Berkas Persyaratan')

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
    }

    .thumb {
        width: 100%;
        height: 200px;
        border-radius: 16px;
        object-fit: cover;
        background: #F1F5F9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94A3B8;
        font-size: 52px;
        margin-bottom: 14px;
    }

    .status-valid {
        background:#DCFCE7;
        color:#166534;
        padding:6px 14px;
        border-radius:999px;
        font-size:13px;
        font-weight:600;
    }

    .status-invalid {
        background:#FEE2E2;
        color:#991B1B;
        padding:6px 14px;
        border-radius:999px;
        font-size:13px;
        font-weight:600;
    }
</style>
@endpush

@section('content')
<div class="container-fluid fade-in page-container">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold text-primary mb-1">
            <i class="ti ti-edit"></i> Edit Berkas Persyaratan
        </h3>
        <small class="text-muted">
            Perbarui berkas dan status validasi persyaratan
        </small>
    </div>

    <div class="card card-soft p-4">

        <form action="{{ route('berkas.update', $berkas->berkas_id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row g-4">

                {{-- PREVIEW FILE --}}
                <div class="col-md-5">

                    @php
                        $file = $berkas->file;
                        $ext  = $file ? pathinfo($file->file_url, PATHINFO_EXTENSION) : null;
                    @endphp

                    @if ($file && in_array($ext, ['jpg','jpeg','png']))
                        <img src="{{ asset('storage/'.$file->file_url) }}"
                             class="thumb">
                    @elseif ($file)
                        <div class="thumb">
                            <i class="ti ti-file-text"></i>
                        </div>
                    @else
                        <div class="thumb">
                            <i class="ti ti-photo-off"></i>
                        </div>
                    @endif

                    @if ($file)
                        <a href="{{ asset('storage/'.$file->file_url) }}"
                           target="_blank"
                           class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            <i class="ti ti-eye"></i> Lihat File
                        </a>
                    @endif

                </div>

                {{-- FORM --}}
                <div class="col-md-7">

                    {{-- NAMA BERKAS --}}
                    <div class="mb-3">
                        <label class="fw-semibold mb-1">
                            <i class="ti ti-file"></i> Nama Berkas
                        </label>
                        <input type="text"
                               name="nama_berkas"
                               class="form-control"
                               value="{{ $berkas->nama_berkas }}"
                               required>
                    </div>

                    {{-- PERMOHONAN --}}
                    <div class="mb-3">
                        <label class="fw-semibold mb-1">
                            <i class="ti ti-mail"></i> Nomor Permohonan
                        </label>
                        <input type="text"
                               class="form-control"
                               value="{{ $berkas->permohonan->nomor_permohonan }}"
                               disabled>
                    </div>

                    {{-- STATUS VALID --}}
                    <div class="mb-3">
                        <label class="fw-semibold mb-2">
                            <i class="ti ti-checklist"></i> Status Validasi
                        </label><br>

                        <label class="me-3">
                            <input type="radio"
                                   name="valid"
                                   value="1"
                                   {{ $berkas->valid ? 'checked' : '' }}>
                            <span class="status-valid">Valid</span>
                        </label>

                        <label>
                            <input type="radio"
                                   name="valid"
                                   value="0"
                                   {{ !$berkas->valid ? 'checked' : '' }}>
                            <span class="status-invalid">Belum Valid</span>
                        </label>
                    </div>

                    {{-- GANTI FILE --}}
                    <div class="mb-3">
                        <label class="fw-semibold mb-1">
                            <i class="ti ti-upload"></i> Ganti File (Opsional)
                        </label>
                        <input type="file"
                               name="file"
                               class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti file
                        </small>
                    </div>

                </div>

            </div>

            {{-- BUTTON --}}
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('berkas.index') }}"
                   class="btn btn-secondary rounded-pill px-4">
                    Kembali
                </a>

                <button class="btn btn-primary rounded-pill px-4">
                    <i class="ti ti-save"></i> Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
