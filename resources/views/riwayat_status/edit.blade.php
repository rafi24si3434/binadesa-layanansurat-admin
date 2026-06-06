@extends('layouts.admin.app')
@section('title', 'Edit Riwayat Status')

@push('styles')
<style>
    .fade-in {
        animation: fadeIn .4s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity:0; transform: translateY(10px); }
        to   { opacity:1; transform: translateY(0); }
    }

    .page-container { padding-top:32px; }

    .card-soft {
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        box-shadow: 0 10px 26px rgba(0,0,0,.08);
    }

    .status-preview {
        padding: 6px 14px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 13px;
        display: inline-block;
    }

    .status-diajukan { background:#FEF3C7; color:#92400E; }
    .status-diproses { background:#DBEAFE; color:#1E40AF; }
    .status-ditolak  { background:#FEE2E2; color:#991B1B; }
    .status-selesai  { background:#DCFCE7; color:#166534; }
</style>
@endpush

@section('content')
<div class="container-fluid fade-in page-container">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold text-primary mb-1">
            <i class="ti ti-edit"></i> Edit Riwayat Status
        </h3>
        <small class="text-muted">
            Perbarui riwayat status permohonan surat
        </small>
    </div>

    {{-- INFO PERMOHONAN --}}
    <div class="card card-soft p-3 mb-4">
        <div class="fw-semibold">
            {{ $riwayat->permohonan->jenisSurat->nama_jenis }}
        </div>
        <small class="text-muted">
            Nomor Permohonan:
            <strong>{{ $riwayat->permohonan->nomor_permohonan }}</strong>
        </small>
    </div>

    {{-- FORM --}}
    <div class="card card-soft p-4">

        <form action="{{ route('riwayat-status.update', $riwayat->riwayat_id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">

                {{-- STATUS --}}
                <div class="col-md-6">
                    <label class="fw-semibold mb-2">
                        <i class="ti ti-progress"></i> Status
                    </label>

                    <select name="status"
                            class="form-select"
                            required>
                        @foreach (['diajukan','diproses','ditolak','selesai'] as $st)
                            <option value="{{ $st }}"
                                {{ $riwayat->status === $st ? 'selected' : '' }}>
                                {{ ucfirst($st) }}
                            </option>
                        @endforeach
                    </select>

                    <div class="mt-2">
                        <span class="status-preview status-{{ $riwayat->status }}">
                            Status saat ini: {{ ucfirst($riwayat->status) }}
                        </span>
                    </div>
                </div>

                {{-- WAKTU --}}
                <div class="col-md-6">
                    <label class="fw-semibold mb-2">
                        <i class="ti ti-clock"></i> Waktu
                    </label>
                    <input type="datetime-local"
                           name="waktu"
                           class="form-control"
                           value="{{ $riwayat->waktu->format('Y-m-d\TH:i') }}"
                           required>
                </div>

                {{-- KETERANGAN --}}
                <div class="col-12">
                    <label class="fw-semibold mb-2">
                        <i class="ti ti-note"></i> Keterangan
                    </label>
                    <textarea name="keterangan"
                              rows="3"
                              class="form-control">{{ $riwayat->keterangan }}</textarea>
                </div>

            </div>

            {{-- BUTTON --}}
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('riwayat-status.index', $riwayat->permohonan_id) }}"
                   class="btn btn-secondary rounded-pill px-4">
                    Kembali
                </a>

                <button class="btn btn-primary rounded-pill px-4">
                    <i class="ti ti-save"></i> Update Riwayat
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
