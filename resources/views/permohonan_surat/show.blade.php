@extends('layouts.admin.app')
@section('title', 'Detail Permohonan Surat')

@push('styles')
<style>
    .fade-in {
        animation: fadeIn .4s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity:0; transform: translateY(10px); }
        to   { opacity:1; transform: none; }
    }

    .page-container { padding-top:32px; }

    .card-soft {
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        box-shadow: 0 10px 26px rgba(0,0,0,.08);
    }

    .status {
        padding:6px 14px;
        border-radius:999px;
        font-size:13px;
        font-weight:600;
        text-transform: capitalize;
    }

    .status-diajukan { background:#FEF3C7; color:#92400E; }
    .status-diproses { background:#DBEAFE; color:#1E40AF; }
    .status-ditolak  { background:#FEE2E2; color:#991B1B; }
    .status-selesai  { background:#DCFCE7; color:#166534; }

    .lampiran-item {
        background:#F8FAFC;
        border:1px solid #E5E7EB;
        border-radius:12px;
        padding:10px 14px;
        display:flex;
        justify-content:space-between;
        align-items:center;
        font-size:14px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid fade-in page-container">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-0">
                <i class="ti ti-mail-opened"></i> Detail Permohonan Surat
            </h3>
            <small class="text-muted">
                Nomor: {{ $permohonanSurat->nomor_permohonan }}
            </small>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('permohonan-surat.edit', $permohonanSurat->permohonan_id) }}"
               class="btn btn-warning rounded-pill px-4">
                <i class="ti ti-edit"></i> Edit
            </a>

            <a href="{{ route('permohonan-surat.index') }}"
               class="btn btn-secondary rounded-pill px-4">
                Kembali
            </a>
        </div>
    </div>

    <div class="card card-soft p-4">

        {{-- STATUS --}}
        <div class="mb-4">
            <span class="status status-{{ $permohonanSurat->status }}">
                {{ ucfirst($permohonanSurat->status) }}
            </span>
        </div>

        <div class="row g-4">

            {{-- PEMOHON --}}
            <div class="col-md-6">
                <strong>👤 Pemohon</strong>
                <div class="mt-1">
                    {{ $permohonanSurat->pemohon->nama ?? '-' }} <br>
                    <small class="text-muted">
                        NIK: {{ $permohonanSurat->pemohon->no_ktp ?? '-' }}
                    </small>
                </div>
            </div>

            {{-- JENIS SURAT --}}
            <div class="col-md-6">
                <strong>📄 Jenis Surat</strong>
                <div class="mt-1">
                    {{ $permohonanSurat->jenisSurat->nama_jenis ?? '-' }}
                </div>
            </div>

            {{-- TANGGAL --}}
            <div class="col-md-6">
                <strong>📅 Tanggal Pengajuan</strong>
                <div class="mt-1">
                    {{ $permohonanSurat->tanggal_pengajuan->format('d M Y') }}
                </div>
            </div>

            {{-- CATATAN --}}
            <div class="col-md-6">
                <strong>📝 Catatan</strong>
                <div class="mt-1">
                    {{ $permohonanSurat->catatan ?? '-' }}
                </div>
            </div>

            {{-- LAMPIRAN --}}
            <div class="col-12">
                <strong>📎 Lampiran</strong>

                <div class="mt-2">
                    @forelse ($permohonanSurat->media as $m)
                        <div class="lampiran-item mb-2">
                            <a href="{{ asset('storage/'.$m->file_url) }}"
                               target="_blank">
                                <i class="ti ti-file"></i>
                                {{ basename($m->file_url) }}
                            </a>

                            <span class="text-muted">
                                {{ strtoupper(pathinfo($m->file_url, PATHINFO_EXTENSION)) }}
                            </span>
                        </div>
                    @empty
                        <small class="text-muted">
                            Tidak ada lampiran
                        </small>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
